<?php
// =====================================================
// proses/proses_saran.php
// Menyimpan saran/masukan dari user atau pengunjung
// =====================================================

require_once '../config/koneksi.php';
require_once '../config/session.php';

// Ambil halaman sebelumnya untuk redirect balik
$referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '../index.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Wajib login untuk mengirim saran
    if (!sudahLogin()) {
        $_SESSION['saran_error'] = "Silakan login terlebih dahulu untuk mengirim saran.";
        header("Location: ../login.php");
        exit;
    }

    $email     = trim($_POST['email'] ?? '');
    $isi_saran = trim($_POST['isi_saran'] ?? '');

    // Validasi
    if (empty($email) || empty($isi_saran)) {
        $_SESSION['saran_error'] = "Email dan saran tidak boleh kosong!";
        header("Location: $referer");
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['saran_error'] = "Format email tidak valid!";
        header("Location: $referer");
        exit;
    }

    // Simpan ke database
    $user_id   = (int)$_SESSION['user_id'];
    // Ensure we have the database connection variable
    $db = isset($koneksi) ? $koneksi : (isset($GLOBALS['koneksi']) ? $GLOBALS['koneksi'] : null);

    if (!$db) {
        $_SESSION['saran_error'] = "Koneksi database tidak tersedia.";
        header("Location: $referer");
        exit;
    }

    $email_safe = mysqli_real_escape_string($db, $email);
    $saran_safe = mysqli_real_escape_string($db, $isi_saran);

    $sql = "INSERT INTO saran (user_id, email, isi_saran) 
            VALUES ($user_id, '$email_safe', '$saran_safe')";

    if (mysqli_query($db, $sql)) {
        $_SESSION['saran_success'] = "Terima kasih! Saran kamu sudah terkirim.";
    } else {
        $_SESSION['saran_error'] = "Gagal mengirim saran. Coba lagi!";
    }

    header("Location: $referer");
    exit;
} else {
    header("Location: ../index.php");
    exit;
}
