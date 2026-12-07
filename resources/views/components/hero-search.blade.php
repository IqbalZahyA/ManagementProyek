@props(['q' => '', 'placeholder' => 'Search Card...'])
<section class="bg-indigo-950">
    <div class="mx-auto grid max-w-7xl items-center gap-8 px-4 pb-10 pt-12 sm:px-6 md:grid-cols-2">
        <div>
            <h1 class="text-5xl font-extrabold text-white sm:text-6xl">DigiDex</h1>
            <p class="mt-3 text-lg text-indigo-200">Your Digimon Card Information Hub</p>
        </div>
        <div class="mx-auto w-fit overflow-hidden rounded-2xl shadow-xl ring-1 ring-white/10 md:ml-auto md:mr-0">
            <x-icon-image src="images/brand/DASB01.png" alt="DigiDex Banner" class="block h-52 w-auto sm:h-60"/>
        </div>
    </div>
    <form action="{{ route('cards.index') }}" method="GET" class="mx-auto max-w-7xl px-4 pb-10 sm:px-6">
        <div class="flex overflow-hidden rounded-xl bg-white shadow-lg shadow-indigo-950/40 focus-within:ring-4 focus-within:ring-orange-400/50">
            <input type="search" name="q" value="{{ $q }}" placeholder="{{ $placeholder }}"
                   class="w-full border-0 px-5 py-4 text-lg focus:ring-0">
            <button class="bg-orange-500 px-8 font-bold text-white hover:bg-orange-600">Cari</button>
        </div>
    </form>
</section>
