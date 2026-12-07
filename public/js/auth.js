/**
 * PerSkull Auth Helper Scripts
 * Menangani notifikasi toast non-blocking, toggle password, real-time preview kartu anggota,
 * validasi client-side email @gmail.com, 5 syarat keamanan password, dan status tombol submit.
 * Tanpa library luar, bebas emoji, aman jika JavaScript dimatikan.
 */

// 1. Sistem Notifikasi Toast Global (Non-blocking)
function showAuthToast(title, message, type = 'info') {
    const container = document.getElementById('authToastContainer');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = `auth-toast-card toast-${type}`;
    toast.setAttribute('role', 'alert');
    toast.setAttribute('aria-live', 'assertive');

    let iconClass = 'bi-info-circle-fill';
    if (type === 'success') {
        iconClass = 'bi-check-circle-fill';
    } else if (type === 'error') {
        iconClass = 'bi-exclamation-triangle-fill';
    } else if (type === 'warning') {
        iconClass = 'bi-exclamation-circle-fill';
    }

    toast.innerHTML = `
        <i class="bi ${iconClass} auth-toast-icon" aria-hidden="true"></i>
        <div class="auth-toast-content">
            <div class="auth-toast-title">${title}</div>
            <div class="auth-toast-message">${message}</div>
        </div>
        <button type="button" class="auth-toast-close" aria-label="Tutup notifikasi">
            <i class="bi bi-x" aria-hidden="true"></i>
        </button>
    `;

    container.appendChild(toast);

    let dismissTimer = null;
    let remainingTime = 6000;
    let startTime = Date.now();

    function startTimer() {
        startTime = Date.now();
        dismissTimer = setTimeout(dismissToast, remainingTime);
    }

    function pauseTimer() {
        clearTimeout(dismissTimer);
        remainingTime -= (Date.now() - startTime);
        if (remainingTime < 500) remainingTime = 500;
    }

    function dismissToast() {
        if (!toast.parentNode) return;
        toast.classList.add('toast-hiding');
        setTimeout(function () {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 220);
    }

    toast.addEventListener('mouseenter', pauseTimer);
    toast.addEventListener('mouseleave', startTimer);

    const closeBtn = toast.querySelector('.auth-toast-close');
    if (closeBtn) {
        closeBtn.addEventListener('click', dismissToast);
    }

    startTimer();
}

window.showAuthToast = showAuthToast;

document.addEventListener('DOMContentLoaded', function () {
    // 2. Baca Flash Data Server & Tampilkan Toast
    const flashSuccess = document.getElementById('flashSuccessData');
    if (flashSuccess && flashSuccess.dataset.message) {
        showAuthToast('Berhasil', flashSuccess.dataset.message, 'success');
    }

    const flashError = document.getElementById('flashErrorData');
    if (flashError && flashError.dataset.message) {
        showAuthToast('Perhatian', flashError.dataset.message, 'error');
    }

    const flashInfo = document.getElementById('flashInfoData');
    if (flashInfo && flashInfo.dataset.message) {
        showAuthToast('Informasi', flashInfo.dataset.message, 'info');
    }

    const flashErrors = document.getElementById('flashValidationErrors');
    if (flashErrors && flashErrors.dataset.message) {
        const count = parseInt(flashErrors.dataset.count, 10) || 1;
        const msg = count > 1
            ? `${flashErrors.dataset.message} (dan ${count - 1} data lainnya belum valid)`
            : flashErrors.dataset.message;
        showAuthToast('Validasi Gagal', msg, 'error');
    }

    // 3. Toggle Password Visibility (Mata Buka / Tutup)
    const toggleButtons = document.querySelectorAll('.auth-password-toggle');
    toggleButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            const wrapper = this.closest('.auth-pill-wrapper') || this.closest('.auth-input-wrapper') || this.parentElement;
            const input = wrapper ? wrapper.querySelector('input') : null;
            const icon = this.querySelector('i');
            if (!input) return;

            const isPassword = input.getAttribute('type') === 'password';
            input.setAttribute('type', isPassword ? 'text' : 'password');
            this.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
            this.setAttribute('aria-label', isPassword ? 'Sembunyikan password' : 'Tampilkan password');

            if (icon) {
                if (isPassword) {
                    icon.classList.remove('bi-eye');
                    icon.classList.add('bi-eye-slash');
                } else {
                    icon.classList.remove('bi-eye-slash');
                    icon.classList.add('bi-eye');
                }
            }
        });
    });

    // 4. Real-time Preview Nama & Username pada Kartu Anggota (Khusus Register)
    const nameInput = document.getElementById('NamaLengkap');
    const cardPreviewName = document.getElementById('previewCardName');
    if (nameInput && cardPreviewName) {
        const syncPreviewName = () => {
            const trimmed = nameInput.value.trim();
            cardPreviewName.textContent = trimmed.length > 0 ? trimmed : 'Nama anggota';
        };
        nameInput.addEventListener('input', syncPreviewName);
        syncPreviewName();
    }

    const usernameInput = document.getElementById('Username');
    const cardPreviewUsername = document.getElementById('previewCardUsername');
    if (usernameInput && cardPreviewUsername) {
        const syncPreviewUsername = () => {
            const trimmed = usernameInput.value.trim();
            cardPreviewUsername.textContent = trimmed.length > 0 ? '@' + trimmed : '@username';
        };
        usernameInput.addEventListener('input', syncPreviewUsername);
        syncPreviewUsername();
    }

    // 5. Validasi Client-side Email Gmail (@gmail.com)
    const emailInput = document.getElementById('Email');
    function isGmailValid(val) {
        if (!val) return false;
        const trimmed = val.trim();
        return /^[a-zA-Z0-9._%+-]+@gmail\.com$/i.test(trimmed);
    }

    if (emailInput) {
        emailInput.addEventListener('blur', function () {
            const val = this.value.trim();
            if (val.length > 0 && !isGmailValid(val)) {
                this.classList.add('has-error');
                showAuthToast('Format Email', 'Gunakan alamat Gmail (@gmail.com)', 'warning');
            }
        });

        emailInput.addEventListener('input', function () {
            const val = this.value.trim();
            if (isGmailValid(val)) {
                this.classList.remove('has-error');
                this.classList.remove('is-invalid');
            }
            evaluateRegisterState();
        });
    }

    // 6. Evaluasi 5 Syarat Password & Kecocokan Konfirmasi
    const passInput = document.getElementById('Password');
    const confirmInput = document.getElementById('Password_confirmation');
    const matchHint = document.getElementById('passwordMatchHint');
    const passReqBox = document.getElementById('passwordRequirements');
    const liveStatus = document.getElementById('passReqLiveStatus');

    const reqUpper = document.getElementById('req-upper');
    const reqLower = document.getElementById('req-lower');
    const reqNumber = document.getElementById('req-number');
    const reqSpecial = document.getElementById('req-special');
    const reqLength = document.getElementById('req-length');

    const btnSubmit = document.getElementById('btnRegisterSubmit');
    const btnWrapper = document.getElementById('btnSubmitWrapper');
    const helperText = document.getElementById('btnHelperText');

    function checkPasswordRequirements(val) {
        const rules = {
            upper: /[A-Z]/.test(val),
            lower: /[a-z]/.test(val),
            number: /[0-9]/.test(val),
            special: /[^a-zA-Z0-9\s]/.test(val),
            length: val.length >= 8
        };

        if (reqUpper) reqUpper.classList.toggle('fulfilled', rules.upper);
        if (reqLower) reqLower.classList.toggle('fulfilled', rules.lower);
        if (reqNumber) reqNumber.classList.toggle('fulfilled', rules.number);
        if (reqSpecial) reqSpecial.classList.toggle('fulfilled', rules.special);
        if (reqLength) reqLength.classList.toggle('fulfilled', rules.length);

        const fulfilledCount = Object.values(rules).filter(Boolean).length;
        if (liveStatus) {
            liveStatus.textContent = `${fulfilledCount} dari 5 syarat password terpenuhi`;
        }

        return Object.values(rules).every(Boolean);
    }

    function checkPasswordMatch() {
        if (!confirmInput || !matchHint || !passInput) return false;
        const passVal = passInput.value;
        const confirmVal = confirmInput.value;

        if (confirmVal.length === 0) {
            matchHint.textContent = '';
            matchHint.style.color = 'inherit';
            return false;
        }

        if (passVal === confirmVal && passVal.length >= 8) {
            matchHint.textContent = 'Password cocok';
            matchHint.style.color = '#2F6B45';
            return true;
        } else {
            matchHint.textContent = 'Password belum cocok';
            matchHint.style.color = '#A63A2B';
            return false;
        }
    }

    function evaluateRegisterState() {
        if (!btnSubmit) return;

        const passVal = passInput ? passInput.value : '';
        const all5Met = checkPasswordRequirements(passVal);
        const matchMet = checkPasswordMatch();
        const emailVal = emailInput ? emailInput.value : '';
        const emailMet = isGmailValid(emailVal);

        const isReady = all5Met && matchMet && emailMet;

        if (isReady) {
            btnSubmit.classList.remove('is-disabled');
            btnSubmit.disabled = false;
            if (btnWrapper) btnWrapper.classList.remove('is-disabled');
            if (helperText) {
                helperText.textContent = 'Semua syarat terpenuhi. Siap mendaftar!';
                helperText.style.color = '#2F6B45';
            }
        } else {
            btnSubmit.classList.add('is-disabled');
            btnSubmit.disabled = true;
            if (btnWrapper) btnWrapper.classList.add('is-disabled');
            if (helperText) {
                helperText.style.color = '#5F594F';
                if (!all5Met) {
                    helperText.textContent = 'Lengkapi 5 syarat password terlebih dahulu.';
                } else if (!matchMet) {
                    helperText.textContent = 'Konfirmasi password belum cocok.';
                } else if (!emailMet) {
                    helperText.textContent = 'Gunakan alamat email @gmail.com yang valid.';
                } else {
                    helperText.textContent = 'Lengkapi syarat password dan email @gmail.com terlebih dahulu.';
                }
            }
        }
    }

    if (passInput) {
        passInput.addEventListener('input', function () {
            checkPasswordRequirements(this.value);
            checkPasswordMatch();
            evaluateRegisterState();
        });
    }

    if (confirmInput) {
        confirmInput.addEventListener('input', function () {
            checkPasswordMatch();
            evaluateRegisterState();
        });
    }

    // Klik pada Wrapper saat tombol pendaftaran masih nonaktif
    if (btnWrapper) {
        btnWrapper.addEventListener('click', function (e) {
            if (!btnSubmit || !btnSubmit.disabled) return;

            e.preventDefault();
            e.stopPropagation();

            const passVal = passInput ? passInput.value : '';
            const all5Met = checkPasswordRequirements(passVal);
            const matchMet = checkPasswordMatch();
            const emailVal = emailInput ? emailInput.value : '';
            const emailMet = isGmailValid(emailVal);

            let reason = 'Lengkapi seluruh syarat password dan gunakan email @gmail.com yang valid.';
            if (!all5Met) {
                reason = 'Lengkapi seluruh 5 syarat keamanan password.';
            } else if (!matchMet) {
                reason = 'Pastikan konfirmasi password cocok dengan password.';
            } else if (!emailMet) {
                reason = 'Gunakan alamat Gmail (@gmail.com) yang valid.';
            }

            showAuthToast('Syarat Belum Lengkap', reason, 'warning');
        });
    }

    // Evaluasi awal saat halaman termuat (misal jika ada nilai old())
    if (passInput && passReqBox) {
        checkPasswordRequirements(passInput.value || '');
        if (confirmInput) checkPasswordMatch();
        evaluateRegisterState();
    }

    // 7. Pencegahan Pengiriman Ganda (Double-Submit Prevention)
    const forms = document.querySelectorAll('form');
    forms.forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (form.id === 'registerForm') {
                const passVal = passInput ? passInput.value : '';
                const all5Met = checkPasswordRequirements(passVal);
                const matchMet = checkPasswordMatch();
                const emailVal = emailInput ? emailInput.value : '';
                const emailMet = isGmailValid(emailVal);

                if (!all5Met || !matchMet || !emailMet) {
                    e.preventDefault();
                    showAuthToast('Syarat Belum Lengkap', 'Lengkapi seluruh syarat password dan gunakan email @gmail.com yang valid.', 'warning');
                    return false;
                }
            }

            if (!form.checkValidity()) {
                return;
            }

            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn && !submitBtn.disabled) {
                setTimeout(function () {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Memproses...';
                }, 10);
            }
        });
    });
});
