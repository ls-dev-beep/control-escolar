@props([
    'breadcrumb' => null,
    'title' => null,
    'subtitle' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-2']) }}>
    @if($breadcrumb)
        <nav aria-label="Ruta de navegación" class="text-[13px] text-mid">
            {{ $breadcrumb }}
        </nav>
    @endif

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="flex flex-col gap-1">
            <h1 class="font-serif text-[44px] leading-tight text-ink">{{ $title }}</h1>
            @if($subtitle)
                <p class="text-[15px] text-mid">{{ $subtitle }}</p>
            @endif
        </div>

        @isset($actions)
            <div class="flex items-center gap-3 pt-2">
                {{ $actions }}
            </div>
        @endisset
    </div>
</div>
