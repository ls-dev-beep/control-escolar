@props([
    'label' => null,
    'percent' => 0,
])

@php
    $percent = max(0, min(100, (int) $percent));
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center gap-4']) }}>
    <span class="w-12 text-[15px] font-medium text-ink shrink-0">{{ $label }}</span>
    <div class="flex-1 h-[10px] rounded-full bg-mist overflow-hidden" role="progressbar"
         aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100"
         aria-label="Progreso de captura {{ $label }}">
        <div class="h-full rounded-full bg-deep transition-all duration-500" style="width: {{ $percent }}%"></div>
    </div>
    <span class="w-12 text-right text-[15px] text-mid tabular-nums">{{ $percent }}%</span>
</div>
