@extends('layouts.admin')

@section('title', 'Login Attempts')

@section('content')
<div class="p-6">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Login Attempts</h1>
        <p class="mt-2 text-gray-600">Monitor and analyze login attempts for security insights</p>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-center py-12">
            <div class="w-16 h-16 mx-auto bg-yellow-100 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-sign-in-alt text-yellow-600 text-2xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Login Attempts Monitoring</h3>
            <p class="text-gray-500 mb-6">Track successful and failed login attempts across your system.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 max-w-3xl mx-auto">
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="text-2xl font-bold text-green-600">{{ \App\Models\LoginAttempt::where('successful', true)->count() }}</div>
                    <div class="text-sm text-gray-600">Successful Logins</div>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="text-2xl font-bold text-red-600">{{ \App\Models\LoginAttempt::where('successful', false)->count() }}</div>
                    <div class="text-sm text-gray-600">Failed Attempts</div>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="text-2xl font-bold text-blue-600">{{ \App\Models\LoginAttempt::whereDate('attempted_at', today())->count() }}</div>
                    <div class="text-sm text-gray-600">Today's Attempts</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection