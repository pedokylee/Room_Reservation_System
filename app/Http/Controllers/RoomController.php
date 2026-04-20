<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::with('images')->active()->get();
        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('rooms.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:classroom,meeting,conference,training',
            'capacity' => 'required|integer|min:1',
            'facilities' => 'nullable|string',
            'location' => 'required|string',
            'is_active' => 'nullable|boolean',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $room = Room::create($validated);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('rooms', 'public');
                RoomImage::create([
                    'room_id' => $room->id,
                    'image_path' => $path,
                    'is_primary' => !$room->images()->exists(),
                ]);
            }
        }

        return redirect()->route('rooms.index')->with('success', 'Room created successfully!');
    }

    public function show(Room $room)
    {
        $room->load('images', 'reservations.user');
        return view('rooms.show', compact('room'));
    }

    public function edit(Room $room)
    {
        return view('rooms.edit', compact('room'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:classroom,meeting,conference,training',
            'capacity' => 'required|integer|min:1',
            'facilities' => 'nullable|string',
            'location' => 'required|string',
            'is_active' => 'nullable|boolean',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $room->update($validated);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('rooms', 'public');
                RoomImage::create([
                    'room_id' => $room->id,
                    'image_path' => $path,
                    'is_primary' => !$room->images()->exists(),
                ]);
            }
        }

        return redirect()->route('rooms.index')->with('success', 'Room updated successfully!');
    }

    public function destroy(Room $room)
    {
        foreach ($room->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }
        $room->delete();
        
        return redirect()->route('rooms.index')->with('success', 'Room deleted successfully!');
    }

    public function deleteImage(RoomImage $image)
    {
        $wasPrimary = $image->is_primary;
        $room = $image->room;

        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        if ($wasPrimary) {
            $room->images()->where('is_primary', false)->first()?->update(['is_primary' => true]);
        }
        
        return back()->with('success', 'Image deleted successfully!');
    }

    public function setPrimaryImage(RoomImage $image)
    {
        $image->room->images()->update(['is_primary' => false]);
        $image->update(['is_primary' => true]);
        
        return back()->with('success', 'Primary image set successfully!');
    }
}
