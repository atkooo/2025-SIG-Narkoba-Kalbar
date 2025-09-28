// SweetAlert2 Utility Functions
// Reusable functions for consistent notifications across the application

// Success notification
export function showSuccess(title, text = '', timer = 3000) {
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
}

// Error notification
export function showError(title, text = '', timer = 5000) {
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
}

// Warning notification
export function showWarning(title, text = '', timer = 4000) {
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
}

// Info notification
export function showInfo(title, text = '', timer = 3000) {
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
}

// Confirmation dialog
export function showConfirm(title, text, confirmText = 'Ya', cancelText = 'Tidak') {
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
}

// Loading notification
export function showLoading(title = 'Memproses...', text = 'Mohon tunggu sebentar') {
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
}

// Form validation error handler
export function showValidationError(errors) {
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
}

// Close any open SweetAlert
export function closeAlert() {
    Swal.close();
}
