<?php

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

paksaLogin();
paksaAdmin();

// VALIDASI
if (!isset($_GET['id'])) {

    header('Location: ../admin/kelola_konten.php');
    exit;
}

$id = $_GET['id'];

// ================================
// AMBIL DATA FOTO
// ================================

$query = mysqli_query(
    $koneksi,
    "SELECT foto_utama, foto_kedua
    FROM konten_keragaman
    WHERE id = '$id'"
);

$data = mysqli_fetch_assoc($query);

// ================================
// HAPUS FOTO UTAMA
// ================================

if (!empty($data['foto_utama'])) {

    $path = __DIR__ . '/../assets/image/' . $data['foto_utama'];

    if (file_exists($path)) {
        unlink($path);
    }
}

// ================================
// HAPUS FOTO KEDUA
// ================================

if (!empty($data['foto_kedua'])) {

    $path = __DIR__ . '/../assets/image/' . $data['foto_kedua'];

    if (file_exists($path)) {
        unlink($path);
    }
}

// ================================
// HAPUS DATABASE
// ================================

mysqli_query(
    $koneksi,
    "DELETE FROM konten_keragaman
    WHERE id = '$id'"
);

// ================================
// REDIRECT
// ================================

header('Location: ../admin/kelola_konten.php');
exit;
