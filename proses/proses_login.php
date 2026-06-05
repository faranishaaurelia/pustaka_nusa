<?php
// =====================================================
// proses/proses_login.php
// Memproses form login
// =====================================================

require_once '../config/koneksi.php';
require_once '../config/session.php';

if (!isset($koneksi)) {
    if (isset($conn)) {
        $koneksi = $conn;
    } else {
        $_SESSION['error'] = 'Koneksi database tidak tersedia.';
        redirect('../login.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validasi input tidak kosong
    if (empty($email) || empty($password)) {
        $_SESSION['error'] = "Email dan password tidak boleh kosong!";
        redirect('../login.php');
    }

    // Cari user berdasarkan email
    $email_safe = mysqli_real_escape_string($koneksi, $email);
    $sql = "SELECT * FROM users WHERE email = '$email_safe' AND status = 'aktif' LIMIT 1";
    $result = mysqli_query($koneksi, $sql);

    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        // Verifikasi password (hash SHA-256 atau teks biasa untuk akun lama di dump SQL)
        $stored = $user['password'];
        $password_ok = hash('sha256', $password) === $stored || $password === $stored;

        if ($password_ok) {

            // Simpan data ke session
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['nama']       = $user['nama'];
            $_SESSION['email']      = $user['email'];
            $_SESSION['role']       = $user['role'];
            $_SESSION['foto']       = $user['foto_profil'];

            // Update terakhir login
            $id = $user['id'];
            mysqli_query($koneksi, "UPDATE users SET terakhir_login = NOW() WHERE id = $id");

            // Arahkan sesuai role
            if ($user['role'] === 'admin') {
                redirect('../admin/dashboard.php');
            } else {
                redirect('../index.php');
            }
        } else {
            $_SESSION['error'] = "Password salah!";
            redirect('../login.php');
        }
    } else {
        $_SESSION['error'] = "Email tidak ditemukan atau akun tidak aktif!";
        redirect('../login.php');
    }
} else {
    redirect('../login.php');
}
