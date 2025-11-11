<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>E-Governance System</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="font-sans antialiased bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <a href="{{ route('home') }}" class="text-2xl font-bold text-gray-800 flex items-center">
                    <i class="fas fa-landmark mr-2 text-blue-600"></i>
                    E-Governance
                </a>
                <div class="hidden sm:flex sm:items-center sm:ml-6 space-x-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-700 px-3 py-2 font-medium">Dashboard</a>
                        <a href="{{ route('services.index') }}" class="text-gray-500 hover:text-gray-700 px-3 py-2 font-medium">Services</a>
                        <a href="{{ route('service-requests.index') }}" class="text-gray-500 hover:text-gray-700 px-3 py-2 font-medium">My Requests</a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-500 hover:text-gray-700 font-medium">Login</a>
                        <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition font-medium">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-blue-600 to-indigo-700 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 text-center relative z-10">
            <h1 class="text-5xl md:text-6xl font-extrabold text-white mb-6 drop-shadow-lg">
                Digital Government Services
            </h1>
            <p class="text-xl md:text-2xl text-white/90 mb-8 drop-shadow-md max-w-3xl mx-auto">
                Access all government services online - Fast, Secure, and Convenient
            </p>
            @auth
                <div class="flex justify-center gap-4 flex-wrap">
                    <a href="{{ route('services.index') }}" 
                       class="inline-flex items-center px-8 py-4 text-lg font-semibold text-white bg-blue-500 rounded-lg shadow-lg hover:bg-blue-600 transition transform hover:scale-105">
                        <i class="fas fa-search mr-2"></i>
                        Browse Services
                    </a>
                    <a href="{{ route('service-requests.index') }}" 
                       class="inline-flex items-center px-8 py-4 text-lg font-semibold text-blue-600 bg-white rounded-lg shadow-lg hover:bg-gray-50 transition transform hover:scale-105">
                        <i class="fas fa-tasks mr-2"></i>
                        My Applications
                    </a>
                </div>
            @else
                <div class="flex justify-center gap-4 flex-wrap">
                    <a href="{{ route('login') }}" 
                       class="inline-flex items-center px-8 py-4 text-lg font-semibold text-white bg-blue-500 rounded-lg shadow-lg hover:bg-blue-600 transition transform hover:scale-105">
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Login to Get Started
                    </a>
                    <a href="{{ route('register') }}" 
                       class="inline-flex items-center px-8 py-4 text-lg font-semibold text-gray-700 bg-white rounded-lg shadow-lg hover:bg-gray-50 transition transform hover:scale-105">
                        <i class="fas fa-user-plus mr-2"></i>
                        Create Account
                    </a>
                </div>
            @endauth
            
            <!-- Quick Stats -->
            <div class="mt-12 grid grid-cols-2 md:grid-cols-4 gap-6 max-w-4xl mx-auto">
                <div class="bg-white/20 backdrop-blur-sm rounded-lg p-4 text-white">
                    <div class="text-2xl font-bold">{{ \App\Models\Service::where('is_active', true)->count() }}+</div>
                    <div class="text-sm opacity-90">Services Available</div>
                </div>
                <div class="bg-white/20 backdrop-blur-sm rounded-lg p-4 text-white">
                    <div class="text-2xl font-bold">{{ \App\Models\Department::where('is_active', true)->count() }}+</div>
                    <div class="text-sm opacity-90">Departments</div>
                </div>
                <div class="bg-white/20 backdrop-blur-sm rounded-lg p-4 text-white">
                    <div class="text-2xl font-bold">24/7</div>
                    <div class="text-sm opacity-90">Online Access</div>
                </div>
                <div class="bg-white/20 backdrop-blur-sm rounded-lg p-4 text-white">
                    <div class="text-2xl font-bold">100%</div>
                    <div class="text-sm opacity-90">Digital Process</div>
                </div>
            </div>
        </div>
        <div class="absolute inset-0 bg-black/30"></div>
    </section>

    <!-- Services Preview Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Popular Services</h2>
                <p class="text-gray-600 text-lg md:text-xl">Quick access to most requested government services</p>
            </div>

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                @php
                    $popularServices = \App\Models\Service::with('department')
                        ->where('is_active', true)
                        ->take(4)
                        ->get();
                @endphp
                
                @foreach($popularServices as $service)
                <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:border-blue-500 group">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-blue-500 transition-colors">
                        <i class="fas fa-file-alt text-blue-600 group-hover:text-white text-lg"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $service->name }}</h3>
                    <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ Str::limit($service->description, 80) }}</p>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-blue-600 font-medium">{{ $service->department->name }}</span>
                        <span class="text-green-600 font-semibold">${{ number_format($service->fee, 2) }}</span>
                    </div>
                    @auth
                        <a href="{{ route('service-requests.create', $service) }}" 
                           class="mt-4 w-full bg-blue-600 text-white py-2 px-4 rounded-lg text-sm font-medium hover:bg-blue-700 transition block text-center">
                            Apply Now
                        </a>
                    @else
                        <a href="{{ route('login') }}" 
                           class="mt-4 w-full bg-gray-600 text-white py-2 px-4 rounded-lg text-sm font-medium hover:bg-gray-700 transition block text-center">
                            Login to Apply
                        </a>
                    @endauth
                </div>
                @endforeach
            </div>

            <div class="text-center mt-8">
                <a href="{{ route('services.index') }}" 
                   class="inline-flex items-center px-6 py-3 border border-blue-600 text-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition font-medium">
                    View All Services
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">How It Works</h2>
                <p class="text-gray-600 text-lg md:text-xl">Get your government services in 3 simple steps</p>
            </div>

            <div class="grid gap-8 md:grid-cols-3">
                <div class="text-center relative">
                    <div class="w-20 h-20 bg-blue-600 rounded-full flex items-center justify-center text-white text-2xl font-bold mx-auto mb-4 shadow-lg">
                        1
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition">
                        <i class="fas fa-user-plus text-3xl text-blue-600 mb-4"></i>
                        <h3 class="text-xl font-semibold mb-3">Register & Login</h3>
                        <p class="text-gray-600">Create your secure account and verify your identity to access all digital services.</p>
                    </div>
                </div>
                
                <div class="text-center relative">
                    <div class="w-20 h-20 bg-green-600 rounded-full flex items-center justify-center text-white text-2xl font-bold mx-auto mb-4 shadow-lg">
                        2
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition">
                        <i class="fas fa-file-upload text-3xl text-green-600 mb-4"></i>
                        <h3 class="text-xl font-semibold mb-3">Submit Request</h3>
                        <p class="text-gray-600">Choose your service, fill the digital form, and submit with required documents.</p>
                    </div>
                </div>
                
                <div class="text-center relative">
                    <div class="w-20 h-20 bg-purple-600 rounded-full flex items-center justify-center text-white text-2xl font-bold mx-auto mb-4 shadow-lg">
                        3
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition">
                        <i class="fas fa-tasks text-3xl text-purple-600 mb-4"></i>
                        <h3 class="text-xl font-semibold mb-3">Track & Receive</h3>
                        <p class="text-gray-600">Monitor real-time status and receive digital approval or physical delivery.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Departments Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Government Departments</h2>
                <p class="text-gray-600 text-lg md:text-xl">Services from various government departments</p>
            </div>

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                @php
                    $departments = \App\Models\Department::withCount(['services' => function($query) {
                        $query->where('is_active', true);
                    }])->where('is_active', true)->get();
                @endphp
                
                @foreach($departments as $department)
                <div class="bg-gray-50 rounded-xl p-6 text-center hover:bg-blue-50 transition group border-2 border-transparent hover:border-blue-200">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-blue-200 transition">
                        <i class="fas fa-building text-blue-600 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $department->name }}</h3>
                    <p class="text-gray-600 text-sm mb-3">{{ $department->description }}</p>
                    <div class="text-blue-600 font-medium">
                        {{ $department->services_count }} Services
                    </div>
                    @if($department->contact_email)
                        <div class="text-xs text-gray-500 mt-2">
                            <i class="fas fa-envelope mr-1"></i>
                            {{ $department->contact_email }}
                        </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section class="py-16 bg-gradient-to-br from-blue-600 to-indigo-700 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Why Choose E-Governance?</h2>
                <p class="text-blue-100 text-lg">Experience the future of government services</p>
            </div>

            <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-4">
                <div class="text-center">
                    <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-clock text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Save Time</h3>
                    <p class="text-blue-100">No more waiting in long queues</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-shield-alt text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Secure</h3>
                    <p class="text-blue-100">Bank-level security for your data</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-mobile-alt text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Accessible</h3>
                    <p class="text-blue-100">Available 24/7 on any device</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-chart-line text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Transparent</h3>
                    <p class="text-blue-100">Real-time tracking and updates</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">What Citizens Say</h2>
                <p class="text-gray-600 text-lg md:text-xl">Trusted by thousands of users nationwide</p>
            </div>

            <div class="grid gap-8 md:grid-cols-3">
                <div class="bg-gray-50 p-6 rounded-xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-blue-600"></i>
                        </div>
                        <div class="ml-4">
                            <h4 class="font-semibold text-gray-900">Maria Santos</h4>
                            <div class="flex text-yellow-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-700">"Submitted my business registration online and got approved in just 3 days! The tracking feature kept me updated throughout the process."</p>
                </div>
                
                <div class="bg-gray-50 p-6 rounded-xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-green-600"></i>
                        </div>
                        <div class="ml-4">
                            <h4 class="font-semibold text-gray-900">Juan Dela Cruz</h4>
                            <div class="flex text-yellow-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-700">"Renewed my vehicle registration without visiting any office. The digital process saved me hours of waiting time. Highly recommended!"</p>
                </div>
                
                <div class="bg-gray-50 p-6 rounded-xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-purple-600"></i>
                        </div>
                        <div class="ml-4">
                            <h4 class="font-semibold text-gray-900">Ana Lopez</h4>
                            <div class="flex text-yellow-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-700">"The building permit application was so straightforward. Real-time status updates and quick responses from the department made everything smooth."</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Final CTA Section -->
    <section class="py-16 bg-gradient-to-r from-blue-600 to-indigo-700">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Ready to Experience Digital Governance?</h2>
            <p class="text-blue-100 text-lg md:text-xl mb-8">Join thousands of citizens who have simplified their government transactions</p>
            
            @auth
                <div class="flex justify-center gap-4 flex-wrap">
                    <a href="{{ route('services.index') }}" 
                       class="inline-flex items-center px-8 py-4 text-lg font-semibold text-white bg-blue-500 rounded-lg shadow-lg hover:bg-blue-600 transition transform hover:scale-105">
                        <i class="fas fa-rocket mr-2"></i>
                        Explore Services
                    </a>
                    <a href="{{ route('dashboard') }}" 
                       class="inline-flex items-center px-8 py-4 text-lg font-semibold text-blue-600 bg-white rounded-lg shadow-lg hover:bg-gray-50 transition transform hover:scale-105">
                        <i class="fas fa-tachometer-alt mr-2"></i>
                        Go to Dashboard
                    </a>
                </div>
            @else
                <div class="flex justify-center gap-4 flex-wrap">
                    <a href="{{ route('register') }}" 
                       class="inline-flex items-center px-8 py-4 text-lg font-semibold text-white bg-blue-500 rounded-lg shadow-lg hover:bg-blue-600 transition transform hover:scale-105">
                        <i class="fas fa-user-plus mr-2"></i>
                        Get Started Free
                    </a>
                    <a href="{{ route('login') }}" 
                       class="inline-flex items-center px-8 py-4 text-lg font-semibold text-blue-600 bg-white rounded-lg shadow-lg hover:bg-gray-50 transition transform hover:scale-105">
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Existing User
                    </a>
                </div>
            @endauth
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <h4 class="font-bold text-lg mb-4 flex items-center">
                        <i class="fas fa-landmark mr-2 text-blue-400"></i>
                        E-Governance
                    </h4>
                    <p class="text-gray-400">Providing digital access to government services for all citizens with security and efficiency.</p>
                </div>
                <div>
                    <h4 class="font-bold text-lg mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-gray-400 hover:text-white transition">Home</a></li>
                        <li><a href="{{ route('services.index') }}" class="text-gray-400 hover:text-white transition">All Services</a></li>
                        @auth
                            <li><a href="{{ route('dashboard') }}" class="text-gray-400 hover:text-white transition">Dashboard</a></li>
                            <li><a href="{{ route('service-requests.index') }}" class="text-gray-400 hover:text-white transition">My Applications</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="text-gray-400 hover:text-white transition">Login</a></li>
                            <li><a href="{{ route('register') }}" class="text-gray-400 hover:text-white transition">Register</a></li>
                        @endauth
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-lg mb-4">Departments</h4>
                    <ul class="space-y-2">
                        @foreach($departments->take(3) as $department)
                            <li><a href="{{ route('services.index') }}?department={{ $department->id }}" class="text-gray-400 hover:text-white transition">{{ $department->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-lg mb-4">Support</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><i class="fas fa-envelope mr-2"></i> support@egov-system.com</li>
                        <li><i class="fas fa-phone mr-2"></i> +63 912 345 6789</li>
                        <li><i class="fas fa-clock mr-2"></i> 24/7 Online Support</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} E-Governance System. All rights reserved. | Digital Transformation for Better Governance</p>
            </div>
        </div>
    </footer>

    <!-- Add some custom styles -->
    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .hover-scale {
            transition: transform 0.2s ease-in-out;
        }
        .hover-scale:hover {
            transform: scale(1.05);
        }
    </style>
</body>
</html>