@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden bg-gradient-to-r from-blue-600 to-purple-600 text-white py-24">
    <div class="absolute inset-0 bg-black/20"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-5xl lg:text-7xl font-bold mb-6">About WGHotel</h1>
        <p class="text-xl lg:text-2xl mb-8 text-blue-100 max-w-3xl mx-auto">
            Discover the story behind Jakarta's premier luxury hotel destination
        </p>
    </div>
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 120" class="w-full h-12 fill-white">
            <path d="M0,32L48,37.3C96,43,192,53,288,58.7C384,64,480,64,576,58.7C672,53,768,43,864,48C960,53,1056,75,1152,80C1248,85,1344,75,1392,69.3L1440,64L1440,120L1392,120C1344,120,1248,120,1152,120C1056,120,960,120,864,120C768,120,672,120,576,120C480,120,384,120,288,120C192,120,96,120,48,120L0,120Z"></path>
        </svg>
    </div>
</section>

<!-- Main Content -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <!-- Our Story -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-20">
        <div>
            <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6">Our Story</h2>
            <p class="text-lg text-gray-600 mb-6">
                Founded in 2024, WGHotel emerged from a vision to create a sanctuary of luxury and comfort in the bustling heart of Jakarta.
                What started as a dream has evolved into Jakarta's most sought-after hospitality destination.
            </p>
            <p class="text-lg text-gray-600 mb-6">
                Our journey began with a simple belief: that every guest deserves an extraordinary experience.
                From our meticulously designed rooms to our personalized service, every detail is crafted to exceed expectations.
            </p>
            <div class="bg-gradient-to-r from-blue-50 to-purple-50 p-6 rounded-xl">
                <p class="text-gray-700 italic">
                    "Hospitality is not just about providing a place to stay, it's about creating memories that last a lifetime."
                </p>
                <p class="text-sm text-gray-500 mt-2">- WGHotel Founders</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <div class="grid grid-cols-2 gap-6">
                <div class="text-center">
                    <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i data-lucide="calendar" class="w-8 h-8 text-white"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-1">Founded</h3>
                    <p class="text-2xl font-bold text-blue-600">2024</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-teal-500 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i data-lucide="users" class="w-8 h-8 text-white"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-1">Happy Guests</h3>
                    <p class="text-2xl font-bold text-green-600">10K+</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i data-lucide="home" class="w-8 h-8 text-white"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-1">Rooms</h3>
                    <p class="text-2xl font-bold text-purple-600">50+</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-gradient-to-r from-orange-500 to-red-500 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i data-lucide="star" class="w-8 h-8 text-white"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-1">Rating</h3>
                    <p class="text-2xl font-bold text-orange-600">4.9</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Video Section -->
    <div class="mb-20">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Experience WGHotel</h2>
            <p class="text-xl text-gray-600">Take a virtual tour of our luxurious facilities and accommodations</p>
        </div>
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="aspect-w-16 aspect-h-9">
                <iframe
                    src="https://www.youtube.com/embed/5VGgHlyTtpA"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen
                    class="w-full h-full min-h-[400px]">
                </iframe>
            </div>
        </div>
    </div>

    <!-- Mission & Vision -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-20">
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center mb-6">
                <i data-lucide="target" class="w-8 h-8 text-white"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Our Mission</h3>
            <p class="text-gray-600 mb-6">
                To provide unparalleled luxury hospitality experiences that create lasting memories for our guests.
                We are committed to excellence in every aspect of our service, from the moment you arrive until you depart.
            </p>
            <ul class="space-y-3">
                <li class="flex items-start">
                    <i data-lucide="check-circle" class="w-5 h-5 mr-3 mt-0.5 text-green-500"></i>
                    <span class="text-gray-700">Deliver exceptional personalized service</span>
                </li>
                <li class="flex items-start">
                    <i data-lucide="check-circle" class="w-5 h-5 mr-3 mt-0.5 text-green-500"></i>
                    <span class="text-gray-700">Maintain the highest standards of luxury</span>
                </li>
                <li class="flex items-start">
                    <i data-lucide="check-circle" class="w-5 h-5 mr-3 mt-0.5 text-green-500"></i>
                    <span class="text-gray-700">Contribute positively to our community</span>
                </li>
            </ul>
        </div>

        <div class="bg-white rounded-2xl shadow-xl p-8">
            <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center mb-6">
                <i data-lucide="eye" class="w-8 h-8 text-white"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Our Vision</h3>
            <p class="text-gray-600 mb-6">
                To be Jakarta's premier luxury hotel, recognized globally for our commitment to excellence,
                innovation, and creating unforgettable experiences that set new standards in hospitality.
            </p>
            <div class="bg-gradient-to-r from-purple-50 to-pink-50 p-4 rounded-lg">
                <p class="text-sm text-gray-700 italic">
                    "We don't just accommodate guests, we create experiences that become cherished memories."
                </p>
            </div>
        </div>
    </div>

    <!-- Facilities -->
    <div class="bg-white rounded-2xl shadow-xl p-8 mb-20">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Hotel Facilities</h2>
            <p class="text-xl text-gray-600">Experience world-class amenities designed for your comfort</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center group">
                <div class="w-20 h-20 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                    <i data-lucide="wifi" class="w-10 h-10 text-white"></i>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">Free High-Speed WiFi</h3>
                <p class="text-gray-600 text-sm">Stay connected throughout your stay</p>
            </div>

            <div class="text-center group">
                <div class="w-20 h-20 bg-gradient-to-r from-green-500 to-teal-500 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                    <i data-lucide="utensils" class="w-10 h-10 text-white"></i>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">Fine Dining Restaurant</h3>
                <p class="text-gray-600 text-sm">International and local cuisine</p>
            </div>

            <div class="text-center group">
                <div class="w-20 h-20 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                    <i data-lucide="sparkles" class="w-10 h-10 text-white"></i>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">Spa & Wellness</h3>
                <p class="text-gray-600 text-sm">Relaxing treatments and massages</p>
            </div>

            <div class="text-center group">
                <div class="w-20 h-20 bg-gradient-to-r from-orange-500 to-red-500 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                    <i data-lucide="dumbbell" class="w-10 h-10 text-white"></i>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">Fitness Center</h3>
                <p class="text-gray-600 text-sm">State-of-the-art gym equipment</p>
            </div>

            <div class="text-center group">
                <div class="w-20 h-20 bg-gradient-to-r from-cyan-500 to-blue-500 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                    <i data-lucide="car" class="w-10 h-10 text-white"></i>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">Valet Parking</h3>
                <p class="text-gray-600 text-sm">Secure parking services</p>
            </div>

            <div class="text-center group">
                <div class="w-20 h-20 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                    <i data-lucide="briefcase" class="w-10 h-10 text-white"></i>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">Business Center</h3>
                <p class="text-gray-600 text-sm">Meeting rooms and facilities</p>
            </div>

            <div class="text-center group">
                <div class="w-20 h-20 bg-gradient-to-r from-pink-500 to-rose-500 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                    <i data-lucide="waves" class="w-10 h-10 text-white"></i>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">Swimming Pool</h3>
                <p class="text-gray-600 text-sm">Rooftop infinity pool</p>
            </div>

            <div class="text-center group">
                <div class="w-20 h-20 bg-gradient-to-r from-emerald-500 to-green-500 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                    <i data-lucide="concierge-bell" class="w-8 h-8 text-white"></i>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">24/7 Concierge</h3>
                <p class="text-gray-600 text-sm">Round-the-clock assistance</p>
            </div>
        </div>
    </div>

    <!-- Contact Information -->
    <div class="bg-gradient-to-r from-gray-50 to-blue-50 rounded-2xl p-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Visit Us</h2>
            <p class="text-xl text-gray-600">Located in the heart of Jakarta's business district</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="bg-white rounded-xl p-6 text-center shadow-lg">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="map-pin" class="w-8 h-8 text-white"></i>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">Address</h3>
                <p class="text-gray-600">Jl. Sudirman No. 123<br>Jakarta Pusat, 10220<br>Indonesia</p>
            </div>

            <div class="bg-white rounded-xl p-6 text-center shadow-lg">
                <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-teal-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="phone" class="w-8 h-8 text-white"></i>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">Phone</h3>
                <p class="text-gray-600">(021) 123-4567<br>(021) 123-4568</p>
                <p class="text-sm text-gray-500 mt-2">24/7 Reservation Hotline</p>
            </div>

            <div class="bg-white rounded-xl p-6 text-center shadow-lg">
                <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="mail" class="w-8 h-8 text-white"></i>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">Email</h3>
                <p class="text-gray-600">info@wghotel.com<br>reservations@wghotel.com</p>
                <p class="text-sm text-gray-500 mt-2">We respond within 24 hours</p>
            </div>
        </div>
    </div>
</div>

<script>
    lucide.createIcons();
</script>
@endsection
