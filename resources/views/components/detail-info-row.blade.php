@props(['icon', 'label', 'value', 'full' => false])

<div class="{{ $full ? 'sm:col-span-2' : '' }} flex items-start gap-2.5 bg-slate-50/80 border border-slate-100 rounded-xl px-3 py-2">
    <div class="w-7 h-7 rounded-lg bg-white border border-slate-100 text-blue-600 flex items-center justify-center shrink-0 mt-0.5">
        <i class="bi {{ $icon }} text-xs"></i>
    </div>
    <div class="min-w-0 flex-1">
        <p class="text-[9px] font-bold uppercase tracking-widest text-slate-400">{{ $label }}</p>
        <p class="text-xs font-bold text-slate-800 break-words leading-snug mt-0.5">{{ $value }}</p>
    </div>
</div>
