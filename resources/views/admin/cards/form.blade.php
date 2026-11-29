<x-admin-layout :title="$card->exists ? 'Edit Card' : 'Add Card'">
    <h1 class="mb-6 text-3xl font-extrabold text-indigo-950">{{ $card->exists ? 'Edit Card' : 'Add Card' }}</h1>
    <form method="POST" enctype="multipart/form-data" class="max-w-2xl space-y-5 rounded-xl border border-slate-200 bg-white p-6"
          action="{{ $card->exists ? route('admin.cards.update', $card) : route('admin.cards.store') }}">
        @csrf @if($card->exists) @method('PUT') @endif
        @php $input = 'mt-1 w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500'; @endphp
        <div class="grid gap-5 sm:grid-cols-2">
            <label class="block font-semibold">Game
                <select name="game_id" class="{{ $input }}">
                    @foreach($games as $g)<option value="{{ $g->id }}" @selected(old('game_id', $card->game_id) == $g->id)>{{ $g->name }}</option>@endforeach
                </select></label>
            <label class="block font-semibold">ID / Kode
                <input name="code" value="{{ old('code', $card->code) }}" class="{{ $input }}">
                @error('code')<span class="text-sm font-normal text-red-600">{{ $message }}</span>@enderror</label>
        </div>
        <label class="block font-semibold">Name
            <input name="name" value="{{ old('name', $card->name) }}" class="{{ $input }}">
            @error('name')<span class="text-sm font-normal text-red-600">{{ $message }}</span>@enderror</label>
        <label class="block font-semibold">Description
            <textarea name="description" rows="4" class="{{ $input }}">{{ old('description', $card->description) }}</textarea></label>
        <div class="grid gap-5 sm:grid-cols-3">
            <label class="block font-semibold">Yen Price
                <input type="number" min="0" name="price_yen" value="{{ old('price_yen', $card->price_yen ?? 0) }}" class="{{ $input }}"></label>
            <label class="block font-semibold">Rupiah Price
                <input type="number" min="0" name="price_idr" value="{{ old('price_idr', $card->price_idr ?? 0) }}" class="{{ $input }}"></label>
            <label class="block font-semibold">Rarity
                <input name="rarity" value="{{ old('rarity', $card->rarity) }}" placeholder="C / R / SR" class="{{ $input }}"></label>
        </div>
        <label class="block font-semibold">Image
            <input type="file" name="image" accept="image/*" class="mt-1 block w-full text-sm">
            @error('image')<span class="text-sm font-normal text-red-600">{{ $message }}</span>@enderror</label>
        <div class="flex gap-3">
            <button class="rounded-lg bg-indigo-600 px-6 py-2.5 font-bold text-white hover:bg-indigo-700">Save</button>
            <a href="{{ route('admin.cards.index') }}" class="rounded-lg border border-slate-300 px-6 py-2.5 font-semibold hover:bg-slate-50">Cancel</a>
        </div>
    </form>
</x-admin-layout>
