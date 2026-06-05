<?php

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

paksaLogin();
paksaAdmin();

// VALIDASI METHOD
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin/kelola_provinsi.php');
    exit;
}

// AMBIL DATA
$id         = (int) $_POST['id'];
$nama       = trim($_POST['nama']);
$deskripsi  = trim($_POST['deskripsi']);
$pulau_id   = (int) $_POST['pulau_id'];

// VALIDASI
if (!$id || !$nama || !$deskripsi || !$pulau_id) {

    $_SESSION['flash'] = [
        'type' => 'error',
        'msg'  => 'Semua data wajib diisi.'
    ];

    header("Location: ../admin/edit_provinsi.php?id=$id");
    exit;
}

// AMBIL DATA LAMA
$qOld = mysqli_query(
    $koneksi,
    "SELECT foto, foto_hero FROM provinsi WHERE id = '$id'"
);

$dataOld = mysqli_fetch_assoc($qOld);

if (!$dataOld) {

    $_SESSION['flash'] = [
        'type' => 'error',
        'msg'  => 'Data provinsi tidak ditemukan.'
    ];

    header('Location: ../admin/kelola_provinsi.php');
    exit;
}

$foto = $dataOld['foto'];
$foto_hero = $dataOld['foto_hero'] ?? '';

// =====================================================
// UPLOAD FOTO BARU
// =====================================================

if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {

    $tmpName = $_FILES['foto']['tmp_name'];
    $namaFile = $_FILES['foto']['name'];

    $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    $allowed = ['jpg', 'jpeg', 'png', 'webp'];

    if (!in_array($ext, $allowed)) {

        $_SESSION['flash'] = [
            'type' => 'error',
            'msg'  => 'Format foto tidak didukung.'
        ];

        header("Location: ../admin/edit_provinsi.php?id=$id");
        exit;
    }

    // nama file baru
    $newName = 'provinsi_' . time() . '_' . rand(100, 999) . '.' . $ext;

    $uploadPath = __DIR__ . '/../assets/image/' . $newName;

    // upload
    if (move_uploaded_file($tmpName, $uploadPath)) {

        $fotoLama = $foto;

        $foto = $newName;

        // Sinkronkan hero jika masih memakai file yang sama (atau belum di-set)
        if ($foto_hero === '' || $foto_hero === $fotoLama) {
            $foto_hero = $newName;
        }

        // Hapus file lama hanya jika tidak dipakai foto_hero provinsi ini
        if (
            $fotoLama
            && $fotoLama !== $foto_hero
            && file_exists(__DIR__ . '/../assets/image/' . $fotoLama)
        ) {
            unlink(__DIR__ . '/../assets/image/' . $fotoLama);
        }
    }
}

// =====================================================
// UPDATE DATA
// =====================================================

$nama       = mysqli_real_escape_string($koneksi, $nama);
$deskripsi  = mysqli_real_escape_string($koneksi, $deskripsi);
$foto       = mysqli_real_escape_string($koneksi, $foto);
$foto_hero  = mysqli_real_escape_string($koneksi, $foto_hero);

$update = mysqli_query(
    $koneksi,
    "UPDATE provinsi SET
        nama       = '$nama',
        deskripsi  = '$deskripsi',
        pulau_id   = '$pulau_id',
        foto       = '$foto',
        foto_hero  = '$foto_hero'
    WHERE id = '$id'"
);

// =====================================================
// RESPONSE
// =====================================================

if ($update) {

    $_SESSION['flash'] = [
        'type' => 'success',
        'msg'  => 'Provinsi berhasil diperbarui.'
    ];
} else {

    $_SESSION['flash'] = [
        'type' => 'error',
        'msg'  => 'Gagal memperbarui provinsi.'
    ];
}

header('Location: ../admin/kelola_provinsi.php');
exit;
