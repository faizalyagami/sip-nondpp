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
        icon: 'warning', showCancelButton: true,
        confirmButtonText: 'Ya, Hapus', confirmButtonColor: '#dc2626',
        cancelButtonText: 'Batal',
    }).then((r) => {
        if (r.isConfirmed) {
            const f = document.getElementById('deleteForm');
            if (f) { f.action = url; f.submit(); }
        }
    });
};

let lucideTimer = null;
function renderIcons() {
    clearTimeout(lucideTimer);
    lucideTimer = setTimeout(() => {
        try { createIcons({ icons, attrs: { 'stroke-width': 1.75 } }); } catch (e) {}
    }, 50);
}

document.addEventListener('DOMContentLoaded', renderIcons);
document.addEventListener('alpine:initialized', renderIcons);
document.addEventListener('shown.bs.modal', renderIcons);
document.addEventListener('shown.bs.dropdown', renderIcons);

window.Alpine = Alpine;
document.addEventListener('DOMContentLoaded', () => Alpine.start());