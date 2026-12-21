@extends('layouts.app')

@section('title', 'Nov gost')

@section('content')
    <div class="mx-auto max-w-2xl">
        <h1 class="text-2xl font-bold">Nov gost</h1>
        <p class="mb-6 text-sm text-slate-500">Vpišite podatke o novem gostu.</p>

        <form method="POST" action="{{ route('guests.store') }}" class="card">
            @csrf
            @include('guests._form')

            <div class="mt-6 flex gap-2">
                <button type="submit" class="btn">Shrani</button>
                <a href="{{ route('guests.index') }}" class="btn-light">Prekliči</a>
            </div>
        </form>
    </div>
@endsection
