@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Breadcrumb -->
    <nav class="flex mb-8" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('home') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                    <i data-lucide="home" class="w-4 h-4 mr-2"></i>
                    Home
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400 mx-1"></i>
                    <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">{{ $room->name }}</span>
                </div>
            </li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- Room Images -->
        <div class="space-y-6">
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <img src="{{ asset('images/rooms/hotel' . $room->id . '.jpg') }}" alt="{{ $room->name }}" class="w-full h-96 object-cover">
            </div>
            @if($room->video)
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                    <video controls class="w-full h-64 object-cover rounded-2xl">
                        <source src="{{ asset($room->video) }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
            @endif
        </div>

        <!-- Room Details -->
        <div class="space-y-6">
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $room->name }}</h1>
                <p class="text-lg text-gray-600 mb-6">{{ $room->description }}</p>

                <div class="bg-gradient-to-r from-blue-50 to-purple-50 p-6 rounded-xl mb-6">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                            Rp {{ number_format($room->price, 0, ',', '.') }}
                        </span>
                        <span class="text-sm text-gray-500">per night</span>
                    </div>
                    <div class="text-sm text-gray-600">
                        <p class="mb-1"><strong>Special Offer:</strong> 10% discount for stays over 3 nights</p>
                        <p><strong>Breakfast:</strong> +Rp 80,000 per stay</p>
                    </div>
                </div>

                <div class="space-y-4 mb-8">
                    <h3 class="text-xl font-semibold text-gray-900 flex items-center">
                        <i data-lucide="star" class="w-5 h-5 mr-2 text-yellow-500"></i>
                        Room Features
                    </h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex items-center">
                            <i data-lucide="wifi" class="w-5 h-5 mr-3 text-green-500"></i>
                            <span class="text-gray-700">Free WiFi</span>
                        </div>
                        <div class="flex items-center">
                            <i data-lucide="tv" class="w-5 h-5 mr-3 text-green-500"></i>
                            <span class="text-gray-700">Smart TV</span>
                        </div>
                        <div class="flex items-center">
                            <i data-lucide="wind" class="w-5 h-5 mr-3 text-green-500"></i>
                            <span class="text-gray-700">Air Conditioning</span>
                        </div>
                        <div class="flex items-center">
                            <i data-lucide="coffee" class="w-5 h-5 mr-3 text-green-500"></i>
                            <span class="text-gray-700">Mini Bar</span>
                        </div>
                        <div class="flex items-center">
                            <i data-lucide="shield" class="w-5 h-5 mr-3 text-green-500"></i>
                            <span class="text-gray-700">Safe Box</span>
                        </div>
                        <div class="flex items-center">
                            <i data-lucide="phone" class="w-5 h-5 mr-3 text-green-500"></i>
                            <span class="text-gray-700">Room Service</span>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <a href="{{ route('bookings.create', ['room_id' => $room->id]) }}"
                       class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-4 px-6 rounded-full font-bold text-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 text-center block">
                        Book This Room
                    </a>
                    <a href="{{ route('home') }}"
                       class="w-full bg-white border-2 border-gray-300 text-gray-700 py-4 px-6 rounded-full font-semibold hover:bg-gray-50 transform hover:scale-105 transition-all duration-200 text-center block">
                        View All Rooms
                    </a>
                </div>
            </div>

            <!-- Additional Info -->
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-4 flex items-center">
                    <i data-lucide="info" class="w-5 h-5 mr-2 text-blue-600"></i>
                    Important Information
                </h3>
                <div class="space-y-3 text-sm text-gray-600">
                    <div class="flex items-start">
                        <i data-lucide="clock" class="w-4 h-4 mr-2 mt-0.5 text-gray-400"></i>
                        <span>Check-in: 2:00 PM | Check-out: 12:00 PM</span>
                    </div>
                    <div class="flex items-start">
                        <i data-lucide="credit-card" class="w-4 h-4 mr-2 mt-0.5 text-gray-400"></i>
                        <span>Payment accepted: Cash, Credit Card, Bank Transfer</span>
                    </div>
                    <div class="flex items-start">
                        <i data-lucide="users" class="w-4 h-4 mr-2 mt-0.5 text-gray-400"></i>
                        <span>Maximum occupancy: 2 adults + 2 children</span>
                    </div>
                    <div class="flex items-start">
                        <i data-lucide="ban" class="w-4 h-4 mr-2 mt-0.5 text-gray-400"></i>
                        <span>No smoking, No pets allowed</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    lucide.createIcons();
</script>
@endsection
