@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block rounded-lg px-3 py-2 text-base font-medium text-white bg-white/10 ring-1 ring-white/10 transition duration-150 ease-in-out'
            : 'block rounded-lg px-3 py-2 text-base font-medium text-grey hover:bg-white/5 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
