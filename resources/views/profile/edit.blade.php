<x-profile-layout title="Profile">
    @php $input = 'mt-2 w-full rounded-lg border-slate-300 px-4 py-3 focus:border-indigo-500 focus:ring-indigo-500'; @endphp
    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data"
          x-data="{ preview: null }" class="flex min-h-[28rem] flex-col">
        @csrf @method('PATCH')

        <div class="flex flex-wrap items-center gap-5">
            <div class="grid h-24 w-24 shrink-0 place-items-center overflow-hidden rounded-full border-2 border-indigo-200 bg-indigo-50 text-indigo-600">
                <img x-show="preview" x-cloak :src="preview" alt="" class="h-full w-full object-cover">
                @if($user->avatar_url)
                    <img x-show="!preview" src="{{ $user->avatar_url }}" alt="Foto {{ $user->name }}" class="h-full w-full object-cover">
                @else
                    <span x-show="!preview"><x-lucide-user class="h-12 w-12"/></span>
                @endif
            </div>
            <div class="min-w-0 flex-1">
                <h1 class="truncate text-2xl font-extrabold text-indigo-950 sm:text-3xl">{{ $user->name }}</h1>
                <p class="truncate text-sm text-slate-500">{{ $user->email }}</p>
            </div>
            <div>
                <input type="file" name="avatar" id="avatar" accept="image/*" class="sr-only"
                       @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null">
                <label for="avatar" class="inline-block cursor-pointer rounded-full border-2 border-indigo-600 px-5 py-2 text-sm font-bold text-indigo-600 hover:bg-indigo-50 focus-within:ring-4 focus-within:ring-indigo-300">Change Image</label>
                @error('avatar')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-2">
            <label class="block font-semibold text-indigo-950">First Name
                <input name="first_name" value="{{ old('first_name', $user->first_name) }}" required class="{{ $input }}">
                @error('first_name')<span class="text-sm font-normal text-red-600">{{ $message }}</span>@enderror</label>
            <label class="block font-semibold text-indigo-950">Last Name
                <input name="last_name" value="{{ old('last_name', $user->last_name) }}" class="{{ $input }}">
                @error('last_name')<span class="text-sm font-normal text-red-600">{{ $message }}</span>@enderror</label>
            <label class="block font-semibold text-indigo-950">Email
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="{{ $input }}">
                @error('email')<span class="text-sm font-normal text-red-600">{{ $message }}</span>@enderror</label>
        </div>

        <div class="mt-auto flex justify-end gap-3 pt-10">
            <a href="{{ route('profile.edit') }}" class="rounded-lg border border-slate-300 px-6 py-2.5 font-semibold hover:bg-slate-50">Cancel</a>
            <button class="rounded-lg bg-indigo-600 px-6 py-2.5 font-bold text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-300">Save Change</button>
        </div>
    </form>
</x-profile-layout>
