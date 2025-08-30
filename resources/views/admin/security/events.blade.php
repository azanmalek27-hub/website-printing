@extends('layouts.admin')

@section('title', 'Security Events')

@section('content')
<div class="p-6">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Security Events</h1>
        <p class="mt-2 text-gray-600">Monitor security-related events and incidents</p>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-center py-12">
            <div class="w-16 h-16 mx-auto bg-purple-100 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-exclamation-triangle text-purple-600 text-2xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Security Events Dashboard</h3>
            <p class="text-gray-500 mb-6">Track security incidents, suspicious activities, and system alerts.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-w-2xl mx-auto">
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="text-2xl font-bold text-orange-600">{{ \App\Models\AuditLog::where('action', 'like', '%security%')->count() }}</div>
                    <div class="text-sm text-gray-600">Security Events</div>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="text-2xl font-bold text-green-600">{{ \App\Models\AuditLog::whereDate('created_at', today())->count() }}</div>
                    <div class="text-sm text-gray-600">Today's Activities</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection