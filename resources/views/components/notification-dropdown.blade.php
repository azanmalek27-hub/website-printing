@props(['userId'])

<div class="relative notification-dropdown" x-data="notificationDropdown({{ $userId }})">
    <!-- Notification Bell Button -->
    <button @click="toggle()" type="button" class="relative p-2 text-gray-500 hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 rounded-lg">
        <span class="sr-only">View notifications</span>
        <i class="fas fa-bell text-xl"></i>
        
        <!-- Unread Badge -->
        <span x-show="unreadCount > 0" x-text="unreadCount > 99 ? '99+' : unreadCount" 
              class="absolute -top-1 -right-1 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white bg-red-600 rounded-full min-w-[20px] h-5">
        </span>
    </button>

    <!-- Dropdown Panel -->
    <div x-show="isOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         @click.outside="close()"
         class="absolute right-0 mt-2 w-80 bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 z-50"
         style="display: none;">
        
        <!-- Header -->
        <div class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Notifications</h3>
            <div class="flex items-center space-x-2">
                <button @click="markAllAsRead()" class="text-sm text-purple-600 hover:text-purple-800 dark:text-purple-400">
                    Mark all read
                </button>
                <a href="{{ route('notifications.index') }}" class="text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400">
                    View all
                </a>
            </div>
        </div>

        <!-- Notifications List -->
        <div class="max-h-96 overflow-y-auto">
            <template x-if="loading">
                <div class="p-4 text-center">
                    <i class="fas fa-spinner fa-spin text-gray-400"></i>
                    <p class="text-gray-500 dark:text-gray-400 mt-2">Loading notifications...</p>
                </div>
            </template>

            <template x-if="!loading && notifications.length === 0">
                <div class="p-6 text-center">
                    <i class="fas fa-bell-slash text-4xl text-gray-300 dark:text-gray-600 mb-2"></i>
                    <p class="text-gray-500 dark:text-gray-400">No notifications yet</p>
                </div>
            </template>

            <template x-if="!loading && notifications.length > 0">
                <div>
                    <template x-for="notification in notifications" :key="notification.id">
                        <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer"
                             :class="{ 'bg-blue-50 dark:bg-blue-900/20': !notification.is_read }"
                             @click="markAsRead(notification.id)">
                            
                            <div class="flex items-start space-x-3">
                                <!-- Icon -->
                                <div class="flex-shrink-0 mt-1">
                                    <i :class="notification.type_icon" 
                                       class="text-lg"
                                       :class="{
                                           'text-green-600': notification.type === 'success',
                                           'text-blue-600': notification.type === 'info',
                                           'text-yellow-600': notification.type === 'warning',
                                           'text-red-600': notification.type === 'error'
                                       }"></i>
                                </div>

                                <!-- Content -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between">
                                        <p class="text-sm font-medium text-gray-900 dark:text-white truncate" x-text="notification.title"></p>
                                        <div class="flex items-center space-x-1">
                                            <span x-show="!notification.is_read" class="w-2 h-2 bg-purple-600 rounded-full"></span>
                                            <span x-show="notification.is_important" class="text-red-500">
                                                <i class="fas fa-exclamation text-xs"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <p class="text-sm text-gray-600 dark:text-gray-300 line-clamp-2" x-text="notification.message"></p>
                                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1" x-text="notification.time_ago"></p>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </template>
        </div>

        <!-- Footer -->
        <div class="px-4 py-2 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700 rounded-b-lg">
            <a href="{{ route('notifications.index') }}" class="block text-center text-sm text-purple-600 hover:text-purple-800 dark:text-purple-400 font-medium py-2">
                View All Notifications
            </a>
        </div>
    </div>
</div>

<script>
function notificationDropdown(userId) {
    return {
        isOpen: false,
        loading: false,
        notifications: [],
        unreadCount: 0,
        
        init() {
            this.fetchNotifications();
            this.startPolling();
        },

        toggle() {
            this.isOpen = !this.isOpen;
            if (this.isOpen) {
                this.fetchNotifications();
            }
        },

        close() {
            this.isOpen = false;
        },

        async fetchNotifications() {
            this.loading = true;
            try {
                const response = await fetch('/api/notifications/recent');
                const data = await response.json();
                
                this.notifications = data.notifications;
                this.unreadCount = data.unread_count;
            } catch (error) {
                console.error('Failed to fetch notifications:', error);
            } finally {
                this.loading = false;
            }
        },

        async markAsRead(notificationId) {
            try {
                const response = await fetch(`/notifications/${notificationId}/mark-read`, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    }
                });

                if (response.ok) {
                    // Update local state
                    const notification = this.notifications.find(n => n.id === notificationId);
                    if (notification && !notification.is_read) {
                        notification.is_read = true;
                        this.unreadCount = Math.max(0, this.unreadCount - 1);
                    }
                }
            } catch (error) {
                console.error('Failed to mark notification as read:', error);
            }
        },

        async markAllAsRead() {
            try {
                const response = await fetch('/notifications/mark-all-read', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    }
                });

                if (response.ok) {
                    // Update local state
                    this.notifications.forEach(notification => {
                        notification.is_read = true;
                    });
                    this.unreadCount = 0;
                }
            } catch (error) {
                console.error('Failed to mark all notifications as read:', error);
            }
        },

        startPolling() {
            // Poll for new notifications every 30 seconds
            setInterval(() => {
                if (!this.isOpen) {
                    this.fetchUnreadCount();
                }
            }, 30000);
        },

        async fetchUnreadCount() {
            try {
                const response = await fetch('/api/notifications/unread-count');
                const data = await response.json();
                this.unreadCount = data.count;
            } catch (error) {
                console.error('Failed to fetch unread count:', error);
            }
        }
    }
}
</script>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>