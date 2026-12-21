@extends('layouts.app')

@section('title', $guest->fullName())

@section('content')
    <a href="{{ route('guests.index') }}" class="text-sm text-brand-600 hover:underline">&larr; Vsi gostje</a>

    <div class="card mt-4">
        <h1 class="text-2xl font-bold">{{ $guest->fullName() }}</h1>

        <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-3">
            <div>
                <dt class="text-slate-500">E-naslov</dt>
                <dd class="font-medium">{{ $guest->email }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Telefon</dt>
                <dd class="font-medium">{{ $guest->phone ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Država</dt>
                <dd class="font-medium">{{ $guest->country ?? '-' }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex gap-2">
            <a href="{{ route('guests.edit', $guest) }}" class="btn">Uredi</a>
            <form method="POST" action="{{ route('guests.destroy', $guest) }}" onsubmit="return confirm('Ali res želite izbrisati tega gosta? Izbrisale se bodo tudi njegove rezervacije.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-danger">Izbriši</button>
            </form>
        </div>
    </div>

    <h2 class="mt-8 mb-3 text-lg font-semibold">Rezervacije gosta</h2>
    <div class="card p-0">
        @forelse ($guest->reservations as $reservation)
            <a href="{{ route('reservations.show', $reservation) }}" class="flex items-center justify-between border-b border-slate-100 px-6 py-3 text-sm last:border-0 hover:bg-slate-50">
                <span class="font-medium">Soba {{ $reservation->room->number }} - {{ $reservation->room->name }}</span>
                <span class="text-slate-500">{{ $reservation->check_in->format('d. m. Y') }} - {{ $reservation->check_out->format('d. m. Y') }}</span>
            </a>
        @empty
            <p class="px-6 py-4 text-sm text-slate-500">Gost še nima rezervacij.</p>
        @endforelse
    </div>
@endsection
