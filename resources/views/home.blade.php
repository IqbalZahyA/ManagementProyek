<x-site-layout title="Home">
    <x-hero-search />
    <div class="mx-auto max-w-7xl space-y-16 px-4 pt-12 sm:px-6">
        <section>
            <x-section-title>Most Viewed</x-section-title>
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                @foreach($mostViewed as $card)<x-card-item :card="$card"/>@endforeach
            </div>
            <x-see-all :href="route('cards.index')"/>
        </section>

        <section>
            <x-section-title>Top Stores</x-section-title>
            <div class="grid gap-4 sm:grid-cols-2">
                @foreach($topStores as $store)<x-store-tile :store="$store"/>@endforeach
            </div>
            <x-see-all :href="route('stores.index')"/>
        </section>

        <section>
            <x-section-title>Card Listed</x-section-title>
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                @foreach($listed as $card)<x-card-item :card="$card"/>@endforeach
            </div>
            <x-see-all :href="route('cards.index')"/>
        </section>
    </div>
</x-site-layout>
