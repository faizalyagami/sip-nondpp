import './bootstrap';
import * as bootstrap from 'bootstrap';
import Swal from 'sweetalert2';
import Alpine from 'alpinejs';
import { createIcons, icons } from 'lucide';
import Chart from 'chart.js/auto';

window.bootstrap = bootstrap;
window.Swal = Swal;
window.Chart = Chart;

window.confirmDelete = function (url, nama = 'data ini') {
    Swal.fire({
        title: 'Yakin hapus?',
        text: `${nama} akan dihapus permanen.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus',
        confirmButtonColor: '#dc2626',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.getElementById('deleteForm');
            if (form) { form.action = url; form.submit(); }
        }
    });
};

window.toastSuccess = (msg) => Swal.fire({
    toast: true, position: 'top-end', icon: 'success',
    title: msg, showConfirmButton: false, timer: 2500, timerProgressBar: true,
});

// ===== Lucide: render SEKALI + debounced, TANPA observe diri sendiri =====
let lucideTimer = null;
function renderIcons() {
    clearTimeout(lucideTimer);
    lucideTimer = setTimeout(() => {
        try {
            // hanya proses elemen <i data-lucide> yang BELUM terganti
            createIcons({ icons, attrs: { 'stroke-width': 1.75 } });
        } catch (e) { /* silent */ }
    }, 50);
}

// Render awal
document.addEventListener('DOMContentLoaded', renderIcons);
// Re-render saat Alpine selesai init (mis. modal/conditional x-show)
document.addEventListener('alpine:initialized', renderIcons);
// Re-render saat komponen Bootstrap (modal/dropdown) dibuka
document.addEventListener('shown.bs.modal', renderIcons);
document.addEventListener('shown.bs.dropdown', renderIcons);

// ===== Alpine terakhir: start setelah DOM siap =====
window.Alpine = Alpine;
document.addEventListener('DOMContentLoaded', () => {
    Alpine.start();
});