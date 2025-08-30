<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\CreditSystemService;
use App\Models\User;
use App\Models\CreditTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CreditManagementController extends Controller
{
    public function __construct(
        private CreditSystemService $creditService
    ) {
        $this->middleware(['auth']);
    }

    /**
     * Show credit management dashboard
     */
    public function index()
    {
        $statistics = $this->creditService->getCreditStatistics();
        
        $topUsers = User::where('credit_balance', '>', 0)
            ->orderBy('credit_balance', 'desc')
            ->limit(10)
            ->get(['id', 'name', 'email', 'credit_balance']);

        $recentTransactions = CreditTransaction::with('user:id,name,email')
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        return view('admin.credits.index', compact('statistics', 'topUsers', 'recentTransactions'));
    }

    /**
     * Show user credit details
     */
    public function showUser(User $user)
    {
        $creditHistory = $this->creditService->getCreditHistory($user->id, 100);
        $userOrders = $user->orders()
            ->where('payment_method', 'credit_balance')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.credits.user-details', compact('user', 'creditHistory', 'userOrders'));
    }

    /**
     * Add credits to user account
     */
    public function addCredits(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0.01|max:10000',
            'reason' => 'required|string|max:500'
        ], [
            'user_id.required' => 'Sila pilih pengguna.',
            'user_id.exists' => 'Pengguna tidak dijumpai.',
            'amount.required' => 'Sila masukkan jumlah kredit.',
            'amount.numeric' => 'Jumlah kredit mesti dalam nombor.',
            'amount.min' => 'Jumlah kredit minimum RM 0.01.',
            'amount.max' => 'Jumlah kredit maksimum RM 10,000.',
            'reason.required' => 'Sila nyatakan sebab penambahan kredit.'
        ]);

        $result = $this->creditService->addCredits(
            $request->user_id,
            $request->amount,
            $request->reason,
            Auth::id()
        );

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
     * Deduct credits from user account
     */
    public function deductCredits(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0.01|max:10000',
            'reason' => 'required|string|max:500'
        ], [
            'user_id.required' => 'Sila pilih pengguna.',
            'amount.required' => 'Sila masukkan jumlah kredit.',
            'reason.required' => 'Sila nyatakan sebab penolakan kredit.'
        ]);

        $result = $this->creditService->deductCredits(
            $request->user_id,
            $request->amount,
            $request->reason
        );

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
     * Search users for credit management
     */
    public function searchUsers(Request $request)
    {
        $query = $request->get('q', '');
        
        $users = User::where('name', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->limit(20)
            ->get(['id', 'name', 'email', 'credit_balance']);

        return response()->json([
            'success' => true,
            'users' => $users->map(function($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'credit_balance' => $user->credit_balance,
                    'formatted_balance' => 'RM ' . number_format($user->credit_balance, 2),
                    'display_text' => "{$user->name} ({$user->email}) - RM " . number_format($user->credit_balance, 2)
                ];
            })
        ]);
    }

    /**
     * Bulk credit operations
     */
    public function bulkOperation(Request $request)
    {
        $request->validate([
            'operation' => 'required|in:add,deduct',
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'exists:users,id',
            'amount' => 'required|numeric|min:0.01|max:1000',
            'reason' => 'required|string|max:500'
        ]);

        $results = [];
        $successCount = 0;
        $failureCount = 0;

        foreach ($request->user_ids as $userId) {
            if ($request->operation === 'add') {
                $result = $this->creditService->addCredits(
                    $userId,
                    $request->amount,
                    $request->reason,
                    Auth::id()
                );
            } else {
                $result = $this->creditService->deductCredits(
                    $userId,
                    $request->amount,
                    $request->reason
                );
            }

            $results[] = [
                'user_id' => $userId,
                'success' => $result['success'],
                'message' => $result['message']
            ];

            if ($result['success']) {
                $successCount++;
            } else {
                $failureCount++;
            }
        }

        return response()->json([
            'success' => $successCount > 0,
            'message' => "Berjaya: {$successCount}, Gagal: {$failureCount}",
            'results' => $results
        ]);
    }

    /**
     * Export credit transactions
     */
    public function exportTransactions(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'user_id' => 'nullable|exists:users,id',
            'type' => 'nullable|in:credit_added,credit_used,refund,bonus,adjustment'
        ]);

        $query = CreditTransaction::with('user:id,name,email');

        if ($request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->type) {
            $query->where('type', $request->type);
        }

        $transactions = $query->orderBy('created_at', 'desc')->get();

        $csv = "Date,User,Email,Type,Amount,Balance Before,Balance After,Description\n";

        foreach ($transactions as $transaction) {
            $csv .= sprintf(
                "%s,%s,%s,%s,%s,%s,%s,\"%s\"\n",
                $transaction->created_at->format('Y-m-d H:i:s'),
                $transaction->user->name,
                $transaction->user->email,
                $transaction->type,
                $transaction->amount,
                $transaction->balance_before,
                $transaction->balance_after,
                str_replace('"', '""', $transaction->description)
            );
        }

        $filename = 'credit_transactions_' . date('Y-m-d_H-i-s') . '.csv';

        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Get credit statistics for dashboard
     */
    public function getStatistics()
    {
        $statistics = $this->creditService->getCreditStatistics();

        // Additional admin stats
        $todayTransactions = CreditTransaction::whereDate('created_at', today())->count();
        $weeklyAdded = CreditTransaction::where('type', 'credit_added')
            ->where('created_at', '>=', now()->startOfWeek())
            ->sum('amount');
        $weeklyUsed = abs(CreditTransaction::where('type', 'credit_used')
            ->where('created_at', '>=', now()->startOfWeek())
            ->sum('amount'));

        $statistics['today_transactions'] = $todayTransactions;
        $statistics['weekly_added'] = round($weeklyAdded, 2);
        $statistics['weekly_used'] = round($weeklyUsed, 2);
        $statistics['formatted']['weekly_added'] = 'RM ' . number_format($weeklyAdded, 2);
        $statistics['formatted']['weekly_used'] = 'RM ' . number_format($weeklyUsed, 2);

        return response()->json([
            'success' => true,
            'data' => $statistics
        ]);
    }
}