<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acrylic Sheet - Premium Printing Solutions</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .premium-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .service-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }
        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        .feature-icon {
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .pricing-card {
            transition: all 0.3s ease;
        }
        .pricing-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg fixed w-full z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="/" class="flex items-center">
                        <i class="fas fa-print text-2xl text-blue-600 mr-3"></i>
                        <span class="font-bold text-xl text-gray-800">PrintPro</span>
                    </a>
                </div>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-4">
                        <a href="/" class="text-gray-600 hover:text-blue-600 px-3 py-2 text-sm font-medium transition-colors">Home</a>
                        <a href="#products" class="text-blue-600 px-3 py-2 text-sm font-medium">Products</a>
                        <a href="#pricing" class="text-gray-600 hover:text-blue-600 px-3 py-2 text-sm font-medium transition-colors">Pricing</a>
                        <a href="#about" class="text-gray-600 hover:text-blue-600 px-3 py-2 text-sm font-medium transition-colors">About</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="premium-gradient text-white py-20 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h1 class="text-5xl md:text-6xl font-bold leading-tight mb-6">
                        Premium <span class="text-yellow-300">Acrylic Sheet</span> Solutions
                    </h1>
                    <p class="text-xl text-gray-200 mb-8 leading-relaxed">
                        High-quality acrylic sheets for professional signage, displays, and custom applications. 
                        Crystal clear transparency with exceptional durability and weather resistance.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#quote" class="bg-yellow-400 text-gray-900 px-8 py-4 rounded-full font-semibold text-lg hover:bg-yellow-300 transition-colors inline-flex items-center justify-center">
                            <i class="fas fa-calculator mr-2"></i>
                            Get Custom Quote
                        </a>
                        <a href="#materials" class="border-2 border-white text-white px-8 py-4 rounded-full font-semibold text-lg hover:bg-white hover:text-gray-900 transition-colors inline-flex items-center justify-center">
                            <i class="fas fa-eye mr-2"></i>
                            View Materials
                        </a>
                    </div>
                </div>
                <div class="flex justify-center">
                    <div class="relative">
                        <div class="w-96 h-96 bg-white bg-opacity-20 rounded-full flex items-center justify-center backdrop-blur-sm">
                            <i class="fas fa-square text-9xl text-white opacity-80"></i>
                        </div>
                        <div class="absolute -top-4 -right-4 w-24 h-24 bg-yellow-400 rounded-full flex items-center justify-center">
                            <i class="fas fa-star text-2xl text-gray-900"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Key Features -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Why Choose Our Acrylic Sheets?</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Premium quality acrylic materials with professional finishing for all your display needs
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="w-20 h-20 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-gem text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Crystal Clear</h3>
                    <p class="text-gray-600">Exceptional optical clarity with 92% light transmission for stunning visual impact.</p>
                </div>
                
                <div class="text-center">
                    <div class="w-20 h-20 bg-gradient-to-r from-green-500 to-teal-600 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-shield-alt text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Weather Resistant</h3>
                    <p class="text-gray-600">UV-stable and weather-resistant for both indoor and outdoor applications.</p>
                </div>
                
                <div class="text-center">
                    <div class="w-20 h-20 bg-gradient-to-r from-orange-500 to-red-600 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-cut text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Precision Cut</h3>
                    <p class="text-gray-600">Laser-cut precision with smooth edges and custom shapes available.</p>
                </div>
                
                <div class="text-center">
                    <div class="w-20 h-20 bg-gradient-to-r from-purple-500 to-pink-600 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-tools text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Easy to Work</h3>
                    <p class="text-gray-600">Easy to drill, cut, and fabricate for custom applications and installations.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Materials & Specifications -->
    <section id="materials" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Available Materials & Specifications</h2>
                <p class="text-xl text-gray-600">Choose from our comprehensive range of acrylic sheet options</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <div class="service-card rounded-2xl p-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Material Types</h3>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                            <div>
                                <h4 class="font-semibold text-gray-900">Cast Acrylic</h4>
                                <p class="text-gray-600">Superior optical clarity, ideal for high-end displays and signage</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                            <div>
                                <h4 class="font-semibold text-gray-900">Extruded Acrylic</h4>
                                <p class="text-gray-600">Cost-effective option for general purpose applications</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                            <div>
                                <h4 class="font-semibold text-gray-900">Colored Acrylic</h4>
                                <p class="text-gray-600">Wide range of colors including translucent and opaque options</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                            <div>
                                <h4 class="font-semibold text-gray-900">Textured Acrylic</h4>
                                <p class="text-gray-600">Special finishes including frosted, textured, and patterned surfaces</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="service-card rounded-2xl p-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Available Sizes & Thicknesses</h3>
                    <div class="space-y-4">
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-2">Standard Sizes:</h4>
                            <div class="grid grid-cols-2 gap-2 text-sm text-gray-600">
                                <span>• 2' x 4' (610 x 1220mm)</span>
                                <span>• 4' x 8' (1220 x 2440mm)</span>
                                <span>• 3' x 6' (915 x 1830mm)</span>
                                <span>• Custom sizes available</span>
                            </div>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-2">Thickness Options:</h4>
                            <div class="grid grid-cols-3 gap-2 text-sm text-gray-600">
                                <span>• 1/8" (3mm)</span>
                                <span>• 1/4" (6mm)</span>
                                <span>• 3/8" (10mm)</span>
                                <span>• 1/2" (12mm)</span>
                                <span>• 3/4" (20mm)</span>
                                <span>• 1" (25mm)</span>
                            </div>
                        </div>
                        <div class="mt-4 p-4 bg-blue-50 rounded-lg">
                            <p class="text-sm text-blue-800">
                                <i class="fas fa-info-circle mr-2"></i>
                                Custom sizes and thicknesses available upon request. Contact us for special requirements.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Applications -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Perfect Applications</h2>
                <p class="text-xl text-gray-600">Versatile acrylic sheets for various professional uses</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="service-card rounded-2xl p-8 text-center">
                    <i class="fas fa-store text-4xl text-blue-600 mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Retail Displays</h3>
                    <p class="text-gray-600">Point-of-sale displays, product showcases, and retail signage</p>
                </div>
                
                <div class="service-card rounded-2xl p-8 text-center">
                    <i class="fas fa-building text-4xl text-green-600 mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Office Partitions</h3>
                    <p class="text-gray-600">Modern office dividers, privacy screens, and workspace solutions</p>
                </div>
                
                <div class="service-card rounded-2xl p-8 text-center">
                    <i class="fas fa-paint-brush text-4xl text-purple-600 mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Art & Design</h3>
                    <p class="text-gray-600">Picture frames, art displays, and creative design projects</p>
                </div>
                
                <div class="service-card rounded-2xl p-8 text-center">
                    <i class="fas fa-home text-4xl text-orange-600 mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Home Improvement</h3>
                    <p class="text-gray-600">Shower screens, cabinet doors, and decorative panels</p>
                </div>
                
                <div class="service-card rounded-2xl p-8 text-center">
                    <i class="fas fa-industry text-4xl text-red-600 mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Industrial Use</h3>
                    <p class="text-gray-600">Machine guards, protective covers, and industrial applications</p>
                </div>
                
                <div class="service-card rounded-2xl p-8 text-center">
                    <i class="fas fa-sign text-4xl text-teal-600 mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Outdoor Signage</h3>
                    <p class="text-gray-600">Weather-resistant signs, menu boards, and directional displays</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing -->
    <section id="pricing" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Competitive Pricing</h2>
                <p class="text-xl text-gray-600">Transparent pricing for all acrylic sheet types and sizes</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="pricing-card bg-white rounded-2xl p-8 shadow-lg">
                    <div class="text-center mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Basic Clear</h3>
                        <p class="text-gray-600 mb-4">Extruded acrylic sheets</p>
                        <div class="text-4xl font-bold text-blue-600 mb-2">From $15</div>
                        <p class="text-gray-500">per square foot</p>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span class="text-gray-700">Standard clear acrylic</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span class="text-gray-700">1/8" to 1/2" thickness</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span class="text-gray-700">Standard sizes only</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span class="text-gray-700">Basic edge finishing</span>
                        </li>
                    </ul>
                    <button class="w-full bg-blue-600 text-white py-3 rounded-full font-semibold hover:bg-blue-700 transition-colors">
                        Get Quote
                    </button>
                </div>

                <div class="pricing-card bg-gradient-to-b from-blue-600 to-purple-700 rounded-2xl p-8 shadow-xl transform scale-105">
                    <div class="text-center mb-8">
                        <div class="bg-yellow-400 text-gray-900 px-4 py-1 rounded-full text-sm font-semibold inline-block mb-4">
                            MOST POPULAR
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-2">Premium Cast</h3>
                        <p class="text-blue-100 mb-4">High-quality cast acrylic</p>
                        <div class="text-4xl font-bold text-white mb-2">From $25</div>
                        <p class="text-blue-200">per square foot</p>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center">
                            <i class="fas fa-check text-yellow-400 mr-3"></i>
                            <span class="text-white">Superior optical clarity</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-yellow-400 mr-3"></i>
                            <span class="text-white">All thickness options</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-yellow-400 mr-3"></i>
                            <span class="text-white">Custom sizes available</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-yellow-400 mr-3"></i>
                            <span class="text-white">Polished edge finishing</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-yellow-400 mr-3"></i>
                            <span class="text-white">UV protection included</span>
                        </li>
                    </ul>
                    <button class="w-full bg-yellow-400 text-gray-900 py-3 rounded-full font-semibold hover:bg-yellow-300 transition-colors">
                        Get Quote
                    </button>
                </div>

                <div class="pricing-card bg-white rounded-2xl p-8 shadow-lg">
                    <div class="text-center mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Custom Pro</h3>
                        <p class="text-gray-600 mb-4">Specialized & colored options</p>
                        <div class="text-4xl font-bold text-purple-600 mb-2">From $35</div>
                        <p class="text-gray-500">per square foot</p>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span class="text-gray-700">Colored & textured options</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span class="text-gray-700">Any size, any thickness</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span class="text-gray-700">Custom shapes & cuts</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span class="text-gray-700">Premium edge work</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span class="text-gray-700">Special treatments available</span>
                        </li>
                    </ul>
                    <button class="w-full bg-purple-600 text-white py-3 rounded-full font-semibold hover:bg-purple-700 transition-colors">
                        Get Quote
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Quote Form -->
    <section id="quote" class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Get Your Custom Quote</h2>
                <p class="text-xl text-gray-600">Tell us about your acrylic sheet requirements and get a detailed quote</p>
            </div>

            <form class="service-card rounded-2xl p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                        <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                        <input type="email" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                        <input type="tel" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Company (Optional)</label>
                        <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Material Type</label>
                        <select class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option>Cast Acrylic</option>
                            <option>Extruded Acrylic</option>
                            <option>Colored Acrylic</option>
                            <option>Textured Acrylic</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Thickness</label>
                        <select class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option>1/8" (3mm)</option>
                            <option>1/4" (6mm)</option>
                            <option>3/8" (10mm)</option>
                            <option>1/2" (12mm)</option>
                            <option>3/4" (20mm)</option>
                            <option>1" (25mm)</option>
                            <option>Custom thickness</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Quantity</label>
                        <input type="number" min="1" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="1">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Length (mm or inches)</label>
                        <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="e.g., 1220mm or 48 inches">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Width (mm or inches)</label>
                        <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="e.g., 2440mm or 96 inches">
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Additional Requirements</label>
                    <textarea rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Please specify any special requirements such as edge finishing, drilling holes, custom cuts, colors, or delivery preferences..."></textarea>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Intended Application</label>
                    <select class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option>Select application...</option>
                        <option>Retail Display</option>
                        <option>Office Partition</option>
                        <option>Art & Design</option>
                        <option>Home Improvement</option>
                        <option>Industrial Use</option>
                        <option>Outdoor Signage</option>
                        <option>Other</option>
                    </select>
                </div>

                <div class="text-center">
                    <button type="submit" class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-12 py-4 rounded-full text-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition-all transform hover:scale-105">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Request Custom Quote
                    </button>
                    <p class="text-sm text-gray-600 mt-4">We'll respond within 24 hours with your detailed quote</p>
                </div>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center mb-4">
                        <i class="fas fa-print text-2xl text-blue-400 mr-3"></i>
                        <span class="font-bold text-xl">PrintPro</span>
                    </div>
                    <p class="text-gray-400">Premium printing and display solutions for your business needs.</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Products</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="/products/inkjet-printing" class="hover:text-white transition-colors">Inkjet Printing</a></li>
                        <li><a href="/products/mounting" class="hover:text-white transition-colors">Mounting</a></li>
                        <li><a href="/products/display-system" class="hover:text-white transition-colors">Display System</a></li>
                        <li><a href="/products/acrylic-sheet" class="hover:text-white transition-colors">Acrylic Sheet</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Support</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="/user-guide" class="hover:text-white transition-colors">User Guide</a></li>
                        <li><a href="/templates" class="hover:text-white transition-colors">Templates</a></li>
                        <li><a href="/contact" class="hover:text-white transition-colors">Contact Us</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">FAQ</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Contact Info</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><i class="fas fa-phone mr-2"></i>+60 12-345 6789</li>
                        <li><i class="fas fa-envelope mr-2"></i>info@printpro.com</li>
                        <li><i class="fas fa-map-marker-alt mr-2"></i>Kuala Lumpur, Malaysia</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2024 PrintPro. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Form submission
        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Thank you for your quote request! We will contact you within 24 hours.');
        });
    </script>
</body>
</html>