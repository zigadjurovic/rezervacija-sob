@extends('layouts.app')

@section('title', 'Nova soba')

@section('content')
    <div class="mx-auto max-w-2xl">
        <h1 class="text-2xl font-bold">Nova soba</h1>
        <p class="mb-6 text-sm text-slate-500">Vpišite podatke o novi sobi.</p>

        <form method="POST" action="{{ route('rooms.store') }}" class="card">
            @csrf
            @include('rooms._form')

            <div class="mt-6 flex gap-2">
                <button type="submit" class="btn">Shrani</button>
                <a href="{{ route('rooms.index') }}" class="btn-light">Prekliči</a>
            </div>
        </form>
    </div>
@endsection
