<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama kamar, misal Standar, Deluxe
            $table->string('slug')->unique(); // slug untuk URL
            $table->integer('price'); // harga per malam
            $table->text('description')->nullable(); // deskripsi kamar
            $table->string('image')->nullable(); // path gambar
            $table->string('video')->nullable(); // path/link video
            $table->timestamps(); // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
