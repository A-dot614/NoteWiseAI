@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full py-2 font-display text-[15px] font-semibold text-white'
            : 'block w-full py-2 font-display text-[15px] text-white/70 hover:text-white';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
