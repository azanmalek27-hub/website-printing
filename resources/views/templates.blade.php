<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Templates - {{ config('app.name') }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * { font-family: 'Inter', sans-serif; }
        .template-hover {
            transition: all 0.3s ease;
        }
        .template-hover:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-6">
                <a href="/" class="flex items-center space-x-4 hover:opacity-80 transition-opacity">
                    <i class="fas fa-print text-2xl text-purple-600"></i>
                    <span class="text-2xl font-bold text-gray-900">PrintBanner</span>
                </a>
                <nav class="hidden md:flex space-x-8">
                    <a href="/" class="text-gray-600 hover:text-purple-600 transition-colors">Home</a>
                    <a href="/#services" class="text-gray-600 hover:text-purple-600 transition-colors">Products</a>
                    <a href="/#pricing" class="text-gray-600 hover:text-purple-600 transition-colors">Pricing</a>
                    <a href="/#about" class="text-gray-600 hover:text-purple-600 transition-colors">About</a>
                </nav>
                <div class="flex space-x-4">
                    <a href="/login" class="px-4 py-2 text-purple-600 border border-purple-600 rounded-lg hover:bg-purple-600 hover:text-white transition-all">Login</a>
                    <a href="/register" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-all">Get Started</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-purple-600 to-indigo-600 py-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-6xl font-bold text-white mb-6">Professional Templates</h1>
            <p class="text-xl text-purple-100 max-w-2xl mx-auto mb-8">
                Ready-to-use templates designed by professionals for various industries. Customize and order in minutes!
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <div class="bg-white bg-opacity-20 backdrop-blur-sm rounded-full px-4 py-2 text-white">
                    <i class="fas fa-check mr-2"></i>125+ Templates
                </div>
                <div class="bg-white bg-opacity-20 backdrop-blur-sm rounded-full px-4 py-2 text-white">
                    <i class="fas fa-palette mr-2"></i>Fully Customizable
                </div>
                <div class="bg-white bg-opacity-20 backdrop-blur-sm rounded-full px-4 py-2 text-white">
                    <i class="fas fa-download mr-2"></i>Instant Download
                </div>
            </div>
        </div>
    </section>

    <!-- Filter Tabs -->
    <section class="py-8 bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap justify-center gap-4">
                <button class="filter-btn active px-6 py-3 rounded-full font-semibold transition-all" data-filter="all">All Templates</button>
                <button class="filter-btn px-6 py-3 rounded-full font-semibold transition-all" data-filter="business">Business</button>
                <button class="filter-btn px-6 py-3 rounded-full font-semibold transition-all" data-filter="events">Events</button>
                <button class="filter-btn px-6 py-3 rounded-full font-semibold transition-all" data-filter="food">Food & Drink</button>
                <button class="filter-btn px-6 py-3 rounded-full font-semibold transition-all" data-filter="realestate">Real Estate</button>
                <button class="filter-btn px-6 py-3 rounded-full font-semibold transition-all" data-filter="healthcare">Healthcare</button>
                <button class="filter-btn px-6 py-3 rounded-full font-semibold transition-all" data-filter="education">Education</button>
            </div>
        </div>
    </section>

    <!-- Templates Grid -->
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div id="templates-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                
                <!-- Business Templates -->
                <div class="template-item template-hover bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden" data-category="business">
                    <div class="aspect-video bg-gradient-to-br from-blue-400 to-purple-600 flex items-center justify-center">
                        <i class="fas fa-store text-white text-4xl"></i>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Business</span>
                            <span class="text-yellow-500"><i class="fas fa-star"></i> 4.9</span>
                        </div>
                        <h3 class="text-lg font-bold mb-2">Corporate Business Banner</h3>
                        <p class="text-gray-600 text-sm mb-4">Professional corporate banner for business promotions</p>
                        <button class="w-full px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-all">
                            <i class="fas fa-eye mr-2"></i>Preview & Use
                        </button>
                    </div>
                </div>

                <div class="template-item template-hover bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden" data-category="business">
                    <div class="aspect-video bg-gradient-to-br from-green-400 to-blue-500 flex items-center justify-center">
                        <i class="fas fa-chart-line text-white text-4xl"></i>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Business</span>
                            <span class="text-yellow-500"><i class="fas fa-star"></i> 4.8</span>
                        </div>
                        <h3 class="text-lg font-bold mb-2">Sales & Marketing</h3>
                        <p class="text-gray-600 text-sm mb-4">Perfect for sales campaigns and marketing events</p>
                        <button class="w-full px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-all">
                            <i class="fas fa-eye mr-2"></i>Preview & Use
                        </button>
                    </div>
                </div>

                <!-- Event Templates -->
                <div class="template-item template-hover bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden" data-category="events">
                    <div class="aspect-video bg-gradient-to-br from-red-400 to-pink-600 flex items-center justify-center">
                        <i class="fas fa-birthday-cake text-white text-4xl"></i>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Events</span>
                            <span class="text-yellow-500"><i class="fas fa-star"></i> 4.9</span>
                        </div>
                        <h3 class="text-lg font-bold mb-2">Birthday Celebration</h3>
                        <p class="text-gray-600 text-sm mb-4">Colorful birthday party banner design</p>
                        <button class="w-full px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-all">
                            <i class="fas fa-eye mr-2"></i>Preview & Use
                        </button>
                    </div>
                </div>

                <div class="template-item template-hover bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden" data-category="events">
                    <div class="aspect-video bg-gradient-to-br from-purple-400 to-pink-500 flex items-center justify-center">
                        <i class="fas fa-heart text-white text-4xl"></i>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Events</span>
                            <span class="text-yellow-500"><i class="fas fa-star"></i> 4.7</span>
                        </div>
                        <h3 class="text-lg font-bold mb-2">Wedding Banner</h3>
                        <p class="text-gray-600 text-sm mb-4">Elegant wedding celebration banner</p>
                        <button class="w-full px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-all">
                            <i class="fas fa-eye mr-2"></i>Preview & Use
                        </button>
                    </div>
                </div>

                <!-- Food & Drink Templates -->
                <div class="template-item template-hover bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden" data-category="food">
                    <div class="aspect-video bg-gradient-to-br from-yellow-400 to-orange-500 flex items-center justify-center">
                        <i class="fas fa-utensils text-white text-4xl"></i>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="bg-yellow-100 text-yellow-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Food</span>
                            <span class="text-yellow-500"><i class="fas fa-star"></i> 4.8</span>
                        </div>
                        <h3 class="text-lg font-bold mb-2">Restaurant Menu</h3>
                        <p class="text-gray-600 text-sm mb-4">Delicious food menu banner design</p>
                        <button class="w-full px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-all">
                            <i class="fas fa-eye mr-2"></i>Preview & Use
                        </button>
                    </div>
                </div>

                <div class="template-item template-hover bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden" data-category="food">
                    <div class="aspect-video bg-gradient-to-br from-orange-400 to-red-500 flex items-center justify-center">
                        <i class="fas fa-coffee text-white text-4xl"></i>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="bg-yellow-100 text-yellow-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Food</span>
                            <span class="text-yellow-500"><i class="fas fa-star"></i> 4.6</span>
                        </div>
                        <h3 class="text-lg font-bold mb-2">Coffee Shop Banner</h3>
                        <p class="text-gray-600 text-sm mb-4">Cozy coffee shop promotional banner</p>
                        <button class="w-full px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-all">
                            <i class="fas fa-eye mr-2"></i>Preview & Use
                        </button>
                    </div>
                </div>

                <!-- Real Estate Templates -->
                <div class="template-item template-hover bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden" data-category="realestate">
                    <div class="aspect-video bg-gradient-to-br from-green-500 to-teal-600 flex items-center justify-center">
                        <i class="fas fa-home text-white text-4xl"></i>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Real Estate</span>
                            <span class="text-yellow-500"><i class="fas fa-star"></i> 4.9</span>
                        </div>
                        <h3 class="text-lg font-bold mb-2">Property For Sale</h3>
                        <p class="text-gray-600 text-sm mb-4">Professional property listing banner</p>
                        <button class="w-full px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-all">
                            <i class="fas fa-eye mr-2"></i>Preview & Use
                        </button>
                    </div>
                </div>

                <div class="template-item template-hover bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden" data-category="realestate">
                    <div class="aspect-video bg-gradient-to-br from-teal-400 to-blue-600 flex items-center justify-center">
                        <i class="fas fa-key text-white text-4xl"></i>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Real Estate</span>
                            <span class="text-yellow-500"><i class="fas fa-star"></i> 4.7</span>
                        </div>
                        <h3 class="text-lg font-bold mb-2">Property Rental</h3>
                        <p class="text-gray-600 text-sm mb-4">Attractive rental property banner</p>
                        <button class="w-full px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-all">
                            <i class="fas fa-eye mr-2"></i>Preview & Use
                        </button>
                    </div>
                </div>

                <!-- Healthcare Templates -->
                <div class="template-item template-hover bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden" data-category="healthcare">
                    <div class="aspect-video bg-gradient-to-br from-blue-400 to-cyan-500 flex items-center justify-center">
                        <i class="fas fa-user-md text-white text-4xl"></i>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Healthcare</span>
                            <span class="text-yellow-500"><i class="fas fa-star"></i> 4.8</span>
                        </div>
                        <h3 class="text-lg font-bold mb-2">Medical Clinic</h3>
                        <p class="text-gray-600 text-sm mb-4">Professional medical services banner</p>
                        <button class="w-full px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-all">
                            <i class="fas fa-eye mr-2"></i>Preview & Use
                        </button>
                    </div>
                </div>

                <!-- Education Templates -->
                <div class="template-item template-hover bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden" data-category="education">
                    <div class="aspect-video bg-gradient-to-br from-indigo-400 to-purple-600 flex items-center justify-center">
                        <i class="fas fa-graduation-cap text-white text-4xl"></i>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="bg-indigo-100 text-indigo-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Education</span>
                            <span class="text-yellow-500"><i class="fas fa-star"></i> 4.9</span>
                        </div>
                        <h3 class="text-lg font-bold mb-2">School Enrollment</h3>
                        <p class="text-gray-600 text-sm mb-4">Educational institution banner</p>
                        <button class="w-full px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-all">
                            <i class="fas fa-eye mr-2"></i>Preview & Use
                        </button>
                    </div>
                </div>
            </div>

            <!-- Load More Button -->
            <div class="text-center mt-12">
                <button class="px-8 py-4 border-2 border-purple-600 text-purple-600 rounded-xl font-bold text-lg hover:bg-purple-600 hover:text-white transition-all">
                    <i class="fas fa-plus mr-2"></i>Load More Templates
                </button>
            </div>
        </div>
    </section>

    <!-- Custom Design CTA -->
    <section class="py-20 bg-gradient-to-r from-purple-600 to-indigo-600">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Need a Custom Design?</h2>
            <p class="text-xl text-purple-100 mb-8">
                Our professional design team can create unique banners tailored to your specific needs and brand identity.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/contact" class="px-8 py-4 bg-white text-purple-600 rounded-xl font-bold text-lg hover:bg-gray-100 transition-all">
                    <i class="fas fa-paint-brush mr-2"></i>
                    Request Custom Design
                </a>
                <a href="/user-guide" class="px-8 py-4 border-2 border-white text-white rounded-xl font-bold text-lg hover:bg-white hover:text-purple-600 transition-all">
                    <i class="fas fa-book mr-2"></i>
                    Design Guidelines
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <a href="/" class="flex items-center space-x-3 mb-4 hover:opacity-80 transition-opacity">
                        <i class="fas fa-print text-2xl text-purple-400"></i>
                        <span class="text-xl font-bold">PrintBanner</span>
                    </a>
                    <p class="text-gray-400">Professional printing services for all your business needs.</p>
                </div>
                
                <div>
                    <h3 class="font-semibold mb-4">Template Categories</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Business</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Events</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Food & Drink</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Real Estate</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="font-semibold mb-4">Support</h3>
                    <ul class="space-y-2">
                        <li><a href="/user-guide" class="text-gray-400 hover:text-white transition-colors">User Guide</a></li>
                        <li><a href="/faq" class="text-gray-400 hover:text-white transition-colors">FAQ</a></li>
                        <li><a href="/contact" class="text-gray-400 hover:text-white transition-colors">Contact Us</a></li>
                        <li><a href="/company-profile" class="text-gray-400 hover:text-white transition-colors">About Us</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="font-semibold mb-4">Contact Info</h3>
                    <div class="space-y-2 text-gray-400">
                        <p><i class="fas fa-phone mr-2"></i>+60 3-1234 5678</p>
                        <p><i class="fas fa-envelope mr-2"></i>info@printbanner.my</p>
                        <p><i class="fas fa-map-marker-alt mr-2"></i>Puchong, Selangor</p>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} PrintBanner. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Filter functionality
        document.addEventListener('DOMContentLoaded', function() {
            const filterButtons = document.querySelectorAll('.filter-btn');
            const templateItems = document.querySelectorAll('.template-item');

            // Style filter buttons
            filterButtons.forEach(btn => {
                btn.classList.add('bg-gray-100', 'text-gray-600', 'hover:bg-purple-100', 'hover:text-purple-600');
                if (btn.classList.contains('active')) {
                    btn.classList.remove('bg-gray-100', 'text-gray-600');
                    btn.classList.add('bg-purple-600', 'text-white');
                }
            });

            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const filter = this.getAttribute('data-filter');

                    // Update active button
                    filterButtons.forEach(btn => {
                        btn.classList.remove('active', 'bg-purple-600', 'text-white');
                        btn.classList.add('bg-gray-100', 'text-gray-600');
                    });
                    this.classList.add('active', 'bg-purple-600', 'text-white');
                    this.classList.remove('bg-gray-100', 'text-gray-600');

                    // Filter templates
                    templateItems.forEach(item => {
                        if (filter === 'all' || item.getAttribute('data-category') === filter) {
                            item.style.display = 'block';
                            setTimeout(() => {
                                item.style.opacity = '1';
                                item.style.transform = 'scale(1)';
                            }, 50);
                        } else {
                            item.style.opacity = '0';
                            item.style.transform = 'scale(0.8)';
                            setTimeout(() => {
                                item.style.display = 'none';
                            }, 300);
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>