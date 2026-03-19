<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BookingDetail extends Model
{
    use HasFactory;

    protected $fillable = ['booking_id', 'rooms', 'adults', 'children'];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
