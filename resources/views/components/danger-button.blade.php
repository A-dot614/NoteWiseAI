<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex h-12 items-center justify-center rounded-lg border-2 border-danger bg-surface px-5 font-display text-[14px] font-bold tracking-[0.26px] text-danger transition hover:bg-danger hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-danger focus-visible:ring-offset-2']) }}>
    {{ $slot }}
</button>
