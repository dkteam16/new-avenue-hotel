<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class RoomImage extends Model
{
    protected $fillable = ['room_id', 'path', 'caption', 'is_cover', 'sort_order'];

    protected $casts = ['is_cover' => 'boolean'];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    /** Full public URL */
    public function url(): Attribute
    {
        return Attribute::get(fn () => asset('storage/' . $this->path));
    }
}
