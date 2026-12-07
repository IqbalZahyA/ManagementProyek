<x-admin-layout :title="$store->exists ? 'Edit Store' : 'Add Store'">
    <h1 class="mb-6 text-3xl font-extrabold text-indigo-950">{{ $store->exists ? 'Edit Store' : 'Add Store' }}</h1>
    <form method="POST" enctype="multipart/form-data" class="max-w-2xl space-y-5 rounded-xl border border-slate-200 bg-white p-6"
          action="{{ $store->exists ? route('admin.stores.update', $store) : route('admin.stores.store') }}">
        @csrf @if($store->exists) @method('PUT') @endif
        @php $input = 'mt-1 w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500'; @endphp
        <label class="block font-semibold">Name
            <input name="name" value="{{ old('name', $store->name) }}" class="{{ $input }}">
            @error('name')<span class="text-sm font-normal text-red-600">{{ $message }}</span>@enderror</label>
        <div class="grid gap-5 sm:grid-cols-2">
            <label class="block font-semibold">Country
                <select name="country" class="{{ $input }}">
                    @foreach(['Japan', 'Indonesia'] as $c)<option @selected(old('country', $store->country) === $c)>{{ $c }}</option>@endforeach
                </select></label>
            <label class="block font-semibold">Rating (0–5)
                <input type="number" step="0.1" min="0" max="5" name="rating" value="{{ old('rating', $store->rating ?? 0) }}" class="{{ $input }}"></label>
        </div>
        <label class="block font-semibold">URL
            <input name="url" value="{{ old('url', $store->url) }}" placeholder="https://..." class="{{ $input }}">
            @error('url')<span class="text-sm font-normal text-red-600">{{ $message }}</span>@enderror</label>
        <label class="block font-semibold">Description
            <textarea name="description" rows="3" class="{{ $input }}">{{ old('description', $store->description) }}</textarea></label>
        <label class="block font-semibold">Logo
            @if($store->logo_url)
                <div class="mt-2 h-32 w-56 overflow-hidden rounded-lg border border-slate-200 bg-orange-50">
                    <img src="{{ $store->logo_url }}" alt="{{ $store->name }}" class="h-full w-full object-cover">
                </div>
            @endif
            <input type="file" name="logo" accept="image/*" class="mt-2 block w-full text-sm">
            @error('logo')<span class="text-sm font-normal text-red-600">{{ $message }}</span>@enderror</label>
        <div class="flex gap-3">
            <button class="rounded-lg bg-indigo-600 px-6 py-2.5 font-bold text-white hover:bg-indigo-700">Save</button>
            <a href="{{ route('admin.stores.index') }}" class="rounded-lg border border-slate-300 px-6 py-2.5 font-semibold hover:bg-slate-50">Cancel</a>
        </div>
    </form>
</x-admin-layout>
