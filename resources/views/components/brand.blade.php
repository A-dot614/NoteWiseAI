@props(['href' => null, 'tone' => 'dark', 'badge' => false])

@php
    $href = $href ?? route('home');
    $wordmark = $tone === 'light' ? 'text-ink' : 'text-white';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'flex shrink-0 items-center gap-2.5']) }}>
    <span class="logo-mark" aria-hidden="true">N</span>
    <span class="font-display text-xl font-bold tracking-tight {{ $wordmark }}">NoteWise</span>
    @if ($badge)
        <span class="badge badge-neutral hidden border-white/20 bg-white/10 text-white sm:inline-flex">AI</span>
    @endif
</a>
