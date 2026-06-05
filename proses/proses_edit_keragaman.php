<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

paksaLogin();
paksaAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin/kelola_keragaman.php');
    exit;
}

$id        = (int)($_POST['id'] ?? 0);
$nama      = trim($_POST['nama'] ?? '');
$deskripsi = trim($_POST['deskripsi'] ?? '');
$hapus_foto = (int)($_POST['hapus_foto'] ?? 0);
$foto_lama  = trim($_POST['foto_lama'] ?? '');

// Validasi
if (!$id || !$nama) {
    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Nama keragaman tidak boleh kosong.'];
    header("Location: ../admin/edit_keragaman.php?id=$id");
    exit;
}

// Handle foto
$foto_baru = $foto_lama; // default: tetap pakai foto lama

// Hapus foto
if ($hapus_foto && $foto_lama) {
    $path = __DIR__ . '/../assets/image/' . $foto_lama;
    if (file_exists($path)) unlink($path);
    $foto_baru = '';
}

// Upload foto baru
if (!empty($_FILES['foto']['name'])) {
    $file     = $_FILES['foto'];
    $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed  = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $max_size = 2 * 1024 * 1024; // 2 MB

    if (!in_array($ext, $allowed)) {
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Format foto tidak didukung.'];
        header("Location: ../admin/edit_keragaman.php?id=$id");
        exit;
    }
    if ($file['size'] > $max_size) {
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Ukuran foto maksimal 2 MB.'];
        header("Location: ../admin/edit_keragaman.php?id=$id");
        exit;
    }

    $nama_file  = 'keragaman_' . time() . '_' . uniqid() . '.' . $ext;
    $upload_dir = __DIR__ . '/../assets/image/';

    if (!move_uploaded_file($file['tmp_name'], $upload_dir . $nama_file)) {
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Gagal mengupload foto.'];
        header("Location: ../admin/edit_keragaman.php?id=$id");
        exit;
    }

    // Hapus foto lama jika ada
    if ($foto_lama) {
        $lama_path = $upload_dir . $foto_lama;
        if (file_exists($lama_path)) unlink($lama_path);
    }

    $foto_baru = $nama_file;
}

// Update database
$nama_esc  = mysqli_real_escape_string($koneksi, $nama);
$desk_esc  = mysqli_real_escape_string($koneksi, $deskripsi);
$foto_esc  = mysqli_real_escape_string($koneksi, $foto_baru);

$update = mysqli_query(
    $koneksi,
    "UPDATE kategori_keragaman
     SET nama = '$nama_esc',
         deskripsi = '$desk_esc',
         foto = '$foto_esc'
     WHERE id = $id"
);

if ($update) {
    $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Keragaman berhasil diperbarui.'];
} else {
    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Gagal memperbarui data. Silakan coba lagi.'];
}

header('Location: ../admin/kelola_keragaman.php');
exit;
