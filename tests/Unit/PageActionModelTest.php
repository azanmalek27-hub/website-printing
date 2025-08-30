<?php

namespace Tests\Unit;

use App\Models\User;
use App\Models\PageStatus;
use App\Models\PageAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageActionModelTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function page_action_belongs_to_page()
    {
        $page = PageStatus::factory()->create();
        $pageAction = PageAction::factory()->create(['page_id' => $page->id]);

        $this->assertInstanceOf(PageStatus::class, $pageAction->page);
        $this->assertEquals($page->id, $pageAction->page->id);
    }

    /** @test */
    public function page_action_belongs_to_user()
    {
        $user = User::factory()->create();
        $pageAction = PageAction::factory()->create(['performed_by' => $user->id]);

        $this->assertInstanceOf(User::class, $pageAction->performedBy);
        $this->assertEquals($user->id, $pageAction->performedBy->id);
    }

    /** @test */
    public function action_display_attribute_returns_correct_values()
    {
        $testCases = [
            'activate' => 'Activated',
            'block' => 'Blocked',
            'maintenance' => 'Set to Maintenance',
            'construction' => 'Set to Construction',
            'archive' => 'Archived',
            'deactivate' => 'Deactivated',
            'custom_action' => 'Custom_action'
        ];

        foreach ($testCases as $action => $expectedDisplay) {
            $pageAction = PageAction::factory()->create(['action' => $action]);
            $this->assertEquals($expectedDisplay, $pageAction->action_display);
        }
    }

    /** @test */
    public function action_color_attribute_returns_correct_values()
    {
        $testCases = [
            'activate' => 'green',
            'block' => 'red',
            'maintenance' => 'yellow',
            'construction' => 'orange',
            'archive' => 'gray',
            'deactivate' => 'gray',
            'custom_action' => 'blue'
        ];

        foreach ($testCases as $action => $expectedColor) {
            $pageAction = PageAction::factory()->create(['action' => $action]);
            $this->assertEquals($expectedColor, $pageAction->action_color);
        }
    }

    /** @test */
    public function previous_data_and_new_data_are_cast_to_arrays()
    {
        $previousData = ['status' => 'active', 'is_managed' => false];
        $newData = ['status' => 'blocked', 'is_managed' => true];

        $pageAction = PageAction::factory()->create([
            'previous_data' => $previousData,
            'new_data' => $newData
        ]);

        $this->assertIsArray($pageAction->previous_data);
        $this->assertIsArray($pageAction->new_data);
        $this->assertEquals($previousData, $pageAction->previous_data);
        $this->assertEquals($newData, $pageAction->new_data);
    }

    /** @test */
    public function can_handle_null_performed_by()
    {
        $pageAction = PageAction::factory()->create(['performed_by' => null]);

        $this->assertNull($pageAction->performedBy);
        $this->assertNull($pageAction->performed_by);
    }

    /** @test */
    public function fillable_attributes_are_correctly_set()
    {
        $page = PageStatus::factory()->create();
        $user = User::factory()->create();

        $data = [
            'page_id' => $page->id,
            'action' => 'block',
            'performed_by' => $user->id,
            'notes' => 'Test notes',
            'previous_data' => ['status' => 'active'],
            'new_data' => ['status' => 'blocked']
        ];

        $pageAction = PageAction::create($data);

        $this->assertEquals($page->id, $pageAction->page_id);
        $this->assertEquals('block', $pageAction->action);
        $this->assertEquals($user->id, $pageAction->performed_by);
        $this->assertEquals('Test notes', $pageAction->notes);
        $this->assertEquals(['status' => 'active'], $pageAction->previous_data);
        $this->assertEquals(['status' => 'blocked'], $pageAction->new_data);
    }
}