@props(['text' => null, 'linkText', 'href', 'icon' => null])

<div class="pt-6 border-t border-slate-100 text-center">
    @if($text)
        <p class="text-slate-400 text-xs font-medium">
            {{ $text }}
            <a href="{{ $href }}" class="text-secondary font-black hover:underline">{{ $linkText }}</a>
        </p>
    @else
        <a href="{{ $href }}"
            class="text-secondary text-xs font-black hover:text-accent inline-flex items-center justify-center gap-2 transition-colors">
            @if($icon)
                <i class="bi {{ $icon }} text-lg"></i>
            @endif
            {{ $linkText }}
        </a>
    @endif
</div>
