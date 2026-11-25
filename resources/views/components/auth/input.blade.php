@props([
    'name',
    'label',
    'icon' => 'bi-pencil-square',
    'type' => 'text',
    'placeholder' => '',
    'value' => '',
    'inputId' => null,
    'toggleable' => false,
    'required' => false,
    'autofocus' => false,
    'autocomplete' => null,
    'minlength' => null,
    'maxlength' => null,
    'oninput' => null,
])

@php
    $resolvedId = $inputId ?? ('field_' . $name);
    $iconId = $resolvedId . '_icon';
@endphp

<div class="space-y-2">
    <div class="flex justify-between items-center px-1">
        <label for="{{ $resolvedId }}" class="text-[10px] uppercase font-black tracking-widest text-slate-400">
            {{ $label }}
        </label>
        @isset($labelRight)
            {{ $labelRight }}
        @endisset
    </div>

    <div class="relative">
        <i
            class="bi {{ $icon }} absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>

        <input
            type="{{ $type }}"
            name="{{ $name }}"
            id="{{ $resolvedId }}"
            value="{{ $value }}"
            placeholder="{{ $placeholder }}"
            @if($autocomplete) autocomplete="{{ $autocomplete }}" @endif
            @if($minlength) minlength="{{ $minlength }}" @endif
            @if($maxlength) maxlength="{{ $maxlength }}" @endif
            @if($oninput) oninput="{{ $oninput }}" @endif
            @if($required) required @endif
            @if($autofocus) autofocus @endif
            {{ $attributes->merge([
                'class' => 'input-premium w-full pl-12 ' . ($toggleable ? 'pr-12' : 'pr-4') . ' py-4 rounded-2xl text-sm outline-none font-semibold'
            ]) }}
        >

        @if($toggleable)
            <button type="button" onclick="togglePin('{{ $resolvedId }}', '{{ $iconId }}')"
                class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-secondary transition-colors focus:outline-none"
                aria-label="Tampilkan atau sembunyikan password">
                <i id="{{ $iconId }}" class="bi bi-eye-slash text-lg"></i>
            </button>
        @endif
    </div>
</div>
