<button {{ $attributes->merge(['type' => 'button', 'class' => 'btn btn-outline-light btn-sm']) }}>
    {{ $slot }}
</button>
