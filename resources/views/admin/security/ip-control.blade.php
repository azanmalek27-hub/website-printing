@extends('layouts.admin')

@section('title', 'IP Access Control')

@section('content')
<div class="p-6">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">IP Access Control</h1>
        <p class="mt-2 text-gray-600">Manage IP whitelist and blacklist for enhanced security</p>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-center py-12">
            <div class="w-16 h-16 mx-auto bg-red-100 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-shield-alt text-red-600 text-2xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">IP Access Control Management</h3>
            <p class="text-gray-500 mb-6">Control access to your system by managing IP addresses and ranges.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-w-2xl mx-auto">
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="text-2xl font-bold text-green-600">{{ \App\Models\User::count() }}</div>
                    <div class="text-sm text-gray-600">Whitelisted IPs</div>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="text-2xl font-bold text-red-600">0</div>
                    <div class="text-sm text-gray-600">Blacklisted IPs</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection