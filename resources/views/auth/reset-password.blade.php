<x-guest-layout>
    <h1 class="mb-8 text-center text-3xl font-extrabold text-indigo-950">New Password</h1>
    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <input type="hidden" name="email" value="{{ old('email', $request->email) }}">
        @error('email')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
        <x-auth-field name="password" type="password" placeholder="New password" required autofocus />
        <x-auth-field name="password_confirmation" type="password" placeholder="Confirm new password" required />
        <x-auth-button class="mt-4">Confirm</x-auth-button>
    </form>
    <p class="mt-8 text-center text-sm text-slate-500">Don't Have Account? <a href="{{ route('register') }}" class="font-bold text-orange-600">Sign Up</a></p>
</x-guest-layout>
