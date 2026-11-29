@props(['card'])
<a href="{{ route('cards.show', $card) }}"
   class="group flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white transition hover:border-indigo-400 hover:shadow-lg hover:shadow-indigo-100">
    <div class="grid aspect-[4/3] place-items-center bg-indigo-50 text-indigo-300">
        @if($card->image_url)
            <img src="{{ $card->image_url }}" alt="{{ $card->name }}" class="h-full w-full object-cover">
        @else
            <x-icon-image class="w-14 h-14"/>
        @endif
    </div>
    <div class="flex flex-1 flex-col gap-1 border-t border-slate-200 p-4">
        <h3 class="font-bold text-slate-900 group-hover:text-indigo-600">{{ $card->name }}</h3>
        <p class="text-sm text-slate-500">{{ $card->game->name }} · {{ $card->code }}</p>
        <p class="mt-auto pt-4 text-lg font-extrabold text-orange-600">{{ $card->lowest_price }}</p>
    </div>
</a>
