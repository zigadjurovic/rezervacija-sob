<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoomRequest;
use App\Models\Room;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::withCount('reservations')->orderBy('number')->get();

        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        $room = new Room(['capacity' => 2, 'has_balcony' => false]);

        return view('rooms.create', compact('room'));
    }

    public function store(RoomRequest $request)
    {
        $room = Room::create($request->validated());

        return redirect()->route('rooms.show', $room)
            ->with('success', 'Soba je dodana.');
    }

    public function show(Room $room)
    {
        $room->load(['reservations' => fn ($query) => $query->with('guest')->orderBy('check_in')]);

        return view('rooms.show', compact('room'));
    }

    public function edit(Room $room)
    {
        return view('rooms.edit', compact('room'));
    }

    public function update(RoomRequest $request, Room $room)
    {
        $room->update($request->validated());

        return redirect()->route('rooms.show', $room)
            ->with('success', 'Spremembe so shranjene.');
    }

    public function destroy(Room $room)
    {
        $room->delete();

        return redirect()->route('rooms.index')
            ->with('success', 'Soba je izbrisana.');
    }
}
