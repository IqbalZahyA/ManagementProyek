<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'DigiDex' }} — DigiDex</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/brand/DGLogo02.jpg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif
        }

        [x-cloak] {
            display: none !important
        }
    </style>
</head>

<body class="min-h-screen bg-slate-50 text-slate-800 antialiased" x-data="{ menu: false }"
    @keydown.escape.window="menu = false">

    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6">
            <a href="{{ route('home') }}" class="text-xl text-indigo-950"><x-logo /></a>
            <nav class="flex items-center gap-1 sm:gap-3">
                <a href="{{ route('home') }}"
                    class="rounded-lg px-3 py-2 text-sm font-semibold hover:bg-indigo-50 hover:text-indigo-600 {{ request()->routeIs('home') ? 'text-indigo-600' : '' }}">Home</a>
                <a href="{{ route('about') }}"
                    class="rounded-lg px-3 py-2 text-sm font-semibold hover:bg-indigo-50 hover:text-indigo-600 {{ request()->routeIs('about') ? 'text-indigo-600' : '' }}">About
                    Us</a>
                <a href="{{ auth()->check() ? route('profile.edit') : route('login') }}" aria-label="Akun"
                    class="grid h-9 w-9 place-items-center overflow-hidden rounded-full border-2 border-indigo-200 text-indigo-600 hover:bg-indigo-50">
                    @if(auth()->check() && auth()->user()->avatar_url)
                        <img src="{{ auth()->user()->avatar_url }}" alt="" class="h-full w-full object-cover">
                    @else
                        <x-lucide-user class="w-5 h-5" />
                    @endif
                </a>
                <button @click="menu = true" aria-label="Buka menu"
                    class="grid h-9 w-9 place-items-center rounded-lg hover:bg-indigo-50">
                    <svg class="h-6 w-6 text-indigo-950" fill="none" stroke="currentColor" stroke-width="2.2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </nav>
        </div>
    </header>

    <div x-show="menu" x-cloak class="fixed inset-0 z-40 bg-slate-900/50" @click="menu = false" x-transition.opacity>
    </div>
    <aside x-show="menu" x-cloak x-transition:enter="transition duration-200"
        x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
        x-transition:leave="transition duration-150" x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="fixed inset-y-0 right-0 z-50 w-72 border-l border-slate-200 bg-white shadow-2xl">
        <div class="flex h-16 items-center justify-between border-b border-slate-200 px-5">
            <span class="text-xl font-extrabold text-indigo-950">Menu</span>
            <button @click="menu = false" aria-label="Tutup menu" class="rounded-lg p-2 hover:bg-slate-100">✕</button>
        </div>
        <ul class="space-y-1 p-4 font-semibold">
            @auth
                @php $items = [
                    ['Profile', route('profile.edit'), 'user'],
                    ['Account', route('profile.account'), 'settings'],
                    ['Stores', route('stores.index'), 'store'],
                    ['Cards', route('cards.index'), 'layers'],
                ]; @endphp
            @else
                @php $items = [
                    ['Stores', route('stores.index'), 'store'],
                    ['Cards', route('cards.index'), 'layers'],
                ]; @endphp
            @endauth
            @foreach($items as [$label, $url, $icon])
                <li><a href="{{ $url }}"
                        class="flex items-center gap-4 rounded-lg px-3 py-3 hover:bg-indigo-50 hover:text-indigo-600">
                        <span class="grid h-10 w-10 place-items-center rounded-full bg-indigo-100 text-indigo-600">
                            <x-dynamic-component :component="'lucide-' . $icon" class="h-5 w-5" />
                        </span>{{ $label }}
                    </a></li>
            @endforeach
            @auth
                @if(auth()->user()->isAdmin())
                    <li><a href="{{ route('admin.cards.index') }}"
                            class="flex items-center gap-4 rounded-lg px-3 py-3 text-orange-600 hover:bg-orange-50">
                            <span class="grid h-10 w-10 place-items-center rounded-full bg-orange-100"><x-lucide-shield
                                    class="h-5 w-5" /></span>Admin Panel</a></li>
                @endif
                <li>
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button class="flex w-full items-center gap-4 rounded-lg px-3 py-3 text-left hover:bg-slate-100">
                            <span
                                class="grid h-10 w-10 place-items-center rounded-full bg-slate-100 text-slate-600"><x-lucide-log-out
                                    class="h-5 w-5" /></span>Logout</button>
                    </form>
                </li>
            @else
                <li><a href="{{ route('login') }}" class="block rounded-lg bg-slate-100 px-3 py-3 text-center hover:bg-slate-200">Login</a></li>
                <li><a href="{{ route('register') }}"
                        class="block rounded-lg bg-orange-500 px-3 py-3 text-center text-white hover:bg-orange-600">Sign
                        Up</a></li>
            @endauth
        </ul>
    </aside>

    <main>{{ $slot }}</main>

    <footer class="mt-20 bg-indigo-950 py-10 text-center text-sm text-indigo-200">
        <p class="font-bold text-white">DigiDex</p>
        <p class="mt-1">Harga dan stok dapat berbeda dari kondisi aktual di situs toko.</p>
    </footer>
</body>

</html>