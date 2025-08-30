<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact Us - {{ config('app.name') }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>* { font-family: 'Inter', sans-serif; }</style>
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
            <h1 class="text-4xl md:text-6xl font-bold text-white mb-6">Contact Us</h1>
            <p class="text-xl text-purple-100 max-w-2xl mx-auto">
                Get in touch with our team for any inquiries, custom requirements, or support. We're here to help!
            </p>
        </div>
    </section>

    <!-- Contact Information & Form -->
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                
                <!-- Contact Information -->
                <div class="lg:col-span-1 space-y-8">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Get In Touch</h2>
                        <p class="text-gray-600 mb-8">
                            Ready to start your next printing project? Our team is standing by to help you create amazing banners and signage.
                        </p>
                    </div>

                    <!-- Contact Details -->
                    <div class="space-y-6">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <div class="flex items-start">
                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                    <i class="fas fa-phone text-blue-600 text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900 mb-2">Phone</h3>
                                    <p class="text-gray-600">+60 3-1234 5678</p>
                                    <p class="text-gray-600">+60 12-345 6789</p>
                                    <p class="text-sm text-gray-500 mt-1">Mon-Fri: 9AM-6PM, Sat: 9AM-1PM</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <div class="flex items-start">
                                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4">
                                    <i class="fas fa-envelope text-green-600 text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900 mb-2">Email</h3>
                                    <p class="text-gray-600">info@printbanner.my</p>
                                    <p class="text-gray-600">orders@printbanner.my</p>
                                    <p class="text-sm text-gray-500 mt-1">We respond within 24 hours</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <div class="flex items-start">
                                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mr-4">
                                    <i class="fab fa-whatsapp text-purple-600 text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900 mb-2">WhatsApp</h3>
                                    <p class="text-gray-600">+60 12-345 6789</p>
                                    <p class="text-sm text-gray-500 mt-1">Fast response for urgent inquiries</p>
                                    <a href="https://wa.me/60123456789" class="inline-flex items-center mt-2 text-purple-600 hover:text-purple-800 font-medium">
                                        <i class="fab fa-whatsapp mr-1"></i>Chat Now
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <div class="flex items-start">
                                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mr-4">
                                    <i class="fas fa-map-marker-alt text-red-600 text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900 mb-2">Office Address</h3>
                                    <p class="text-gray-600">
                                        No. 123, Jalan Printing,<br>
                                        Taman Industri Puchong,<br>
                                        47100 Puchong, Selangor
                                    </p>
                                    <a href="#" class="inline-flex items-center mt-2 text-red-600 hover:text-red-800 font-medium">
                                        <i class="fas fa-directions mr-1"></i>Get Directions
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <h3 class="font-semibold text-gray-900 mb-4">Follow Us</h3>
                        <div class="flex space-x-4">
                            <a href="#" class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white hover:bg-blue-700 transition-colors">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="w-10 h-10 bg-pink-600 rounded-full flex items-center justify-center text-white hover:bg-pink-700 transition-colors">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" class="w-10 h-10 bg-blue-400 rounded-full flex items-center justify-center text-white hover:bg-blue-500 transition-colors">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="w-10 h-10 bg-blue-800 rounded-full flex items-center justify-center text-white hover:bg-blue-900 transition-colors">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Contact Form -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Send us a message</h2>
                        <form class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                                    <input type="text" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600 focus:border-transparent transition-colors">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                                    <input type="email" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600 focus:border-transparent transition-colors">
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                                    <input type="tel" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600 focus:border-transparent transition-colors">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Company</label>
                                    <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600 focus:border-transparent transition-colors">
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Subject *</label>
                                <select required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600 focus:border-transparent transition-colors">
                                    <option value="">Select a subject</option>
                                    <option value="general">General Inquiry</option>
                                    <option value="quote">Request Quote</option>
                                    <option value="custom">Custom Design</option>
                                    <option value="technical">Technical Support</option>
                                    <option value="complaint">Complaint</option>
                                    <option value="partnership">Partnership</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Message *</label>
                                <textarea rows="6" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600 focus:border-transparent transition-colors" placeholder="Please provide as much detail as possible about your requirements..."></textarea>
                            </div>
                            
                            <div>
                                <label class="flex items-start">
                                    <input type="checkbox" class="mt-1 mr-3" required>
                                    <span class="text-sm text-gray-600">
                                        I agree to the <a href="/terms" class="text-purple-600 hover:text-purple-800">Terms of Service</a> and <a href="/privacy" class="text-purple-600 hover:text-purple-800">Privacy Policy</a>. *
                                    </span>
                                </label>
                            </div>
                            
                            <div>
                                <button type="submit" class="w-full px-8 py-4 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-lg font-bold text-lg hover:from-purple-700 hover:to-indigo-700 transition-all">
                                    <i class="fas fa-paper-plane mr-2"></i>
                                    Send Message
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Quick Links -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Before You Contact Us</h2>
                <p class="text-xl text-gray-600">Check out these resources that might answer your questions instantly</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-question-circle text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-gray-900">Frequently Asked Questions</h3>
                    <p class="text-gray-600 mb-6">Common questions about file formats, pricing, delivery, and more</p>
                    <a href="/faq" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-all">
                        <i class="fas fa-external-link-alt mr-2"></i>
                        View FAQ
                    </a>
                </div>
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-book text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-gray-900">User Guide</h3>
                    <p class="text-gray-600 mb-6">Step-by-step guide on how to place orders and prepare artwork</p>
                    <a href="/user-guide" class="inline-flex items-center px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-all">
                        <i class="fas fa-external-link-alt mr-2"></i>
                        Read Guide
                    </a>
                </div>
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-calculator text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-gray-900">Instant Quote</h3>
                    <p class="text-gray-600 mb-6">Get pricing instantly with our online calculator tool</p>
                    <a href="/#pricing" class="inline-flex items-center px-6 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-all">
                        <i class="fas fa-external-link-alt mr-2"></i>
                        Get Quote
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Visit Our Office</h2>
                <p class="text-xl text-gray-600">Located in the heart of Puchong industrial area</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <!-- Placeholder for map - In production, integrate with Google Maps -->
                <div class="h-96 bg-gray-200 flex items-center justify-center">
                    <div class="text-center">
                        <i class="fas fa-map-marker-alt text-4xl text-gray-400 mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-600 mb-2">Interactive Map</h3>
                        <p class="text-gray-500">Google Maps integration will be displayed here</p>
                        <div class="mt-4 space-y-2 text-sm text-gray-600">
                            <p><strong>Address:</strong> No. 123, Jalan Printing, Taman Industri Puchong</p>
                            <p><strong>Postcode:</strong> 47100 Puchong, Selangor</p>
                            <p><strong>Landmarks:</strong> Near IOI Mall Puchong, opposite Shell Station</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-12">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Office Hours</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Monday - Friday</span>
                            <span class="font-semibold">9:00 AM - 6:00 PM</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Saturday</span>
                            <span class="font-semibold">9:00 AM - 1:00 PM</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Sunday</span>
                            <span class="font-semibold text-red-600">Closed</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Public Holidays</span>
                            <span class="font-semibold text-red-600">Closed</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Parking & Accessibility</h3>
                    <ul class="space-y-3">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Free parking available</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Ground floor office</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Wheelchair accessible</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Public transport nearby</span>
                        </li>
                    </ul>
                </div>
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
                    <h3 class="font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="/" class="text-gray-400 hover:text-white transition-colors">Home</a></li>
                        <li><a href="/templates" class="text-gray-400 hover:text-white transition-colors">Templates</a></li>
                        <li><a href="/user-guide" class="text-gray-400 hover:text-white transition-colors">User Guide</a></li>
                        <li><a href="/faq" class="text-gray-400 hover:text-white transition-colors">FAQ</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="font-semibold mb-4">Support</h3>
                    <ul class="space-y-2">
                        <li><a href="/contact" class="text-gray-400 hover:text-white transition-colors">Contact Us</a></li>
                        <li><a href="/company-profile" class="text-gray-400 hover:text-white transition-colors">About Us</a></li>
                        <li><a href="/terms" class="text-gray-400 hover:text-white transition-colors">Terms of Service</a></li>
                        <li><a href="/privacy" class="text-gray-400 hover:text-white transition-colors">Privacy Policy</a></li>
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
</body>
</html>