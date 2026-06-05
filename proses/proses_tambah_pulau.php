<?php

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

paksaLogin();
paksaAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin/kelola_pulau.php');
    exit;
}

$nama   = trim($_POST['nama'] ?? '');
$urutan = (int)($_POST['urutan'] ?? 0);

if ($nama === '') {
    $_SESSION['flash'] = [
        'type' => 'error',
        'msg'  => 'Nama pulau wajib diisi.',
    ];
    header('Location: ../admin/tambah_pulau.php');
    exit;
}

$nama_esc = mysqli_real_escape_string($koneksi, $nama);

$cek = mysqli_query(
    $koneksi,
    "SELECT id FROM pulau WHERE nama = '$nama_esc' LIMIT 1"
);

if (mysqli_num_rows($cek) > 0) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'msg'  => 'Nama pulau sudah ada.',
    ];
    header('Location: ../admin/tambah_pulau.php');
    exit;
}

if ($urutan <= 0) {
    $row = mysqli_fetch_assoc(
        mysqli_query($koneksi, 'SELECT COALESCE(MAX(urutan), 0) + 1 AS urutan_baru FROM pulau')
    );
    $urutan = (int)($row['urutan_baru'] ?? 1);
}

$query = "INSERT INTO pulau (nama, urutan) VALUES ('$nama_esc', $urutan)";

if (mysqli_query($koneksi, $query)) {
    $_SESSION['flash'] = [
        'type' => 'success',
        'msg'  => 'Pulau berhasil ditambahkan.',
    ];
} else {
    $_SESSION['flash'] = [
        'type' => 'error',
        'msg'  => 'Gagal menambahkan pulau.',
    ];
}

header('Location: ../admin/kelola_pulau.php');
exit;
