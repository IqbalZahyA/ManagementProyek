<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DigiDex</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>body{font-family:'Plus Jakarta Sans',ui-sans-serif,system-ui,sans-serif}</style>
</head>
<body class="antialiased text-slate-800">
<div class="grid min-h-screen lg:grid-cols-2">
    <div class="hidden place-items-center bg-indigo-950 text-orange-300 lg:grid">
        <div class="text-center">
            <x-icon-image class="mx-auto w-40 h-40"/>
            <p class="mt-6 text-2xl font-extrabold text-white">Your Digimon Card Information Hub</p>
        </div>
    </div>
    <div class="flex items-center justify-center bg-white px-6 py-12">
        <div class="w-full max-w-md">
            <a href="{{ route('home') }}" class="mb-8 flex justify-center text-3xl text-indigo-950"><x-logo/></a>
            {{ $slot }}
        </div>
    </div>
</div>
</body>
</html>
