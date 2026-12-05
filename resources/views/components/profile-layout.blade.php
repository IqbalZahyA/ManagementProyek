@props(['title' => 'Profile'])
@php
    $nav = [
        ['Profile', route('profile.edit'), 'profile.edit', 'user'],
        ['Account', route('profile.account'), 'profile.account*', 'settings'],
        ['ToS', route('profile.tos'), 'profile.tos', 'file-text'],
    ];
@endphp
<x-site-layout :title="$title">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
        <div class="grid gap-6 lg:grid-cols-[16rem_1fr]">
            <aside>
                <nav class="flex gap-2 overflow-x-auto rounded-xl border border-slate-200 bg-white p-3 font-semibold lg:flex-col">
                    @foreach($nav as [$label, $url, $pattern, $icon])
                        <a href="{{ $url }}"
                           class="flex shrink-0 items-center gap-3 rounded-lg px-3 py-3 {{ request()->routeIs($pattern) ? 'bg-indigo-600 text-white' : 'hover:bg-indigo-50 hover:text-indigo-600' }}">
                            <x-dynamic-component :component="'lucide-'.$icon" class="h-5 w-5"/>{{ $label }}
                        </a>
                    @endforeach
                </nav>
            </aside>

            <section class="min-w-0 rounded-xl border border-slate-200 bg-white p-6 sm:p-8">
                @if(session('ok'))
                    <div class="mb-6 rounded-lg bg-emerald-100 px-4 py-3 text-emerald-800">{{ session('ok') }}</div>
                @endif
                {{ $slot }}
            </section>
        </div>
    </div>
</x-site-layout>
