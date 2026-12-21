@props([
    'type' => 'button',
    'variant' => 'primary', // primary | secondary | ghost
    'href' => null,
    'disabled' => false,
])

@php
    $base = 'inline-flex items-center justify-center rounded-full font-semibold transition-colors duration-150 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-deep';
    $variants = [
        'primary'   => 'bg-deep text-paper h-[52px] px-7 hover:bg-ink',
        'secondary' => 'border border-deep text-deep bg-transparent h-[52px] px-7 hover:bg-mist/40',
        'ghost'     => 'text-mid h-10 px-4 hover:text-ink hover:bg-mist/30',
    ];
    $classes = $base . ' ' . $variants[$variant];
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }} @if($disabled) aria-disabled="true" @endif>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }} @if($disabled) disabled @endif>
        {{ $slot }}
    </button>
@endif
