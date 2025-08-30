@extends('layouts.admin')

@section('title', 'User Management')

@section('content')
<div class="bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-semibold text-gray-900">User Management</h1>
            <div class="flex space-x-2">
                <button id="bulk-actions-btn" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition-colors disabled:opacity-50" disabled>
                    <i class="fas fa-cog mr-2"></i>Bulk Actions
                </button>
                <button id="create-user-btn" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">
                    <i class="fas fa-plus mr-2"></i>Create User
                </button>
            </div>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="p-6 border-b border-gray-200 bg-gray-50">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Search Users</label>
                <input type="text" id="search-users" placeholder="Search by name or email..." class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Role Filter</label>
                <select id="role-filter" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All Roles</option>
                    <option value="super-admin">Super Admin</option>
                    <option value="admin">Admin</option>
                    <option value="customer">Customer</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status Filter</label>
                <select id="status-filter" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="suspended">Suspended</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Actions</label>
                <div class="flex space-x-2">
                    <button id="filter-btn" class="flex-1 bg-blue-600 text-white px-3 py-2 rounded-md hover:bg-blue-700 transition-colors">
                        <i class="fas fa-filter mr-1"></i>Filter
                    </button>
                    <button id="reset-btn" class="bg-gray-600 text-white px-3 py-2 rounded-md hover:bg-gray-700 transition-colors">
                        <i class="fas fa-undo mr-1"></i>Reset
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left">
                        <input type="checkbox" id="select-all" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Login</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody id="users-table-body" class="bg-white divide-y divide-gray-200">
                <!-- Dynamic content will be loaded here -->
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="px-6 py-4 border-t border-gray-200">
        <div class="flex items-center justify-between">
            <div class="text-sm text-gray-700">
                Showing <span id="showing-from">1</span> to <span id="showing-to">10</span> of <span id="total-users">0</span> users
            </div>
            <div id="pagination-controls" class="flex space-x-2">
                <!-- Pagination buttons will be generated here -->
            </div>
        </div>
    </div>
</div>

<!-- Create/Edit User Modal -->
<div id="user-modal" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
        <div class="relative bg-white rounded-lg max-w-2xl w-full">
            <div class="p-6 border-b border-gray-200">
                <h3 id="modal-title" class="text-lg font-semibold text-gray-900">Create New User</h3>
                <button id="close-modal" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form id="user-form" class="p-6 space-y-6">
                <input type="hidden" id="user-id" name="user_id">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                        <input type="text" id="name" name="name" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                        <input type="email" id="email" name="email" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                        <input type="text" id="phone" name="phone" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                        <select id="role" name="role" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Role</option>
                            <option value="super-admin">Super Admin</option>
                            <option value="admin">Admin</option>
                            <option value="customer">Customer</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6" id="password-fields">
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <input type="password" id="password" name="password" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <p class="text-xs text-gray-500 mt-1">Leave blank to keep current password</p>
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <label class="flex items-center">
                        <input type="checkbox" id="active" name="active" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700">Active User</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" id="email_verified" name="email_verified" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700">Email Verified</span>
                    </label>
                </div>

                <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                    <button type="button" id="cancel-btn" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 transition-colors">Cancel</button>
                    <button type="submit" id="save-btn" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">Save User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bulk Actions Modal -->
