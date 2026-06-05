<?php

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

paksaLogin();
paksaAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin/tambah_keragaman.php');
    exit;
}

$nama = escape_sql($koneksi, post_teks('nama'));
$deskripsi = escape_sql($koneksi, post_teks('deskripsi'));

if ($nama === '') {
    $_SESSION['error'] = 'Nama keragaman wajib diisi.';
    header('Location: ../admin/tambah_keragaman.php');
    exit;
}

if (
    empty($_FILES['foto']['name'])
    || $_FILES['foto']['error'] !== UPLOAD_ERR_OK
) {
    $_SESSION['error'] = 'Foto keragaman wajib diisi.';
    header('Location: ../admin/tambah_keragaman.php');
    exit;
}

$folder = __DIR__ . '/../assets/image/';
$ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
$allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

if (!in_array($ext, $allowed, true)) {
    $_SESSION['error'] = 'Format foto harus JPG, PNG, WEBP, atau GIF.';
    header('Location: ../admin/tambah_keragaman.php');
    exit;
}

$nama_baru = 'keragaman_' . time() . '.' . $ext;

if (!move_uploaded_file($_FILES['foto']['tmp_name'], $folder . $nama_baru)) {
    $_SESSION['error'] = 'Gagal mengunggah foto. Silakan coba lagi.';
    header('Location: ../admin/tambah_keragaman.php');
    exit;
}

$foto = escape_sql($koneksi, $nama_baru);

mysqli_query(
    $koneksi,
    "INSERT INTO kategori_keragaman (nama, deskripsi, foto, created_at)
     VALUES ('$nama', '$deskripsi', '$foto', NOW())"
);

header('Location: ../admin/kelola_keragaman.php');
exit;
