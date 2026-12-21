@props([
    'variant' => 'approved', // approved | risk | pending
])

@php
    $variants = [
        'approved' => 'bg-mist text-ink',
        'risk'     => 'bg-deep text-paper',
        'pending'  => 'border border-mid text-deep bg-transparent',
    ];
    $classes = 'inline-flex items-center rounded-full px-4 py-1.5 text-[13px] font-medium leading-none ' . $variants[$variant];
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</span>
