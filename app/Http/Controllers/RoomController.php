<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::query();

        if ($request->room_type) {
            $query->where('room_type', $request->room_type);
        }

        // Filter by availability for selected dates
        if ($request->check_in && $request->check_out) {
            $query->whereDoesntHave('bookings', function ($q) use ($request) {
                $q->whereNotIn('status', ['cancelled'])
                  ->where('check_in',  '<', $request->check_out)
                  ->where('check_out', '>', $request->check_in);
            });
        }

        $rooms = $query->orderByDesc('is_popular')->get();

        return view('rooms.index', compact('rooms'));
    }
}
