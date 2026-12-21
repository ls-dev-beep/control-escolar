@props([
    'label' => null,
    'name' => null,
    'type' => 'text',
    'placeholder' => null,
    'value' => null,
    'required' => false,
    'autocomplete' => null,
    'error' => null,
    'id' => null,
    'readonly' => false,
])

@php
    $inputId = $id ?? $name;
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-col gap-2']) }}>
    @if($label)
        <label for="{{ $inputId }}" class="text-[13px] font-medium text-ink">
            {{ $label }}
            @if($required)
                <span class="text-mid" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <input
        id="{{ $inputId }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        @if($required) required @endif
        @if($readonly) readonly aria-readonly="true" @endif
        @if($autocomplete) autocomplete="{{ $autocomplete }}" @endif
        @if($error) aria-invalid="true" aria-describedby="{{ $inputId }}-error" @endif
        {{ $attributes->except(['label','name','type','placeholder','value','required','autocomplete','error','id','readonly'])
            ->merge(['class' => 'h-[50px] rounded-[14px] border border-mid px-4 text-[15px] text-ink placeholder:text-soft/70 focus-visible:outline-2 focus-visible:outline-offset-0 focus-visible:outline-deep transition-colors ' . ($readonly ? 'bg-mist/40 text-mid cursor-not-allowed' : 'bg-transparent')]) }}
    />

    @if(isset($hint) && $hint)
        <p class="text-[12.5px] text-mid">{{ $hint }}</p>
    @endif

    @if($error)
        <p id="{{ $inputId }}-error" role="alert" class="text-[13px] text-deep">
            {{ $error }}
        </p>
    @endif
</div>
