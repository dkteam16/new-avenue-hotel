<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class HeroSlide extends Model
{
    protected $fillable = [
        'title', 'title_highlight', 'subtitle',
        'badge_text', 'label_text', 'pills',
        'primary_btn_text', 'primary_btn_url',
        'secondary_btn_text', 'secondary_btn_url',
        'bg_image', 'bg_color',
        'is_active', 'sort_order',
    ];

    protected $casts = [
        'pills'     => 'array',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function bgImageUrl(): Attribute
    {
        return Attribute::get(fn () =>
            $this->bg_image ? asset('storage/' . $this->bg_image) : null
        );
    }
}
