<!-- SweetAlert2 11.14.5 (CDN Versi Terkunci dengan Cadangan Aman) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js" defer></script>

<script>
window.perskullConfirm = function(title, text, confirmBtnText = 'Ya, Lanjutkan', isDanger = false) {
    if (typeof Swal === 'undefined') {
        console.warn('SweetAlert2 tidak tersedia, beralih ke dialog konfirmasi darurat.');
        return Promise.resolve({ isConfirmed: window.confirm(text || title) });
    }
    try {
        return Swal.fire({
            title: title,
            text: text,
            icon: isDanger ? 'warning' : 'question',
            showCancelButton: true,
            confirmButtonText: confirmBtnText,
            cancelButtonText: 'Batal',
            reverseButtons: true,
            focusCancel: true,
            customClass: {
                popup: 'perskull-swal-popup',
                title: 'perskull-swal-title',
                htmlContainer: 'perskull-swal-html',
                confirmButton: isDanger ? 'perskull-swal-danger-btn' : 'perskull-swal-confirm-btn',
                cancelButton: 'perskull-swal-cancel-btn'
            },
            buttonsStyling: false
        });
    } catch (err) {
        console.warn('Gagal merender SweetAlert2:', err);
        return Promise.resolve({ isConfirmed: window.confirm(text || title) });
    }
};

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('form[data-confirm-text]').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            if (form.dataset.confirmed === 'true') {
                return true;
            }
            e.preventDefault();
            var title = form.getAttribute('data-confirm-title') || 'Konfirmasi Tindakan';
            var text = form.getAttribute('data-confirm-text') || 'Apakah Anda yakin ingin melanjutkan?';
            var btnText = form.getAttribute('data-confirm-btn') || 'Ya, Lanjutkan';
            var isDanger = form.getAttribute('data-confirm-danger') === 'true';

            window.perskullConfirm(title, text, btnText, isDanger).then(function(result) {
                if (result && result.isConfirmed) {
                    form.dataset.confirmed = 'true';
                    var submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.dataset.originalHtml = submitBtn.innerHTML;
                        submitBtn.disabled = true;
                        submitBtn.textContent = 'Memproses...';
                    }
                    form.submit();
                }
            }).catch(function(err) {
                console.warn('Kesalahan konfirmasi:', err);
                form.dataset.confirmed = 'true';
                form.submit();
            });
        });
    });

    window.addEventListener('pageshow', function() {
        document.querySelectorAll('form[data-confirm-text]').forEach(function(form) {
            delete form.dataset.confirmed;
            var btn = form.querySelector('button[type="submit"]');
            if (btn && btn.dataset.originalHtml) {
                btn.disabled = false;
                btn.innerHTML = btn.dataset.originalHtml;
            }
        });
    });

    if (typeof Swal !== 'undefined') {
        try {
            @if(session('success') || session('error') || session('info'))
                document.querySelectorAll('.perskull-inline-flash').forEach(function(el) {
                    el.classList.remove('d-flex');
                    el.style.setProperty('display', 'none', 'important');
                });
            @endif
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: {!! json_encode(session('success')) !!},
                    timer: 5000,
                    timerProgressBar: true,
                    showConfirmButton: false,
                    toast: true,
                    position: window.innerWidth < 768 ? 'bottom' : 'top-end',
                    customClass: { popup: 'perskull-swal-toast' }
                });
            @endif
            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Perhatian',
                    text: {!! json_encode(session('error')) !!},
                    timer: 6000,
                    timerProgressBar: true,
                    showConfirmButton: false,
                    toast: true,
                    position: window.innerWidth < 768 ? 'bottom' : 'top-end',
                    customClass: { popup: 'perskull-swal-toast' }
                });
            @endif
            @if(session('info'))
                Swal.fire({
                    icon: 'info',
                    title: 'Informasi',
                    text: {!! json_encode(session('info')) !!},
                    timer: 5000,
                    timerProgressBar: true,
                    showConfirmButton: false,
                    toast: true,
                    position: window.innerWidth < 768 ? 'bottom' : 'top-end',
                    customClass: { popup: 'perskull-swal-toast' }
                });
            @endif
        } catch (err) {
            console.warn('Toast Swal gagal:', err);
        }
    }
});
</script>
