@extends('layouts.app')

@section('title', 'Sobe')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold">Sobe</h1>
        <a href="{{ route('rooms.create') }}" class="btn">+ Nova soba</a>
    </div>

    @if ($rooms->isEmpty())
        <div class="card text-center text-slate-500">Ni še nobene sobe.</div>
    @else
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($rooms as $room)
                <div class="card flex flex-col">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-semibold text-brand-600">Soba {{ $room->number }}</p>
                            <h2 class="text-lg font-semibold">
                                <a href="{{ route('rooms.show', $room) }}" class="hover:text-brand-600">{{ $room->name }}</a>
                            </h2>
                        </div>
                        <span class="text-lg font-bold">{{ number_format($room->price_per_night, 2, ',', '.') }} €</span>
                    </div>
                    <p class="mt-2 text-sm text-slate-500">
                        {{ $room->capacity }} {{ $room->capacity == 1 ? 'oseba' : 'osebe' }}
                        @if ($room->has_balcony)
                            · balkon
                        @endif
                    </p>
                    <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-4 text-sm">
                        <span class="text-slate-500">Rezervacij: {{ $room->reservations_count }}</span>
                        <a href="{{ route('rooms.edit', $room) }}" class="font-medium text-brand-600 hover:underline">Uredi</a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
