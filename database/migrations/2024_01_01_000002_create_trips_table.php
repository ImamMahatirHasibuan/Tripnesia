<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_leader_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('destination');
            $table->string('location'); // city/province
            $table->decimal('price', 12, 2);
            $table->integer('quota');
            $table->integer('duration'); // in days
            $table->text('description');
            $table->json('itinerary')->nullable();
            $table->json('facilities')->nullable();
            $table->string('meeting_point')->nullable();
            $table->string('thumbnail')->nullable();
            $table->enum('type', ['open_trip', 'private_trip'])->default('open_trip');
            $table->enum('status', ['active', 'inactive', 'draft'])->default('active');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_bestseller')->default(false);
            $table->boolean('has_promo')->default(false);
            $table->decimal('promo_price', 12, 2)->nullable();
            $table->timestamps();
        });

        Schema::create('trip_departures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trip_id')->constrained()->cascadeOnDelete();
            $table->date('departure_date');
            $table->date('return_date');
            $table->integer('quota_available');
            $table->enum('status', ['open', 'full', 'closed', 'completed'])->default('open');
            $table->timestamps();
        });

        Schema::create('trip_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trip_id')->constrained()->cascadeOnDelete();
            $table->string('image');
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        Schema::create('trip_documentations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trip_id')->constrained()->cascadeOnDelete();
            $table->foreignId('departure_id')->constrained('trip_departures')->cascadeOnDelete();
            $table->string('file_path');
            $table->string('caption')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trip_documentations');
        Schema::dropIfExists('trip_images');
        Schema::dropIfExists('trip_departures');
        Schema::dropIfExists('trips');
    }
};
