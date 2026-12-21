<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Rezervacije sob')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=inter:400,500,600,700">
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen flex-col bg-slate-50 text-slate-800">
    <header class="bg-brand-700">
        <nav class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-3 px-4 py-3">
            <a href="{{ route('reservations.index') }}" class="text-lg font-semibold text-white">Rezervacije sob</a>
            <div class="flex gap-1 text-sm">
                <a href="{{ route('reservations.index') }}" class="rounded-md px-3 py-1.5 {{ request()->routeIs('reservations.*') ? 'bg-white/15 text-white' : 'text-brand-100 hover:text-white' }}">Rezervacije</a>
                <a href="{{ route('rooms.index') }}" class="rounded-md px-3 py-1.5 {{ request()->routeIs('rooms.*') ? 'bg-white/15 text-white' : 'text-brand-100 hover:text-white' }}">Sobe</a>
                <a href="{{ route('guests.index') }}" class="rounded-md px-3 py-1.5 {{ request()->routeIs('guests.*') ? 'bg-white/15 text-white' : 'text-brand-100 hover:text-white' }}">Gostje</a>
            </div>
        </nav>
    </header>

    <main class="mx-auto w-full max-w-5xl flex-1 px-4 py-8">
        @if (session('success'))
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-slate-200 py-6 text-center text-sm text-slate-500">
        Rezervacije sob - Žiga Djurovič, {{ date('Y') }}
    </footer>
</body>
</html>
