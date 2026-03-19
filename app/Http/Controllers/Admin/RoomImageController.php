<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomImageController extends Controller
{
    /** Upload one or more images for a room */
    public function store(Request $request, Room $room)
    {
        $request->validate([
            'images'   => 'required|array|min:1',
            'images.*' => 'image|max:5120', // 5 MB each
        ]);

        $nextOrder = $room->images()->max('sort_order') + 1;
        $isFirst   = $room->images()->count() === 0;

        foreach ($request->file('images') as $file) {
            $path = $file->store('room-images', 'public');

            $room->images()->create([
                'path'       => $path,
                'is_cover'   => $isFirst, // first upload auto-becomes cover
                'sort_order' => $nextOrder++,
            ]);

            $isFirst = false;
        }

        return back()->with('success', 'Images uploaded.');
    }

    /** Set one image as the cover (unsets all others) */
    public function setCover(Room $room, RoomImage $image)
    {
        // Unset all covers for this room then set the chosen one
        $room->images()->update(['is_cover' => false]);
        $image->update(['is_cover' => true]);

        return back()->with('success', 'Cover image updated.');
    }

    /** Update caption */
    public function updateCaption(Request $request, RoomImage $image)
    {
        $request->validate(['caption' => 'nullable|string|max:200']);
        $image->update(['caption' => $request->caption]);
        return back()->with('success', 'Caption saved.');
    }

    /** Delete one image */
    public function destroy(Room $room, RoomImage $image)
    {
        Storage::disk('public')->delete($image->path);
        $wasCover = $image->is_cover;
        $image->delete();

        // If we deleted the cover, auto-promote the next image
        if ($wasCover) {
            $room->images()->orderBy('sort_order')->first()?->update(['is_cover' => true]);
        }

        return back()->with('success', 'Image deleted.');
    }

    /** AJAX drag-to-reorder: POST { order: [id, id, ...] } */
    public function reorder(Request $request, Room $room)
    {
        foreach ($request->order as $i => $id) {
            RoomImage::where('id', $id)->where('room_id', $room->id)
                     ->update(['sort_order' => $i]);
        }
        return response()->json(['ok' => true]);
    }
}
