@props(['tabs', 'active', 'param', 'addUrl'])
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <div class="flex gap-2">
        @foreach($tabs as $value => $label)
            <a href="?{{ $param }}={{ $value }}"
               class="rounded-lg border px-5 py-2 font-semibold {{ $active === $value ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-300 bg-white hover:border-indigo-400' }}">{{ $label }}</a>
        @endforeach
    </div>
    <a href="{{ $addUrl }}" class="rounded-lg bg-orange-500 px-5 py-2 font-bold text-white hover:bg-orange-600">Add +</a>
</div>
