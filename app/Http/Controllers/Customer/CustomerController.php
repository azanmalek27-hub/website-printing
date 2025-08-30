<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\CreditSystemService;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function __construct(
        private CreditSystemService $creditService
    ) {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        $user = Auth::user();
        
        // Get order statistics
        $orderStats = [
            'total' => $user->orders()->count(),
            'pending_artwork' => $user->orders()->where('status', 'pending_artwork')->count(),
            'in_progress' => $user->orders()->whereIn('status', ['confirmed', 'artwork_review', 'artwork_approved', 'in_production', 'quality_check'])->count(),
            'completed' => $user->orders()->where('status', 'completed')->count()
        ];

        // Get recent orders
        $recentOrders = $user->orders()
            ->with(['orderItems.product'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Get recent credit history
        $creditHistory = $this->creditService->getCreditHistory($user->id, 5);

        return view('customer.dashboard', compact('orderStats', 'recentOrders', 'creditHistory'));
    }

    public function orders(Request $request)
    {
        $user = Auth::user();
        $query = $user->orders()->with(['orderItems.product', 'payments']);

        // Filter by status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('orderItems.product', function($productQuery) use ($search) {
                      $productQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Date range
        if ($request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    public function showOrder(Order $order)
    {
        // Ensure the order belongs to the authenticated user
        if ($order->user_id !== Auth::id()) {
            abort(404);
        }

        $order->load([
            'orderItems.product',
            'orderItems.material',
            'orderItems.machine',
            'orderItems.artworkFiles',
            'payments'
        ]);

        return view('customer.orders.show', compact('order'));
    }

    public function profile()
    {
        $user = Auth::user();
        
        // Get order summary
        $orderSummary = [
            'total_orders' => $user->orders()->count(),
            'total_spent' => $user->orders()->where('status', '!=', 'cancelled')->sum('grand_total'),
            'completed_orders' => $user->orders()->where('status', 'completed')->count(),
            'pending_orders' => $user->orders()->whereIn('status', ['pending_artwork', 'pending_payment', 'confirmed', 'in_production'])->count()
        ];

        // Get tier benefits
        $tierBenefits = $this->getTierBenefits($user->customer_tier);

        return view('customer.profile', compact('user', 'orderSummary', 'tierBenefits'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . Auth::id(),
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'company' => 'nullable|string|max:255'
        ]);

        $user = Auth::user();
        $user->update($request->only(['name', 'email', 'phone', 'address', 'company']));

        return back()->with('success', 'Profil berjaya dikemas kini.');
    }

    public function creditHistory(Request $request)
    {
        $user = Auth::user();
        
        $perPage = $request->get('per_page', 20);
        $creditHistory = $this->creditService->getCreditHistory($user->id, $perPage);

        // Calculate monthly totals
        $monthlyStats = [
            'credits_added' => collect($creditHistory)->where('type', 'credit_added')->sum('amount'),
            'credits_used' => abs(collect($creditHistory)->where('type', 'credit_used')->sum('amount')),
            'total_transactions' => count($creditHistory)
        ];

        return view('customer.credit-history', compact('creditHistory', 'monthlyStats'));
    }

    public function uploadArtwork(Request $request, Order $order)
    {
        // Ensure the order belongs to the authenticated user
        if ($order->user_id !== Auth::id()) {
            abort(404);
        }

        $request->validate([
            'order_item_id' => 'required|exists:order_items,id',
            'artwork_files.*' => 'required|file|mimes:jpg,jpeg,png,gif,pdf,ai,eps,psd|max:10240'
        ]);

        // TODO: Implement artwork upload functionality
        // This would integrate with ArtworkPreflightService

        return response()->json([
            'success' => true,
            'message' => 'Artwork berjaya dimuat naik dan akan disemak oleh pasukan kami.'
        ]);
    }

    public function dashboardRefresh()
    {
        $user = Auth::user();
        
        $orderStats = [
            'total' => $user->orders()->count(),
            'pending_artwork' => $user->orders()->where('status', 'pending_artwork')->count(),
            'in_progress' => $user->orders()->whereIn('status', ['confirmed', 'artwork_review', 'artwork_approved', 'in_production', 'quality_check'])->count(),
            'completed' => $user->orders()->where('status', 'completed')->count()
        ];

        return response()->json([
            'success' => true,
            'credit_balance' => $user->credit_balance,
            'order_stats' => $orderStats
        ]);
    }

    public function notifications()
    {
        $user = Auth::user();
        
        // Get user notifications
        $notifications = $user->notifications()->latest()->paginate(20);
        
        // Mark all as read
        $user->unreadNotifications->markAsRead();

        return view('customer.notifications', compact('notifications'));
    }

    public function getOrderItems(Order $order)
    {
        // Ensure the order belongs to the authenticated user
        if ($order->user_id !== Auth::id()) {
            abort(404);
        }

        $items = $order->orderItems()->with('product')->get();

        return response()->json([
            'success' => true,
            'items' => $items->map(function ($item) {
                return [
                    'id' => $item->id,
                    'product' => [
                        'name' => $item->product->name
                    ],
                    'width_ft' => $item->width_ft,
                    'height_ft' => $item->height_ft
                ];
            })
        ]);
    }

    private function getTierBenefits($tier): array
    {
        return match($tier) {
            'premium' => [
                'discount' => '10%',
                'features' => [
                    'Diskaun 10% untuk semua pesanan',
                    'Pemprosesan pesanan keutamaan',
                    'Sokongan pelanggan khusus',
                    'Kredit bonus bulanan'
                ]
            ],
            'vip' => [
                'discount' => '15%',
                'features' => [
                    'Diskaun 15% untuk semua pesanan',
                    'Pemprosesan pesanan VIP',
                    'Sokongan pelanggan 24/7',
                    'Kredit bonus bulanan 2x',
                    'Penghantaran percuma',
                    'Semakan kualiti tambahan'
                ]
            ],
            default => [
                'discount' => '0%',
                'features' => [
                    'Harga standard',
                    'Sokongan pelanggan biasa',
                    'Pemprosesan pesanan standard'
                ]
            ]
        };
    }
}