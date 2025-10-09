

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

window.showValidationError = function(errors) {
    let errorMessage = '';
    
    if (typeof errors === 'object') {
        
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

window.closeAlert = function() {
    Swal.close();
};
