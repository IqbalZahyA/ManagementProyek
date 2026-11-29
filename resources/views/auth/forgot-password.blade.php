<x-guest-layout>
    <h1 class="mb-8 text-center text-3xl font-extrabold text-indigo-950">New Password</h1>
    <x-auth-session-status class="mb-4" :status="session('status')" />
    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <x-auth-field name="email" type="email" placeholder="Email..." required autofocus />
        <x-auth-button class="mt-4">NEXT</x-auth-button>
    </form>
    <p class="mt-8 text-center text-sm text-slate-500">Don't Have Account? <a href="{{ route('register') }}" class="font-bold text-orange-600">Sign Up</a></p>
</x-guest-layout>
