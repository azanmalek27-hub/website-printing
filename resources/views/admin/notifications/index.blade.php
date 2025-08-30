@extends('layouts.admin')

@section('title', 'Notifications Management')

@section('content')
<div class="p-6">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Notifications Management</h1>
        <p class="mt-2 text-gray-600">Manage system notifications and alerts</p>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-center py-12">
            <div class="w-16 h-16 mx-auto bg-indigo-100 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-bell text-indigo-600 text-2xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Notification Center</h3>
            <p class="text-gray-500 mb-6">Manage system notifications, alerts, and user communications.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 max-w-3xl mx-auto">
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="text-2xl font-bold text-blue-600">0</div>
                    <div class="text-sm text-gray-600">Active Notifications</div>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="text-2xl font-bold text-green-600">{{ \App\Models\User::count() }}</div>
                    <div class="text-sm text-gray-600">Subscribers</div>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="text-2xl font-bold text-purple-600">0</div>
                    <div class="text-sm text-gray-600">Sent Today</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection