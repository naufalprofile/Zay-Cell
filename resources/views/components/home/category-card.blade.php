@props(['icon', 'title', 'description', 'delay' => 1])

<div data-animate="scale-up" data-delay="{{ $delay }}"
    class="group p-4 sm:p-5 bg-white hover:bg-slate-50/70 transition-colors">
    <div
        class="w-8 h-8 rounded-lg bg-slate-100 text-primary flex items-center justify-center mb-3 group-hover:bg-secondary group-hover:text-white transition-colors">
        <i class="bi {{ $icon }} text-sm"></i>
    </div>
    <h3 class="text-sm font-bold text-primary mb-1 tracking-tight">{{ $title }}</h3>
    <p class="text-xs text-slate-500 leading-relaxed">{{ $description }}</p>
</div>
