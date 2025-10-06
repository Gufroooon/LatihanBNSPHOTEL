@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center mb-12">
        <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-4">Book Your Perfect Stay</h1>
        <p class="text-xl text-gray-600">Fill in your details and select your preferred room</p>
    </div>

    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 p-6">
            <h2 class="text-2xl font-bold text-white text-center">Reservation Details</h2>
        </div>

        <form method="POST" action="{{ route('bookings.store') }}" class="p-8">
            @csrf

            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6 rounded-r-lg">
                    <div class="flex items-center">
                        <i data-lucide="alert-circle" class="w-5 h-5 text-red-400 mr-2"></i>
                        <div>
                            <h3 class="text-sm font-medium text-red-800">Please correct the following errors:</h3>
                            <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <!-- Personal Information -->
                <div class="md:col-span-2">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i data-lucide="user" class="w-5 h-5 mr-2 text-blue-600"></i>
                        Personal Information
                    </h3>
                </div>

                <div>
                    <label for="nama_pemesan" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                    <input type="text" id="nama_pemesan" name="nama_pemesan" value="{{ old('nama_pemesan') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                           placeholder="Enter your full name" required>
                </div>

                <div>
                    <label for="jenis_kelamin" class="block text-sm font-medium text-gray-700 mb-2">Gender</label>
                    <select id="jenis_kelamin" name="jenis_kelamin"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" required>
                        <option value="">Select Gender</option>
                        <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Male</option>
                        <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="nomor_identitas" class="block text-sm font-medium text-gray-700 mb-2">ID Number (16 digits)</label>
                    <input type="text" id="nomor_identitas" name="nomor_identitas" value="{{ old('nomor_identitas') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                           placeholder="Enter 16-digit ID number" maxlength="16" required>
                </div>

                <!-- Room Selection -->
                <div class="md:col-span-2">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i data-lucide="home" class="w-5 h-5 mr-2 text-blue-600"></i>
                        Room Selection
                    </h3>
                </div>

                <div class="md:col-span-2">
                    <label for="room_id" class="block text-sm font-medium text-gray-700 mb-2">Select Room Type</label>
                    <select id="room_id" name="room_id"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" required>
                        <option value="">Choose a room</option>
                        @foreach($rooms as $room)
                            <option value="{{ $room->id }}" data-price="{{ $room->price }}"
                                    {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                {{ $room->name }} - Rp {{ number_format($room->price, 0, ',', '.') }}/night
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Booking Details -->
                <div class="md:col-span-2">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i data-lucide="calendar" class="w-5 h-5 mr-2 text-blue-600"></i>
                        Booking Details
                    </h3>
                </div>

                <div>
                    <label for="tanggal_pesan" class="block text-sm font-medium text-gray-700 mb-2">Check-in Date</label>
                    <input type="text" id="tanggal_pesan" name="tanggal_pesan" value="{{ old('tanggal_pesan') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                           placeholder="dd/mm/yyyy" required autocomplete="off">
                </div>

                <div>
                    <label for="durasi" class="block text-sm font-medium text-gray-700 mb-2">Duration (nights)</label>
                    <input type="number" id="durasi" name="durasi" value="{{ old('durasi', 1) }}" min="1"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" required>
                </div>

                <div class="md:col-span-2">
                    <label class="flex items-center">
                        <input type="checkbox" id="breakfast" name="breakfast" value="1" {{ old('breakfast') ? 'checked' : '' }}
                               class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700">
                            Include breakfast (+Rp 80,000 per day)
                        </span>
                    </label>
                </div>
            </div>

            <!-- Price Calculation -->
            <div class="bg-gradient-to-r from-gray-50 to-blue-50 p-6 rounded-xl mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i data-lucide="calculator" class="w-5 h-5 mr-2 text-blue-600"></i>
                    Price Calculation
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Room Price</label>
                        <input type="text" id="price_display" readonly
                               class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-center font-semibold">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Subtotal</label>
                        <input type="text" id="subtotal_display" readonly
                               class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-center font-semibold">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Total Amount</label>
                        <input type="text" id="total_display" readonly
                               class="w-full px-3 py-2 bg-green-50 border border-green-300 rounded-lg text-center font-bold text-green-700">
                    </div>
                </div>

                <button type="button" id="calculate_btn"
                        class="w-full bg-blue-600 text-white py-3 px-6 rounded-lg font-semibold hover:bg-blue-700 transform hover:scale-105 transition-all duration-200 shadow-lg">
                    Calculate Price
                </button>
            </div>

            <!-- Hidden total field -->
            <input type="hidden" name="total_bayar" id="total_bayar">

            <!-- Submit Button -->
            <div class="text-center">
                <button type="submit"
                        class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-4 px-12 rounded-full font-bold text-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                    Confirm Booking
                </button>
                <p class="text-sm text-gray-500 mt-4">By booking, you agree to our terms and conditions</p>
            </div>
        </form>
    </div>
</div>

<!-- Include flatpickr CSS and JS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
    lucide.createIcons();

    const roomSelect = document.getElementById('room_id');
    const priceDisplay = document.getElementById('price_display');
    const subtotalDisplay = document.getElementById('subtotal_display');
    const totalDisplay = document.getElementById('total_display');
    const totalHidden = document.getElementById('total_bayar');
    const durationInput = document.getElementById('durasi');
    const breakfastCheckbox = document.getElementById('breakfast');
    const calculateBtn = document.getElementById('calculate_btn');

    function formatCurrency(amount) {
        return 'Rp ' + amount.toLocaleString('id-ID');
    }

    function updatePrice() {
        const selectedOption = roomSelect.selectedOptions[0];
        if (selectedOption && selectedOption.value) {
            const price = parseInt(selectedOption.dataset.price) || 0;
            priceDisplay.value = formatCurrency(price);
        } else {
            priceDisplay.value = 'Rp 0';
        }
    }

    function calculateTotal() {
        const selectedOption = roomSelect.selectedOptions[0];
        if (!selectedOption || !selectedOption.value) {
            alert('Please select a room first');
            return;
        }

        const price = parseInt(selectedOption.dataset.price) || 0;
        const duration = parseInt(durationInput.value) || 0;
        const includeBreakfast = breakfastCheckbox.checked;

        if (duration < 1) {
            alert('Please enter a valid duration');
            return;
        }

        let subtotal = price * duration;

        // Apply discount for stays > 3 nights
        if (duration > 3) {
            subtotal = Math.round(subtotal * 0.9);
        }

        // Add breakfast if selected
        if (includeBreakfast) {
            subtotal += 80000 * duration;
        }

        subtotalDisplay.value = formatCurrency(subtotal);
        totalDisplay.value = formatCurrency(subtotal);
        totalHidden.value = subtotal;
    }

    roomSelect.addEventListener('change', updatePrice);
    calculateBtn.addEventListener('click', calculateTotal);

    // Initialize
    updatePrice();

    // Datepicker initialization using flatpickr
    flatpickr("#tanggal_pesan", {
        dateFormat: "d/m/Y",
        minDate: "today",
        allowInput: true,
    });
</script>
@endsection
