<?php

namespace Tests\Unit;

use App\Models\User;
use App\Models\PageStatus;
use App\Models\PageAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageModelTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function can_check_if_page_is_active()
    {
        $activePage = PageStatus::factory()->create(['status' => 'active']);
        $blockedPage = PageStatus::factory()->create(['status' => 'blocked']);

        $this->assertTrue($activePage->isActive());
        $this->assertFalse($blockedPage->isActive());
    }

    /** @test */
    public function can_check_if_page_is_blocked()
    {
        $blockedPage = PageStatus::factory()->create(['status' => 'blocked']);
        $activePage = PageStatus::factory()->create(['status' => 'active']);

        $this->assertTrue($blockedPage->isBlocked());
        $this->assertFalse($activePage->isBlocked());
    }

    /** @test */
    public function can_check_if_page_is_in_maintenance()
    {
        $maintenancePage = PageStatus::factory()->create(['status' => 'maintenance']);
        $activePage = PageStatus::factory()->create(['status' => 'active']);

        $this->assertTrue($maintenancePage->isMaintenance());
        $this->assertFalse($activePage->isMaintenance());
    }

    /** @test */
    public function can_check_if_page_is_under_construction()
    {
        $constructionPage = PageStatus::factory()->create(['status' => 'construction']);
        $activePage = PageStatus::factory()->create(['status' => 'active']);

        $this->assertTrue($constructionPage->isConstruction());
        $this->assertFalse($activePage->isConstruction());
    }

    /** @test */
    public function can_check_if_page_is_archived()
    {
        $archivedPage = PageStatus::factory()->create(['status' => 'archived']);
        $activePage = PageStatus::factory()->create(['status' => 'active']);

        $this->assertTrue($archivedPage->isArchived());
        $this->assertFalse($activePage->isArchived());
    }

    /** @test */
    public function status_display_attribute_returns_correct_values()
    {
        $testCases = [
            'active' => 'Active',
            'blocked' => 'Blocked',
            'maintenance' => 'Under Maintenance',
            'construction' => 'Under Construction',
            'archived' => 'Archived'
        ];

        foreach ($testCases as $status => $expectedDisplay) {
            $page = PageStatus::factory()->create(['status' => $status]);
            $this->assertEquals($expectedDisplay, $page->status_display);
        }
    }

    /** @test */
    public function status_color_attribute_returns_correct_values()
    {
        $testCases = [
            'active' => 'green',
            'blocked' => 'red',
            'maintenance' => 'yellow',
            'construction' => 'orange',
            'archived' => 'gray'
        ];

        foreach ($testCases as $status => $expectedColor) {
            $page = PageStatus::factory()->create(['status' => $status]);
            $this->assertEquals($expectedColor, $page->status_color);
        }
    }

    /** @test */
    public function can_scope_managed_pages()
    {
        PageStatus::factory()->create(['is_managed' => true]);
        PageStatus::factory()->create(['is_managed' => true]);
        PageStatus::factory()->create(['is_managed' => false]);

        $managedPages = PageStatus::managed()->get();
        $this->assertCount(2, $managedPages);
        
        foreach ($managedPages as $page) {
            $this->assertTrue($page->is_managed);
        }
    }

    /** @test */
    public function can_scope_unmanaged_pages()
    {
        PageStatus::factory()->create(['is_managed' => true]);
        PageStatus::factory()->create(['is_managed' => false]);
        PageStatus::factory()->create(['is_managed' => false]);

        $unmanagedPages = PageStatus::unmanaged()->get();
        $this->assertCount(2, $unmanagedPages);
        
        foreach ($unmanagedPages as $page) {
            $this->assertFalse($page->is_managed);
        }
    }

    /** @test */
    public function can_scope_pages_by_status()
    {
        PageStatus::factory()->create(['status' => 'active']);
        PageStatus::factory()->create(['status' => 'active']);
        PageStatus::factory()->create(['status' => 'blocked']);

        $activePages = PageStatus::byStatus('active')->get();
        $this->assertCount(2, $activePages);
        
        foreach ($activePages as $page) {
            $this->assertEquals('active', $page->status);
        }
    }

    /** @test */
    public function can_scope_blocked_pages()
    {
        PageStatus::factory()->create(['status' => 'active']);
        PageStatus::factory()->create(['status' => 'blocked']);
        PageStatus::factory()->create(['status' => 'maintenance']);
        PageStatus::factory()->create(['status' => 'construction']);
        PageStatus::factory()->create(['status' => 'archived']);

        $blockedPages = PageStatus::blocked()->get();
        $this->assertCount(4, $blockedPages); // blocked, maintenance, construction, archived

        $allowedStatuses = ['blocked', 'maintenance', 'construction', 'archived'];
        foreach ($blockedPages as $page) {
            $this->assertContains($page->status, $allowedStatuses);
        }
    }

    /** @test */
    public function can_scope_active_pages()
    {
        PageStatus::factory()->create(['status' => 'active']);
        PageStatus::factory()->create(['status' => 'active']);
        PageStatus::factory()->create(['status' => 'blocked']);

        $activePages = PageStatus::active()->get();
        $this->assertCount(2, $activePages);
        
        foreach ($activePages as $page) {
            $this->assertEquals('active', $page->status);
        }
    }

    /** @test */
    public function can_search_pages()
    {
        PageStatus::factory()->create([
            'page_title' => 'Home Page',
            'route_name' => 'home',
            'page_url' => '/home'
        ]);
        PageStatus::factory()->create([
            'page_title' => 'About Page',
            'route_name' => 'about',
            'page_url' => '/about'
        ]);
        PageStatus::factory()->create([
            'page_title' => 'Contact Page',
            'route_name' => 'contact',
            'page_url' => '/contact'
        ]);

        // Search by title
        $results = PageStatus::searchable('Home')->get();
        $this->assertCount(1, $results);
        $this->assertEquals('Home Page', $results->first()->page_title);

        // Search by route
        $results = PageStatus::searchable('about')->get();
        $this->assertCount(1, $results);
        $this->assertEquals('about', $results->first()->route_name);

        // Search by URL
        $results = PageStatus::searchable('contact')->get();
        $this->assertCount(1, $results);
        $this->assertEquals('/contact', $results->first()->page_url);
    }

    /** @test */
    public function page_has_relationship_with_blocked_by_user()
    {
        $user = User::factory()->create();
        $page = PageStatus::factory()->create(['blocked_by' => $user->id]);

        $this->assertInstanceOf(User::class, $page->blockedByUser);
        $this->assertEquals($user->id, $page->blockedByUser->id);
    }

    /** @test */
    public function page_has_relationship_with_page_actions()
    {
        $user = User::factory()->create();
        $page = PageStatus::factory()->create();
        
        PageAction::factory()->create([
            'page_id' => $page->id,
            'performed_by' => $user->id
        ]);
        PageAction::factory()->create([
            'page_id' => $page->id,
            'performed_by' => $user->id
        ]);

        $this->assertCount(2, $page->pageActions);
        $this->assertInstanceOf(PageAction::class, $page->pageActions->first());
    }

    /** @test */
    public function is_accessible_returns_true_for_active_pages()
    {
        $page = PageStatus::factory()->create(['status' => 'active']);

        $this->assertTrue($page->isAccessible());
        $this->assertTrue($page->isAccessible('127.0.0.1'));
        $this->assertTrue($page->isAccessible(null, User::factory()->create()));
    }

    /** @test */
    public function is_accessible_returns_true_for_allowed_ips()
    {
        $page = PageStatus::factory()->create([
            'status' => 'blocked',
            'allowed_ips' => ['127.0.0.1', '192.168.1.1']
        ]);

        $this->assertTrue($page->isAccessible('127.0.0.1'));
        $this->assertTrue($page->isAccessible('192.168.1.1'));
        $this->assertFalse($page->isAccessible('10.0.0.1'));
    }

    /** @test */
    public function is_accessible_returns_true_for_allowed_roles()
    {
        $user = User::factory()->create();
        
        $page = PageStatus::factory()->create([
            'status' => 'blocked',
            'allowed_roles' => ['admin', 'super-admin']
        ]);

        // Mock the user roles
        $user->shouldReceive('roles->pluck->toArray')
            ->andReturn(['admin', 'user']);

        $this->assertTrue($page->isAccessible(null, $user));
    }
}