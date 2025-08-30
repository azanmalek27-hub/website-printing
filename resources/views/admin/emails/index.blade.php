@extends('layouts.admin')

@section('title', 'Email Management')

@section('content')
<div class="flex-1 overflow-hidden">
    <div class="flex flex-col h-full">
        <!-- Header -->
        <div class="bg-white shadow-sm border-b border-gray-200">
            <div class="px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-semibold text-gray-900">Email Management</h1>
                        <p class="text-sm text-gray-600">Compose and manage email communications</p>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.emails.compose') }}" class="bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                            <i class="fas fa-edit mr-2"></i>
                            Compose Email
                        </a>
                        <button onclick="testEmail()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                            <i class="fas fa-vial mr-2"></i>
                            Test Email
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="flex-1 overflow-auto p-6">
            <!-- Email Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-envelope text-2xl text-blue-500"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Total Sent</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $stats['total_sent'] ?? 0 }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-calendar-day text-2xl text-green-500"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Sent Today</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $stats['sent_today'] ?? 0 }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-circle text-2xl text-red-500"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Failed</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $stats['failed'] ?? 0 }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-users text-2xl text-purple-500"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Subscribers</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $stats['subscribers'] ?? 0 }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white shadow rounded-lg mb-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Quick Actions</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <a href="{{ route('admin.emails.maintenance') }}" class="p-4 border-2 border-gray-200 rounded-lg hover:border-blue-500 transition-colors">
                            <div class="flex items-center">
                                <i class="fas fa-tools text-2xl text-orange-500 mr-4"></i>
                                <div class="text-left">
                                    <h4 class="font-medium text-gray-900">Maintenance Notice</h4>
                                    <p class="text-sm text-gray-500">Send system maintenance alerts</p>
                                </div>
                            </div>
                        </a>

                        <button onclick="sendNewsletter()" class="p-4 border-2 border-gray-200 rounded-lg hover:border-blue-500 transition-colors text-left">
                            <div class="flex items-center">
                                <i class="fas fa-newspaper text-2xl text-blue-500 mr-4"></i>
                                <div class="text-left">
                                    <h4 class="font-medium text-gray-900">Newsletter</h4>
                                    <p class="text-sm text-gray-500">Send newsletter to all customers</p>
                                </div>
                            </div>
                        </button>

                        <a href="{{ route('admin.emails.settings') }}" class="p-4 border-2 border-gray-200 rounded-lg hover:border-blue-500 transition-colors">
                            <div class="flex items-center">
                                <i class="fas fa-cog text-2xl text-gray-500 mr-4"></i>
                                <div class="text-left">
                                    <h4 class="font-medium text-gray-900">Email Settings</h4>
                                    <p class="text-sm text-gray-500">Configure SMTP and templates</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Email Templates -->
            <div class="bg-white shadow rounded-lg mb-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Email Templates</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="font-medium text-gray-900">Order Confirmation</h4>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    Active
                                </span>
                            </div>
                            <p class="text-sm text-gray-600 mb-4">Sent when customer places an order</p>
                            <div class="flex space-x-2">
                                <button class="text-blue-600 hover:text-blue-900 text-sm">Edit</button>
                                <button class="text-green-600 hover:text-green-900 text-sm">Preview</button>
                            </div>
                        </div>

                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="font-medium text-gray-900">Order Status Update</h4>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    Active
                                </span>
                            </div>
                            <p class="text-sm text-gray-600 mb-4">Sent when order status changes</p>
                            <div class="flex space-x-2">
                                <button class="text-blue-600 hover:text-blue-900 text-sm">Edit</button>
                                <button class="text-green-600 hover:text-green-900 text-sm">Preview</button>
                            </div>
                        </div>

                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="font-medium text-gray-900">Welcome Email</h4>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    Active
                                </span>
                            </div>
                            <p class="text-sm text-gray-600 mb-4">Sent to new customers after registration</p>
                            <div class="flex space-x-2">
                                <button class="text-blue-600 hover:text-blue-900 text-sm">Edit</button>
                                <button class="text-green-600 hover:text-green-900 text-sm">Preview</button>
                            </div>
                        </div>

                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="font-medium text-gray-900">Password Reset</h4>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    Active
                                </span>
                            </div>
                            <p class="text-sm text-gray-600 mb-4">Sent when customer resets password</p>
                            <div class="flex space-x-2">
                                <button class="text-blue-600 hover:text-blue-900 text-sm">Edit</button>
                                <button class="text-green-600 hover:text-green-900 text-sm">Preview</button>
                            </div>
                        </div>

                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="font-medium text-gray-900">Promotional</h4>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    Draft
                                </span>
                            </div>
                            <p class="text-sm text-gray-600 mb-4">For special offers and promotions</p>
                            <div class="flex space-x-2">
                                <button class="text-blue-600 hover:text-blue-900 text-sm">Edit</button>
                                <button class="text-green-600 hover:text-green-900 text-sm">Preview</button>
                            </div>
                        </div>

                        <div class="border border-dashed border-gray-300 rounded-lg p-4 flex items-center justify-center">
                            <button class="text-gray-400 hover:text-gray-600">
                                <i class="fas fa-plus text-2xl mb-2"></i>
                                <div class="text-sm">Add Template</div>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Emails -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Recent Emails</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Recipient</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Template</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sent At</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($recentEmails ?? [] as $email)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $email['recipient'] ?? 'customer@example.com' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $email['subject'] ?? 'Order Confirmation' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $email['template'] ?? 'order-confirmation' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if(($email['status'] ?? 'sent') === 'sent') bg-green-100 text-green-800
                                        @elseif($email['status'] === 'failed') bg-red-100 text-red-800
                                        @else bg-yellow-100 text-yellow-800 @endif">
                                        {{ ucfirst($email['status'] ?? 'sent') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $email['sent_at'] ?? '1 hour ago' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button class="text-blue-600 hover:text-blue-900">View</button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                    No emails sent yet.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function testEmail() {
    if (confirm('Send a test email to your admin email address?')) {
        fetch('{{ route("admin.emails.test") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            }
        }).then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Test email sent successfully!');
            } else {
                alert('Error sending test email: ' + (data.message || 'Unknown error'));
            }
        }).catch(error => {
            console.error('Error:', error);
            alert('Error sending test email');
        });
    }
}

function sendNewsletter() {
    if (confirm('Send newsletter to all customers? This cannot be undone.')) {
        alert('Newsletter feature will be implemented soon');
    }
}
</script>
@endsection