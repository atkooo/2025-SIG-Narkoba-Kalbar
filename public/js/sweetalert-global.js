/**
 * Global SweetAlert2 Utility Functions
 * 
 * This file provides global functions that can be used without import statements.
 * All functions are attached to the window object for global access.
 * 
 * Usage Examples:
 * 
 * // Success notification (toast)
 * showSuccess('Berhasil!', 'Data berhasil disimpan');
 * 
 * // Error notification (popup)
 * showError('Terjadi Kesalahan', 'Gagal menyimpan data');
 * 
 * // Warning notification (toast)
 * showWarning('Peringatan', 'Data akan dihapus');
 * 
 * // Confirmation dialog
 * showConfirm('Konfirmasi', 'Apakah Anda yakin?').then((result) => {
 *     if (result.isConfirmed) {
 *         // User clicked "Ya"
 *     }
 * });
 * 
 * // Loading notification
 * showLoading('Memproses...', 'Mohon tunggu');
 * 
 * // Validation errors
 * showValidationError(['Username sudah digunakan', 'Email tidak valid']);
 * 
 * // Close any open alert
 * closeAlert();
 */

// Success notification
window.showSuccess = function(title, text = '', timer = 3000) {
    return Swal.fire({
        icon: 'success',
        title: title,
        text: text,
        timer: timer,
        timerProgressBar: true,
        showConfirmButton: false,
        toast: true,
        position: 'top-end',
        customClass: {
            popup: 'swal2-popup-custom'
        }
    });
};

// Error notification
window.showError = function(title, text = '', timer = 5000) {
    return Swal.fire({
        icon: 'error',
        title: title,
        text: text,
        timer: timer,
        timerProgressBar: true,
        showConfirmButton: true,
        confirmButtonText: 'OK',
        customClass: {
            popup: 'swal2-popup-custom'
        }
    });
};

// Warning notification
window.showWarning = function(title, text = '', timer = 4000) {
    return Swal.fire({
        icon: 'warning',
        title: title,
        text: text,
        timer: timer,
        timerProgressBar: true,
        showConfirmButton: false,
        toast: true,
        position: 'top-end',
        customClass: {
            popup: 'swal2-popup-custom'
        }
    });
};

// Info notification
window.showInfo = function(title, text = '', timer = 3000) {
    return Swal.fire({
        icon: 'info',
        title: title,
        text: text,
        timer: timer,
        timerProgressBar: true,
        showConfirmButton: false,
        toast: true,
        position: 'top-end',
        customClass: {
            popup: 'swal2-popup-custom'
        }
    });
};

// Confirmation dialog
window.showConfirm = function(title, text, confirmText = 'Ya', cancelText = 'Tidak') {
    return Swal.fire({
        title: title,
        text: text,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: confirmText,
        cancelButtonText: cancelText,
        customClass: {
            popup: 'swal2-popup-custom'
        }
    });
};

// Loading notification
window.showLoading = function(title = 'Memproses...', text = 'Mohon tunggu sebentar') {
    return Swal.fire({
        title: title,
        text: text,
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        },
        customClass: {
            popup: 'swal2-popup-custom'
        }
    });
};

// Form validation error handler
window.showValidationError = function(errors) {
    let errorMessage = '';
    
    if (typeof errors === 'object') {
        // Handle Laravel validation errors
        if (errors.errors) {
            errorMessage = Object.values(errors.errors).flat().join('<br>');
        } else if (Array.isArray(errors)) {
            errorMessage = errors.join('<br>');
        } else {
            errorMessage = Object.values(errors).flat().join('<br>');
        }
    } else if (typeof errors === 'string') {
        errorMessage = errors;
    }
    
    return Swal.fire({
        icon: 'error',
        title: 'Validasi Gagal',
        html: errorMessage,
        confirmButtonText: 'OK',
        customClass: {
            popup: 'swal2-popup-custom'
        }
    });
};

// Close any open SweetAlert
window.closeAlert = function() {
    Swal.close();
};
