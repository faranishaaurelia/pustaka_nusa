<?php
require_once '../config/koneksi.php';
require_once '../config/session.php';

if (!isset($koneksi)) {
    die('Koneksi database gagal.');
}

// =====================================================
// HARUS LOGIN
// =====================================================
if (!sudahLogin()) {
    redirect('../login.php');
}

$user_id = (int) $_SESSION['user_id'];

// =====================================================
// PROSES FORM
// =====================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama            = trim($_POST['nama']);
    $email           = trim($_POST['email']);
    $password_lama   = trim($_POST['password_lama']);
    $password_baru   = trim($_POST['password_baru']);

    // Escape data
    $nama  = mysqli_real_escape_string($koneksi, $nama);
    $email = mysqli_real_escape_string($koneksi, $email);

    // =====================================================
    // AMBIL DATA USER LAMA
    // =====================================================
    $query_user = mysqli_query(
        $koneksi,
        "SELECT * FROM users WHERE id = $user_id LIMIT 1"
    );

    if (mysqli_num_rows($query_user) === 0) {

        $_SESSION['error'] = "User tidak ditemukan.";
        redirect('../profil.php');
    }

    $user = mysqli_fetch_assoc($query_user);

    // =====================================================
    // VALIDASI PASSWORD (sebelum upload foto)
    // =====================================================

    $password_hash = null;

    if (!empty($password_lama) || !empty($password_baru)) {
        $stored = $user['password'];
        $lama_ok = hash('sha256', $password_lama) === $stored || $password_lama === $stored;

        if (!$lama_ok) {
            $_SESSION['error_password'] = 'Password salah';
            redirect('../edit_profil.php');
        }

        if (strlen($password_baru) < 6) {
            $_SESSION['error_password'] = 'Password baru minimal 6 karakter';
            redirect('../edit_profil.php');
        }

        $password_hash = hash('sha256', $password_baru);
    }

    // =====================================================
    // FOTO PROFIL
    // =====================================================

    $foto_profil = $user['foto_profil'];

    if (
        isset($_FILES['foto'])
        && $_FILES['foto']['error'] === UPLOAD_ERR_OK
        && is_uploaded_file($_FILES['foto']['tmp_name'])
    ) {
        $folder = __DIR__ . '/../assets/image/profile/';

        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($ext, $allowed, true)) {
            $nama_baru = 'user_' . time() . '.' . $ext;

            if (move_uploaded_file($_FILES['foto']['tmp_name'], $folder . $nama_baru)) {
                $foto_lama = trim((string)($user['foto_profil'] ?? ''));
                $default_foto = ['default.png', 'default-profile.png'];

                if (
                    $foto_lama !== ''
                    && !in_array($foto_lama, $default_foto, true)
                    && is_file($folder . $foto_lama)
                ) {
                    unlink($folder . $foto_lama);
                }

                $foto_profil = $nama_baru;
            }
        }
    }

    $foto_profil = mysqli_real_escape_string($koneksi, $foto_profil);

    if ($password_hash !== null) {
        $sql = "UPDATE users SET
                    nama = '$nama',
                    email = '$email',
                    password = '$password_hash',
                    foto_profil = '$foto_profil'
                WHERE id = $user_id";
    } else {
        $sql = "UPDATE users SET
                    nama = '$nama',
                    email = '$email',
                    foto_profil = '$foto_profil'
                WHERE id = $user_id";
    }

    // =====================================================
    // UPDATE DATABASE
    // =====================================================

    if (mysqli_query($koneksi, $sql)) {

        // Update session
        $_SESSION['nama']  = $nama;
        $_SESSION['email'] = $email;
        $_SESSION['foto']  = $foto_profil;

        $_SESSION['success'] = "Profil berhasil diperbarui.";
    } else {

        $_SESSION['error'] = "Gagal memperbarui profil.";
    }

    redirect('../profil.php');
}

// =====================================================
// JIKA BUKAN POST
// =====================================================
redirect('../profil.php');
