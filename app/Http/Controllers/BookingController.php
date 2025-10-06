<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function create()
    {
        $rooms = Room::all();
        $booking = new Booking();
        return view('booking.create', compact('rooms', 'booking'));
    }

    public function index()
    {
        $bookings = Booking::with('room')->latest()->get();
        return view('booking.index', compact('bookings'));
    }

    public function store(Request $request){
        $data = $request->validate([
            'nama_pemesan'=>'required|string|max:255',
            'jenis_kelamin'=>'required|in:L,P',
            'nomor_identitas'=>'required|digits:16',
            'room_id'=>'required|exists:rooms,id',
            'tanggal_pesan'=>'required|date_format:d/m/Y',
            'durasi'=>'required|integer|min:1',
            'breakfast'=>'sometimes|boolean'
        ]);

        // parse tanggal dd/mm/yyyy -> Y-m-d
        $tanggal = \Carbon\Carbon::createFromFormat('d/m/Y', $data['tanggal_pesan'])->format('Y-m-d');

        $room = Room::findOrFail($data['room_id']);
        $pricePerNight = $room->price;
        $durasi = (int) $data['durasi'];

        // hitung subtotal
        $subtotal = $pricePerNight * $durasi;

        // diskon 10% jika > 3 hari
        if($durasi > 3){
            $subtotal = (int) round($subtotal * 0.9);
        }

        // tambahan breakfast: aku implementasikan sebagai FLAT 80.000 per hari
        if(isset($data['breakfast']) && $data['breakfast']){
            $subtotal += 80000 * $durasi;
        }

        $booking = Booking::create([
            'nama_pemesan'=>$data['nama_pemesan'],
            'jenis_kelamin'=>$data['jenis_kelamin'],
            'nomor_identitas'=>$data['nomor_identitas'],
            'room_id'=>$room->id,
            'price'=>$pricePerNight,
            'tanggal_pesan'=>$tanggal,
            'durasi'=>$durasi,
            'breakfast'=>isset($data['breakfast']) ? 1 : 0,
            'total_bayar'=>$subtotal
        ]);

        return redirect()->route('bookings.index')->with('success','Pemesanan berhasil disimpan.');
    }

    public function show(Booking $booking)
    {
        $booking->load('room');
        return view('booking.show', compact('booking'));
    }

    public function edit(Booking $booking)
    {
        $rooms = Room::all();
        $booking->load('room');
        return view('booking.edit', compact('booking', 'rooms'));
    }

    public function update(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'nama_pemesan'=>'required|string|max:255',
            'jenis_kelamin'=>'required|in:L,P',
            'nomor_identitas'=>'required|digits:16',
            'room_id'=>'required|exists:rooms,id',
            'tanggal_pesan'=>'required|date_format:d/m/Y',
            'durasi'=>'required|integer|min:1',
            'breakfast'=>'sometimes|boolean'
        ]);

        // parse tanggal dd/mm/yyyy -> Y-m-d
        $tanggal = \Carbon\Carbon::createFromFormat('d/m/Y', $data['tanggal_pesan'])->format('Y-m-d');

        $room = Room::findOrFail($data['room_id']);
        $pricePerNight = $room->price;
        $durasi = (int) $data['durasi'];

        // hitung subtotal
        $subtotal = $pricePerNight * $durasi;

        // diskon 10% jika > 3 hari
        if($durasi > 3){
            $subtotal = (int) round($subtotal * 0.9);
        }

        // tambahan breakfast: aku implementasikan sebagai FLAT 80.000 per hari
        if(isset($data['breakfast']) && $data['breakfast']){
            $subtotal += 80000 * $durasi;
        }

        $booking->update([
            'nama_pemesan'=>$data['nama_pemesan'],
            'jenis_kelamin'=>$data['jenis_kelamin'],
            'nomor_identitas'=>$data['nomor_identitas'],
            'room_id'=>$room->id,
            'price'=>$pricePerNight,
            'tanggal_pesan'=>$tanggal,
            'durasi'=>$durasi,
            'breakfast'=>isset($data['breakfast']) ? 1 : 0,
            'total_bayar'=>$subtotal
        ]);

        return redirect()->route('bookings.index')->with('success','Booking updated successfully.');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()->route('bookings.index')->with('success','Booking deleted successfully.');
    }
}
