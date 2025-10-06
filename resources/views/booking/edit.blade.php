@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Edit Booking</h1>
            <p class="text-xl text-gray-600">Update booking details</p>
        </div>

        <form action="{{ route('bookings.update', $booking) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="nama_pemesan" class="block text-sm font-semibold text-gray-900 mb-2">Nama Pemesan</label>
                    <input type="text" id="nama_pemesan" name="nama_pemesan" value="{{ old('nama_pemesan', $booking->nama_pemesan) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('nama_pemesan') border-red-500 @enderror"
                           required>
                    @error('nama_pemesan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-900 mb-2">Jenis Kelamin</label>
                    <div class="flex space-x-6">
                        <label class="inline-flex items-center">
                            <input type="radio" name="jenis_kelamin" value="L" {{ old('jenis_kelamin', $booking->jenis_kelamin) == 'L' ? 'checked' : '' }} class="form-radio">
                            <span class="ml-2">Laki-laki</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="radio" name="jenis_kelamin" value="P" {{ old('jenis_kelamin', $booking->jenis_kelamin) == 'P' ? 'checked' : '' }} class="form-radio">
                            <span class="ml-2">Perempuan</span>
                        </label>
                    </div>
                    @error('jenis_kelamin')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="nomor_identitas" class="block text-sm font-semibold text-gray-900 mb-2">Nomor Identitas</label>
                    <input type="text" id="nomor_identitas" name="nomor_identitas" value="{{ old('nomor_identitas', $booking->nomor_identitas) }}"
                           maxlength="16" minlength="16"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('nomor_identitas') border-red-500 @enderror"
                           required>
                    @error('nomor_identitas')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="room_id" class="block text-sm font-semibold text-gray-900 mb-2">Tipe Kamar</label>
                    <select id="room_id" name="room_id" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('room_id') border-red-500 @enderror" required>
                        @foreach($rooms as $room)
                            <option value="{{ $room->id }}" data-price="{{ $room->price }}" {{ old('room_id', $booking->room_id) == $room->id ? 'selected' : '' }}>
                                {{ $room->name }} - Rp{{ number_format($room->price) }}
                            </option>
                        @endforeach
                    </select>
                    @error('room_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tanggal_pesan" class="block text-sm font-semibold text-gray-900 mb-2">Tanggal Pesan</label>
                    <input type="text" id="tanggal_pesan" name="tanggal_pesan" value="{{ old('tanggal_pesan', $booking->tanggal_pesan->format('d/m/Y')) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('tanggal_pesan') border-red-500 @enderror"
                           placeholder="dd/mm/yyyy" required autocomplete="off">
                    @error('tanggal_pesan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="durasi" class="block text-sm font-semibold text-gray-900 mb-2">Durasi Menginap (Hari)</label>
                    <input type="number" id="durasi" name="durasi" value="{{ old('durasi', $booking->durasi) }}"
                           min="1"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('durasi') border-red-500 @enderror"
                           required>
                    @error('durasi')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="flex items-center">
                        <input type="checkbox" id="breakfast" name="breakfast" value="1" {{ old('breakfast', $booking->breakfast) ? 'checked' : '' }} class="form-checkbox h-5 w-5 text-blue-600">
                        <span class="ml-2 text-sm text-gray-700">Termasuk Breakfast (+Rp80.000)</span>
                    </label>
                </div>
            </div>

            <div>
                <label for="total_bayar_display" class="block text-sm font-semibold text-gray-900 mb-2">Total Bayar</label>
                <input type="text" id="total_bayar_display" readonly
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed"
                       value="Rp{{ number_format(old('total_bayar', $booking->total_bayar)) }}">
                <input type="hidden" name="total_bayar" id="total_bayar" value="{{ old('total_bayar', $booking->total_bayar) }}">
            </div>

            <div class="flex flex-col sm:flex-row gap-4 pt-6">
                <button type="button" id="hitung" class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-4 px-8 rounded-full font-bold text-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                    Hitung Total Bayar
                </button>
                <button type="submit" class="bg-green-600 text-white py-4 px-8 rounded-full font-bold text-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                    Update Booking
                </button>
                <a href="{{ route('bookings.index') }}" class="bg-gray-300 text-gray-700 py-4 px-8 rounded-full font-semibold hover:bg-gray-400 transform hover:scale-105 transition-all duration-200 text-center">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Include flatpickr CSS and JS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
    const roomSelect = document.getElementById('room_id');
    const durasiInput = document.getElementById('durasi');
    const breakfastInput = document.getElementById('breakfast');
    const totalDisplay = document.getElementById('total_bayar_display');
    const totalHidden = document.getElementById('total_bayar');

    function updatePrice() {
        const price = Number(roomSelect.selectedOptions[0].dataset.price || 0);
        const durasi = parseInt(durasiInput.value) || 0;
        let total = price * durasi;
        if (durasi > 3) total = Math.round(total * 0.9);
        if (breakfastInput.checked) total += 80000;
        totalDisplay.value = total.toLocaleString('id-ID', { style: 'currency', currency: 'IDR' });
        totalHidden.value = total;
    }

    document.getElementById('hitung').addEventListener('click', updatePrice);
    roomSelect.addEventListener('change', updatePrice);
    durasiInput.addEventListener('input', updatePrice);
    breakfastInput.addEventListener('change', updatePrice);

    // Initialize total price on page load
    updatePrice();

    // Datepicker initialization using flatpickr
    flatpickr("#tanggal_pesan", {
        dateFormat: "d/m/Y",
        minDate: "today",
        allowInput: true,
    });
</script>
@endsection
