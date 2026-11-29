@props(['name', 'type' => 'text', 'placeholder' => '', 'value' => null])
<div>
    <input type="{{ $type }}" name="{{ $name }}" value="{{ $type === 'password' ? '' : old($name, $value) }}" placeholder="{{ $placeholder }}"
           {{ $attributes->merge(['class' => 'w-full rounded-lg border-slate-300 px-4 py-3 focus:border-indigo-500 focus:ring-indigo-500']) }}>
    @error($name)<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
</div>
