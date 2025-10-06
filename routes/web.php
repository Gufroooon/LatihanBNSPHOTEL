<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\BookingController;

// Halaman utama → langsung ke daftar kamar
Route::get('/', [RoomController::class, 'index'])->name('home');

// Daftar kamar (produk)
Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');

// Detail kamar tertentu
Route::get('/rooms/{room}', [RoomController::class, 'show'])->name('rooms.show');

// CRUD Routes for Rooms
Route::get('/rooms/create', [RoomController::class, 'create'])->name('rooms.create');
Route::post('/rooms', [RoomController::class, 'store'])->name('rooms.store');
Route::get('/rooms/{room}/edit', [RoomController::class, 'edit'])->name('rooms.edit');
Route::put('/rooms/{room}', [RoomController::class, 'update'])->name('rooms.update');
Route::delete('/rooms/{room}', [RoomController::class, 'destroy'])->name('rooms.destroy');

// Form pemesanan
Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');

// Daftar/riwayat pemesanan
Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');

// CRUD Routes for Bookings
Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
Route::get('/bookings/{booking}/edit', [BookingController::class, 'edit'])->name('bookings.edit');
Route::put('/bookings/{booking}', [BookingController::class, 'update'])->name('bookings.update');
Route::delete('/bookings/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');

// Tentang kami (static page)
Route::view('/about', 'about')->name('about');
