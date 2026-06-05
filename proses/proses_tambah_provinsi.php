<?php

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

paksaLogin();
paksaAdmin();

// VALIDASI METHOD
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Location: ../admin/tambah_provinsi.php');
    exit;
}

// =====================================================
// AMBIL DATA
// =====================================================

$nama       = trim($_POST['nama'] ?? '');
$deskripsi  = trim($_POST['deskripsi'] ?? '');
$pulau_id   = (int) ($_POST['pulau_id'] ?? 0);

// =====================================================
// VALIDASI
// =====================================================

if (!$nama || !$deskripsi || !$pulau_id) {

    $_SESSION['flash'] = [
        'type' => 'error',
        'msg'  => 'Semua data wajib diisi.'
    ];

    header('Location: ../admin/tambah_provinsi.php');
    exit;
}

// =====================================================
// VALIDASI FOTO
// =====================================================

if (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== 0) {

    $_SESSION['flash'] = [
        'type' => 'error',
        'msg'  => 'Foto provinsi wajib diupload.'
    ];

    header('Location: ../admin/tambah_provinsi.php');
    exit;
}

$file       = $_FILES['foto'];
$namaFile   = $file['name'];
$tmpName    = $file['tmp_name'];

$ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

$allowed = ['jpg', 'jpeg', 'png', 'webp'];

if (!in_array($ext, $allowed)) {

    $_SESSION['flash'] = [
        'type' => 'error',
        'msg'  => 'Format foto tidak didukung.'
    ];

    header('Location: ../admin/tambah_provinsi.php');
    exit;
}

// =====================================================
// UPLOAD FOTO
// =====================================================

$fotoBaru = 'provinsi_' . time() . '_' . rand(100, 999) . '.' . $ext;

$uploadPath = __DIR__ . '/../assets/image/' . $fotoBaru;

if (!move_uploaded_file($tmpName, $uploadPath)) {

    $_SESSION['flash'] = [
        'type' => 'error',
        'msg'  => 'Gagal mengupload foto.'
    ];

    header('Location: ../admin/tambah_provinsi.php');
    exit;
}

// =====================================================
// SIMPAN DATABASE
// =====================================================

$nama       = mysqli_real_escape_string($koneksi, $nama);
$deskripsi  = mysqli_real_escape_string($koneksi, $deskripsi);
$fotoBaru   = mysqli_real_escape_string($koneksi, $fotoBaru);

$insert = mysqli_query(
    $koneksi,
    "INSERT INTO provinsi (
        nama,
        deskripsi,
        foto,
        foto_hero,
        pulau_id,
        created_at
    ) VALUES (
        '$nama',
        '$deskripsi',
        '$fotoBaru',
        '$fotoBaru',
        '$pulau_id',
        NOW()
    )"
);

// =====================================================
// RESPONSE
// =====================================================

if ($insert) {

    $_SESSION['flash'] = [
        'type' => 'success',
        'msg'  => 'Provinsi berhasil ditambahkan.'
    ];

    header('Location: ../admin/kelola_provinsi.php');
    exit;
}

// gagal insert
$_SESSION['flash'] = [
    'type' => 'error',
    'msg'  => 'Gagal menambahkan provinsi.'
];

header('Location: ../admin/tambah_provinsi.php');
exit;
