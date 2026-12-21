@extends('layouts.app')

@section('title', 'Rezervacija')

@section('content')
    <a href="{{ route('reservations.index') }}" class="text-sm text-brand-600 hover:underline">&larr; Vse rezervacije</a>

    <div class="card mt-4">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <p class="text-sm text-slate-500">Rezervacija #{{ $reservation->id }}</p>
                <h1 class="text-2xl font-bold">
                    <a href="{{ route('guests.show', $reservation->guest) }}" class="hover:text-brand-600">{{ $reservation->guest->fullName() }}</a>
                </h1>
            </div>
            @if ($reservation->is_confirmed)
                <span class="badge bg-green-100 text-green-800">potrjena</span>
            @else
                <span class="badge bg-amber-100 text-amber-800">v čakanju</span>
            @endif
        </div>

        <dl class="mt-6 grid gap-4 text-sm sm:grid-cols-3">
            <div>
                <dt class="text-slate-500">Soba</dt>
                <dd class="font-medium">
                    <a href="{{ route('rooms.show', $reservation->room) }}" class="text-brand-600 hover:underline">{{ $reservation->room->number }} - {{ $reservation->room->name }}</a>
                </dd>
            </div>
            <div>
                <dt class="text-slate-500">Prihod</dt>
                <dd class="font-medium">{{ $reservation->check_in->format('d. m. Y') }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Odhod</dt>
                <dd class="font-medium">{{ $reservation->check_out->format('d. m. Y') }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Število oseb</dt>
                <dd class="font-medium">{{ $reservation->guests_count }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Število noči</dt>
                <dd class="font-medium">{{ $reservation->nights() }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Skupna cena</dt>
                <dd class="text-lg font-bold">{{ number_format($reservation->totalPrice(), 2, ',', '.') }} €</dd>
            </div>
        </dl>

        @if ($reservation->note)
            <div class="mt-6 rounded-lg bg-slate-50 p-4 text-sm">
                <p class="text-slate-500">Opomba</p>
                <p>{{ $reservation->note }}</p>
            </div>
        @endif

        <div class="mt-6 flex gap-2">
            <a href="{{ route('reservations.edit', $reservation) }}" class="btn">Uredi</a>
            <form method="POST" action="{{ route('reservations.destroy', $reservation) }}" onsubmit="return confirm('Ali res želite izbrisati to rezervacijo?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-danger">Izbriši</button>
            </form>
        </div>
    </div>
@endsection
