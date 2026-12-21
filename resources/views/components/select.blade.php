@props([
    'label' => null,
    'name' => null,
    'options' => [],
    'placeholder' => 'Selecciona…',
    'required' => false,
    'error' => null,
    'id' => null,
    'selected' => null,
])

@php
    $selectId = $id ?? $name;
    $current = old($name, $selected);
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-col gap-2']) }}>
    @if($label)
        <label for="{{ $selectId }}" class="text-[13px] font-medium text-ink">
            {{ $label }}
            @if($required)
                <span class="text-mid" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <select
        id="{{ $selectId }}"
        name="{{ $name }}"
        @if($required) required @endif
        @if($error) aria-invalid="true" aria-describedby="{{ $selectId }}-error" @endif
        {{ $attributes->except(['label','name','options','placeholder','required','error','id','selected'])
            ->merge(['class' => 'h-[50px] rounded-[14px] border border-mid bg-transparent px-4 text-[15px] text-ink focus-visible:outline-2 focus-visible:outline-offset-0 focus-visible:outline-deep transition-colors appearance-none']) }}
    >
        <option value="">{{ $placeholder }}</option>
        @foreach($options as $value => $text)
            <option value="{{ $value }}" @if((string) $current === (string) $value) selected @endif>{{ $text }}</option>
        @endforeach
    </select>

    @if(isset($hint) && $hint)
        <p class="text-[12.5px] text-mid">{{ $hint }}</p>
    @endif

    @if($error)
        <p id="{{ $selectId }}-error" role="alert" class="text-[13px] text-deep">
            {{ $error }}
        </p>
    @endif
</div>
