<x-admin-layout title="Stores">
    <h1 class="mb-6 text-3xl font-extrabold text-indigo-950">Stores</h1>
    <x-admin-tabs :tabs="array_combine($countries, $countries)" :active="$active" param="country" :addUrl="route('admin.stores.create')"/>
    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-indigo-950 text-white">
                <tr><th class="px-4 py-3">ID</th><th class="px-4 py-3">Name</th><th class="px-4 py-3">URL</th>
                    <th class="px-4 py-3">Rating</th><th class="px-4 py-3">Cards</th><th class="px-4 py-3 text-right">Action</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($stores as $store)
                    <tr class="hover:bg-indigo-50/50">
                        <td class="px-4 py-3 font-mono">{{ $store->id }}</td>
                        <td class="px-4 py-3 font-semibold">{{ $store->name }}</td>
                        <td class="px-4 py-3 text-indigo-600">{{ $store->url }}</td>
                        <td class="px-4 py-3">★ {{ number_format($store->rating, 1) }}</td>
                        <td class="px-4 py-3">{{ $store->cards_count }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('admin.stores.edit', $store) }}" class="font-semibold text-indigo-600 hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.stores.destroy', $store) }}" onsubmit="return confirm('Hapus toko ini?')">
                                    @csrf @method('DELETE')<button class="font-semibold text-red-600 hover:underline">Delete</button></form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">Belum ada toko di {{ $active }}.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin-layout>
