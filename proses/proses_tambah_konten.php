<?php

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

paksaLogin();
paksaAdmin();

// VALIDASI
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: ../admin/kelola_konten.php');
    exit;
}

// ================================
// AMBIL DATA
// ================================

$kategori_id = (int)($_POST['kategori_id'] ?? 0);
$provinsi_id = (int)($_POST['provinsi_id'] ?? 0);

$nama = escape_sql($koneksi, post_teks('nama'));
$pengertian = escape_sql($koneksi, post_teks('pengertian'));
$sejarah = escape_sql($koneksi, post_teks('sejarah'));
$makna = escape_sql($koneksi, post_teks('makna'));
$fungsi = escape_sql($koneksi, post_teks('fungsi'));

// ================================
// FOLDER UPLOAD
// ================================

$folder = __DIR__ . '/../assets/image/';

// ================================
// FOTO UTAMA
// ================================

$foto_utama = '';

if (!empty($_FILES['foto_utama']['name'])) {

    $ext = strtolower(pathinfo($_FILES['foto_utama']['name'], PATHINFO_EXTENSION));

    $nama_baru = 'budaya_' . time() . '_1.' . $ext;

    move_uploaded_file(
        $_FILES['foto_utama']['tmp_name'],
        $folder . $nama_baru
    );

    $foto_utama = escape_sql($koneksi, $nama_baru);
}

// ================================
// FOTO KEDUA
// ================================

$foto_kedua = '';

if (!empty($_FILES['foto_kedua']['name'])) {

    $ext = strtolower(pathinfo($_FILES['foto_kedua']['name'], PATHINFO_EXTENSION));

    $nama_baru = 'budaya_' . time() . '_2.' . $ext;

    move_uploaded_file(
        $_FILES['foto_kedua']['tmp_name'],
        $folder . $nama_baru
    );

    $foto_kedua = escape_sql($koneksi, $nama_baru);
}

// ================================
// INSERT DATABASE
// ================================

$query = "
INSERT INTO konten_keragaman
(
    provinsi_id,
    kategori_id,
    nama,
    pengertian,
    sejarah,
    makna,
    fungsi,
    foto_utama,
    foto_kedua,
    created_at,
    updated_at
)
VALUES
(
    '$provinsi_id',
    '$kategori_id',
    '$nama',
    '$pengertian',
    '$sejarah',
    '$makna',
    '$fungsi',
    '$foto_utama',
    '$foto_kedua',
    NOW(),
    NOW()
)
";

mysqli_query($koneksi, $query);

// ================================
// REDIRECT
// ================================

header('Location: ../admin/kelola_konten.php');
exit;
