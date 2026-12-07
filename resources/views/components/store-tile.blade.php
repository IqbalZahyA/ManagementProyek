@props(['store'])
<a href="{{ $store->url }}" target="_blank" rel="noopener"
    class="group flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white transition hover:border-orange-400 hover:shadow-lg hover:shadow-orange-100">
    <div class="grid h-40 place-items-center overflow-hidden bg-orange-50 text-orange-300">
        @if($store->logo_url)
            <img src="{{ $store->logo_url }}" alt="{{ $store->name }}" class="h-full w-full object-cover">
        @else
            <x-icon-image class="w-14 h-14" />
        @endif
    </div>
    <div class="flex items-end justify-between gap-4 border-t border-slate-200 p-4">
        <div>
            <h3 class="font-bold text-slate-900 group-hover:text-orange-600">{{ $store->name }}</h3>
            <p class="text-sm text-slate-500">{{ $store->country }} · {{ $store->cards_count }} kartu</p>
        </div>
        <span class="rounded-full bg-orange-100 px-3 py-1 text-sm font-bold text-orange-700">★
            {{ number_format($store->rating, 1) }}</span>
    </div>
</a>