@extends('layouts.app')

@section('title', 'Gostje')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold">Gostje</h1>
        <a href="{{ route('guests.create') }}" class="btn">+ Nov gost</a>
    </div>

    <form method="GET" action="{{ route('guests.index') }}" class="mb-4 flex gap-2">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Iskanje po imenu ali priimku" class="input max-w-sm">
        <button type="submit" class="btn-light">Išči</button>
    </form>

    <div class="card overflow-x-auto p-0">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="table-head">Ime in priimek</th>
                    <th class="table-head">E-naslov</th>
                    <th class="table-head">Država</th>
                    <th class="table-head">Rezervacij</th>
                    <th class="table-head"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($guests as $guest)
                    <tr class="hover:bg-slate-50">
                        <td class="table-cell font-medium">
                            <a href="{{ route('guests.show', $guest) }}" class="hover:text-brand-600">{{ $guest->fullName() }}</a>
                        </td>
                        <td class="table-cell">{{ $guest->email }}</td>
                        <td class="table-cell">{{ $guest->country ?? '-' }}</td>
                        <td class="table-cell">{{ $guest->reservations_count }}</td>
                        <td class="table-cell text-right">
                            <a href="{{ route('guests.edit', $guest) }}" class="font-medium text-brand-600 hover:underline">Uredi</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="table-cell text-center text-slate-500">Ni najdenih gostov.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
