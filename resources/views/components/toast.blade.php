@if (session('success') || session('error'))
    @php
        $isSuccess = session()->has('success');
        $message = session('success') ?? session('error');
    @endphp
    <div id="zay-toast"
        role="status"
        class="fixed top-5 right-5 z-[9999] max-w-sm w-[calc(100%-2.5rem)] sm:w-auto bg-white border {{ $isSuccess ? 'border-emerald-200' : 'border-red-200' }} rounded-xl shadow-[0_12px_32px_-8px_rgba(15,23,42,0.18)] px-4 py-3 flex items-center gap-3 transition-all duration-300 translate-y-0 opacity-100">
        <div class="w-8 h-8 rounded-lg {{ $isSuccess ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600' }} flex items-center justify-center shrink-0">
            <i class="bi {{ $isSuccess ? 'bi-check-circle-fill' : 'bi-exclamation-circle-fill' }} text-base"></i>
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-xs font-extrabold text-slate-900">{{ $isSuccess ? 'Berhasil' : 'Terjadi Kesalahan' }}</p>
            <p class="text-[11px] font-medium text-slate-500 leading-snug">{{ $message }}</p>
        </div>
        <button type="button" onclick="tutupZayToast()"
            class="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition shrink-0"
            aria-label="Tutup notifikasi">
            <i class="bi bi-x-lg text-xs"></i>
        </button>
    </div>
    <script>
        function tutupZayToast() {
            const toast = document.getElementById('zay-toast');
            if (!toast) return;
            toast.classList.add('opacity-0', '-translate-y-2');
            setTimeout(() => toast.remove(), 300);
        }
        setTimeout(tutupZayToast, 4000);
    </script>
@endif
