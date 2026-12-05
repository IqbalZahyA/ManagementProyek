<x-profile-layout title="Account">
    @php
        $input = 'mt-2 w-full rounded-lg border-slate-300 px-4 py-3 focus:border-indigo-500 focus:ring-indigo-500 read-only:bg-slate-100 read-only:text-slate-500';
        $outline = 'rounded-lg border-2 border-indigo-600 px-5 py-2.5 text-sm font-bold text-indigo-600 hover:bg-indigo-50 focus:outline-none focus:ring-4 focus:ring-indigo-300';
        $pwErrors = $errors->updatePassword;
    @endphp
    <div class="flex min-h-[28rem] flex-col">
        {{-- Email --}}
        <form id="account-form" method="POST" action="{{ route('profile.account.update') }}"
              x-data="{ editing: {{ $errors->has('email') ? 'true' : 'false' }} }">
            @csrf @method('PATCH')
            <label for="email" class="block font-semibold text-indigo-950">Email</label>
            <div class="mt-2 flex flex-wrap items-start gap-3">
                <div class="w-full max-w-md">
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" x-ref="email"
                           :readonly="!editing" required class="{{ $input }} !mt-0">
                    @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <button type="button" class="{{ $outline }} !py-3"
                        @click="editing = !editing; if (editing) $nextTick(() => $refs.email.focus())"
                        x-text="editing ? 'Lock Email' : 'Edit Email'">Edit Email</button>
            </div>
        </form>

        {{-- Password --}}
        <div class="mt-8" x-data="{ open: {{ $pwErrors->isNotEmpty() ? 'true' : 'false' }} }" @keydown.escape.window="open = false">
            <p class="font-semibold text-indigo-950">Password</p>
            <button type="button" @click="open = true" class="{{ $outline }} mt-2">Change Password</button>
            @if(session('status') === 'password-updated')
                <p class="mt-2 text-sm text-emerald-700">Password updated.</p>
            @endif

            <div x-show="open" x-cloak class="fixed inset-0 z-[60] grid place-items-center p-4" role="dialog" aria-modal="true" aria-labelledby="pw-title">
                <div class="absolute inset-0 bg-slate-900/50" @click="open = false" x-transition.opacity></div>
                <form method="POST" action="{{ route('password.update') }}" x-transition
                      class="relative w-full max-w-md space-y-4 rounded-xl bg-white p-6 shadow-2xl">
                    @csrf @method('PUT')
                    <h2 id="pw-title" class="text-xl font-extrabold text-indigo-950">Change Password</h2>
                    <x-auth-field name="current_password" type="password" placeholder="Current password..." required autocomplete="current-password" />
                    @if($pwErrors->has('current_password'))<p class="-mt-3 text-sm text-red-600">{{ $pwErrors->first('current_password') }}</p>@endif
                    <x-auth-field name="password" type="password" placeholder="New password..." required autocomplete="new-password" />
                    @if($pwErrors->has('password'))<p class="-mt-3 text-sm text-red-600">{{ $pwErrors->first('password') }}</p>@endif
                    <x-auth-field name="password_confirmation" type="password" placeholder="Confirm new password..." required autocomplete="new-password" />
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" @click="open = false" class="rounded-lg border border-slate-300 px-6 py-2.5 font-semibold hover:bg-slate-50">Cancel</button>
                        <button class="rounded-lg bg-indigo-600 px-6 py-2.5 font-bold text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-300">Update</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="mt-auto flex justify-end gap-3 pt-10">
            <a href="{{ route('profile.account') }}" class="rounded-lg border border-slate-300 px-6 py-2.5 font-semibold hover:bg-slate-50">Cancel</a>
            <button form="account-form" class="rounded-lg bg-indigo-600 px-6 py-2.5 font-bold text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-300">Save Change</button>
        </div>
    </div>
</x-profile-layout>
