<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('hotel_id')->nullable();
            $table->unsignedBigInteger('room_type_id')->nullable();
            $table->string('room_number')->nullable();
            $table->string('name');
            $table->string('tagline')->nullable();
            $table->enum('room_type', ['standard', 'suite'])->default('standard');
            $table->decimal('price_per_night', 10, 2)->nullable();   // Daily rate (Condo Suite)
            $table->decimal('weekday_price', 10, 2)->nullable();      // Weekday rate
            $table->decimal('weekend_price', 10, 2)->nullable();      // Weekend rate
            $table->boolean('has_weekend_pricing')->default(false);
            $table->boolean('has_weekly_pricing')->default(false);
            $table->decimal('weekly_price', 10, 2)->nullable();       // Weekly rate
            $table->text('description')->nullable();
            $table->boolean('ac')->default(false);
            $table->boolean('wifi')->default(true);
            $table->boolean('tv')->default(true);
            $table->boolean('balcony')->default(false);
            $table->integer('bed_count')->default(1);
            $table->boolean('is_popular')->default(false);
            $table->enum('status', ['available', 'maintenance', 'unavailable'])->default('available');
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('rooms'); }
};
