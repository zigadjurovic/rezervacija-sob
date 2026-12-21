@extends('layouts.app')

@section('title', 'Rezervacije')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold">Rezervacije</h1>
        <a href="{{ route('reservations.create') }}" class="btn">+ Nova rezervacija</a>
    </div>

    <form method="GET" action="{{ route('reservations.index') }}" class="mb-4 flex gap-2">
        <select name="room_id" class="input max-w-xs">
            <option value="">Vse sobe</option>
            @foreach ($rooms as $room)
                <option value="{{ $room->id }}" @selected(request('room_id') == $room->id)>Soba {{ $room->number }} - {{ $room->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-light">Filtriraj</button>
    </form>

    <div class="card overflow-x-auto p-0">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="table-head">Gost</th>
                    <th class="table-head">Soba</th>
                    <th class="table-head">Prihod</th>
                    <th class="table-head">Odhod</th>
                    <th class="table-head">Osebe</th>
                    <th class="table-head">Status</th>
                    <th class="table-head"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($reservations as $reservation)
                    <tr class="hover:bg-slate-50">
                        <td class="table-cell font-medium">
                            <a href="{{ route('reservations.show', $reservation) }}" class="hover:text-brand-600">{{ $reservation->guest->fullName() }}</a>
                        </td>
                        <td class="table-cell">{{ $reservation->room->number }}</td>
                        <td class="table-cell">{{ $reservation->check_in->format('d. m. Y') }}</td>
                        <td class="table-cell">{{ $reservation->check_out->format('d. m. Y') }}</td>
                        <td class="table-cell">{{ $reservation->guests_count }}</td>
                        <td class="table-cell">
                            @if ($reservation->is_confirmed)
                                <span class="badge bg-green-100 text-green-800">potrjena</span>
                            @else
                                <span class="badge bg-amber-100 text-amber-800">v čakanju</span>
                            @endif
                        </td>
                        <td class="table-cell text-right">
                            <a href="{{ route('reservations.edit', $reservation) }}" class="font-medium text-brand-600 hover:underline">Uredi</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="table-cell text-center text-slate-500">Ni rezervacij.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4 flex items-center justify-between text-sm">
        <span class="text-slate-500">Stran {{ $reservations->currentPage() }} od {{ $reservations->lastPage() }}</span>
        <div class="flex gap-2">
            @if ($reservations->previousPageUrl())
                <a href="{{ $reservations->previousPageUrl() }}" class="btn-light">Prejšnja</a>
            @endif
            @if ($reservations->nextPageUrl())
                <a href="{{ $reservations->nextPageUrl() }}" class="btn-light">Naslednja</a>
            @endif
        </div>
    </div>
@endsection
