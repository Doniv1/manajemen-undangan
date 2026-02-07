import './bootstrap';
import Alpine from 'alpinejs';
import Swal from 'sweetalert2';

window.Alpine = Alpine;
window.Swal = Swal;

Alpine.start();

// Global Delete Confirmation
window.confirmDelete = function(event, message = 'Data yang dihapus tidak dapat dikembalikan!') {
    event.preventDefault();
    const button = event.target.closest('button') || event.target;
    const form = button.form || button.closest('form');

    if (!form) {
        console.error('Delete form not found');
        return;
    }

    Swal.fire({
        title: 'Hapus Data?',
        text: message,
        icon: 'warning',
        width: 380,
        padding: '1.25rem',
        reverseButtons: true,
        showCancelButton: true,
        confirmButtonColor: '#e11d48', // rose-600
        cancelButtonColor: '#9ca3af', // gray-400
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        
        // Remove default bounce for smoothness
        showClass: {
            popup: '',
            backdrop: 'swal2-backdrop-show',
            icon: 'swal2-icon-show'
        },
        hideClass: {
            popup: '',
            backdrop: 'swal2-backdrop-hide',
            icon: 'swal2-icon-hide'
        },

        customClass: {
            popup: 'rounded-2xl shadow-xl',
            title: 'text-lg font-bold text-gray-900',
            htmlContainer: 'text-sm text-gray-500',
            confirmButton: 'px-4 py-2 rounded-lg text-sm font-medium shadow-sm transition-colors',
            cancelButton: 'px-4 py-2 rounded-lg text-sm font-medium shadow-sm transition-colors'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
};
