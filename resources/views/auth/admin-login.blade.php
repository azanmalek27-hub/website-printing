<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login - {{ config('app.name') }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        * { font-family: 'Inter', sans-serif; }
        .admin-gradient {
            background: linear-gradient(135deg, #1e3a8a 0%, #3730a3 50%, #581c87 100%);
        }
    </style>
</head>
<body class="admin-gradient min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <!-- Header -->
        <div class="text-center">
            <a href="/" class="inline-flex items-center space-x-2 text-white hover:text-gray-200 transition-colors mb-8">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Home</span>
            </a>
            <div class="flex items-center justify-center space-x-3 mb-8">
                <div class="bg-white/20 p-4 rounded-2xl">
                    <i class="fas fa-user-shield text-3xl text-white"></i>
                </div>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">Admin Portal</h1>
            <p class="text-white opacity-80">Secure access to system management</p>
        </div>

        <!-- Security Notice -->
        <div class="bg-red-500/20 border border-red-400/50 rounded-lg p-4 mb-6">
            <div class="flex items-center">
                <i class="fas fa-shield-alt text-red-300 mr-3"></i>
                <div class="text-red-100 text-sm">
                    <div class="font-semibold">Restricted Access</div>
                    <div>Admin privileges required</div>
                </div>
            </div>
        </div>

        <!-- Login Form -->
        <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-2xl p-8 shadow-2xl">
            <form method="POST" action="{{ route('admin.login') }}" class="space-y-6">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-white mb-2">
                        <i class="fas fa-user-tie mr-2"></i>Admin Email
                    </label>
                    <input id="email" name="email" type="email" autocomplete="email" required 
                           value="{{ old('email') }}"
                           class="w-full px-4 py-3 bg-white/10 border border-white/30 rounded-lg text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white/50 focus:border-transparent transition-all"
                           placeholder="admin@printbanner.com">
                    @error('email')
                        <p class="mt-2 text-sm text-red-300">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-white mb-2">
                        <i class="fas fa-key mr-2"></i>Password
                    </label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                           class="w-full px-4 py-3 bg-white/10 border border-white/30 rounded-lg text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white/50 focus:border-transparent transition-all">
                    @error('password')
                        <p class="mt-2 text-sm text-red-300">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox" 
                           class="h-4 w-4 text-white focus:ring-white/50 border-white/30 rounded bg-white/10">
                    <label for="remember" class="ml-2 block text-sm text-white">
                        Keep me signed in
                    </label>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit" 
                            class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-blue-900 bg-white hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-white/50 transition-all">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <i class="fas fa-sign-in-alt text-blue-900 group-hover:text-blue-700"></i>
                        </span>
                        Access Admin Panel
                    </button>
                </div>

                <!-- Customer Login Link -->
                <div class="text-center pt-6 border-t border-white/20">
                    <p class="text-white/80 text-sm">
                        Not an admin?
                        <a href="{{ route('login') }}" class="font-medium text-cyan-300 hover:text-cyan-200 transition-colors">
                            <i class="fas fa-user mr-1"></i>Customer Login
                        </a>
                    </p>
                </div>
            </form>
        </div>

        <!-- Demo Credentials -->
        @if(app()->environment(['local', 'development']))
        <div class="bg-yellow-500/20 border border-yellow-400/50 rounded-lg p-4">
            <div class="text-yellow-100 text-sm">
                <div class="font-semibold mb-2">🔧 Demo Credentials:</div>
                <div>Email: admin@printbanner.com</div>
                <div>Password: admin123</div>
            </div>
        </div>
        @endif
    </div>
</body>
</html>