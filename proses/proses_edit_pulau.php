<?php

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

paksaLogin();
paksaAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin/kelola_pulau.php');
    exit;
}

$id     = (int)($_POST['id'] ?? 0);
$nama   = trim($_POST['nama'] ?? '');
$urutan = (int)($_POST['urutan'] ?? 0);

if (!$id || $nama === '') {
    $_SESSION['flash'] = [
        'type' => 'error',
        'msg'  => 'Nama pulau tidak boleh kosong.',
    ];
    header('Location: ../admin/edit_pulau.php?id=' . $id);
    exit;
}

$nama_esc = mysqli_real_escape_string($koneksi, $nama);

$cek = mysqli_query(
    $koneksi,
    "SELECT id FROM pulau WHERE nama = '$nama_esc' AND id != $id LIMIT 1"
);

if (mysqli_num_rows($cek) > 0) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'msg'  => 'Nama pulau sudah digunakan.',
    ];
    header('Location: ../admin/edit_pulau.php?id=' . $id);
    exit;
}

if ($urutan <= 0) {
    $row = mysqli_fetch_assoc(
        mysqli_query($koneksi, "SELECT urutan FROM pulau WHERE id = $id LIMIT 1")
    );
    $urutan = (int)($row['urutan'] ?? 1);
}

$update = mysqli_query(
    $koneksi,
    "UPDATE pulau SET nama = '$nama_esc', urutan = $urutan WHERE id = $id"
);

if ($update) {
    $_SESSION['flash'] = [
        'type' => 'success',
        'msg'  => 'Data pulau berhasil diperbarui.',
    ];
} else {
    $_SESSION['flash'] = [
        'type' => 'error',
        'msg'  => 'Gagal memperbarui data pulau.',
    ];
}

header('Location: ../admin/kelola_pulau.php');
exit;
