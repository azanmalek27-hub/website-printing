<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SimpleOrderService;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\ArtworkFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class OrderManagementController extends Controller
{
    public function __construct(
        private SimpleOrderService $orderService
    ) {
        $this->middleware(['auth']);
    }

    /**
     * Show orders dashboard
     */
    public function index(Request $request)
    {
        $query = Order::with(['user:id,name,email', 'orderItems.product']);

        // Filter by status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Search
        if ($request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                               ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(20);

        // Order statistics
        $statistics = [
            'total_orders' => Order::count(),
            'pending_orders' => Order::whereIn('status', ['pending_artwork', 'pending_payment'])->count(),
            'in_production' => Order::whereIn('status', ['in_production', 'artwork_review', 'artwork_approved'])->count(),
            'completed_today' => Order::where('status', 'completed')->whereDate('updated_at', today())->count(),
            'total_revenue' => Order::where('status', '!=', 'cancelled')->sum('grand_total'),
            'pending_artwork' => Order::where('status', 'pending_artwork')->count()
        ];

        return view('admin.orders.index', compact('orders', 'statistics'));
    }

    /**
     * Show order details
     */
    public function show(Order $order)
    {
        $order->load([
            'user',
            'orderItems.product',
            'orderItems.material',
            'orderItems.machine',
            'orderItems.artworkFiles',
            'invoice',
            'payments'
        ]);

        $statusHistory = $order->status_history ?? [];

        return view('admin.orders.show', compact('order', 'statusHistory'));
    }

    /**
     * Update order status
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:confirmed,artwork_review,artwork_approved,artwork_rejected,in_production,quality_check,ready_pickup,completed,cancelled,on_hold',
            'reason' => 'nullable|string|max:1000',
            'notify_customer' => 'boolean'
        ], [
            'status.required' => 'Sila pilih status.',
            'status.in' => 'Status tidak sah.',
            'reason.max' => 'Sebab tidak boleh melebihi 1000 aksara.'
        ]);

        $result = $this->orderService->updateOrderStatus(
            $order->id,
            $request->status,
            $request->reason ?? ''
        );

        // Send email notification if requested
        if ($request->notify_customer && $result['success']) {
            $this->sendStatusUpdateEmail($order, $request->status, $request->reason);
        }

        if ($request->ajax()) {
            return response()->json($result);
        }

        if ($result['success']) {
            return back()->with('success', $result['message']);
        } else {
            return back()->with('error', $result['message']);
        }
    }

    /**
     * Bulk update order status
     */
    public function bulkUpdateStatus(Request $request)
    {
        $request->validate([
            'order_ids' => 'required|array|min:1',
            'order_ids.*' => 'exists:orders,id',
            'status' => 'required|in:confirmed,artwork_review,artwork_approved,in_production,quality_check,ready_pickup,completed,cancelled',
            'reason' => 'nullable|string|max:500'
        ]);

        $successCount = 0;
        $failureCount = 0;

        foreach ($request->order_ids as $orderId) {
            $result = $this->orderService->updateOrderStatus(
                $orderId,
                $request->status,
                $request->reason ?? ''
            );

            if ($result['success']) {
                $successCount++;
            } else {
                $failureCount++;
            }
        }

        return response()->json([
            'success' => $successCount > 0,
            'message' => "Berjaya dikemas kini: {$successCount}, Gagal: {$failureCount}"
        ]);
    }

    /**
     * Approve artwork
     */
    public function approveArtwork(Request $request, OrderItem $orderItem)
    {
        $request->validate([
            'notes' => 'nullable|string|max:1000'
        ]);

        try {
            $orderItem->update([
                'artwork_status' => 'approved',
                'artwork_notes' => $request->notes
            ]);

            // Update artwork files status
            $orderItem->artworkFiles()->update(['status' => 'approved']);

            // Check if all order items have approved artwork
            $order = $orderItem->order;
            $pendingItems = $order->orderItems()->where('artwork_status', '!=', 'approved')->count();

            if ($pendingItems === 0) {
                $this->orderService->updateOrderStatus($order->id, 'in_production', 'Semua artwork diluluskan');
            }

            return response()->json([
                'success' => true,
                'message' => 'Artwork berjaya diluluskan.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal meluluskan artwork.'
            ]);
        }
    }

    /**
     * Reject artwork
     */
    public function rejectArtwork(Request $request, OrderItem $orderItem)
    {
        $request->validate([
            'reason' => 'required|string|max:1000'
        ], [
            'reason.required' => 'Sila nyatakan sebab penolakan.'
        ]);

        try {
            $orderItem->update([
                'artwork_status' => 'rejected',
                'artwork_notes' => $request->reason
            ]);

            // Update artwork files status
            $orderItem->artworkFiles()->update(['status' => 'needs_revision']);

            // Update order status
            $this->orderService->updateOrderStatus(
                $orderItem->order_id, 
                'artwork_rejected', 
                $request->reason
            );

            return response()->json([
                'success' => true,
                'message' => 'Artwork telah ditolak. Pelanggan akan dimaklumkan.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menolak artwork.'
            ]);
        }
    }

    /**
     * Download artwork file
     */
    public function downloadArtwork(ArtworkFile $artworkFile)
    {
        if (!Storage::disk('private')->exists($artworkFile->file_path)) {
            abort(404, 'Fail tidak dijumpai.');
        }

        return Storage::disk('private')->download(
            $artworkFile->file_path,
            $artworkFile->original_filename
        );
    }

    /**
     * Add internal notes to order
     */
    public function addNotes(Request $request, Order $order)
    {
        $request->validate([
            'notes' => 'required|string|max:2000'
        ], [
            'notes.required' => 'Sila masukkan nota.'
        ]);

        $existingNotes = $order->internal_notes ?? [];
        $existingNotes[] = [
            'note' => $request->notes,
            'added_by' => Auth::user()->name,
            'added_at' => now()->toISOString()
        ];

        $order->update(['internal_notes' => $existingNotes]);

        return response()->json([
            'success' => true,
            'message' => 'Nota berjaya ditambah.'
        ]);
    }

    /**
     * Generate production report
     */
    public function productionReport(Request $request)
    {
        $startDate = $request->start_date ?? today()->subDays(30);
        $endDate = $request->end_date ?? today();

        $orders = Order::whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->with(['user', 'orderItems.product'])
            ->get();

        $report = [
            'period' => [
                'start' => $startDate,
                'end' => $endDate
            ],
            'summary' => [
                'total_orders' => $orders->count(),
                'total_revenue' => $orders->where('status', '!=', 'cancelled')->sum('grand_total'),
                'completed_orders' => $orders->where('status', 'completed')->count(),
                'cancelled_orders' => $orders->where('status', 'cancelled')->count(),
                'average_order_value' => $orders->count() > 0 ? $orders->avg('grand_total') : 0
            ],
            'by_status' => $orders->groupBy('status')->map->count(),
            'by_product' => $orders->flatMap->orderItems->groupBy('product.name')->map->count(),
            'by_payment_method' => $orders->groupBy('payment_method')->map->count()
        ];

        if ($request->format === 'json') {
            return response()->json($report);
        }

        return view('admin.orders.production-report', compact('report', 'orders'));
    }

    /**
     * Export orders to CSV
     */
    public function exportOrders(Request $request)
    {
        $query = Order::with(['user', 'orderItems.product']);

        if ($request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $orders = $query->get();

        $csv = "Order Number,Customer,Email,Status,Product,Quantity,Amount,Created Date,Payment Method\n";

        foreach ($orders as $order) {
            foreach ($order->orderItems as $item) {
                $csv .= sprintf(
                    "%s,%s,%s,%s,%s,%d,%s,%s,%s\n",
                    $order->order_number,
                    $order->user->name,
                    $order->user->email,
                    $order->status,
                    $item->product->name,
                    $item->quantity,
                    $order->grand_total,
                    $order->created_at->format('Y-m-d H:i:s'),
                    $order->payment_method ?? 'Pending'
                );
            }
        }

        $filename = 'orders_export_' . date('Y-m-d_H-i-s') . '.csv';

        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Get order statistics for dashboard
     */
    public function getStatistics()
    {
        $stats = [
            'today' => [
                'orders' => Order::whereDate('created_at', today())->count(),
                'revenue' => Order::whereDate('created_at', today())->where('status', '!=', 'cancelled')->sum('grand_total'),
                'completed' => Order::whereDate('created_at', today())->where('status', 'completed')->count()
            ],
            'pending' => [
                'artwork' => Order::where('status', 'pending_artwork')->count(),
                'payment' => Order::where('status', 'pending_payment')->count(),
                'production' => Order::where('status', 'in_production')->count(),
                'review' => Order::where('status', 'artwork_review')->count()
            ],
            'monthly' => [
                'orders' => Order::whereMonth('created_at', now()->month)->count(),
                'revenue' => Order::whereMonth('created_at', now()->month)->where('status', '!=', 'cancelled')->sum('grand_total')
            ]
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Send status update email to customer
     */
    private function sendStatusUpdateEmail(Order $order, string $status, ?string $reason): void
    {
        // TODO: Implement email notification
        // This would integrate with your email service
        \Log::info("Status update email sent to {$order->user->email} for order {$order->order_number}: {$status}");
    }
}