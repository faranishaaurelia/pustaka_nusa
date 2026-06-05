<?php
// =====================================================
// proses/proses_register.php
// Memproses form register
// =====================================================

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

if (!isset($koneksi) || !$koneksi) {
    $_SESSION['error'] = "Gagal terhubung ke database.";
    redirect('../register.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama     = trim($_POST['nama']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validasi input tidak kosong
    if (empty($nama) || empty($email) || empty($password)) {
        $_SESSION['error'] = "Semua field harus diisi!";
        redirect('../register.php');
    }

    // Validasi format email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Format email tidak valid!";
        redirect('../register.php');
    }

    // Validasi panjang password
    if (strlen($password) < 6) {
        $_SESSION['error'] = "Password minimal 6 karakter!";
        redirect('../register.php');
    }

    // Cek email sudah terdaftar
    $email_safe = mysqli_real_escape_string($koneksi, $email);
    $cek = mysqli_query($koneksi, "SELECT id FROM users WHERE email = '$email_safe'");

    if (mysqli_num_rows($cek) > 0) {
        $_SESSION['error'] = "Email sudah terdaftar!";
        redirect('../register.php');
    }

    // Simpan user baru
    $nama_safe     = mysqli_real_escape_string($koneksi, $nama);
    $password_hash = hash('sha256', $password);

    $sql = "INSERT INTO users (nama, email, password, role) 
            VALUES ('$nama_safe', '$email_safe', '$password_hash', 'user')";

    if (mysqli_query($koneksi, $sql)) {
        $_SESSION['success'] = "Akun berhasil dibuat! Silakan login.";
        redirect('../login.php');
    } else {
        $_SESSION['error'] = "Gagal membuat akun. Coba lagi!";
        redirect('../register.php');
    }
} else {
    redirect('../register.php');
}
