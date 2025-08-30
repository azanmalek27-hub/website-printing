<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    /**
     * User Dashboard
     */
    public function index()
    {
        $user = Auth::user();
        
        $stats = [
            'total_orders' => $user->orders()->count(),
            'pending_orders' => $user->orders()->where('status', 'pending')->count(),
            'completed_orders' => $user->orders()->whereIn('status', ['delivered', 'collected'])->count(),
            'total_spent' => $user->orders()->sum('total'),
            'token_balance' => $user->token_balance ?? 0,
            'recent_orders' => $user->orders()
                                   ->with(['orderItems'])
                                   ->latest()
                                   ->take(5)
                                   ->get(),
        ];

        return view('dashboard.index', compact('stats'));
    }

    /**
     * User Orders
     */
    public function orders(Request $request)
    {
        $user = Auth::user();
        
        $query = $user->orders()
                     ->with(['orderItems.product', 'orderItems.machine', 'orderItems.material'])
                     ->when($request->status, function ($q, $status) {
                         return $q->where('status', $status);
                     })
                     ->when($request->search, function ($q, $search) {
                         return $q->where('id', 'like', "%{$search}%")
                                 ->orWhereHas('orderItems.product', function ($q) use ($search) {
                                     $q->where('name', 'like', "%{$search}%");
                                 });
                     });

        $orders = $query->latest()->paginate(10);
        
        $statusCounts = [
            'all' => $user->orders()->count(),
            'pending' => $user->orders()->where('status', 'pending')->count(),
            'processing' => $user->orders()->where('status', 'processing')->count(),
            'completed' => $user->orders()->where('status', 'completed')->count(),
            'cancelled' => $user->orders()->where('status', 'cancelled')->count(),
        ];

        return view('dashboard.orders.index', compact('orders', 'statusCounts'));
    }

    /**
     * User Profile
     */
    public function profile()
    {
        $user = Auth::user();
        return view('dashboard.profile.index', compact('user'));
    }

    /**
     * Update Profile
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:20'],
            'whatsapp_phone' => ['nullable', 'string', 'max:20'],
            'company' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'current_password' => ['nullable', 'string'],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        // If updating password, verify current password
        if ($request->filled('password')) {
            if (!$request->filled('current_password')) {
                return back()->withErrors(['current_password' => 'Current password is required when setting a new password.']);
            }

            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.']);
            }

            $user->password = Hash::make($request->password);
        }

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'whatsapp_phone' => $request->whatsapp_phone,
            'company' => $request->company,
            'address' => $request->address,
        ]);

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
            $user->save();
        }

        return back()->with('success', 'Profile updated successfully.');
    }
}