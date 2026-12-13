// assets/js/script.js

// === HELPER ERROR ===
function tampilkanError(idElemen, pesan) {
    const el = document.getElementById(idElemen);
    if (el) {
        el.textContent = pesan;
        el.style.display = 'block';
    }
}

function bersihkanError() {
    document.querySelectorAll('.error-text').forEach(function (el) {
        el.textContent = '';
        el.style.display = 'none';
    });
}

// === VALIDASI EMAIL ===
function validEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// === VALIDASI FORM REGISTER (Latihan 1) ===
function validasiRegister() {
    bersihkanError();
    let valid = true;

    const nama     = document.getElementById('name').value.trim();
    const email    = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const konfirm  = document.getElementById('konfirm_password').value;
    const alamat   = document.getElementById('address').value.trim();

    if (nama.length < 3 || nama.length > 50) {
        tampilkanError('nameError', 'Nama harus 3 - 50 karakter!');
        valid = false;
    }
    if (!validEmail(email)) {
        tampilkanError('emailError', 'Format email tidak valid!');
        valid = false;
    }
    if (password.length < 8) {
        tampilkanError('passwordError', 'Password minimal 8 karakter!');
        valid = false;
    } else if (!/[A-Za-z]/.test(password) || !/[0-9]/.test(password)) {
        tampilkanError('passwordError', 'Password harus mengandung huruf dan angka!');
        valid = false;
    }
    if (password !== konfirm) {
        tampilkanError('konfirmError', 'Konfirmasi password tidak cocok!');
        valid = false;
    }
    if (alamat.length < 10) {
        tampilkanError('addressError', 'Alamat minimal 10 karakter!');
        valid = false;
    }

    return valid; // true = form boleh dikirim
}

// === KONFIRMASI HAPUS (dipakai di pertemuan berikutnya) ===
function konfirmasiHapus(id) {
    if (confirm('Yakin ingin menghapus data ini?')) {
        window.location.href = 'hapus.php?id=' + id;
    }
}

// === TOGGLE PASSWORD VISIBILITY ===
function togglePassword(idInput, idIcon) {
    const input = document.getElementById(idInput);
    const icon  = document.getElementById(idIcon);
    if (input.type === 'password') {
        input.type = 'text';
        icon.textContent = '🙈';
    } else {
        input.type = 'password';
        icon.textContent = '👁️';
    }
}

// === AUTO HILANGKAN ALERT SETELAH 4 DETIK ===
document.addEventListener('DOMContentLoaded', function () {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s';
            setTimeout(() => alert.remove(), 500);
        }, 4000);
    });
});
