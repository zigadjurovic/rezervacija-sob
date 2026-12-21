<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReservationRequest;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $reservations = Reservation::with(['room', 'guest'])->orderBy('check_in');

        if ($request->filled('room_id')) {
            $reservations->where('room_id', $request->room_id);
        }

        $reservations = $reservations->paginate(10)->withQueryString();
        $rooms = Room::orderBy('number')->get();

        return view('reservations.index', compact('reservations', 'rooms'));
    }

    public function create()
    {
        $reservation = new Reservation(['guests_count' => 1, 'is_confirmed' => false]);
        $rooms = Room::orderBy('number')->get();
        $guests = Guest::orderBy('last_name')->get();

        return view('reservations.create', compact('reservation', 'rooms', 'guests'));
    }

    public function store(ReservationRequest $request)
    {
        $reservation = Reservation::create($request->validated());

        return redirect()->route('reservations.show', $reservation)
            ->with('success', 'Rezervacija je dodana.');
    }

    public function show(Reservation $reservation)
    {
        $reservation->load(['room', 'guest']);

        return view('reservations.show', compact('reservation'));
    }

    public function edit(Reservation $reservation)
    {
        $rooms = Room::orderBy('number')->get();
        $guests = Guest::orderBy('last_name')->get();

        return view('reservations.edit', compact('reservation', 'rooms', 'guests'));
    }

    public function update(ReservationRequest $request, Reservation $reservation)
    {
        $reservation->update($request->validated());

        return redirect()->route('reservations.show', $reservation)
            ->with('success', 'Spremembe so shranjene.');
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();

        return redirect()->route('reservations.index')
            ->with('success', 'Rezervacija je izbrisana.');
    }
}
