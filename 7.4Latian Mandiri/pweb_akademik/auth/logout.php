<?php
// auth/logout.php
session_start();
require_once '../config/helpers.php';

// Hapus semua data session lalu hancurkan
session_unset();
session_destroy();

// Mulai session baru khusus untuk pesan flash
session_start();
session_regenerate_id(true);
set_flash('success', 'Anda berhasil logout.');

header('Location: login.php');
exit;
