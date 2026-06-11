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
        Schema::table('events', function (Blueprint $table) {

            // tanggal event
            $table->date('event_date')->nullable()->after('location');

            // deskripsi event
            $table->text('description')->nullable()->after('event_date');

            // cover image event
            $table->string('cover_image')->nullable()->after('description');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {

            $table->dropColumn([
                'event_date',
                'description',
                'cover_image'
            ]);

        });
    }
};