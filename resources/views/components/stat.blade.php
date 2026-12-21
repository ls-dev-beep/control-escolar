@props([
    'label' => null,
    'value' => null,
    'note' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-1']) }}>
    <span class="text-[12.5px] font-medium uppercase tracking-wider text-mid">{{ $label }}</span>
    <span class="font-serif text-[54px] leading-none text-ink">{{ $value }}</span>
    @if($note)
        <span class="text-[13px] text-mid">{{ $note }}</span>
    @endif
</div>
