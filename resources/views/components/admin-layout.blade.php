<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Admin' }} — DigiDex Admin</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/brand/DGLogo02.jpg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif
        }
    </style>
</head>

<body class="bg-slate-100 text-slate-800 antialiased">
    <header class="flex h-16 items-center justify-between bg-indigo-950 px-4 text-white sm:px-6">
        <a href="{{ route('home') }}" class="text-xl"><x-logo /></a>
        <div class="flex items-center gap-4">
            <span class="font-semibold">Welcome, {{ auth()->user()->username ?? 'Admin' }}</span>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button
                    class="rounded-lg border border-indigo-400 px-3 py-1.5 text-sm hover:bg-indigo-900">Logout</button>
            </form>
        </div>
    </header>
    <div class="flex min-h-[calc(100vh-4rem)]">
        <aside class="w-52 shrink-0 border-r border-slate-200 bg-white p-4 sm:w-64">
            @php $nav = [
                ['Cards', 'admin.cards.index', 'admin.cards.*', 'layers'],
                ['Stores', 'admin.stores.index', 'admin.stores.*', 'store'],
            ]; @endphp
            <ul class="space-y-1 font-semibold">
                @foreach($nav as [$label, $route, $pattern, $icon])
                    <li><a href="{{ route($route) }}"
                            class="flex items-center gap-3 rounded-lg px-3 py-3 {{ request()->routeIs($pattern) ? 'bg-indigo-600 text-white' : 'hover:bg-indigo-50 hover:text-indigo-600' }}">
                            <x-dynamic-component :component="'lucide-' . $icon" class="h-5 w-5" />{{ $label }}</a></li>
                @endforeach
            </ul>
        </aside>
        <main class="min-w-0 flex-1 p-6 sm:p-10">
            @if(session('ok'))
            <div class="mb-6 rounded-lg bg-emerald-100 px-4 py-3 text-emerald-800">{{ session('ok') }}</div>@endif
            {{ $slot }}
        </main>
    </div>
</body>

</html>