<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pemesan');
            $table->enum('jenis_kelamin', ['L','P']); // Laki / Perempuan
            $table->string('nomor_identitas', 16); // 16 digit
            $table->foreignId('room_id')->constrained('rooms')->onDelete('cascade');
            $table->integer('price'); // harga kamar per malam
            $table->date('tanggal_pesan');
            $table->integer('durasi'); // lama menginap
            $table->boolean('breakfast')->default(false);
            $table->integer('total_bayar'); // hasil perhitungan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
