    @extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section id="home" class="relative overflow-hidden min-h-screen flex items-center">
    <div class="absolute inset-0 bg-cover bg-center bg-fixed" data-bg="{{ asset('images/rooms/hotel1.jpg') }}" style="filter: brightness(0.4) contrast(1.1);"></div>
    <div class="absolute inset-0 bg-gradient-to-br from-black/60 via-black/40 to-transparent"></div>

    <!-- Floating Elements -->
    <div class="absolute top-20 left-10 w-32 h-32 bg-white/10 backdrop-blur-sm rounded-full animate-pulse"></div>
    <div class="absolute top-40 right-20 w-24 h-24 bg-white/5 backdrop-blur-sm rounded-full animate-bounce" style="animation-delay: 1s;"></div>
    <div class="absolute bottom-32 left-1/4 w-20 h-20 bg-white/8 backdrop-blur-sm rounded-full animate-pulse" style="animation-delay: 2s;"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32 w-full">
        <div class="text-center text-white">
            <div class="inline-block mb-6">
                <span class="text-sm font-light tracking-widest uppercase bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full border border-white/30">
                    Luxury Redefined
                </span>
            </div>
            <h1 class="text-6xl lg:text-8xl font-extrabold mb-8 leading-none tracking-tight">
                <span class="block bg-gradient-to-r from-white via-blue-100 to-white bg-clip-text text-transparent drop-shadow-2xl">
                    WGHotel
                </span>
                <span class="block text-4xl lg:text-6xl font-light mt-4 bg-gradient-to-r from-yellow-300 via-orange-300 to-yellow-300 bg-clip-text text-transparent">
                    Jakarta's Premier Luxury
                </span>
            </h1>
            <p class="text-xl lg:text-2xl mb-12 text-blue-50 max-w-4xl mx-auto leading-relaxed font-light">
                Indulge in unparalleled sophistication where every moment is crafted for extraordinary experiences.
                Welcome to the pinnacle of luxury hospitality.
            </p>
            <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
                <a href="#rooms" class="group bg-white/95 backdrop-blur-sm text-blue-900 px-10 py-5 rounded-full font-bold text-lg hover:bg-white transform hover:scale-110 transition-all duration-300 shadow-2xl hover:shadow-white/25 border border-white/20">
                    <span class="flex items-center gap-2">
                        <i data-lucide="sparkles" class="w-5 h-5"></i>
                        Discover Luxury
                    </span>
                </a>
                <a href="{{ route('bookings.create') }}" class="group border-2 border-white/80 text-white px-10 py-5 rounded-full font-bold text-lg hover:bg-white/10 backdrop-blur-sm transform hover:scale-110 transition-all duration-300 shadow-xl hover:shadow-white/10">
                    <span class="flex items-center gap-2">
                        <i data-lucide="calendar" class="w-5 h-5"></i>
                        Reserve Your Suite
                    </span>
                </a>
            </div>

            <!-- Scroll Indicator -->
            <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
                <div class="w-6 h-10 border-2 border-white/60 rounded-full flex justify-center">
                    <div class="w-1 h-3 bg-white/60 rounded-full mt-2 animate-pulse"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Premium Wave -->
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 120" class="w-full h-16 fill-white" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M0,64L48,69.3C96,75,192,85,288,80C384,75,480,53,576,48C672,43,768,53,864,64C960,75,1056,85,1152,80C1248,75,1344,53,1392,42.7L1440,32L1440,120L1392,120C1344,120,1248,120,1152,120C1056,120,960,120,864,120C768,120,672,120,576,120C480,120,384,120,288,120C192,120,96,120,48,120L0,120Z"></path>
        </svg>
    </div>
</section>

