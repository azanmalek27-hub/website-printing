@extends('layouts.admin')

@section('title', 'Customers Management')

@section('content')
<div class="flex-1 overflow-hidden">
    <div class="flex flex-col h-full">
        <!-- Header -->
        <div class="bg-white shadow-sm border-b border-gray-200">
            <div class="px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-semibold text-gray-900">Customers Management</h1>
                        <p class="text-sm text-gray-600">Manage customer accounts and their information</p>
                    </div>
                    <button onclick="openCreateModal()" class="bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                        <i class="fas fa-plus mr-2"></i>
                        Add Customer
                    </button>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="flex-1 overflow-auto p-6">
            <div class="bg-white rounded-lg shadow">
                <!-- Filters -->
                <div class="p-4 border-b border-gray-200">
                    <div class="flex flex-wrap gap-4">
                        <div class="flex-1 min-w-64">
                            <input type="text" placeholder="Search customers..." class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <select class="px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Tiers</option>
                            <option value="normal">Normal</option>
                            <option value="classic">Classic</option>
                            <option value="gold">Gold</option>
                            <option value="premium">Premium</option>
                        </select>
                        <select class="px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>

                <!-- Customers Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tier</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Orders</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Spent</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($customers as $customer)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-gradient-to-br from-purple-400 to-pink-500 rounded-full flex items-center justify-center mr-3">
                                            <span class="text-white font-medium text-sm">{{ substr($customer->name, 0, 1) }}</span>
                                        </div>
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">{{ $customer->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $customer->email }}</div>
                                            @if($customer->phone)
                                            <div class="text-xs text-gray-400">{{ $customer->phone }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                        @if($customer->tier === 'premium') bg-yellow-100 text-yellow-800
                                        @elseif($customer->tier === 'gold') bg-yellow-50 text-yellow-700
                                        @elseif($customer->tier === 'classic') bg-gray-100 text-gray-800
                                        @else bg-gray-50 text-gray-600 @endif">
                                        {{ ucfirst($customer->tier) }}
                                        @if($customer->tier_discount_percent > 0)
                                            ({{ $customer->tier_discount_percent }}% off)
                                        @endif
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $customer->orders_count ?? 0 }} orders
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    RM {{ number_format($customer->orders->sum('total') ?? 0, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($customer->active)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <i class="fas fa-check-circle mr-1"></i>
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            <i class="fas fa-times-circle mr-1"></i>
                                            Inactive
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <button onclick="viewCustomer({{ $customer->id }})" class="text-blue-600 hover:text-blue-900" title="View Customer">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button onclick="editCustomer({{ $customer->id }})" class="text-green-600 hover:text-green-900" title="Edit Customer">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button onclick="deleteCustomer({{ $customer->id }})" class="text-red-600 hover:text-red-900" title="Delete Customer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                    No customers found.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $customers->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- View Customer Modal -->
<div id="viewCustomerModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Customer Details</h3>
            <div id="customerDetails">
                <!-- Customer details will be loaded here -->
            </div>
            <div class="flex justify-end mt-6">
                <button onclick="closeViewModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 border border-gray-300 rounded-md">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Customer Modal -->
<div id="editCustomerModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-10 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Edit Customer</h3>
            <form id="editCustomerForm">
                @csrf
                @method('PATCH')
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Name</label>
                        <input type="text" id="edit_name" name="name" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" id="edit_email" name="email" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Phone</label>
                        <input type="text" id="edit_phone" name="phone" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tier</label>
                        <select id="edit_tier" name="tier" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="normal">Normal</option>
                            <option value="classic">Classic</option>
                            <option value="gold">Gold</option>
                            <option value="premium">Premium</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Discount Percentage</label>
                        <input type="number" id="edit_tier_discount_percent" name="tier_discount_percent" min="0" max="50" step="0.01" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <div class="flex items-center">
                        <input type="checkbox" id="edit_active" name="active" value="1" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label class="ml-2 block text-sm text-gray-900">Active</label>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 border border-gray-300 rounded-md">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 border border-transparent rounded-md">
                        Update Customer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function viewCustomer(id) {
    fetch(`/admin/customers/${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const customer = data.customer;
                document.getElementById('customerDetails').innerHTML = `
                    <div class="space-y-3">
                        <div><strong>Name:</strong> ${customer.name}</div>
                        <div><strong>Email:</strong> ${customer.email}</div>
                        <div><strong>Phone:</strong> ${customer.phone || 'Not provided'}</div>
                        <div><strong>Tier:</strong> ${customer.tier.charAt(0).toUpperCase() + customer.tier.slice(1)}</div>
                        <div><strong>Discount:</strong> ${customer.tier_discount_percent}%</div>
                        <div><strong>Status:</strong> ${customer.active ? 'Active' : 'Inactive'}</div>
                        <div><strong>Total Orders:</strong> ${customer.orders_count || 0}</div>
                        <div><strong>Joined:</strong> ${new Date(customer.created_at).toLocaleDateString()}</div>
                    </div>
                `;
                document.getElementById('viewCustomerModal').classList.remove('hidden');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading customer details');
        });
}

function editCustomer(id) {
    fetch(`/admin/customers/${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const customer = data.customer;
                document.getElementById('edit_name').value = customer.name;
                document.getElementById('edit_email').value = customer.email;
                document.getElementById('edit_phone').value = customer.phone || '';
                document.getElementById('edit_tier').value = customer.tier;
                document.getElementById('edit_tier_discount_percent').value = customer.tier_discount_percent || 0;
                document.getElementById('edit_active').checked = customer.active;
                
                document.getElementById('editCustomerForm').onsubmit = function(e) {
                    e.preventDefault();
                    updateCustomer(id);
                };
                
                document.getElementById('editCustomerModal').classList.remove('hidden');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading customer details');
        });
}

function updateCustomer(id) {
    const formData = new FormData(document.getElementById('editCustomerForm'));
    
    fetch(`/admin/customers/${id}`, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            closeEditModal();
            location.reload();
        } else {
            alert('Error updating customer: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error updating customer');
    });
}

function deleteCustomer(id) {
    if (confirm('Are you sure you want to delete this customer?')) {
        fetch(`/admin/customers/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
            }
        }).then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error deleting customer: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error deleting customer');
        });
    }
}

function closeViewModal() {
    document.getElementById('viewCustomerModal').classList.add('hidden');
}

function closeEditModal() {
    document.getElementById('editCustomerModal').classList.add('hidden');
}

function openCreateModal() {
    // Implement create customer modal if needed
    alert('Create customer functionality can be added here');
}
</script>
@endsection