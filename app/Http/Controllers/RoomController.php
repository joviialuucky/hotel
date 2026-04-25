<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use App\Http\Requests\StoreRoomRequest;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::paginate(15);
        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('rooms.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_number' => 'required',
            'room_type' => 'required',
            'price_per_night' => 'required',
            'capacity' => 'required',
            'status' => 'required',
        ]);

        Room::create($request->all());

        return redirect('/rooms');
    }

    public function edit(Room $room)
    {
        return view('rooms.edit', compact('room'));
    }

    public function update(Request $request, Room $room)
    {
        $room->update($request->all());
        return redirect('/rooms');
    }

    public function destroy(Room $room)
    {
        if ($room->reservations()->count() > 0) {
            return back()->with('error', 'Cannot delete room with reservations');
        }

        $room->delete();
        return redirect('/rooms');
    }
}