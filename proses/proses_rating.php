<?php
// =====================================================
// proses/proses_rating.php
// Menyimpan rating bintang dari user yang sudah login
// =====================================================

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

$referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '../index.php';

// Harus sudah login
if (!sudahLogin()) {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nilai   = (int)($_POST['nilai'] ?? 0);
    $user_id = (int)$_SESSION['user_id'];

    // Pastikan user masih ada (kalau DB di-import ulang, session lama bisa nyangkut)
    $cek_user = mysqli_query($koneksi, "SELECT id FROM users WHERE id = $user_id LIMIT 1");
    if (!$cek_user || mysqli_num_rows($cek_user) === 0) {
        session_unset();
        session_destroy();
        header("Location: ../login.php");
        exit;
    }

    // Validasi nilai
    if ($nilai < 1 || $nilai > 5) {
        header("Location: $referer");
        exit;
    }

    // Simpan atau update rating (1 user hanya boleh 1 rating)
    $sql = "INSERT INTO rating (user_id, nilai) VALUES ($user_id, $nilai)
            ON DUPLICATE KEY UPDATE nilai = $nilai";

    mysqli_query($koneksi, $sql);

    header("Location: $referer");
    exit;
} else {
    header("Location: ../index.php");
    exit;
}
