<?php

namespace App\Http\Controllers;

use App\Models\Room;

class HomeController extends Controller
{
    public function index()
    {
        $rooms = Room::where('status', 'available')
            ->orderByDesc('is_popular')
            ->take(5)
            ->get();

        return view('home.index', compact('rooms'));
    }
}
