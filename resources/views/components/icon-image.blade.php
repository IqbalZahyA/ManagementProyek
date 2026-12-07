@props(['src' => null, 'alt' => 'Icon'])

@if ($src)
    <img src="{{ asset($src) }}" alt="{{ $alt }}" {{ $attributes->merge(['class' => str_contains((string) $attributes->get('class'), 'object-') ? '' : 'object-contain']) }}>
@else
    <svg {{ $attributes->merge(['class' => 'w-10 h-10']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
        <rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="15.5" cy="8.5" r="1.5"/><path d="M3 17l5-5 4 4 3-3 6 5"/>
    </svg>
@endif
