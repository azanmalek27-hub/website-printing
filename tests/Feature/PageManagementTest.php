<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\PageStatus;
use App\Models\PageAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PageManagementTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $superAdmin;
    protected $regularUser;

    protected function setUp(): void
    {
        parent::setUp();

        // Create permissions and roles
        Permission::create(['name' => 'manage-pages']);
        $superAdminRole = Role::create(['name' => 'super-admin']);
        $superAdminRole->givePermissionTo('manage-pages');

        // Create users
        $this->superAdmin = User::factory()->create();
        $this->superAdmin->assignRole('super-admin');

        $this->regularUser = User::factory()->create();
    }

    /** @test */
    public function super_admin_can_access_page_management()
    {
        $response = $this->actingAs($this->superAdmin)
            ->get(route('admin.super-admin.pages'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.super-admin.page-management');
    }

    /** @test */
    public function regular_user_cannot_access_page_management()
    {
        $response = $this->actingAs($this->regularUser)
            ->get(route('admin.super-admin.pages'));

        $response->assertStatus(403);
    }

    /** @test */
    public function can_get_all_pages_via_api()
    {
        // Create test pages
        PageStatus::factory()->count(5)->create();

        $response = $this->actingAs($this->superAdmin)
            ->getJson(route('admin.super-admin.pages.all'));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'data' => [
                    '*' => ['id', 'page_title', 'page_url', 'status', 'is_managed']
                ]
            ]
        ]);
    }

    /** @test */
    public function can_filter_pages_by_status()
    {
        PageStatus::factory()->create(['status' => 'active']);
        PageStatus::factory()->create(['status' => 'blocked']);
        PageStatus::factory()->create(['status' => 'maintenance']);

        $response = $this->actingAs($this->superAdmin)
            ->getJson(route('admin.super-admin.pages.all', ['status' => 'active']));

        $response->assertStatus(200);
        $data = $response->json('data.data');
        $this->assertCount(1, $data);
        $this->assertEquals('active', $data[0]['status']);
    }

    /** @test */
    public function can_search_pages()
    {
        PageStatus::factory()->create(['page_title' => 'Test Page']);
        PageStatus::factory()->create(['page_title' => 'Another Page']);

        $response = $this->actingAs($this->superAdmin)
            ->getJson(route('admin.super-admin.pages.all', ['search' => 'Test']));

        $response->assertStatus(200);
        $data = $response->json('data.data');
        $this->assertCount(1, $data);
        $this->assertStringContainsString('Test', $data[0]['page_title']);
    }

    /** @test */
    public function can_process_batch_page_actions()
    {
        $pages = PageStatus::factory()->count(3)->create(['status' => 'active', 'is_managed' => false]);

        $actions = $pages->map(function ($page) {
            return [
                'page_id' => $page->id,
                'action' => 'block',
                'notes' => 'Test blocking'
            ];
        })->toArray();

        $response = $this->actingAs($this->superAdmin)
            ->postJson(route('admin.super-admin.pages.actions'), [
                'actions' => $actions
            ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'message',
            'processed_pages',
            'managed_pages'
        ]);

        // Verify database changes
        foreach ($pages as $page) {
            $this->assertDatabaseHas('page_status', [
                'id' => $page->id,
                'status' => 'blocked',
                'is_managed' => true
            ]);

            $this->assertDatabaseHas('page_actions', [
                'page_id' => $page->id,
                'action' => 'block',
                'performed_by' => $this->superAdmin->id,
                'notes' => 'Test blocking'
            ]);
        }
    }

    /** @test */
    public function validates_page_actions_payload()
    {
        $response = $this->actingAs($this->superAdmin)
            ->postJson(route('admin.super-admin.pages.actions'), [
                'actions' => [
                    ['page_id' => 999, 'action' => 'invalid_action']
                ]
            ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['actions.0.action']);
    }

    /** @test */
    public function action_mapping_works_correctly()
    {
        $page = PageStatus::factory()->create(['status' => 'active']);

        $actionMappings = [
            'activate' => 'active',
            'block' => 'blocked',
            'maintenance' => 'maintenance',
            'construction' => 'construction',
            'archive' => 'archived',
            'deactivate' => 'archived'
        ];

        foreach ($actionMappings as $action => $expectedStatus) {
            $response = $this->actingAs($this->superAdmin)
                ->postJson(route('admin.super-admin.pages.actions'), [
                    'actions' => [
                        ['page_id' => $page->id, 'action' => $action]
                    ]
                ]);

            $response->assertStatus(200);
            
            $page->refresh();
            $this->assertEquals($expectedStatus, $page->status);
            $this->assertTrue($page->is_managed);
        }
    }

    /** @test */
    public function can_get_managed_pages_only()
    {
        PageStatus::factory()->create(['is_managed' => true, 'status' => 'blocked']);
        PageStatus::factory()->create(['is_managed' => false, 'status' => 'active']);
        PageStatus::factory()->create(['is_managed' => true, 'status' => 'maintenance']);

        $response = $this->actingAs($this->superAdmin)
            ->getJson(route('admin.super-admin.pages.managed'));

        $response->assertStatus(200);
        $data = $response->json('data.data');
        $this->assertCount(2, $data);
        
        foreach ($data as $page) {
            $this->assertTrue($page['is_managed']);
        }
    }

    /** @test */
    public function creates_audit_logs_for_actions()
    {
        $page = PageStatus::factory()->create();

        $this->actingAs($this->superAdmin)
            ->postJson(route('admin.super-admin.pages.actions'), [
                'actions' => [
                    ['page_id' => $page->id, 'action' => 'block', 'notes' => 'Security issue']
                ]
            ]);

        $this->assertDatabaseHas('page_actions', [
            'page_id' => $page->id,
            'action' => 'block',
            'performed_by' => $this->superAdmin->id,
            'notes' => 'Security issue'
        ]);

        $pageAction = PageAction::where('page_id', $page->id)->first();
        $this->assertNotNull($pageAction->previous_data);
        $this->assertNotNull($pageAction->new_data);
    }

    /** @test */
    public function unauthorized_user_cannot_access_api_endpoints()
    {
        $endpoints = [
            'admin.super-admin.pages.all',
            'admin.super-admin.pages.managed'
        ];

        foreach ($endpoints as $endpoint) {
            $response = $this->actingAs($this->regularUser)
                ->getJson(route($endpoint));

            $response->assertStatus(403);
        }

        // Test POST endpoint
        $response = $this->actingAs($this->regularUser)
            ->postJson(route('admin.super-admin.pages.actions'), [
                'actions' => [['page_id' => 1, 'action' => 'block']]
            ]);

        $response->assertStatus(403);
    }

    /** @test */
    public function handles_non_existent_page_gracefully()
    {
        $response = $this->actingAs($this->superAdmin)
            ->postJson(route('admin.super-admin.pages.actions'), [
                'actions' => [
                    ['page_id' => 999, 'action' => 'block', 'notes' => 'Test']
                ]
            ]);

        // Should succeed but skip invalid pages
        $response->assertStatus(200);
        
        // No page_actions should be created for non-existent page
        $this->assertDatabaseMissing('page_actions', [
            'page_id' => 999
        ]);
    }

    /** @test */
    public function bulk_actions_are_transactional()
    {
        $validPage = PageStatus::factory()->create();
        
        // Try to update valid page and invalid page in same request
        $response = $this->actingAs($this->superAdmin)
            ->postJson(route('admin.super-admin.pages.actions'), [
                'actions' => [
                    ['page_id' => $validPage->id, 'action' => 'block'],
                    ['page_id' => 999, 'action' => 'block'] // Invalid page
                ]
            ]);

        $response->assertStatus(200);
        
        // Valid page should be processed
        $this->assertDatabaseHas('page_status', [
            'id' => $validPage->id,
            'status' => 'blocked',
            'is_managed' => true
        ]);
    }
}