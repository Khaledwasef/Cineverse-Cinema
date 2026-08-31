{{-- SweetAlert2 + CINEVERSE cinematic theme — load inside <head> --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5"></script>

<style>
    .swal2-popup.cine-swal-popup {
        font-family: 'Cairo', 'Inter', sans-serif !important;
        background: #111 !important;
        color: #fff !important;
        border: 1px solid rgba(229, 9, 20, .4);
        border-radius: 16px !important;
        box-shadow: 0 24px 70px rgba(0, 0, 0, .75) !important;
        padding: 24px !important;
    }
    .swal2-popup.cine-swal-popup .swal2-title {
        color: #fff !important;
        font-weight: 800 !important;
        font-size: 22px !important;
    }
    .swal2-popup.cine-swal-popup .swal2-html-container {
        color: #bbb !important;
        font-size: 14px !important;
        line-height: 1.7 !important;
    }
    .swal2-popup.cine-swal-popup .swal2-confirm {
        background: #E50914 !important;
        color: #fff !important;
        font-weight: 700 !important;
        font-family: inherit !important;
        border-radius: 9px !important;
        box-shadow: none !important;
        border: none !important;
        padding: 10px 22px !important;
        margin: 0 .3em !important;
    }
    .swal2-popup.cine-swal-popup .swal2-confirm:hover {
        background: #b20710 !important;
    }
    .swal2-popup.cine-swal-popup .swal2-cancel {
        background: #222 !important;
        color: #ddd !important;
        font-family: inherit !important;
        border-radius: 9px !important;
        border: 1px solid #333 !important;
        padding: 10px 22px !important;
        margin: 0 .3em !important;
    }
    .swal2-popup.cine-swal-popup .swal2-cancel:hover {
        background: #2b2b2b !important;
    }
    .swal2-popup.cine-swal-popup .swal2-icon.swal2-warning,
    .swal2-popup.cine-swal-popup .swal2-icon.swal2-error,
    .swal2-popup.cine-swal-popup .swal2-icon.swal2-question {
        border-color: #E50914 !important;
        color: #E50914 !important;
    }
    .swal2-popup.cine-swal-popup .swal2-icon.swal2-warning .swal2-icon-content,
    .swal2-popup.cine-swal-popup .swal2-icon.swal2-error .swal2-icon-content,
    .swal2-popup.cine-swal-popup .swal2-icon.swal2-question .swal2-icon-content {
        color: #E50914 !important;
    }
    .swal2-popup.cine-swal-popup .swal2-icon.swal2-success [class^='swal2-success-line'] {
        background-color: #4CAF50 !important;
        border-color: #4CAF50 !important;
    }
    .swal2-toast.cine-swtoast {
        font-family: 'Cairo', 'Inter', sans-serif !important;
        background: #111 !important;
        color: #fff !important;
        border: 1px solid rgba(229, 9, 20, .4) !important;
        border-radius: 13px !important;
        box-shadow: 0 12px 40px rgba(0, 0, 0, .7) !important;
        padding: 14px 18px !important;
    }
    .swal2-toast.cine-swtoast .swal2-title {
        color: #fff !important;
        font-size: 13px !important;
        font-weight: 700 !important;
    }
    .swal2-toast.cine-swtoast .swal2-timer-progress-bar {
        background: #E50914 !important;
    }
</style>

<script>
    /* CINEVERSE SweetAlert2 helpers */
    function cineSweet(opts) {
        return Swal.fire(Object.assign({
            background: '#111',
            color: '#fff',
            customClass: {
                popup: 'cine-swal-popup',
                title: 'cine-swal-title',
                htmlContainer: 'cine-swal-html',
                confirmButton: 'cine-swal-confirm',
                cancelButton: 'cine-swal-cancel'
            },
            buttonsStyling: false,
            reverseButtons: true,
            allowOutsideClick: false,
            showCloseButton: false
        }, opts));
    }

    function cineToast(msg, icon) {
        var iconType = icon || 'success';
        return Swal.fire({
            toast: true,
            position: 'bottom-end',
            icon: iconType,
            title: msg,
            showConfirmButton: false,
            timer: 3400,
            timerProgressBar: true,
            background: '#111',
            color: '#fff',
            customClass: { popup: 'cine-swtoast' }
        });
    }

    function swalConfirm(form, event, opts) {
        if (event) {
            if (event.preventDefault) event.preventDefault();
            if (event.stopPropagation) event.stopPropagation();
        }
        cineSweet(Object.assign({
            title: 'Are you sure?',
            html: 'This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '<i class="fa-solid fa-trash"></i> Delete',
            cancelButtonText: 'Cancel'
        }, opts)).then(function (result) {
            if (result.isConfirmed && form && typeof form.submit === 'function') {
                form.submit();
            }
        });
        return false;
    }
</script>