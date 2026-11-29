<x-site-layout title="Stores">
    <div class="mx-auto max-w-7xl px-4 pt-12 sm:px-6">
        <x-section-title>Stores</x-section-title>
        <div class="grid gap-4 sm:grid-cols-2">
            @foreach($stores as $store)<x-store-tile :store="$store"/>@endforeach
        </div>
        <div class="mt-8">{{ $stores->links() }}</div>
    </div>
</x-site-layout>
