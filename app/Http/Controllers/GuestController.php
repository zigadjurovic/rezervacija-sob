<?php

namespace App\Http\Controllers;

use App\Http\Requests\GuestRequest;
use App\Models\Guest;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index(Request $request)
    {
        $guests = Guest::withCount('reservations')->orderBy('last_name');

        if ($request->filled('search')) {
            $guests->where(function ($query) use ($request) {
                $query->where('first_name', 'like', '%' . $request->search . '%')
                    ->orWhere('last_name', 'like', '%' . $request->search . '%');
            });
        }

        $guests = $guests->get();

        return view('guests.index', compact('guests'));
    }

    public function create()
    {
        $guest = new Guest();

        return view('guests.create', compact('guest'));
    }

    public function store(GuestRequest $request)
    {
        $guest = Guest::create($request->validated());

        return redirect()->route('guests.show', $guest)
            ->with('success', 'Gost je dodan.');
    }

    public function show(Guest $guest)
    {
        $guest->load(['reservations' => fn ($query) => $query->with('room')->orderBy('check_in')]);

        return view('guests.show', compact('guest'));
    }

    public function edit(Guest $guest)
    {
        return view('guests.edit', compact('guest'));
    }

    public function update(GuestRequest $request, Guest $guest)
    {
        $guest->update($request->validated());

        return redirect()->route('guests.show', $guest)
            ->with('success', 'Spremembe so shranjene.');
    }

    public function destroy(Guest $guest)
    {
        $guest->delete();

        return redirect()->route('guests.index')
            ->with('success', 'Gost je izbrisan.');
    }
}
