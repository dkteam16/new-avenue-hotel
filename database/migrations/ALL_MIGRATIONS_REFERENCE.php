<?php
// ============================================================
// FILE: database/migrations/2024_01_01_000001_create_users_table.php
// ============================================================
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// return new class extends Migration {
//     public function up(): void
//     {
//         Schema::create('users', function (Blueprint $table) {
//             $table->id();
//             $table->string('name');
//             $table->string('email')->unique();
//             $table->string('phone')->nullable();
//             $table->string('password');
//             $table->enum('role', ['user', 'admin'])->default('user');
//             $table->timestamp('email_verified_at')->nullable();
//             $table->rememberToken();
//             $table->timestamps();
//         });
//     }

//     public function down(): void
//     {
//         Schema::dropIfExists('users');
//     }
// };

// ============================================================
// FILE: database/migrations/2024_01_01_000002_create_rooms_table.php
// ============================================================
// use Illuminate\Database\Migrations\Migration;
// use Illuminate\Database\Schema\Blueprint;
// use Illuminate\Support\Facades\Schema;

// return new class extends Migration {
//     public function up(): void
//     {
//         Schema::create('rooms', function (Blueprint $table) {
//             $table->id();
//             $table->unsignedBigInteger('hotel_id')->nullable();
//             $table->unsignedBigInteger('room_type_id')->nullable();
//             $table->string('room_number')->nullable();
//             $table->string('name');
//             $table->string('tagline')->nullable();
//             $table->enum('room_type', ['standard', 'suite'])->default('standard');
//             $table->decimal('price_per_night', 10, 2)->nullable();
//             $table->decimal('weekday_price', 10, 2)->nullable();
//             $table->decimal('weekend_price', 10, 2)->nullable();
//             $table->boolean('has_weekend_pricing')->default(false);
//             $table->boolean('has_weekly_pricing')->default(false);
//             $table->decimal('weekly_price', 10, 2)->nullable();
//             $table->text('description')->nullable();
//             $table->boolean('ac')->default(false);
//             $table->boolean('wifi')->default(true);
//             $table->boolean('tv')->default(true);
//             $table->boolean('balcony')->default(false);
//             $table->integer('bed_count')->default(1);
//             $table->boolean('is_popular')->default(false);
//             $table->enum('status', ['available', 'maintenance', 'unavailable'])->default('available');
//             $table->string('image')->nullable();
//             $table->timestamps();
//         });
//     }
//
//     public function down(): void { Schema::dropIfExists('rooms'); }
// };

// ============================================================
// FILE: database/migrations/2024_01_01_000003_create_bookings_table.php
// ============================================================
// return new class extends Migration {
//     public function up(): void
//     {
//         Schema::create('bookings', function (Blueprint $table) {
//             $table->id();
//             $table->foreignId('user_id')->constrained()->cascadeOnDelete();
//             $table->foreignId('room_id')->constrained()->cascadeOnDelete();
//             $table->date('check_in');
//             $table->date('check_out');
//             $table->decimal('total_price', 10, 2);
//             $table->enum('rate_type', ['refundable', 'non_refundable'])->default('refundable');
//             $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending');
//             $table->enum('payment_status', ['pending', 'paid', 'refunded', 'partially_refunded', 'no_refund'])->default('pending');
//             $table->string('stripe_session_id')->nullable();
//             $table->string('payment_intent_id')->nullable();
//             $table->timestamps();
//         });
//     }
//
//     public function down(): void { Schema::dropIfExists('bookings'); }
// };

// ============================================================
// FILE: database/migrations/2024_01_01_000004_create_booking_details_table.php
// ============================================================
// return new class extends Migration {
//     public function up(): void
//     {
//         Schema::create('booking_details', function (Blueprint $table) {
//             $table->id();
//             $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
//             $table->integer('rooms')->default(1);
//             $table->integer('adults')->default(1);
//             $table->integer('children')->default(0);
//             $table->timestamps();
//         });
//     }
//
//     public function down(): void { Schema::dropIfExists('booking_details'); }
// };
