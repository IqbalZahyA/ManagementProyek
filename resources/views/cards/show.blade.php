<x-site-layout :title="$card->name">
    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto grid max-w-7xl md:grid-cols-2">
            <div class="grid min-h-[320px] place-items-center bg-indigo-50 text-indigo-300 md:border-r md:border-slate-200">
                @if($card->image_url)
                    <img src="{{ $card->image_url }}" alt="{{ $card->name }}" class="max-h-[460px] object-contain p-6">
                @else
                    <x-icon-image class="w-32 h-32"/>
                @endif
            </div>
            <div class="flex flex-col p-8 sm:p-12">
                <h1 class="text-3xl font-extrabold text-indigo-950 sm:text-4xl">{{ $card->name }}</h1>
                <div class="mt-3 flex flex-wrap gap-2">
                    <span class="rounded-full bg-indigo-100 px-3 py-1 text-sm font-semibold text-indigo-700">{{ $card->game->name }}</span>
                    @if($card->rarity)<span class="rounded-full bg-orange-100 px-3 py-1 text-sm font-semibold text-orange-700">{{ $card->rarity }}</span>@endif
                    @foreach($card->categories as $c)<span class="rounded-full bg-slate-100 px-3 py-1 text-sm text-slate-600">{{ $c->name }}</span>@endforeach
                </div>
                <p class="mt-6 leading-relaxed text-slate-600">{{ $card->description ?: 'Belum ada deskripsi.' }}</p>
                <div class="mt-auto pt-10">
                    <p class="text-sm text-slate-500">Harga pasar</p>
                    <p class="text-4xl font-extrabold text-orange-600">{{ $card->lowest_price }}</p>
                    <p class="text-sm text-slate-500">{{ number_format($card->price_yen) }} Yen</p>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 pt-12 sm:px-6">
        <x-section-title>Store List</x-section-title>
        <form method="GET" class="mb-6">
            <input type="search" name="s" value="{{ $s }}" placeholder="Search Store..."
                   class="w-full rounded-xl border-slate-300 px-5 py-3 focus:border-indigo-500 focus:ring-indigo-500">
        </form>
        <div class="grid gap-4 md:grid-cols-2">
            @forelse($stores as $store)
                <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
                    <div class="grid h-36 place-items-center overflow-hidden bg-orange-50 text-orange-300">
                        @if($store->logo_url)<img src="{{ $store->logo_url }}" class="h-full w-full object-cover" alt="{{ $store->name }}">@else<x-icon-image class="w-12 h-12"/>@endif
                    </div>
                    <div class="border-t border-slate-200 p-5">
                        <div class="flex items-start justify-between gap-3">
                            <h3 class="text-lg font-bold text-slate-900">{{ $store->name }}</h3>
                            <span class="rounded-full bg-orange-100 px-3 py-0.5 text-sm font-bold text-orange-700">★ {{ number_format($store->rating, 1) }}</span>
                        </div>
                        <p class="mt-1 text-sm text-slate-500">{{ $store->description }}</p>
                        <div class="mt-5 flex items-end justify-between">
                            <div>
                                <p class="text-xl font-extrabold text-indigo-950">{{ $store->formatPrice($store->pivot->price) }}</p>
                                <p class="text-xs text-slate-400">Update {{ $store->pivot->updated_at?->format('d M Y') }}</p>
                            </div>
                            <a href="{{ $store->url }}" target="_blank" rel="noopener"
                               class="rounded-lg bg-indigo-600 px-6 py-2 font-bold text-white hover:bg-indigo-700">Visit</a>
                        </div>
                    </div>
                </div>
            @empty
                <p class="col-span-full rounded-xl border border-dashed border-slate-300 p-10 text-center text-slate-500">Belum ada data toko untuk kartu ini.</p>
            @endforelse
        </div>
        <p class="mt-6 text-sm text-slate-500">Harga dan stok dapat berbeda dari kondisi aktual pada situs toko.</p>
    </section>
</x-site-layout>
