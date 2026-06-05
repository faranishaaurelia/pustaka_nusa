<?php

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

paksaLogin();
paksaAdmin();

$id = (int)($_POST['id'] ?? 0);
$kategori_id = (int)($_POST['kategori_id'] ?? 0);
$provinsi_id = (int)($_POST['provinsi_id'] ?? 0);

$nama = escape_sql($koneksi, post_teks('nama'));
$pengertian = escape_sql($koneksi, post_teks('pengertian'));
$sejarah = escape_sql($koneksi, post_teks('sejarah'));
$makna = escape_sql($koneksi, post_teks('makna'));
$fungsi = escape_sql($koneksi, post_teks('fungsi'));

// AMBIL DATA LAMA
$q = mysqli_query(
    $koneksi,
    "SELECT * FROM konten_keragaman WHERE id='$id'"
);

$data = mysqli_fetch_assoc($q);

$foto_utama = escape_sql($koneksi, $data['foto_utama'] ?? '');
$foto_kedua = escape_sql($koneksi, $data['foto_kedua'] ?? '');

$folder = __DIR__ . '/../assets/image/';

// FOTO UTAMA
if (!empty($_FILES['foto_utama']['name'])) {

    $ext = strtolower(pathinfo($_FILES['foto_utama']['name'], PATHINFO_EXTENSION));

    $nama_baru = 'budaya_' . time() . '_1.' . $ext;

    move_uploaded_file(
        $_FILES['foto_utama']['tmp_name'],
        $folder . $nama_baru
    );

    $foto_utama = escape_sql($koneksi, $nama_baru);
}

// FOTO KEDUA
if (!empty($_FILES['foto_kedua']['name'])) {

    $ext = strtolower(pathinfo($_FILES['foto_kedua']['name'], PATHINFO_EXTENSION));

    $nama_baru = 'budaya_' . time() . '_2.' . $ext;

    move_uploaded_file(
        $_FILES['foto_kedua']['tmp_name'],
        $folder . $nama_baru
    );

    $foto_kedua = escape_sql($koneksi, $nama_baru);
}

// UPDATE
mysqli_query(
    $koneksi,
    "UPDATE konten_keragaman SET

    nama = '$nama',
    kategori_id = '$kategori_id',
    provinsi_id = '$provinsi_id',
    pengertian = '$pengertian',
    sejarah = '$sejarah',
    makna = '$makna',
    fungsi = '$fungsi',
    foto_utama = '$foto_utama',
    foto_kedua = '$foto_kedua',
    updated_at = NOW()

    WHERE id = '$id'"
);

header('Location: ../admin/kelola_konten.php');
exit;
