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
        Schema::create('photos', function (Blueprint $table) {

            $table->id();

            // Relasi ke tabel events
            $table->foreignId('event_id')
                  ->constrained()
                  ->onDelete('cascade');

            // Lokasi file foto (disimpan di storage)
            $table->string('photo_path');

            // Hasil OCR nanti (nomor bib)
            $table->string('bib_number')->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('photos');
    }
};