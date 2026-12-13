<?php
// config/helpers.php - fungsi bantu (flash message, proteksi halaman, escape)

// Escape output agar aman dari XSS
function e($teks): string
{
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

// === LATIHAN 4: PESAN FLASH ===
// Simpan pesan sementara di session
function set_flash(string $type, string $message): void
{
    $_SESSION['flash_message'] = ['type' => $type, 'message' => $message];
}

// Ambil pesan lalu HAPUS dari session (hanya tampil sekali)
function get_flash(): ?array
{
    if (isset($_SESSION['flash_message'])) {
        $flash = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $flash;
    }
    return null;
}

// Tampilkan flash message sebagai alert (kalau ada)
function tampilkan_flash(): void
{
    $flash = get_flash();
    if ($flash) {
        $kelas = $flash['type'] === 'success' ? 'alert-success' : 'alert-error';
        echo '<div class="alert ' . $kelas . '">' . e($flash['message']) . '</div>';
    }
}

// Proteksi halaman: wajib login
function require_login(string $redirect = '../auth/login.php'): void
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . $redirect);
        exit;
    }
}
