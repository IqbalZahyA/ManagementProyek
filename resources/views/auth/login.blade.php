<x-guest-layout>
    <h1 class="mb-8 text-center text-3xl font-extrabold text-indigo-950">Login</h1>
    <x-auth-session-status class="mb-4" :status="session('status')" />
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <x-auth-field name="login" placeholder="Email/Username..." required autofocus />
        <div>
            <x-auth-field name="password" type="password" placeholder="Password..." required />
            <div class="mt-2 text-right text-sm">
                <a href="{{ route('password.request') }}" class="font-semibold text-indigo-600 hover:text-orange-600">Forgot Password?</a>
            </div>
        </div>
        <x-auth-button class="mt-4">Login</x-auth-button>
    </form>
    <p class="mt-8 text-center text-sm text-slate-500">Don't Have Account? <a href="{{ route('register') }}" class="font-bold text-orange-600">Sign Up</a></p>
</x-guest-layout>
