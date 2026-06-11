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
        Schema::create('events', function (Blueprint $table) {
            $table->id();

            $table->string('name'); // Nama Event
            $table->text('description')->nullable(); // Deskripsi Event

            $table->date('event_date')->nullable(); // Tanggal Event
            $table->string('location')->nullable(); // Lokasi Event

            $table->string('cover_image')->nullable(); // Banner Event

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};