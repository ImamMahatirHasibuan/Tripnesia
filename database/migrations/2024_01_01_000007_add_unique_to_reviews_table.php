<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Unique constraint di level database sebagai "last line of defense"
        // mencegah review duplikat bahkan jika ada bug di layer aplikasi.
        // booking_id saja cukup karena 1 booking hanya boleh punya 1 review.
        Schema::table('reviews', function (Blueprint $table) {
            $table->unique('booking_id', 'reviews_booking_id_unique');
        });
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropUnique('reviews_booking_id_unique');
        });
    }
};
