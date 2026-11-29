<x-admin-layout title="Cards">
    <h1 class="mb-6 text-3xl font-extrabold text-indigo-950">Cards</h1>
    <x-admin-tabs :tabs="$games->pluck('name', 'slug')->all()" :active="$active?->slug" param="game" :addUrl="route('admin.cards.create')"/>
    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-indigo-950 text-white">
                <tr><th class="px-4 py-3">ID</th><th class="px-4 py-3">Name</th><th class="px-4 py-3">Yen Price</th>
                    <th class="px-4 py-3">Rupiah Price</th><th class="px-4 py-3">Rarity</th><th class="px-4 py-3 text-right">Action</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($cards as $card)
                    <tr class="hover:bg-indigo-50/50">
                        <td class="px-4 py-3 font-mono">{{ $card->code }}</td>
                        <td class="px-4 py-3 font-semibold">{{ $card->name }}</td>
                        <td class="px-4 py-3">{{ number_format($card->price_yen) }} Yen</td>
                        <td class="px-4 py-3">Rp.{{ number_format($card->price_idr, 0, ',', '.') }}</td>
                        <td class="px-4 py-3"><span class="rounded-full bg-orange-100 px-2.5 py-0.5 font-bold text-orange-700">{{ $card->rarity }}</span></td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('admin.cards.edit', $card) }}" class="font-semibold text-indigo-600 hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.cards.destroy', $card) }}" onsubmit="return confirm('Hapus kartu ini?')">
                                    @csrf @method('DELETE')<button class="font-semibold text-red-600 hover:underline">Delete</button></form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">Belum ada kartu. Klik Add + untuk menambahkan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin-layout>
