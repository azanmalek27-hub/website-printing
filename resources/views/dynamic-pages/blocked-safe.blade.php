<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageStatus->page_title }} - Access Blocked</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-red-50">
    <div class="min-h-screen flex flex-col justify-center py-12">
        <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="bg-white rounded-lg shadow-lg p-8 text-center">
                <!-- Blocked Icon -->
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 mb-6">
                    <svg class="h-8 w-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636a9 9 0 00-12.728 12.728"></path>
                    </svg>
                </div>

                <h1 class="text-2xl font-bold text-gray-900 mb-4">
                    Access Blocked
                </h1>

                <h2 class="text-lg text-gray-700 mb-6">
                    {{ $pageStatus->page_title }}
                </h2>

                @if($pageStatus->message)
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                    <p class="text-red-800 text-sm">
                        {{ $pageStatus->message }}
                    </p>
                </div>
                @endif

                <p class="text-gray-600 mb-8">
                    This page has been blocked and is not accessible at this time. 
                    If you believe this is an error, please contact the administrator.
                </p>

                <!-- Action Buttons -->
                <div class="space-y-4">
                    <a href="/" 
                       class="w-full inline-flex justify-center items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition-colors">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        Back to Homepage
                    </a>
                    
                    <a href="/contact" 
                       class="w-full inline-flex justify-center items-center px-6 py-3 border border-gray-300 text-base font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-3.582 8-8 8a8.013 8.013 0 01-2.319-.371l-4.681 1.37 1.37-4.681A8.013 8.013 0 013 12c0-4.418 3.582-8 8-8s8 3.582 8 8z"></path>
                        </svg>
                        Contact Support
                    </a>
                </div>
            </div>

            <!-- Error Code -->
            <div class="text-center mt-6">
                <p class="text-red-500 text-sm">Error Code: 403 - Access Forbidden</p>
            </div>
            
        </div>
    </div>
</body>
</html>