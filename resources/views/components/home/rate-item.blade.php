@props(['tenor', 'rate'])

<div class="px-3 py-2.5 bg-slate-50 rounded-lg border border-slate-200/70 flex items-center justify-between sm:block sm:text-center">
    <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">{{ $tenor }}</p>
    <p class="text-lg font-extrabold text-secondary font-headline sm:mt-0.5">{{ $rate }}</p>
</div>
