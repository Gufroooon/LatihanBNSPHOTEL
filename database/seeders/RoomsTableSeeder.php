<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoomsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('rooms')->insert([
            [
                'name' => 'Standar',
                'slug' => 'standar',
                'price' => 300000,
                'description' => 'Kamar Standar dengan fasilitas dasar, cocok untuk satu atau dua orang.',
                'image' => 'images/rooms/standar.jpg',
                'video' => 'videos/rooms/standar.mp4',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Deluxe',
                'slug' => 'deluxe',
                'price' => 700000,
                'description' => 'Kamar Deluxe dengan ruang lebih luas dan fasilitas tambahan.',
                'image' => 'images/rooms/deluxe.jpg',
                'video' => 'videos/rooms/deluxe.mp4',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Family',
                'slug' => 'family',
                'price' => 1200000,
                'description' => 'Kamar Family untuk keluarga, dengan kapasitas 3–4 orang.',
                'image' => 'images/rooms/family.jpg',
                'video' => 'videos/rooms/family.mp4',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
