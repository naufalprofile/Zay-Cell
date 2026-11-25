import './bootstrap';
import Alpine from 'alpinejs';

// Inisialisasi Alpine.js secara lokal (tanpa CDN)
window.Alpine = Alpine;
Alpine.start();

/**
 * Toggle visibilitas input password / PIN secara global dan reusable.
 */
window.togglePin = function (inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if (!input || !icon) return;

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye', 'text-secondary');
    } else {
        input.type = 'password';
        icon.classList.remove('bi-eye', 'text-secondary');
        icon.classList.add('bi-eye-slash');
    }
};

/**
 * Normalisasi input nomor WhatsApp di sisi client ke format +62...
 */
window.normalisasiNomorWaInput = function (input) {
    let val = input.value.replace(/[^0-9+]/g, '');
    if (val.startsWith('0')) {
        val = '+62' + val.substring(1);
    } else if (val.startsWith('62')) {
        val = '+' + val;
    }
    input.value = val;
};
