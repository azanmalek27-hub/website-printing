@extends('layouts.admin')

@section('title', 'Two-Factor Authentication')

@section('content')
<div class="p-6">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Two-Factor Authentication</h1>
        <p class="mt-2 text-gray-600">Manage two-factor authentication settings for enhanced security</p>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-center py-12">
            <div class="w-16 h-16 mx-auto bg-blue-100 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-mobile-alt text-blue-600 text-2xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Two-Factor Authentication Management</h3>
            <p class="text-gray-500 mb-6">Configure 2FA settings, view enrolled users, and manage security policies.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 max-w-3xl mx-auto">
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="text-2xl font-bold text-blue-600">{{ \App\Models\User::where('two_factor_enabled', true)->count() }}</div>
                    <div class="text-sm text-gray-600">Users with 2FA</div>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="text-2xl font-bold text-green-600">{{ \App\Models\User::count() }}</div>
                    <div class="text-sm text-gray-600">Total Users</div>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="text-2xl font-bold text-orange-600">
                        {{ round((\App\Models\User::where('two_factor_enabled', true)->count() / max(\App\Models\User::count(), 1)) * 100) }}%
                    </div>
                    <div class="text-sm text-gray-600">2FA Adoption</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection