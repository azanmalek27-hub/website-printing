@extends('layouts.admin')

@section('title', 'Backup & Restore')

@section('content')
<div class="space-y-6">
    <!-- Backup Overview -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900">Backup & Restore</h1>
                    <p class="text-gray-600 mt-2">Create and manage system backups, restore from previous backups</p>
                </div>
                <div class="flex space-x-2">
                    <button id="create-backup" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">
                        <i class="fas fa-plus mr-2"></i>Create Backup
                    </button>
                    <button id="schedule-backup" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors">
                        <i class="fas fa-clock mr-2"></i>Schedule
                    </button>
                </div>
            </div>
        </div>

        <!-- Backup Stats Cards -->
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6 rounded-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-100">Total Backups</p>
                            <p class="text-3xl font-bold" id="total-backups">{{ $backupStats['total'] ?? 0 }}</p>
                        </div>
                        <i class="fas fa-archive text-4xl text-blue-200"></i>
                    </div>
                </div>
                
                <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-6 rounded-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-green-100">Last Backup</p>
                            <p class="text-lg font-bold" id="last-backup">{{ $backupStats['last_backup'] ?? 'Never' }}</p>
                        </div>
                        <i class="fas fa-history text-4xl text-green-200"></i>
                    </div>
                </div>
                
                <div class="bg-gradient-to-r from-purple-500 to-purple-600 text-white p-6 rounded-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-purple-100">Backup Size</p>
                            <p class="text-2xl font-bold" id="backup-size">{{ $backupStats['total_size'] ?? '0 MB' }}</p>
                        </div>
                        <i class="fas fa-hdd text-4xl text-purple-200"></i>
                    </div>
                </div>
                
                <div class="bg-gradient-to-r from-orange-500 to-orange-600 text-white p-6 rounded-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-orange-100">Success Rate</p>
                            <p class="text-2xl font-bold" id="success-rate">{{ $backupStats['success_rate'] ?? '0%' }}</p>
                        </div>
                        <i class="fas fa-check-circle text-4xl text-orange-200"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Backup Tabs -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="border-b border-gray-200">
            <nav class="flex space-x-8" aria-label="Tabs">
                <button class="backup-tab active py-4 px-1 border-b-2 font-medium text-sm" data-tab="backups">
                    <i class="fas fa-list mr-2"></i>Backup List
                </button>
                <button class="backup-tab py-4 px-1 border-b-2 font-medium text-sm" data-tab="create">
                    <i class="fas fa-plus-circle mr-2"></i>Create Backup
                </button>
                <button class="backup-tab py-4 px-1 border-b-2 font-medium text-sm" data-tab="schedule">
                    <i class="fas fa-calendar-alt mr-2"></i>Scheduled Backups
                </button>
                <button class="backup-tab py-4 px-1 border-b-2 font-medium text-sm" data-tab="restore">
                    <i class="fas fa-undo mr-2"></i>Restore
                </button>
            </nav>
        </div>

        <!-- Backup List Tab -->
        <div id="backups-content" class="tab-content p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Available Backups</h3>
                    <p class="text-gray-600">Manage your system backups</p>
                </div>
                <div class="flex space-x-2">
                    <select id="backup-filter" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">All Backups</option>
                        <option value="database">Database Only</option>
                        <option value="files">Files Only</option>
                        <option value="full">Full System</option>
                    </select>
                    <button id="refresh-backups" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                        <i class="fas fa-sync-alt mr-2"></i>Refresh
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Backup Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Size</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="backups-list" class="bg-white divide-y divide-gray-200">
                        <!-- Backups will be loaded here -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Create Backup Tab -->
        <div id="create-content" class="tab-content p-6 hidden">
            <div class="max-w-2xl">
                <h3 class="text-lg font-semibold text-gray-900 mb-6">Create New Backup</h3>
                
                <form id="backup-form" class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Backup Name</label>
                        <input type="text" id="backup-name" name="name" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter backup name">
                        <p class="text-sm text-gray-500 mt-1">Leave empty to auto-generate based on date/time</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Backup Type</label>
                        <div class="space-y-3">
                            <label class="flex items-center">
                                <input type="radio" name="backup_type" value="full" checked class="text-blue-600 focus:ring-blue-500 border-gray-300">
                                <span class="ml-3 text-gray-700">
                                    <strong>Full System Backup</strong>
                                    <br><span class="text-sm text-gray-500">Database + Files + Configuration</span>
                                </span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="backup_type" value="database" class="text-blue-600 focus:ring-blue-500 border-gray-300">
                                <span class="ml-3 text-gray-700">
                                    <strong>Database Only</strong>
                                    <br><span class="text-sm text-gray-500">All database tables and data</span>
                                </span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="backup_type" value="files" class="text-blue-600 focus:ring-blue-500 border-gray-300">
                                <span class="ml-3 text-gray-700">
                                    <strong>Files Only</strong>
                                    <br><span class="text-sm text-gray-500">Upload files and application files</span>
                                </span>
                            </label>
                        </div>
                    </div>

                    <div id="file-options" class="hidden">
                        <label class="block text-sm font-medium text-gray-700 mb-3">File Selection</label>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="checkbox" name="include_uploads" checked class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-2 text-gray-700">Upload files</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="include_logs" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-2 text-gray-700">Log files</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="include_config" checked class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-2 text-gray-700">Configuration files</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description (Optional)</label>
                        <textarea id="backup-description" name="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter backup description..."></textarea>
                    </div>

                    <div class="flex items-center space-x-4">
                        <label class="flex items-center">
                            <input type="checkbox" name="compress" checked class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-gray-700">Compress backup</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="encrypt" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-gray-700">Encrypt backup</span>
                        </label>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button type="button" id="cancel-backup" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 transition-colors">Cancel</button>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                            <i class="fas fa-play mr-2"></i>Start Backup
                        </button>
                    </div>
                </form>

                <!-- Backup Progress -->
                <div id="backup-progress" class="hidden mt-6 p-6 bg-gray-50 rounded-lg">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="font-semibold text-gray-900">Backup Progress</h4>
                        <span id="progress-percentage" class="text-sm text-gray-600">0%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2 mb-4">
                        <div id="progress-bar" class="bg-blue-600 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
                    </div>
                    <div id="backup-status" class="text-sm text-gray-600">
                        Initializing backup...
                    </div>
                    <button id="cancel-backup-process" class="mt-4 px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                        Cancel Backup
                    </button>
                </div>
            </div>
        </div>

        <!-- Scheduled Backups Tab -->
        <div id="schedule-content" class="tab-content p-6 hidden">
            <div class="space-y-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Scheduled Backups</h3>
                        <p class="text-gray-600">Configure automatic backup schedules</p>
                    </div>
                    <button id="add-schedule" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                        <i class="fas fa-plus mr-2"></i>Add Schedule
                    </button>
                </div>

                <!-- Scheduled Backups List -->
                <div class="bg-gray-50 rounded-lg p-6">
                    <div id="schedules-list" class="space-y-4">
                        <div class="flex items-center justify-between p-4 bg-white rounded-lg border">
                            <div class="flex items-center space-x-4">
                                <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                                <div>
                                    <p class="font-medium text-gray-900">Daily Full Backup</p>
                                    <p class="text-sm text-gray-500">Every day at 2:00 AM • Full system backup</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Active</span>
                                <button class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between p-4 bg-white rounded-lg border">
                            <div class="flex items-center space-x-4">
                                <div class="w-3 h-3 bg-blue-500 rounded-full"></div>
                                <div>
                                    <p class="font-medium text-gray-900">Weekly Database Backup</p>
                                    <p class="text-sm text-gray-500">Every Sunday at 1:00 AM • Database only</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Active</span>
                                <button class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Next Scheduled Backups -->
                <div class="bg-gray-50 rounded-lg p-6">
                    <h4 class="font-semibold text-gray-900 mb-4">Upcoming Backups</h4>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-700">Daily Full Backup</span>
                            <span class="text-gray-500">Today at 2:00 AM (in 6 hours)</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-700">Weekly Database Backup</span>
                            <span class="text-gray-500">Sunday at 1:00 AM (in 3 days)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Restore Tab -->
        <div id="restore-content" class="tab-content p-6 hidden">
            <div class="max-w-2xl">
                <h3 class="text-lg font-semibold text-gray-900 mb-6">Restore from Backup</h3>
                
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-triangle text-yellow-400 mt-0.5 mr-3"></i>
                        <div>
                            <p class="text-sm font-medium text-yellow-800">Warning</p>
                            <p class="text-sm text-yellow-700">Restoring will overwrite current data. Make sure to create a backup before proceeding.</p>
                        </div>
                    </div>
                </div>

                <form id="restore-form" class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Select Backup to Restore</label>
                        <select id="restore-backup" name="backup_id" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Choose a backup...</option>
                            <!-- Backup options will be loaded here -->
                        </select>
                    </div>

                    <div id="restore-options" class="hidden">
                        <label class="block text-sm font-medium text-gray-700 mb-3">Restore Options</label>
                        <div class="space-y-3">
                            <label class="flex items-center">
                                <input type="checkbox" name="restore_database" checked class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-2 text-gray-700">Restore Database</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="restore_files" checked class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-2 text-gray-700">Restore Files</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="restore_config" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-2 text-gray-700">Restore Configuration</span>
                            </label>
                        </div>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" id="confirm-restore" required class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <label for="confirm-restore" class="ml-2 text-sm text-gray-700">
                            I understand this will overwrite current data and cannot be undone
                        </label>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button type="button" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 transition-colors">Cancel</button>
                        <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors">
                            <i class="fas fa-undo mr-2"></i>Start Restore
                        </button>
                    </div>
                </form>

                <!-- Restore Progress -->
                <div id="restore-progress" class="hidden mt-6 p-6 bg-gray-50 rounded-lg">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="font-semibold text-gray-900">Restore Progress</h4>
                        <span id="restore-percentage" class="text-sm text-gray-600">0%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2 mb-4">
                        <div id="restore-bar" class="bg-red-600 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
                    </div>
                    <div id="restore-status" class="text-sm text-gray-600">
                        Preparing restore...
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tab switching functionality
    document.querySelectorAll('.backup-tab').forEach(tab => {
        tab.addEventListener('click', function() {
            const targetTab = this.getAttribute('data-tab');
            switchTab(targetTab);
        });
    });

    function switchTab(targetTab) {
        // Remove active class from all tabs
        document.querySelectorAll('.backup-tab').forEach(tab => {
            tab.classList.remove('active', 'border-blue-500', 'text-blue-600');
            tab.classList.add('border-transparent', 'text-gray-500', 'hover:text-gray-700', 'hover:border-gray-300');
        });

        // Hide all tab content
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.add('hidden');
        });

        // Show target tab content
        const targetContent = document.getElementById(targetTab + '-content');
        if (targetContent) {
            targetContent.classList.remove('hidden');
        }

        // Add active class to clicked tab
        const activeTab = document.querySelector(`[data-tab="${targetTab}"]`);
        if (activeTab) {
            activeTab.classList.add('active', 'border-blue-500', 'text-blue-600');
            activeTab.classList.remove('border-transparent', 'text-gray-500', 'hover:text-gray-700', 'hover:border-gray-300');
        }

        // Load specific content based on tab
        if (targetTab === 'backups') {
            loadBackups();
        } else if (targetTab === 'restore') {
            loadRestoreOptions();
        }
    }

    function loadBackups() {
        fetch('{{ route("admin.super-admin.backups.list") }}', {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderBackups(data.backups);
            }
        })
        .catch(error => console.error('Error loading backups:', error));
    }

    function renderBackups(backups) {
        const tbody = document.getElementById('backups-list');
        tbody.innerHTML = '';

        backups.forEach(backup => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td class="px-6 py-4 text-sm font-medium text-gray-900">${backup.name}</td>
                <td class="px-6 py-4 text-sm text-gray-500">
                    <span class="px-2 py-1 text-xs rounded-full ${getBackupTypeClass(backup.type)}">${backup.type}</span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-500">${backup.size}</td>
                <td class="px-6 py-4 text-sm text-gray-500">${new Date(backup.created_at).toLocaleDateString()}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 text-xs rounded-full ${backup.status === 'completed' ? 'bg-green-100 text-green-800' : backup.status === 'failed' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800'}">
                        ${backup.status}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm">
                    <div class="flex space-x-2">
                        <button onclick="downloadBackup('${backup.id}')" class="text-blue-600 hover:text-blue-800">Download</button>
                        <button onclick="restoreBackup('${backup.id}')" class="text-green-600 hover:text-green-800">Restore</button>
                        <button onclick="deleteBackup('${backup.id}')" class="text-red-600 hover:text-red-800">Delete</button>
                    </div>
                </td>
            `;
            tbody.appendChild(row);
        });
    }

    function getBackupTypeClass(type) {
        switch(type) {
            case 'full': return 'bg-blue-100 text-blue-800';
            case 'database': return 'bg-green-100 text-green-800';
            case 'files': return 'bg-purple-100 text-purple-800';
            default: return 'bg-gray-100 text-gray-800';
        }
    }

    // Backup form handling
    document.getElementById('backup-form').addEventListener('submit', function(e) {
        e.preventDefault();
        startBackup();
    });

    function startBackup() {
        const formData = new FormData(document.getElementById('backup-form'));
        const progressDiv = document.getElementById('backup-progress');
        const form = document.getElementById('backup-form');

        form.style.display = 'none';
        progressDiv.classList.remove('hidden');

        fetch('{{ route("admin.super-admin.backups.create") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                monitorBackupProgress(data.backup_id);
            } else {
                alert('Failed to start backup: ' + (data.message || 'Unknown error'));
                form.style.display = 'block';
                progressDiv.classList.add('hidden');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to start backup');
            form.style.display = 'block';
            progressDiv.classList.add('hidden');
        });
    }

    function monitorBackupProgress(backupId) {
        const interval = setInterval(() => {
            fetch(`{{ route('admin.super-admin.backups.progress', '') }}/${backupId}`, {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                updateBackupProgress(data);
                
                if (data.status === 'completed' || data.status === 'failed') {
                    clearInterval(interval);
                    setTimeout(() => {
                        document.getElementById('backup-form').style.display = 'block';
                        document.getElementById('backup-progress').classList.add('hidden');
                        document.getElementById('backup-form').reset();
                        loadBackups();
                    }, 2000);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                clearInterval(interval);
            });
        }, 1000);
    }

    function updateBackupProgress(data) {
        document.getElementById('progress-bar').style.width = data.progress + '%';
        document.getElementById('progress-percentage').textContent = data.progress + '%';
        document.getElementById('backup-status').textContent = data.status_message || 'Processing...';
    }

    // Restore form handling
    function loadRestoreOptions() {
        fetch('{{ route("admin.super-admin.backups.restore-options") }}', {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const select = document.getElementById('restore-backup');
                select.innerHTML = '<option value="">Choose a backup...</option>';
                
                data.backups.forEach(backup => {
                    const option = document.createElement('option');
                    option.value = backup.id;
                    option.textContent = `${backup.name} (${backup.type} - ${backup.size})`;
                    select.appendChild(option);
                });
            }
        })
        .catch(error => console.error('Error:', error));
    }

    // Show/hide file options based on backup type
    document.querySelectorAll('input[name="backup_type"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const fileOptions = document.getElementById('file-options');
            if (this.value === 'files' || this.value === 'full') {
                fileOptions.classList.remove('hidden');
            } else {
                fileOptions.classList.add('hidden');
            }
        });
    });

    // Initialize the first tab
    switchTab('backups');

    // Global functions for backup actions
    window.downloadBackup = function(backupId) {
        window.open(`{{ route('admin.super-admin.backups.download', '') }}/${backupId}`, '_blank');
    };

    window.restoreBackup = function(backupId) {
        switchTab('restore');
        document.getElementById('restore-backup').value = backupId;
        document.getElementById('restore-options').classList.remove('hidden');
    };

    window.deleteBackup = function(backupId) {
        if (confirm('Are you sure you want to delete this backup? This action cannot be undone.')) {
            fetch(`{{ route('admin.super-admin.backups.delete', '') }}/${backupId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadBackups();
                } else {
                    alert('Failed to delete backup: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to delete backup');
            });
        }
    };
});
</script>
@endsection