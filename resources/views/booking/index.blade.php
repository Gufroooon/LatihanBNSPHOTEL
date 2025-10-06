@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-4xl font-bold text-gray-900">Booking Table</h1>
            <a href="{{ route('bookings.create') }}" class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white px-6 py-3 rounded-full font-semibold hover:shadow-lg transform hover:scale-105 transition-all duration-200">
                New Booking
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if($bookings->isEmpty())
            <div class="text-center py-20 text-gray-500">
                No bookings found. <a href="{{ route('bookings.create') }}" class="text-blue-600 underline">Create a new booking</a>.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Nama Pemesan</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Jenis Kelamin</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Nomor Identitas</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Tipe Kamar</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Tanggal Pesan</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Durasi (Hari)</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Breakfast</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Total Bayar</th>
                            <th class="px-6 py-3 text-center text-sm font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($bookings as $booking)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $booking->nama_pemesan }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $booking->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $booking->nomor_identitas }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $booking->room->name ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $booking->tanggal_pesan->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $booking->durasi }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $booking->breakfast ? 'Ya' : 'Tidak' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">Rp{{ number_format($booking->total_bayar) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center space-x-2">
                                <form action="{{ route('bookings.destroy', $booking) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus booking ini?')" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-block bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
