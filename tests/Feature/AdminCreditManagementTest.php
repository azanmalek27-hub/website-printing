<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\CreditTransaction;
use App\Services\CreditSystemService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Spatie\Permission\Models\Role;

class AdminCreditManagementTest extends TestCase
{
    use RefreshDatabase;

    protected $adminUser;
    protected $customerUser;
    protected $creditService;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create roles
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'customer']);
        
        // Create admin user
        $this->adminUser = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
        ]);
        $this->adminUser->assignRole('admin');
        
        // Create customer user
        $this->customerUser = User::factory()->create([
            'name' => 'Customer User',
            'email' => 'customer@test.com',
            'credit_balance' => 100.00
        ]);
        $this->customerUser->assignRole('customer');
        
        $this->creditService = app(CreditSystemService::class);
    }

    public function test_admin_can_access_credit_management_dashboard()
    {
        $response = $this->actingAs($this->adminUser)
                         ->get(route('admin.credits.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.credits.index');
        $response->assertViewHas(['statistics', 'topUsers', 'recentTransactions']);
    }

    public function test_customer_cannot_access_admin_credit_management()
    {
        $response = $this->actingAs($this->customerUser)
                         ->get(route('admin.credits.index'));

        $response->assertStatus(403);
    }

    public function test_admin_can_add_credits_to_customer()
    {
        $response = $this->actingAs($this->adminUser)
                         ->post(route('admin.credits.add'), [
                             'user_id' => $this->customerUser->id,
                             'amount' => 50.00,
                             'reason' => 'Manual credit addition for testing'
                         ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        // Verify credit was added
        $this->customerUser->refresh();
        $this->assertEquals(150.00, $this->customerUser->credit_balance);

        // Verify transaction was recorded
        $this->assertDatabaseHas('credit_transactions', [
            'user_id' => $this->customerUser->id,
            'type' => 'credit_added',
            'amount' => 50.00,
            'description' => 'Manual credit addition for testing',
            'processed_by' => $this->adminUser->id
        ]);
    }

    public function test_admin_can_deduct_credits_from_customer()
    {
        $response = $this->actingAs($this->adminUser)
                         ->post(route('admin.credits.deduct'), [
                             'user_id' => $this->customerUser->id,
                             'amount' => 30.00,
                             'reason' => 'Manual credit deduction for testing'
                         ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        // Verify credit was deducted
        $this->customerUser->refresh();
        $this->assertEquals(70.00, $this->customerUser->credit_balance);

        // Verify transaction was recorded
        $this->assertDatabaseHas('credit_transactions', [
            'user_id' => $this->customerUser->id,
            'type' => 'adjustment',
            'amount' => -30.00,
            'description' => 'Manual credit deduction for testing'
        ]);
    }

    public function test_cannot_deduct_more_credits_than_available()
    {
        $response = $this->actingAs($this->adminUser)
                         ->post(route('admin.credits.deduct'), [
                             'user_id' => $this->customerUser->id,
                             'amount' => 150.00,
                             'reason' => 'Trying to deduct too much'
                         ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => false]);

        // Verify credit balance unchanged
        $this->customerUser->refresh();
        $this->assertEquals(100.00, $this->customerUser->credit_balance);
    }

    public function test_admin_can_search_users()
    {
        $response = $this->actingAs($this->adminUser)
                         ->get(route('admin.credits.search-users', ['q' => 'Customer']));

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        $response->assertJsonStructure([
            'success',
            'users' => [
                '*' => [
                    'id',
                    'name',
                    'email',
                    'credit_balance',
                    'formatted_balance',
                    'display_text'
                ]
            ]
        ]);
    }

    public function test_admin_can_view_user_credit_details()
    {
        // Create some transaction history
        $this->creditService->addCredits(
            $this->customerUser->id, 
            25.00, 
            'Initial bonus credit', 
            $this->adminUser->id
        );

        $response = $this->actingAs($this->adminUser)
                         ->get(route('admin.credits.user', $this->customerUser));

        $response->assertStatus(200);
        $response->assertViewIs('admin.credits.user-details');
        $response->assertViewHas(['user', 'creditHistory', 'userOrders']);
    }

    public function test_admin_can_export_credit_transactions()
    {
        // Create some transactions first
        $this->creditService->addCredits(
            $this->customerUser->id, 
            25.00, 
            'Test credit for export', 
            $this->adminUser->id
        );

        $response = $this->actingAs($this->adminUser)
                         ->get(route('admin.credits.export'));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv');
        $this->assertStringContainsString('attachment', $response->headers->get('Content-Disposition'));
    }

    public function test_bulk_credit_operations()
    {
        // Create additional customer
        $customer2 = User::factory()->create([
            'credit_balance' => 50.00
        ]);
        $customer2->assignRole('customer');

        $response = $this->actingAs($this->adminUser)
                         ->post(route('admin.credits.bulk-operation'), [
                             'operation' => 'add',
                             'user_ids' => [$this->customerUser->id, $customer2->id],
                             'amount' => 25.00,
                             'reason' => 'Bulk credit addition test'
                         ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        // Verify both users received credits
        $this->customerUser->refresh();
        $customer2->refresh();
        
        $this->assertEquals(125.00, $this->customerUser->credit_balance);
        $this->assertEquals(75.00, $customer2->credit_balance);
    }

    public function test_credit_statistics_api()
    {
        // Create some transaction data
        $this->creditService->addCredits(
            $this->customerUser->id, 
            50.00, 
            'Test credit for stats', 
            $this->adminUser->id
        );

        $response = $this->actingAs($this->adminUser)
                         ->get(route('admin.credits.statistics'));

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'total_credits',
                'active_users',
                'today_transactions',
                'weekly_added',
                'weekly_used',
                'formatted'
            ]
        ]);
    }

    public function test_credit_validation_rules()
    {
        // Test invalid amount
        $response = $this->actingAs($this->adminUser)
                         ->post(route('admin.credits.add'), [
                             'user_id' => $this->customerUser->id,
                             'amount' => -10.00,
                             'reason' => 'Invalid negative amount'
                         ]);

        $response->assertStatus(302); // Redirect due to validation error

        // Test missing user_id
        $response = $this->actingAs($this->adminUser)
                         ->post(route('admin.credits.add'), [
                             'amount' => 50.00,
                             'reason' => 'Missing user ID'
                         ]);

        $response->assertStatus(302);

        // Test missing reason
        $response = $this->actingAs($this->adminUser)
                         ->post(route('admin.credits.add'), [
                             'user_id' => $this->customerUser->id,
                             'amount' => 50.00
                         ]);

        $response->assertStatus(302);
    }

    public function test_credit_service_functionality()
    {
        $initialBalance = $this->customerUser->credit_balance;

        // Test add credits
        $result = $this->creditService->addCredits(
            $this->customerUser->id,
            75.00,
            'Service test credit addition',
            $this->adminUser->id
        );

        $this->assertTrue($result['success']);
        $this->customerUser->refresh();
        $this->assertEquals($initialBalance + 75.00, $this->customerUser->credit_balance);

        // Test deduct credits
        $result = $this->creditService->deductCredits(
            $this->customerUser->id,
            25.00,
            'Service test credit deduction'
        );

        $this->assertTrue($result['success']);
        $this->customerUser->refresh();
        $this->assertEquals($initialBalance + 50.00, $this->customerUser->credit_balance);

        // Test get credit history
        $history = $this->creditService->getCreditHistory($this->customerUser->id, 10);
        $this->assertCount(2, $history); // Should have 2 transactions

        // Test get statistics
        $stats = $this->creditService->getCreditStatistics();
        $this->assertArrayHasKey('total_credits', $stats);
        $this->assertArrayHasKey('active_users', $stats);
    }
}