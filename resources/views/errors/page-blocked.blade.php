<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - Page {{ ucfirst($status) }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full">
        <div class="bg-white rounded-xl shadow-2xl p-8 text-center">
            <!-- Icon -->
            <div class="mb-6">
                @if($status === 'blocked')
                    <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-ban text-3xl text-red-600"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-red-600 mb-2">Access Blocked</h1>
                @elseif($status === 'maintenance')
                    <div class="w-20 h-20 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-tools text-3xl text-yellow-600"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-yellow-600 mb-2">Under Maintenance</h1>
                @elseif($status === 'construction')
                    <div class="w-20 h-20 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-hard-hat text-3xl text-orange-600"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-orange-600 mb-2">Under Construction</h1>
                @else
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-exclamation-triangle text-3xl text-gray-600"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-gray-600 mb-2">Unavailable</h1>
                @endif
            </div>

            <!-- Page Info -->
            <div class="mb-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-2">{{ $title }}</h2>
                <p class="text-gray-600">{{ $message }}</p>
            </div>

            <!-- Status Badge -->
            <div class="mb-6">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                    @if($status === 'blocked') bg-red-100 text-red-800
                    @elseif($status === 'maintenance') bg-yellow-100 text-yellow-800
                    @elseif($status === 'construction') bg-orange-100 text-orange-800
                    @else bg-gray-100 text-gray-800 @endif">
                    @if($status === 'blocked')
                        <i class="fas fa-ban mr-1"></i>
                    @elseif($status === 'maintenance')
                        <i class="fas fa-tools mr-1"></i>
                    @elseif($status === 'construction')
                        <i class="fas fa-hard-hat mr-1"></i>
                    @else
                        <i class="fas fa-exclamation mr-1"></i>
                    @endif
                    {{ $statusDisplay }}
                </span>
            </div>

            <!-- Actions -->
            <div class="space-y-3">
                <button onclick="window.history.back()" 
                        class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg font-medium hover:bg-blue-700 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Go Back
                </button>
                
                <a href="/" 
                   class="w-full bg-gray-100 text-gray-700 py-3 px-4 rounded-lg font-medium hover:bg-gray-200 transition-colors inline-block">
                    <i class="fas fa-home mr-2"></i>Go to Homepage
                </a>

                @if($status === 'maintenance' || $status === 'construction')
                <button onclick="location.reload()" 
                        class="w-full bg-green-100 text-green-700 py-3 px-4 rounded-lg font-medium hover:bg-green-200 transition-colors">
                    <i class="fas fa-sync-alt mr-2"></i>Try Again
                </button>
                @endif
            </div>

            <!-- Footer -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <p class="text-xs text-gray-500">
                    If you believe this is an error, please contact our support team.
                </p>
                @if($status === 'blocked' && isset($pageStatus->blocked_at))
                    <p class="text-xs text-gray-400 mt-2">
                        Blocked on {{ $pageStatus->blocked_at->format('M j, Y \a\t g:i A') }}
                    </p>
                @endif
            </div>
        </div>
    </div>

    @if($status === 'maintenance' || $status === 'construction')
    <script>
        // Auto refresh every 5 minutes for maintenance/construction pages
        setTimeout(() => {
            location.reload();
        }, 300000); // 5 minutes
    </script>
    @endif
</body>
</html>