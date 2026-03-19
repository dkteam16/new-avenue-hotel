<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /* ===== DASHBOARD ===== */
    public function dashboard()
    {
        $stats = [
            'total_bookings'  => Booking::count(),
            'total_revenue'   => Booking::where('payment_status', 'paid')->sum('total_price'),
            'total_rooms'     => Room::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
        ];

        $recentBookings = Booking::with(['user', 'room'])->latest()->take(10)->get();
        $rooms          = Room::all();

        return view('admin.dashboard', compact('stats', 'recentBookings', 'rooms'));
    }

    /* ===== ROOMS ===== */
    public function roomsIndex()
    {
        $rooms = Room::latest()->get();
        return view('admin.rooms.index', compact('rooms'));
    }

    public function roomsCreate()
    {
        return view('admin.rooms.form');
    }

    public function roomsStore(Request $request)
    {
        $data = $request->validate([
            'name'               => 'required|string|max:255',
            'room_number'        => 'nullable|string|max:20',
            'room_type'          => 'required|in:standard,suite',
            'price_per_night'    => 'nullable|numeric|min:0',
            'weekday_price'      => 'nullable|numeric|min:0',
            'weekend_price'      => 'nullable|numeric|min:0',
            'weekly_price'       => 'nullable|numeric|min:0',
            'has_weekend_pricing' => 'boolean',
            'has_weekly_pricing'  => 'boolean',
            'description'        => 'nullable|string',
            'ac'                 => 'boolean',
            'wifi'               => 'boolean',
            'tv'                 => 'boolean',
            'balcony'            => 'boolean',
            'bed_count'          => 'nullable|integer|min:1|max:10',
            'status'             => 'required|in:available,maintenance,unavailable',
            'image'              => 'nullable|image|max:2048',
        ]);

        $data['has_weekend_pricing'] = $request->boolean('has_weekend_pricing');
        $data['has_weekly_pricing']  = $request->boolean('has_weekly_pricing');
        $data['ac']     = $request->boolean('ac');
        $data['wifi']   = $request->boolean('wifi');
        $data['tv']     = $request->boolean('tv');
        $data['balcony'] = $request->boolean('balcony');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('rooms', 'public');
        }

        Room::create($data);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Room created successfully.');
    }

    public function roomsEdit(Room $room)
    {
        return view('admin.rooms.form', compact('room'));
    }

    public function roomsUpdate(Request $request, Room $room)
    {
        $data = $request->validate([
            'name'               => 'required|string|max:255',
            'room_number'        => 'nullable|string|max:20',
            'room_type'          => 'required|in:standard,suite',
            'price_per_night'    => 'nullable|numeric|min:0',
            'weekday_price'      => 'nullable|numeric|min:0',
            'weekend_price'      => 'nullable|numeric|min:0',
            'weekly_price'       => 'nullable|numeric|min:0',
            'has_weekend_pricing' => 'boolean',
            'has_weekly_pricing'  => 'boolean',
            'description'        => 'nullable|string',
            'ac'                 => 'boolean',
            'wifi'               => 'boolean',
            'tv'                 => 'boolean',
            'balcony'            => 'boolean',
            'bed_count'          => 'nullable|integer|min:1|max:10',
            'status'             => 'required|in:available,maintenance,unavailable',
            'image'              => 'nullable|image|max:2048',
        ]);

        $data['has_weekend_pricing'] = $request->boolean('has_weekend_pricing');
        $data['has_weekly_pricing']  = $request->boolean('has_weekly_pricing');
        $data['ac']     = $request->boolean('ac');
        $data['wifi']   = $request->boolean('wifi');
        $data['tv']     = $request->boolean('tv');
        $data['balcony'] = $request->boolean('balcony');

        if ($request->hasFile('image')) {
            if ($room->image) Storage::disk('public')->delete($room->image);
            $data['image'] = $request->file('image')->store('rooms', 'public');
        }

        $room->update($data);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Room updated successfully.');
    }

    public function roomsDestroy(Room $room)
    {
        if ($room->image) Storage::disk('public')->delete($room->image);
        $room->delete();
        return redirect()->route('admin.rooms.index')
            ->with('success', 'Room deleted.');
    }

    /* ===== BOOKINGS ===== */
    public function bookingsIndex(Request $request)
    {
        $query = Booking::with(['user', 'room'])->latest();

        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->from) {
            $query->where('check_in', '>=', $request->from);
        }
        if ($request->to) {
            $query->where('check_out', '<=', $request->to);
        }

        $bookings = $query->paginate(20);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function bookingsShow(Booking $booking)
    {
        $booking->load(['user', 'room', 'bookingDetail']);
        return view('admin.bookings.show', compact('booking'));
    }

    public function bookingsConfirm(Booking $booking)
    {
        $booking->update(['status' => 'confirmed']);
        return back()->with('success', 'Booking confirmed.');
    }

    /* ===== USERS ===== */
    public function users()
    {
        $users = User::where('role', 'user')
            ->withCount('bookings')
            ->latest()
            ->paginate(20);

        return view('admin.users', compact('users'));
    }
}
