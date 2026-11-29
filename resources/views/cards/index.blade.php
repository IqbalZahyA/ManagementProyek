<x-site-layout title="Cards">
    <x-hero-search :q="$q" placeholder="Card Name" />
    <div class="mx-auto max-w-7xl px-4 pt-12 sm:px-6">
        <x-section-title>Result</x-section-title>
        @if($cards->isEmpty())
            <p class="rounded-xl border border-dashed border-slate-300 p-10 text-center text-slate-500">
                Kartu tidak ditemukan. Coba ubah kata kunci pencarian.</p>
        @else
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                @foreach($cards as $card)<x-card-item :card="$card"/>@endforeach
            </div>
            <div class="mt-8">{{ $cards->links() }}</div>
        @endif
    </div>
</x-site-layout>