<!-- Rooms Section -->
<section id="rooms" class="py-24 bg-gradient-to-br from-slate-50 via-white to-blue-50 relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-5">
        <div class="absolute top-10 left-10 w-32 h-32 border border-blue-300 rounded-full"></div>
        <div class="absolute top-40 right-20 w-24 h-24 border border-purple-300 rounded-full"></div>
        <div class="absolute bottom-20 left-1/3 w-20 h-20 border border-indigo-300 rounded-full"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="text-center mb-20">
            <div class="inline-block mb-4">
                <span class="text-sm font-light tracking-widest uppercase bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent px-4 py-2">
                    Signature Suites
                </span>
            </div>
            <h2 class="text-5xl lg:text-6xl font-bold text-gray-900 mb-6 leading-tight">
                Curated Luxury
                <span class="block text-3xl lg:text-4xl font-light text-gray-600 mt-2">Exquisite Accommodations</span>
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                Each suite is meticulously designed to provide an unparalleled sanctuary of comfort,
                blending contemporary elegance with timeless sophistication.
            </p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-12">
            @foreach($rooms as $room)
            <div class="group bg-white/80 backdrop-blur-sm rounded-3xl shadow-xl hover:shadow-2xl transform hover:-translate-y-4 transition-all duration-500 overflow-hidden border border-white/50">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('images/rooms/hotel' . ($loop->index + 1) . '.jpg') }}" alt="{{ $room->name }}" class="w-full h-72 object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute top-6 right-6 bg-white/95 backdrop-blur-sm px-4 py-2 rounded-full shadow-lg">
                        <span class="text-sm font-bold text-gray-800">Starting From</span>
                    </div>
                    <div class="absolute bottom-6 left-6 right-6 transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <div class="bg-white/95 backdrop-blur-sm rounded-2xl p-4 shadow-lg">
                            <div class="flex items-center gap-2 mb-2">
                                <i data-lucide="star" class="w-4 h-4 text-yellow-500"></i>
                                <span class="text-sm font-semibold text-gray-800">Premium Suite</span>
                            </div>
                            <p class="text-xs text-gray-600 line-clamp-2">{{ $room->description }}</p>
                        </div>
                    </div>
                </div>
                <div class="p-8">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-1">{{ $room->name }}</h3>
                            <div class="flex items-center gap-1">
                                <i data-lucide="map-pin" class="w-4 h-4 text-gray-400"></i>
                                <span class="text-sm text-gray-500">Jakarta CBD</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                                Rp {{ number_format($room->price, 0, ',', '.') }}
                            </div>
                            <span class="text-sm text-gray-500 font-medium">per night</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 mb-6">
                        <div class="flex items-center gap-1">
                            <i data-lucide="users" class="w-4 h-4 text-blue-500"></i>
                            <span class="text-sm text-gray-600">2 Guests</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <i data-lucide="maximize" class="w-4 h-4 text-green-500"></i>
                            <span class="text-sm text-gray-600">45 m²</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <i data-lucide="wifi" class="w-4 h-4 text-purple-500"></i>
                            <span class="text-sm text-gray-600">Free WiFi</span>
                        </div>
                    </div>

                    <a href="{{ route('rooms.show', $room) }}" class="w-full group/btn bg-gradient-to-r from-blue-600 to-purple-600 text-white py-4 rounded-2xl font-bold text-center hover:shadow-xl transform hover:scale-105 transition-all duration-300 flex items-center justify-center gap-2">
                        <span>Explore Suite</span>
                        <i data-lucide="arrow-right" class="w-5 h-5 group-hover/btn:translate-x-1 transition-transform"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Luxury Stats -->
        <div class="mt-20 grid grid-cols-2 md:grid-cols-4 gap-8">
            <div class="text-center group">
                <div class="w-20 h-20 bg-gradient-to-r from-blue-500 to-purple-500 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                    <i data-lucide="crown" class="w-10 h-10 text-white"></i>
                </div>
                <div class="text-3xl font-bold text-gray-900 mb-1">50+</div>
                <div class="text-sm text-gray-600 font-medium">Luxury Suites</div>
            </div>
            <div class="text-center group">
                <div class="w-20 h-20 bg-gradient-to-r from-green-500 to-teal-500 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                    <i data-lucide="users" class="w-10 h-10 text-white"></i>
                </div>
                <div class="text-3xl font-bold text-gray-900 mb-1">10K+</div>
                <div class="text-sm text-gray-600 font-medium">Happy Guests</div>
            </div>
            <div class="text-center group">
                <div class="w-20 h-20 bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                    <i data-lucide="star" class="w-10 h-10 text-white"></i>
                </div>
                <div class="text-3xl font-bold text-gray-900 mb-1">4.9</div>
                <div class="text-sm text-gray-600 font-medium">Guest Rating</div>
            </div>
            <div class="text-center group">
                <div class="w-20 h-20 bg-gradient-to-r from-orange-500 to-red-500 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                    <i data-lucide="calendar" class="w-10 h-10 text-white"></i>
                </div>
                <div class="text-3xl font-bold text-gray-900 mb-1">2024</div>
                <div class="text-sm text-gray-600 font-medium">Founded</div>
            </div>
        </div>
    </div>
