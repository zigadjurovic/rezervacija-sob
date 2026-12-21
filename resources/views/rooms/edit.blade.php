@extends('layouts.app')

@section('title', 'Urejanje sobe')

@section('content')
    <div class="mx-auto max-w-2xl">
        <h1 class="text-2xl font-bold">Urejanje sobe</h1>
        <p class="mb-6 text-sm text-slate-500">Spremenite podatke in jih shranite.</p>

        <form method="POST" action="{{ route('rooms.update', $room) }}" class="card">
            @csrf
            @method('PUT')
            @include('rooms._form')

            <div class="mt-6 flex gap-2">
                <button type="submit" class="btn">Shrani spremembe</button>
                <a href="{{ route('rooms.show', $room) }}" class="btn-light">Prekliči</a>
            </div>
        </form>
    </div>
@endsection
