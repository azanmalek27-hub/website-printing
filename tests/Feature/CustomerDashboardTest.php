<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\CreditTransaction;
use App\Services\CreditSystemService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Spatie\Permission\Models\Role;

class CustomerDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected $customerUser;
    protected $adminUser;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create roles
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'customer']);
        
        // Create customer user
        $this->customerUser = User::factory()->create([
            'name' => 'Test Customer',
            'email' => 'customer@test.com',
            'credit_balance' => 150.00,
            'customer_tier' => 'standard'
        ]);
        $this->customerUser->assignRole('customer');

        // Create admin user
        $this->adminUser = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
        ]);
        $this->adminUser->assignRole('admin');
    }

    public function test_customer_can_access_dashboard()
    {
        $response = $this->actingAs($this->customerUser)
                         ->get(route('customer.dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('customer.dashboard');
        $response->assertViewHas(['orderStats', 'recentOrders', 'creditHistory']);
    }

    public function test_guest_cannot_access_customer_dashboard()
    {
        $response = $this->get(route('customer.dashboard'));
        $response->assertStatus(302); // Redirect to login
    }

    public function test_dashboard_displays_correct_order_statistics()
    {
        // Create test product
        $product = Product::factory()->create(['name' => 'Test Banner']);
        
        // Create test orders with different statuses
        $completedOrder = Order::factory()->create([
            'user_id' => $this->customerUser->id,
            'status' => 'completed',
            'grand_total' => 100.00
        ]);

        $pendingOrder = Order::factory()->create([
            'user_id' => $this->customerUser->id,
            'status' => 'pending_artwork',
            'grand_total' => 75.00
        ]);

        $inProgressOrder = Order::factory()->create([
            'user_id' => $this->customerUser->id,
            'status' => 'in_production',
            'grand_total' => 50.00
        ]);

        $response = $this->actingAs($this->customerUser)
                         ->get(route('customer.dashboard'));

        $response->assertStatus(200);
        
        // Check that order stats are calculated correctly
        $orderStats = $response->viewData('orderStats');
        $this->assertEquals(3, $orderStats['total']);
        $this->assertEquals(1, $orderStats['pending_artwork']);
        $this->assertEquals(1, $orderStats['in_progress']);
        $this->assertEquals(1, $orderStats['completed']);
    }

    public function test_dashboard_shows_recent_orders()
    {
        $product = Product::factory()->create(['name' => 'Test Banner']);
        
        // Create multiple orders
        for ($i = 0; $i < 3; $i++) {
            $order = Order::factory()->create([
                'user_id' => $this->customerUser->id,
                'status' => 'pending_artwork',
                'grand_total' => 50.00 + ($i * 10)
            ]);

            OrderItem::factory()->create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => 1,
                'unit_price' => 50.00 + ($i * 10),
                'total_price' => 50.00 + ($i * 10)
            ]);
        }

        $response = $this->actingAs($this->customerUser)
                         ->get(route('customer.dashboard'));

        $response->assertStatus(200);
        
        $recentOrders = $response->viewData('recentOrders');
        $this->assertCount(3, $recentOrders);
    }

    public function test_customer_can_view_orders_list()
    {
        $product = Product::factory()->create(['name' => 'Test Banner']);
        
        $order = Order::factory()->create([
            'user_id' => $this->customerUser->id,
            'status' => 'confirmed',
            'grand_total' => 100.00
        ]);

        OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'width_ft' => 3.0,
            'height_ft' => 6.0
        ]);

        $response = $this->actingAs($this->customerUser)
                         ->get(route('customer.orders'));

        $response->assertStatus(200);
        $response->assertViewIs('customer.orders.index');
        $response->assertSee($order->order_number);
    }

    public function test_customer_can_view_specific_order()
    {
        $product = Product::factory()->create(['name' => 'Test Banner']);
        
        $order = Order::factory()->create([
            'user_id' => $this->customerUser->id,
            'status' => 'in_production',
            'grand_total' => 100.00,
            'status_history' => [
                [
                    'status' => 'pending_artwork',
                    'updated_at' => now()->subDays(2)->toISOString(),
                    'reason' => 'Order created'
                ],
                [
                    'status' => 'in_production',
                    'updated_at' => now()->subDay()->toISOString(),
                    'reason' => 'Artwork approved'
                ]
            ]
        ]);

        OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'artwork_status' => 'approved'
        ]);

        $response = $this->actingAs($this->customerUser)
                         ->get(route('customer.orders.show', $order));

        $response->assertStatus(200);
        $response->assertViewIs('customer.orders.show');
        $response->assertSee($order->order_number);
        $response->assertSee('Test Banner');
    }

    public function test_customer_cannot_view_other_customer_order()
    {
        $otherCustomer = User::factory()->create();
        $otherCustomer->assignRole('customer');
        
        $order = Order::factory()->create([
            'user_id' => $otherCustomer->id,
            'status' => 'completed'
        ]);

        $response = $this->actingAs($this->customerUser)
                         ->get(route('customer.orders.show', $order));

        $response->assertStatus(404);
    }

    public function test_customer_can_access_profile()
    {
        $response = $this->actingAs($this->customerUser)
                         ->get(route('customer.profile'));

        $response->assertStatus(200);
        $response->assertViewIs('customer.profile');
        $response->assertViewHas(['user', 'orderSummary', 'tierBenefits']);
    }

    public function test_customer_can_update_profile()
    {
        $response = $this->actingAs($this->customerUser)
                         ->patch(route('customer.profile.update'), [
                             'name' => 'Updated Name',
                             'email' => 'updated@test.com',
                             'phone' => '0123456789',
                             'company' => 'Updated Company',
                             'address' => '123 Updated Street'
                         ]);

        $response->assertStatus(302);
        $response->assertSessionHas('success');

        $this->customerUser->refresh();
        $this->assertEquals('Updated Name', $this->customerUser->name);
        $this->assertEquals('updated@test.com', $this->customerUser->email);
        $this->assertEquals('0123456789', $this->customerUser->phone);
        $this->assertEquals('Updated Company', $this->customerUser->company);
        $this->assertEquals('123 Updated Street', $this->customerUser->address);
    }

    public function test_customer_can_view_credit_history()
    {
        $creditService = app(CreditSystemService::class);
        
        // Create some credit transactions
        $creditService->addCredits(
            $this->customerUser->id,
            50.00,
            'Bonus credit',
            $this->adminUser->id
        );

        $creditService->deductCredits(
            $this->customerUser->id,
            25.00,
            'Order payment'
        );

        $response = $this->actingAs($this->customerUser)
                         ->get(route('customer.credit-history'));

        $response->assertStatus(200);
        $response->assertViewIs('customer.credit-history');
        $response->assertViewHas(['creditHistory', 'monthlyStats']);
    }

    public function test_dashboard_refresh_api()
    {
        $response = $this->actingAs($this->customerUser)
                         ->get(route('customer.dashboard.refresh'));

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        $response->assertJsonStructure([
            'success',
            'credit_balance',
            'order_stats' => [
                'total',
                'pending_artwork',
                'in_progress',
                'completed'
            ]
        ]);
    }

    public function test_customer_can_get_order_items()
    {
        $product = Product::factory()->create(['name' => 'Test Banner']);
        
        $order = Order::factory()->create([
            'user_id' => $this->customerUser->id
        ]);

        $orderItem = OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'width_ft' => 4.0,
            'height_ft' => 8.0
        ]);

        $response = $this->actingAs($this->customerUser)
                         ->get(route('customer.orders.items', $order));

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        $response->assertJsonStructure([
            'success',
            'items' => [
                '*' => [
                    'id',
                    'product' => ['name'],
                    'width_ft',
                    'height_ft'
                ]
            ]
        ]);
    }

    public function test_order_filtering_works()
    {
        $product = Product::factory()->create(['name' => 'Test Banner']);
        
        // Create orders with different statuses
        $completedOrder = Order::factory()->create([
            'user_id' => $this->customerUser->id,
            'status' => 'completed'
        ]);

        $pendingOrder = Order::factory()->create([
            'user_id' => $this->customerUser->id,
            'status' => 'pending_artwork'
        ]);

        // Filter by completed status
        $response = $this->actingAs($this->customerUser)
                         ->get(route('customer.orders', ['status' => 'completed']));

        $response->assertStatus(200);
        $response->assertSee($completedOrder->order_number);
        $response->assertDontSee($pendingOrder->order_number);

        // Filter by pending_artwork status
        $response = $this->actingAs($this->customerUser)
                         ->get(route('customer.orders', ['status' => 'pending_artwork']));

        $response->assertStatus(200);
        $response->assertSee($pendingOrder->order_number);
        $response->assertDontSee($completedOrder->order_number);
    }

    public function test_order_search_functionality()
    {
        $product = Product::factory()->create(['name' => 'Search Banner']);
        
        $order = Order::factory()->create([
            'user_id' => $this->customerUser->id,
            'order_number' => 'ORD-12345'
        ]);

        OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product->id
        ]);

        // Search by order number
        $response = $this->actingAs($this->customerUser)
                         ->get(route('customer.orders', ['search' => 'ORD-12345']));

        $response->assertStatus(200);
        $response->assertSee($order->order_number);

        // Search by product name
        $response = $this->actingAs($this->customerUser)
                         ->get(route('customer.orders', ['search' => 'Search Banner']));

        $response->assertStatus(200);
        $response->assertSee($order->order_number);
    }
}