</section>

<!-- Price List Section -->
<section class="py-24 bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 relative overflow-hidden">
    <!-- Background Elements -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-br from-blue-200/30 to-purple-200/30 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-80 h-80 bg-gradient-to-tr from-indigo-200/30 to-pink-200/30 rounded-full blur-3xl"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="text-center mb-20">
            <div class="inline-block mb-4">
                <span class="text-sm font-light tracking-widest uppercase bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent px-4 py-2">
                    Transparent Pricing
                </span>
            </div>
            <h2 class="text-5xl lg:text-6xl font-bold text-gray-900 mb-6 leading-tight">
                Honest Rates
                <span class="block text-3xl lg:text-4xl font-light text-gray-600 mt-2">No Hidden Fees</span>
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                Experience complete transparency with our straightforward pricing.
                What you see is what you pay for your luxurious stay.
            </p>
        </div>

        <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-2xl overflow-hidden border border-white/50">
            <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600 p-8 text-center">
                <h3 class="text-3xl font-bold text-white mb-2">Exclusive Room Rates</h3>
                <p class="text-blue-100">Book directly for the best available rates</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-gray-50 to-blue-50">
                        <tr>
                            <th class="px-8 py-6 text-left text-sm font-bold text-gray-900 uppercase tracking-wider">Suite Type</th>
                            <th class="px-8 py-6 text-left text-sm font-bold text-gray-900 uppercase tracking-wider">Nightly Rate</th>
                            <th class="px-8 py-6 text-left text-sm font-bold text-gray-900 uppercase tracking-wider">Features</th>
                            <th class="px-8 py-6 text-left text-sm font-bold text-gray-900 uppercase tracking-wider">Reserve</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($rooms as $room)
                        <tr class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-purple-50/50 transition-all duration-300 group">
                            <td class="px-8 py-6 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-500 rounded-xl flex items-center justify-center mr-4 shadow-lg">
                                        <i data-lucide="home" class="w-6 h-6 text-white"></i>
                                    </div>
                                    <div>
                                        <div class="text-lg font-bold text-gray-900">{{ $room->name }}</div>
                                        <div class="text-sm text-gray-500">Premium Suite</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <div class="text-2xl font-bold bg-gradient-to-r from-green-600 to-emerald-600 bg-clip-text text-transparent">
                                    Rp {{ number_format($room->price, 0, ',', '.') }}
                                </div>
                                <div class="text-sm text-gray-500 font-medium">per night</div>
                            </td>
                            <td class="px-8 py-6 text-sm text-gray-600 max-w-md">
                                <div class="flex flex-wrap gap-2">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        <i data-lucide="wifi" class="w-3 h-3 mr-1"></i>
                                        Free WiFi
                                    </span>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i data-lucide="users" class="w-3 h-3 mr-1"></i>
                                        2 Guests
                                    </span>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                        <i data-lucide="maximize" class="w-3 h-3 mr-1"></i>
                                        45 m²
                                    </span>
                                </div>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <a href="{{ route('bookings.create', ['room_id' => $room->id]) }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-3 rounded-xl font-bold hover:shadow-xl transform hover:scale-105 transition-all duration-300 group/btn">
                                    <span>Book Now</span>
                                    <i data-lucide="arrow-right" class="w-4 h-4 group-hover/btn:translate-x-1 transition-transform"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Enhanced Special Offer -->
        <div class="mt-12 bg-gradient-to-r from-amber-50 via-yellow-50 to-orange-50 border border-amber-200 rounded-2xl p-8 shadow-xl">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 bg-gradient-to-r from-amber-400 to-orange-500 rounded-xl flex items-center justify-center shadow-lg">
                    <i data-lucide="sparkles" class="w-6 h-6 text-white"></i>
                </div>
                <div class="flex-1">
                    <h4 class="text-xl font-bold text-gray-900 mb-2">Exclusive Offers</h4>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <div class="w-2 h-2 bg-amber-500 rounded-full"></div>
                            <span class="text-gray-700">10% discount for stays longer than 3 nights</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-2 h-2 bg-amber-500 rounded-full"></div>
                            <span class="text-gray-700">Complimentary breakfast included</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-2 h-2 bg-amber-500 rounded-full"></div>
                            <span class="text-gray-700">Late checkout available upon request</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="py-20 bg-gradient-to-br from-blue-50 to-purple-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6">About WGHotel</h2>
                <p class="text-lg text-gray-600 mb-6">
                    WGHotel is Jakarta's premier luxury hotel, offering world-class accommodations in the heart of the city.
                    Our commitment to excellence ensures every guest experiences unparalleled comfort and service.
                </p>
                <div class="grid grid-cols-2 gap-6">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i data-lucide="map-pin" class="w-8 h-8 text-white"></i>
                        </div>
                        <h3 class="font-semibold text-gray-900 mb-1">Prime Location</h3>
                        <p class="text-sm text-gray-600">Jl. Sudirman No. 123, Jakarta Pusat</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-teal-500 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i data-lucide="phone" class="w-8 h-8 text-white"></i>
                        </div>
                        <h3 class="font-semibold text-gray-900 mb-1">24/7 Support</h3>
                        <p class="text-sm text-gray-600">(021) 123-4567</p>
                    </div>
                </div>
            </div>
            <div class="bg-gradient-to-br from-blue-50 to-purple-50 p-8 rounded-2xl">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">Why Choose Us?</h3>
                <div class="space-y-4">
                    <div class="flex flex-col lg:flex-row items-start gap-4">
                        <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                            <i data-lucide="check" class="w-4 h-4 text-white"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">Luxury Amenities</h4>
                            <p class="text-gray-600">Premium facilities and services</p>
                        </div>
                    </div>
                    <div class="flex flex-col lg:flex-row items-start gap-4">
                        <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                            <i data-lucide="check" class="w-4 h-4 text-white"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">Prime Location</h4>
                            <p class="text-gray-600">Central Jakarta location</p>
                        </div>
                    </div>
                    <div class="flex flex-col lg:flex-row items-start gap-4">
                        <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                            <i data-lucide="check" class="w-4 h-4 text-white"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">Exceptional Service</h4>
                            <p class="text-gray-600">Dedicated staff and personalized care</p>
                        </div>
                    </div>
                </div>
                <div class="mt-8">
                    <div class="mx-auto rounded-2xl overflow-hidden shadow-lg" style="width: 400px; height: 225px; position: relative;">
                        <iframe
                            src="https://www.youtube.com/embed/5VGgHlyTtpA"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen
                            style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-12" style="display:none;">         
            <div class="mx-auto rounded-2xl overflow-hidden shadow-lg" style="width: 400px; height: 225px; position: relative;">
                <iframe
                    src="https://www.youtube.com/embed/5VGgHlyTtpA"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen
                    style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;">
                </iframe>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-blue-600 to-purple-600">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl lg:text-5xl font-bold text-white mb-6">Ready for an Unforgettable Experience?</h2>
        <p class="text-xl text-blue-100 mb-8">Book your stay today and discover why WGHotel is Jakarta's favorite luxury destination.</p>
        <a href="{{ route('bookings.create') }}" class="inline-block bg-white text-blue-600 px-10 py-4 rounded-full font-bold text-lg hover:bg-gray-50 transform hover:scale-105 transition-all duration-200 shadow-xl">
            Reserve Your Room Now
        </a>
    </div>
</section>

<script>
    lucide.createIcons();

    // Set hero background image
    document.addEventListener('DOMContentLoaded', function() {
        const heroBg = document.querySelector('[data-bg]');
        if (heroBg) {
            heroBg.style.backgroundImage = `url('${heroBg.dataset.bg}')`;
        }
    });

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
</script>
@endsection
