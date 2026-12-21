@extends('layouts.app')

@section('title', 'Soba ' . $room->number)

@section('content')
    <a href="{{ route('rooms.index') }}" class="text-sm text-brand-600 hover:underline">&larr; Vse sobe</a>

    <div class="card mt-4">
        <p class="text-sm font-semibold text-brand-600">Soba {{ $room->number }}</p>
        <h1 class="text-2xl font-bold">{{ $room->name }}</h1>

        <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-3">
            <div>
                <dt class="text-slate-500">Kapaciteta</dt>
                <dd class="font-medium">{{ $room->capacity }} oseb</dd>
            </div>
            <div>
                <dt class="text-slate-500">Cena na noč</dt>
                <dd class="font-medium">{{ number_format($room->price_per_night, 2, ',', '.') }} €</dd>
            </div>
            <div>
                <dt class="text-slate-500">Balkon</dt>
                <dd class="font-medium">{{ $room->has_balcony ? 'da' : 'ne' }}</dd>
            </div>
        </dl>

        @if ($room->description)
            <p class="mt-4 text-sm text-slate-600">{{ $room->description }}</p>
        @endif

        <div class="mt-6 flex gap-2">
            <a href="{{ route('rooms.edit', $room) }}" class="btn">Uredi</a>
            <form method="POST" action="{{ route('rooms.destroy', $room) }}" onsubmit="return confirm('Ali res želite izbrisati to sobo? Izbrisale se bodo tudi njene rezervacije.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-danger">Izbriši</button>
            </form>
        </div>
    </div>

    <h2 class="mt-8 mb-3 text-lg font-semibold">Rezervacije sobe</h2>
    <div class="card p-0">
        @forelse ($room->reservations as $reservation)
            <a href="{{ route('reservations.show', $reservation) }}" class="flex items-center justify-between border-b border-slate-100 px-6 py-3 text-sm last:border-0 hover:bg-slate-50">
                <span class="font-medium">{{ $reservation->guest->fullName() }}</span>
                <span class="text-slate-500">{{ $reservation->check_in->format('d. m. Y') }} - {{ $reservation->check_out->format('d. m. Y') }}</span>
            </a>
        @empty
            <p class="px-6 py-4 text-sm text-slate-500">Soba še nima rezervacij.</p>
        @endforelse
    </div>
@endsection
