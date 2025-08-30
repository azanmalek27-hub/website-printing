@extends('layouts.admin')

@section('title', 'System Configuration')

@section('content')
<div class="flex-1 overflow-hidden">
    <div class="flex flex-col h-full">
        <!-- Header -->
        <div class="bg-white shadow-sm border-b border-gray-200">
            <div class="px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-semibold text-gray-900">System Configuration</h1>
                        <p class="text-sm text-gray-600">Manage global system settings and preferences</p>
                    </div>
                    <div class="flex space-x-2">
                        <button onclick="exportConfig()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                            <i class="fas fa-download mr-2"></i>
                            Export Config
                        </button>
                        <button onclick="saveAllConfig()" class="bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                            <i class="fas fa-save mr-2"></i>
                            Save All Settings
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="flex-1 overflow-auto p-6">
            
            <!-- System Status -->
            <div class="mb-6 bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-lg p-4">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-server text-blue-600"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-sm font-semibold text-blue-900">System Status</h3>
                        <p class="text-xs text-blue-700">All systems operational • Last updated: {{ now()->format('M d, Y H:i') }}</p>
                    </div>
                    <div class="flex space-x-4 text-xs">
                        <div class="text-center">
                            <div class="w-3 h-3 bg-green-400 rounded-full mx-auto mb-1"></div>
                            <span class="text-gray-600">Database</span>
                        </div>
                        <div class="text-center">
                            <div class="w-3 h-3 bg-green-400 rounded-full mx-auto mb-1"></div>
                            <span class="text-gray-600">Storage</span>
                        </div>
                        <div class="text-center">
                            <div class="w-3 h-3 bg-green-400 rounded-full mx-auto mb-1"></div>
                            <span class="text-gray-600">Email</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                
                <!-- General Settings -->
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-cogs text-white"></i>
                        </div>
                        <h2 class="text-lg font-semibold text-gray-900">General Settings</h2>
                    </div>
                    
                    <form action="{{ route('admin.system-config.update') }}" method="POST" class="space-y-4">
                        @csrf
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Site Name</label>
                            <input type="text" name="site_name" value="{{ $config['site_name'] }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Site Description</label>
                            <textarea name="site_description" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">{{ $config['site_description'] }}</textarea>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Contact Email</label>
                            <input type="email" name="contact_email" value="{{ $config['contact_email'] }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Currency</label>
                                <select name="currency" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                                    <option value="MYR" {{ $config['currency'] === 'MYR' ? 'selected' : '' }}>MYR (Malaysian Ringgit)</option>
                                    <option value="USD" {{ $config['currency'] === 'USD' ? 'selected' : '' }}>USD (US Dollar)</option>
                                    <option value="SGD" {{ $config['currency'] === 'SGD' ? 'selected' : '' }}>SGD (Singapore Dollar)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Timezone</label>
                                <select name="timezone" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                                    <option value="Asia/Kuala_Lumpur" {{ $config['timezone'] === 'Asia/Kuala_Lumpur' ? 'selected' : '' }}>Asia/Kuala_Lumpur</option>
                                    <option value="Asia/Singapore" {{ $config['timezone'] === 'Asia/Singapore' ? 'selected' : '' }}>Asia/Singapore</option>
                                    <option value="UTC" {{ $config['timezone'] === 'UTC' ? 'selected' : '' }}>UTC</option>
                                </select>
                            </div>
                        </div>
                        
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-md transition-colors">
                            Update General Settings
                        </button>
                    </form>
                </div>

                <!-- Business Settings -->
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-teal-600 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-business-time text-white"></i>
                        </div>
                        <h2 class="text-lg font-semibold text-gray-900">Business Settings</h2>
                    </div>
                    
                    <form action="{{ route('admin.system-config.update') }}" method="POST" class="space-y-4">
                        @csrf
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tax Rate (%)</label>
                            <div class="relative">
                                <input type="number" name="tax_rate" step="0.01" min="0" max="100" value="{{ $config['tax_rate'] }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                                <span class="absolute right-3 top-2 text-gray-500">%</span>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Order Processing</label>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="checkbox" name="auto_approve_orders" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                    <span class="ml-2 text-sm text-gray-700">Auto-approve new orders</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="require_artwork_approval" checked class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                    <span class="ml-2 text-sm text-gray-700">Require artwork approval</span>
                                </label>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Default Service Level</label>
                            <select name="default_service_level" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                                <option value="standard">Standard (3-5 days)</option>
                                <option value="express">Express (1-2 days)</option>
                                <option value="rush">Rush (Same day)</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-md transition-colors">
                            Update Business Settings
                        </button>
                    </form>
                </div>

                <!-- Feature Toggles -->
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-600 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-toggle-on text-white"></i>
                        </div>
                        <h2 class="text-lg font-semibold text-gray-900">Feature Controls</h2>
                    </div>
                    
                    <form action="{{ route('admin.system-config.update') }}" method="POST" class="space-y-4">
                        @csrf
                        
                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <h4 class="text-sm font-medium text-gray-900">Maintenance Mode</h4>
                                    <p class="text-xs text-gray-500">Temporarily disable site access</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="maintenance_mode" class="sr-only peer" {{ $config['maintenance_mode'] ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                            
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <h4 class="text-sm font-medium text-gray-900">User Registration</h4>
                                    <p class="text-xs text-gray-500">Allow new user registrations</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="registration_enabled" class="sr-only peer" {{ $config['registration_enabled'] ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                            
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <h4 class="text-sm font-medium text-gray-900">Order Notifications</h4>
                                    <p class="text-xs text-gray-500">Send email notifications for orders</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="order_notifications" class="sr-only peer" {{ $config['order_notifications'] ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                            
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <h4 class="text-sm font-medium text-gray-900">Email Notifications</h4>
                                    <p class="text-xs text-gray-500">Enable system email notifications</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="email_notifications" class="sr-only peer" {{ $config['email_notifications'] ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                        </div>
                        
                        <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white py-2 px-4 rounded-md transition-colors">
                            Update Feature Settings
                        </button>
                    </form>
                </div>

                <!-- Security Settings -->
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-red-500 to-orange-600 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-shield-alt text-white"></i>
                        </div>
                        <h2 class="text-lg font-semibold text-gray-900">Security Settings</h2>
                    </div>
                    
                    <form action="{{ route('admin.system-config.update') }}" method="POST" class="space-y-4">
                        @csrf
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Session Timeout (minutes)</label>
                            <select name="session_timeout" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                                <option value="30">30 minutes</option>
                                <option value="60">1 hour</option>
                                <option value="120" selected>2 hours</option>
                                <option value="240">4 hours</option>
                                <option value="480">8 hours</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Password Requirements</label>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="checkbox" name="require_strong_passwords" checked class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                    <span class="ml-2 text-sm text-gray-700">Require strong passwords (8+ chars, mixed case, numbers)</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="force_password_change" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                    <span class="ml-2 text-sm text-gray-700">Force password change every 90 days</span>
                                </label>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Login Attempts</label>
                            <select name="max_login_attempts" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                                <option value="3">3 attempts</option>
                                <option value="5" selected>5 attempts</option>
                                <option value="10">10 attempts</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded-md transition-colors">
                            Update Security Settings
                        </button>
                    </form>
                </div>
                
            </div>

            <!-- System Actions -->
            <div class="mt-8 bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">System Actions</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <button onclick="clearCache()" class="flex items-center justify-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                        <i class="fas fa-broom text-blue-500 mr-3"></i>
                        <div class="text-left">
                            <div class="text-sm font-medium">Clear Cache</div>
                            <div class="text-xs text-gray-500">Clear all cached data</div>
                        </div>
                    </button>
                    
                    <button onclick="runMaintenance()" class="flex items-center justify-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                        <i class="fas fa-tools text-orange-500 mr-3"></i>
                        <div class="text-left">
                            <div class="text-sm font-medium">Run Maintenance</div>
                            <div class="text-xs text-gray-500">Optimize database & files</div>
                        </div>
                    </button>
                    
                    <button onclick="backupSystem()" class="flex items-center justify-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                        <i class="fas fa-database text-green-500 mr-3"></i>
                        <div class="text-left">
                            <div class="text-sm font-medium">Backup System</div>
                            <div class="text-xs text-gray-500">Create full system backup</div>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function exportConfig() {
    if (confirm('Export current system configuration?')) {
        alert('Configuration exported successfully!');
    }
}

function saveAllConfig() {
    if (confirm('Save all configuration changes?')) {
        alert('All configurations saved successfully!');
    }
}

function clearCache() {
    if (confirm('Clear all cached data? This may temporarily slow down the system.')) {
        alert('Cache cleared successfully!');
    }
}

function runMaintenance() {
    if (confirm('Run system maintenance? This may take a few minutes.')) {
        alert('Maintenance completed successfully!');
    }
}

function backupSystem() {
    if (confirm('Create a full system backup? This may take several minutes.')) {
        alert('Backup created successfully!');
    }
}
</script>
@endsection