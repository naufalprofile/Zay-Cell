@props([
    'icon',
    'badge',
    'label',
    'value',
    'dark' => false,
    'iconWrapClass' => 'bg-blue-50 text-secondary',
    'badgeClass' => 'text-blue-600 bg-blue-50',
])

<div class="{{ $dark ? 'bg-primary shadow-[0_20px_40px_rgba(9,20,38,0.1)]' : 'bg-surface-container-lowest shadow-[0_20px_40px_rgba(9,20,38,0.02)] border border-white' }} p-4 rounded-xl flex flex-col justify-between">
    <div class="flex justify-between items-start">
        <div class="w-10 h-10 {{ $dark ? 'bg-white/10 text-white' : $iconWrapClass }} rounded-xl flex items-center justify-center">
            <i class="bi {{ $icon }} text-xl"></i>
        </div>
        <span class="text-[10px] font-bold {{ $dark ? 'text-white bg-white/20' : $badgeClass }} px-2 py-0.5 rounded-lg">
            {{ $badge }}
        </span>
    </div>
    <div class="mt-4 {{ $dark ? 'text-white' : '' }}">
        <p class="text-[10px] font-bold {{ $dark ? 'text-primary-fixed-dim' : 'text-on-primary-container' }} uppercase tracking-widest">{{ $label }}</p>
        <h3 class="text-xl sm:text-2xl font-black {{ $dark ? 'text-white' : 'text-primary' }} mt-0.5">{{ $value }}</h3>
    </div>
</div>
