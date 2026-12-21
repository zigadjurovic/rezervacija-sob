@extends('layouts.app')

@section('title', 'Urejanje rezervacije')

@section('content')
    <div class="mx-auto max-w-2xl">
        <h1 class="text-2xl font-bold">Urejanje rezervacije</h1>
        <p class="mb-6 text-sm text-slate-500">Spremenite podatke in jih shranite.</p>

        <form method="POST" action="{{ route('reservations.update', $reservation) }}" class="card">
            @csrf
            @method('PUT')
            @include('reservations._form')

            <div class="mt-6 flex gap-2">
                <button type="submit" class="btn">Shrani spremembe</button>
                <a href="{{ route('reservations.show', $reservation) }}" class="btn-light">Prekliči</a>
            </div>
        </form>
    </div>
@endsection
