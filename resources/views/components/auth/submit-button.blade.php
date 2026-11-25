@props(['label'])

<button type="submit"
    {{ $attributes->merge([
        'class' => 'w-full bg-gradient-to-r from-secondary to-accent text-white py-4 rounded-2xl font-black text-sm uppercase tracking-widest shadow-xl shadow-blue-600/20 hover:scale-[1.02] active:scale-95 transition-all mt-4'
    ]) }}>
    {{ $label }}
</button>
