<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();           // e.g. "Stay. Sip."
            $table->string('title_highlight')->nullable(); // e.g. "Explore." (shown in gold/accent)
            $table->text('subtitle')->nullable();
            $table->string('badge_text')->nullable();      // e.g. "🍁 The Pas, Manitoba"
            $table->string('label_text')->nullable();      // e.g. "Newly Renovated · Best Value"
            $table->json('pills')->nullable();             // ["🍸 35+ Cocktails", "🎤 Karaoke Fridays"]
            $table->string('primary_btn_text')->nullable();
            $table->string('primary_btn_url')->nullable();
            $table->string('secondary_btn_text')->nullable();
            $table->string('secondary_btn_url')->nullable();
            $table->string('bg_image')->nullable();        // path to uploaded image
            $table->string('bg_color')->nullable();        // fallback hex color
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
    }
};
