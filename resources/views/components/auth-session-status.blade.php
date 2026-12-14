@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-[4px] border border-hairline bg-frost px-3 py-2 font-sans text-[13px] text-ink']) }}>
        {{ $status }}
    </div>
@endif