<div id="bulk-modal" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
        <div class="relative bg-white rounded-lg max-w-md w-full">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Bulk Actions</h3>
                <div class="space-y-3">
                    <button id="bulk-activate" class="w-full text-left px-4 py-2 text-green-600 hover:bg-green-50 rounded-md">
                        <i class="fas fa-check mr-2"></i>Activate Selected Users
                    </button>
                    <button id="bulk-deactivate" class="w-full text-left px-4 py-2 text-yellow-600 hover:bg-yellow-50 rounded-md">
                        <i class="fas fa-pause mr-2"></i>Deactivate Selected Users
                    </button>
                    <button id="bulk-delete" class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50 rounded-md">
                        <i class="fas fa-trash mr-2"></i>Delete Selected Users
                    </button>
                </div>
                <div class="mt-6 flex justify-end space-x-3">
                    <button id="close-bulk-modal" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentPage = 1;
    let selectedUsers = [];

    // Load users on page load
    loadUsers();

    // Event listeners
    document.getElementById('create-user-btn').addEventListener('click', () => openUserModal());
    document.getElementById('filter-btn').addEventListener('click', () => loadUsers(1));
    document.getElementById('reset-btn').addEventListener('click', resetFilters);
    document.getElementById('close-modal').addEventListener('click', closeUserModal);
    document.getElementById('cancel-btn').addEventListener('click', closeUserModal);
    document.getElementById('user-form').addEventListener('submit', saveUser);
    document.getElementById('select-all').addEventListener('change', toggleSelectAll);
    document.getElementById('bulk-actions-btn').addEventListener('click', () => openBulkModal());
    document.getElementById('close-bulk-modal').addEventListener('click', closeBulkModal);

    // Search functionality
    let searchTimeout;
    document.getElementById('search-users').addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => loadUsers(1), 500);
    });

    function loadUsers(page = 1) {
        const searchTerm = document.getElementById('search-users').value;
        const roleFilter = document.getElementById('role-filter').value;
        const statusFilter = document.getElementById('status-filter').value;

        const params = new URLSearchParams({
            page: page,
            search: searchTerm,
            role: roleFilter,
            status: statusFilter
        });

        fetch(`{{ route('admin.super-admin.users.data') }}?${params}`, {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderUsersTable(data.users);
                updatePagination(data.pagination);
                currentPage = page;
            }
        })
        .catch(error => console.error('Error:', error));
    }

    function renderUsersTable(users) {
        const tbody = document.getElementById('users-table-body');
        tbody.innerHTML = '';

        users.forEach(user => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td class="px-6 py-4">
                    <input type="checkbox" value="${user.id}" class="user-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-10 w-10">
                            <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center">
                                <span class="text-sm font-medium text-gray-700">${user.name.charAt(0).toUpperCase()}</span>
                            </div>
                        </div>
                        <div class="ml-4">
                            <div class="text-sm font-medium text-gray-900">${user.name}</div>
                            <div class="text-sm text-gray-500">${user.email}</div>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 text-xs font-medium rounded-full ${getRoleBadgeClass(user.roles[0]?.name)}">
                        ${user.roles[0]?.name || 'No Role'}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 text-xs font-medium rounded-full ${user.active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                        ${user.active ? 'Active' : 'Inactive'}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-500">
                    ${user.last_login_at ? new Date(user.last_login_at).toLocaleDateString() : 'Never'}
                </td>
                <td class="px-6 py-4 text-sm">
                    <div class="flex space-x-2">
                        <button onclick="editUser(${user.id})" class="text-blue-600 hover:text-blue-900">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="viewUser(${user.id})" class="text-green-600 hover:text-green-900">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button onclick="deleteUser(${user.id})" class="text-red-600 hover:text-red-900">
                            <i class="fas fa-trash"></i>
                        </button>
                        <button onclick="toggleUserStatus(${user.id})" class="text-yellow-600 hover:text-yellow-900">
                            <i class="fas fa-${user.active ? 'pause' : 'play'}"></i>
                        </button>
                    </div>
                </td>
            `;
            tbody.appendChild(row);
        });

        // Add event listeners to checkboxes
        document.querySelectorAll('.user-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', updateSelectedUsers);
        });
    }

    function getRoleBadgeClass(role) {
        switch(role) {
            case 'super-admin': return 'bg-purple-100 text-purple-800';
            case 'admin': return 'bg-blue-100 text-blue-800';
            case 'customer': return 'bg-green-100 text-green-800';
            default: return 'bg-gray-100 text-gray-800';
        }
    }

    function updatePagination(pagination) {
        document.getElementById('showing-from').textContent = pagination.from || 0;
        document.getElementById('showing-to').textContent = pagination.to || 0;
        document.getElementById('total-users').textContent = pagination.total || 0;

        const controls = document.getElementById('pagination-controls');
        controls.innerHTML = '';

        if (pagination.total > pagination.per_page) {
            for (let i = 1; i <= pagination.last_page; i++) {
                const button = document.createElement('button');
                button.textContent = i;
                button.className = `px-3 py-2 text-sm ${i === pagination.current_page ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50'} border rounded-md`;
                button.addEventListener('click', () => loadUsers(i));
                controls.appendChild(button);
            }
        }
    }

    function openUserModal(userId = null) {
        const modal = document.getElementById('user-modal');
        const title = document.getElementById('modal-title');
        const form = document.getElementById('user-form');

        if (userId) {
            title.textContent = 'Edit User';
            loadUserData(userId);
        } else {
            title.textContent = 'Create New User';
            form.reset();
            document.getElementById('active').checked = true;
            document.getElementById('password').required = true;
        }

        modal.classList.remove('hidden');
    }

    function closeUserModal() {
        document.getElementById('user-modal').classList.add('hidden');
        document.getElementById('user-form').reset();
    }

    function saveUser(event) {
        event.preventDefault();
        const formData = new FormData(event.target);
        const userId = formData.get('user_id');
        const url = userId ? 
            `{{ route('admin.super-admin.users.update', '') }}/${userId}` : 
            `{{ route('admin.super-admin.users.store') }}`;

        fetch(url, {
            method: userId ? 'PUT' : 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                closeUserModal();
                loadUsers(currentPage);
                alert(data.message || 'User saved successfully!');
            } else {
                alert(data.message || 'Error saving user');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error saving user');
        });
    }

    function resetFilters() {
        document.getElementById('search-users').value = '';
        document.getElementById('role-filter').value = '';
        document.getElementById('status-filter').value = '';
        loadUsers(1);
    }

    function updateSelectedUsers() {
        const checkboxes = document.querySelectorAll('.user-checkbox:checked');
        selectedUsers = Array.from(checkboxes).map(cb => cb.value);
        
        const bulkBtn = document.getElementById('bulk-actions-btn');
        const selectAllBtn = document.getElementById('select-all');
        
        bulkBtn.disabled = selectedUsers.length === 0;
        selectAllBtn.indeterminate = selectedUsers.length > 0 && selectedUsers.length < document.querySelectorAll('.user-checkbox').length;
    }

    function toggleSelectAll() {
        const selectAll = document.getElementById('select-all');
        const checkboxes = document.querySelectorAll('.user-checkbox');
        
        checkboxes.forEach(checkbox => {
            checkbox.checked = selectAll.checked;
        });
        
        updateSelectedUsers();
    }

    function openBulkModal() {
        document.getElementById('bulk-modal').classList.remove('hidden');
    }

    function closeBulkModal() {
        document.getElementById('bulk-modal').classList.add('hidden');
    }

    // Global functions for row actions
    window.editUser = function(userId) {
        openUserModal(userId);
    };

    window.viewUser = function(userId) {
        window.open(`{{ route('admin.customers.show', '') }}/${userId}`, '_blank');
    };

    window.deleteUser = function(userId) {
        if (confirm('Are you sure you want to delete this user?')) {
            fetch(`{{ route('admin.super-admin.users.destroy', '') }}/${userId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadUsers(currentPage);
                    alert('User deleted successfully!');
                } else {
                    alert(data.message || 'Error deleting user');
                }
            })
            .catch(error => console.error('Error:', error));
        }
    };

    window.toggleUserStatus = function(userId) {
        fetch(`{{ route('admin.super-admin.users.toggle-status', '') }}/${userId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loadUsers(currentPage);
            }
        })
        .catch(error => console.error('Error:', error));
    };
});
</script>
@endsection