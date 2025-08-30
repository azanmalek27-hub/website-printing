<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Account - {{ config('app.name') }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        * { font-family: 'Inter', sans-serif; }
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
        }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl w-full space-y-8">
        <!-- Header -->
        <div class="text-center">
            <a href="/" class="inline-flex items-center space-x-2 text-white hover:text-gray-200 transition-colors mb-8">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Home</span>
            </a>
            <a href="/" class="flex items-center justify-center space-x-3 mb-8 hover:opacity-80 transition-opacity">
                <i class="fas fa-print text-3xl text-white"></i>
                <h1 class="text-3xl font-bold text-white">PrintBanner</h1>
            </a>
            <h2 class="text-2xl font-bold text-white mb-2">Create Your Account</h2>
            <p class="text-white opacity-80">Join thousands of satisfied customers</p>
        </div>

        <!-- Registration Form -->
        <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-2xl p-8 shadow-2xl">
            <form method="POST" action="{{ route('register') }}" class="space-y-6">
                @csrf

                <!-- Name & Email Row -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-white mb-2">
                            <i class="fas fa-user mr-2"></i>Full Name *
                        </label>
                        <input id="name" name="name" type="text" required 
                               value="{{ old('name') }}"
                               class="w-full px-4 py-3 bg-white/10 border border-white/30 rounded-lg text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white/50 focus:border-transparent transition-all">
                        @error('name')
                            <p class="mt-2 text-sm text-red-300">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-white mb-2">
                            <i class="fas fa-envelope mr-2"></i>Email Address *
                        </label>
                        <input id="email" name="email" type="email" required 
                               value="{{ old('email') }}"
                               class="w-full px-4 py-3 bg-white/10 border border-white/30 rounded-lg text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white/50 focus:border-transparent transition-all">
                        @error('email')
                            <p class="mt-2 text-sm text-red-300">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Phone & Company Row -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="phone" class="block text-sm font-medium text-white mb-2">
                            <i class="fas fa-phone mr-2"></i>Phone Number
                        </label>
                        <input id="phone" name="phone" type="text" 
                               value="{{ old('phone') }}"
                               placeholder="+60123456789"
                               class="w-full px-4 py-3 bg-white/10 border border-white/30 rounded-lg text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white/50 focus:border-transparent transition-all">
                        @error('phone')
                            <p class="mt-2 text-sm text-red-300">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="company" class="block text-sm font-medium text-white mb-2">
                            <i class="fas fa-building mr-2"></i>Company (Optional)
                        </label>
                        <input id="company" name="company" type="text" 
                               value="{{ old('company') }}"
                               placeholder="Your company name"
                               class="w-full px-4 py-3 bg-white/10 border border-white/30 rounded-lg text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white/50 focus:border-transparent transition-all">
                        @error('company')
                            <p class="mt-2 text-sm text-red-300">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Address -->
                <div>
                    <label for="address" class="block text-sm font-medium text-white mb-2">
                        <i class="fas fa-map-marker-alt mr-2"></i>Address (Optional)
                    </label>
                    <textarea id="address" name="address" rows="3"
                              placeholder="Your full address for delivery"
                              class="w-full px-4 py-3 bg-white/10 border border-white/30 rounded-lg text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white/50 focus:border-transparent transition-all">{{ old('address') }}</textarea>
                    @error('address')
                        <p class="mt-2 text-sm text-red-300">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Row -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="password" class="block text-sm font-medium text-white mb-2">
                            <i class="fas fa-lock mr-2"></i>Password *
                        </label>
                        <input id="password" name="password" type="password" required
                               class="w-full px-4 py-3 bg-white/10 border border-white/30 rounded-lg text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white/50 focus:border-transparent transition-all">
                        @error('password')
                            <p class="mt-2 text-sm text-red-300">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-white mb-2">
                            <i class="fas fa-lock mr-2"></i>Confirm Password *
                        </label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required
                               class="w-full px-4 py-3 bg-white/10 border border-white/30 rounded-lg text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white/50 focus:border-transparent transition-all">
                    </div>
                </div>

                <!-- Terms & Conditions -->
                <div class="flex items-start">
                    <input id="terms" name="terms" type="checkbox" required
                           class="mt-1 h-4 w-4 text-white focus:ring-white/50 border-white/30 rounded bg-white/10">
                    <label for="terms" class="ml-3 text-sm text-white">
                        I agree to the <a href="#" class="text-yellow-300 hover:text-yellow-200 underline">Terms and Conditions</a> 
                        and <a href="#" class="text-yellow-300 hover:text-yellow-200 underline">Privacy Policy</a>
                    </label>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit" 
                            class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-purple-600 bg-white hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-white/50 transition-all">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <i class="fas fa-user-plus text-purple-600 group-hover:text-purple-500"></i>
                        </span>
                        Create Account
                    </button>
                </div>

                <!-- Login Link -->
                <div class="text-center">
                    <p class="text-white">
                        Already have an account?
                        <a href="{{ route('login') }}" class="font-medium text-yellow-300 hover:text-yellow-200 transition-colors">
                            Sign In
                        </a>
                    </p>
                </div>
            </form>
        </div>

        <!-- Benefits -->
        <div class="bg-white/5 backdrop-blur-lg border border-white/10 rounded-2xl p-6">
            <h3 class="text-white font-semibold mb-4 text-center">Why Join PrintBanner?</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-white/90">
                <div class="text-center">
                    <i class="fas fa-percentage text-2xl text-yellow-300 mb-2 block"></i>
                    <div>Member Discounts</div>
                </div>
                <div class="text-center">
                    <i class="fas fa-history text-2xl text-green-300 mb-2 block"></i>
                    <div>Order History</div>
                </div>
                <div class="text-center">
                    <i class="fas fa-bell text-2xl text-blue-300 mb-2 block"></i>
                    <div>Status Updates</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>