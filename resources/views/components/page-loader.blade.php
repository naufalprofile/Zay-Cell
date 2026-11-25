{{--
    [KOMENTAR INDO]
    Komponen reusable Page Loader: menampilkan animasi putar (spinner) ringan
    saat halaman pertama kali dimuat hingga DOM & font ikon siap, lalu menghilang halus.
--}}
<div id="zay-page-loader"
     style="position:fixed;inset:0;z-index:99999;display:flex;align-items:center;justify-content:center;background:#f8fafc;transition:opacity .25s ease,visibility .25s ease;"
     aria-hidden="true">
    <div style="display:flex;flex-direction:column;align-items:center;gap:12px;">
        <div style="width:36px;height:36px;border:3px solid #dbeafe;border-top-color:#0058be;border-radius:9999px;animation:zaySpin .7s linear infinite;"></div>
        <span style="font-family:system-ui,-apple-system,sans-serif;font-size:11px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#64748b;">Memuat...</span>
    </div>
</div>
<style>
    @keyframes zaySpin { to { transform: rotate(360deg); } }
</style>
<script>
    (function () {
        var hidden = false;
        function hideLoader() {
            if (hidden) return;
            hidden = true;
            var el = document.getElementById('zay-page-loader');
            if (!el) return;
            el.style.opacity = '0';
            el.style.visibility = 'hidden';
            setTimeout(function () { if (el.parentNode) el.parentNode.removeChild(el); }, 260);
        }
        if (document.readyState === 'complete') {
            hideLoader();
        } else {
            window.addEventListener('load', function () {
                if (document.fonts && document.fonts.ready) {
                    document.fonts.ready.then(hideLoader);
                } else {
                    hideLoader();
                }
            }, { once: true });
            window.addEventListener('pageshow', hideLoader);
            setTimeout(hideLoader, 1500);
        }
    })();
</script>
