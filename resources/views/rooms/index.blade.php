@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-4xl font-bold text-gray-900">Rooms</h1>
            <a href="{{ route('rooms.create') }}" class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white px-6 py-3 rounded-full font-semibold hover:shadow-lg transform hover:scale-105 transition-all duration-200">
                Add New Room
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if($rooms->isEmpty())
            <div class="text-center py-20 text-gray-500">
                No rooms found. <a href="{{ route('rooms.create') }}" class="text-blue-600 underline">Create a new room</a>.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Name</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Price</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Description</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Image</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Video</th>
                            <th class="px-6 py-3 text-center text-sm font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($rooms as $room)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $room->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">Rp{{ number_format($room->price) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ Str::limit($room->description, 50) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($room->image)
                                    <img src="{{ asset($room->image) }}" alt="{{ $room->name }}" class="w-20 h-14 object-cover rounded-md">
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($room->video)
                                    <a href="{{ asset($room->video) }}" target="_blank" class="text-blue-600 hover:underline">View Video</a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center space-x-2">
                                <a href="{{ route('rooms.edit', $room) }}" class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">Edit</a>
                                <form action="{{ route('rooms.destroy', $room) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this room?');">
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
