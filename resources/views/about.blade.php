<x-site-layout title="About Us">
    @foreach($team as $i => $m)
        @php $dark = $i % 2 === 1; @endphp
        <section class="{{ $dark ? 'bg-indigo-950 text-white' : 'bg-white text-slate-800' }}">
            <div class="mx-auto max-w-5xl px-4 py-14 sm:px-6">
                <div class="flex flex-col items-start gap-8 sm:flex-row sm:items-center">
                    <div class="grid h-36 w-36 shrink-0 place-items-center overflow-hidden rounded-full {{ $dark ? 'bg-indigo-900 text-orange-300' : 'bg-indigo-50 text-indigo-300' }}">
                        @if(!empty($m['photo']))
                            <img src="{{ asset($m['photo']) }}" alt="{{ $m['name'] }}" class="h-full w-full object-cover">
                        @else
                            <x-icon-image class="w-14 h-14"/>
                        @endif
                    </div>
                    <div>
                        <h2 class="text-3xl font-extrabold">{{ $m['name'] }}</h2>
                        <p class="mt-1 font-semibold {{ $dark ? 'text-orange-300' : 'text-orange-600' }}">{{ $m['title'] }}</p>
                        <p class="mt-1 {{ $dark ? 'text-indigo-200' : 'text-slate-500' }}">{{ $m['email'] }}</p>
                    </div>
                </div>
                <p class="mt-8 max-w-2xl leading-relaxed {{ $dark ? 'text-indigo-100' : 'text-slate-600' }}">{{ $m['desc'] }}</p>
            </div>
        </section>
    @endforeach
</x-site-layout>
