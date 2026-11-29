<x-guest-layout>
    <h1 class="mb-8 text-center text-3xl font-extrabold text-indigo-950">Sign Up</h1>
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <x-auth-field name="email" type="email" placeholder="Email..." required autofocus />
        <x-auth-field name="username" placeholder="Username" required />
        <x-auth-field name="password" type="password" placeholder="Password..." required />
        <x-auth-field name="password_confirmation" type="password" placeholder="Confirm Password..." required />
        <x-auth-button class="mt-4">Sign Up</x-auth-button>
    </form>
    <p class="mt-8 text-center text-sm text-slate-500">Already Have Account? <a href="{{ route('login') }}" class="font-bold text-orange-600">Login</a></p>
</x-guest-layout>
