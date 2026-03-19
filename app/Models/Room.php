<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'hotel_id', 'room_type_id', 'room_number', 'name', 'room_type',
        'price_per_night', 'weekday_price', 'weekend_price',
        'has_weekend_pricing', 'has_weekly_pricing', 'weekly_price',
        'description', 'tagline', 'ac', 'wifi', 'tv', 'balcony',
        'bed_count', 'status', 'image', 'is_popular',
    ];

    protected $casts = [
        'has_weekend_pricing' => 'boolean',
        'has_weekly_pricing'  => 'boolean',
        'ac'      => 'boolean',
        'wifi'    => 'boolean',
        'tv'      => 'boolean',
        'balcony' => 'boolean',
        'is_popular' => 'boolean',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /** All images ordered by sort_order */
    public function images()
    {
        return $this->hasMany(RoomImage::class)->orderBy('sort_order');
    }

    /** The single cover image (is_cover = true) */
    public function coverImage()
    {
        return $this->hasOne(RoomImage::class)->where('is_cover', true);
    }

    // ─── Accessors ────────────────────────────────────────────────────────────

    /**
     * The URL to show on the frontend card / listing.
     * Priority: cover image → legacy `image` field → placeholder
     */
    public function getFrontendImageAttribute(): string
    {
        if ($cover = $this->coverImage) {
            return $cover->url;
        }
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return $this->placeholder_image;
    }

    public function getDisplayPriceAttribute(): string
    {
        if ($this->weekday_price)   return number_format($this->weekday_price, 0);
        if ($this->price_per_night) return number_format($this->price_per_night, 0);
        return '0';
    }

    public function getFeatureListAttribute(): array
    {
        $features = [];
        if ($this->ac)      $features[] = '❄️ AC';
        if ($this->wifi)    $features[] = '📶 WiFi';
        if ($this->tv)      $features[] = '📺 TV';
        if ($this->balcony) $features[] = '🏞️ Balcony';
        if ($this->bed_count) $features[] = "🛏️ {$this->bed_count} Bed" . ($this->bed_count > 1 ? 's' : '');
        if ($this->has_weekly_pricing) $features[] = '📅 Weekly Rate';
        return $features;
    }

    public function getPlaceholderImageAttribute(): string
    {
        $images = [
            'queen'       => 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&q=80',
            'king'        => 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=800&q=80',
            'double'      => 'https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?w=800&q=80',
            'kitchenette' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=800&q=80',
            'condo'       => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&q=80',
            'suite'       => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&q=80',
        ];
        $name = strtolower($this->name ?? '');
        foreach ($images as $key => $url) {
            if (str_contains($name, $key)) return $url;
        }
        return 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&q=80';
    }
}
