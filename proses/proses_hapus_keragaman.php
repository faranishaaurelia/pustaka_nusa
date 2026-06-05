<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

paksaLogin();
paksaAdmin();

$id = (int)($_GET['id'] ?? 0);

if (!$id) {
    header('Location: ../admin/kelola_keragaman.php');
    exit;
}

// Ambil data untuk hapus foto
$result = mysqli_query($koneksi, "SELECT foto FROM kategori_keragaman WHERE id = $id LIMIT 1");
$data   = mysqli_fetch_assoc($result);

if (!$data) {
    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Data keragaman tidak ditemukan.'];
    header('Location: ../admin/kelola_keragaman.php');
    exit;
}

// Hapus dari database
$hapus = mysqli_query($koneksi, "DELETE FROM kategori_keragaman WHERE id = $id");

if ($hapus) {
    // Hapus file foto jika ada
    if ($data['foto']) {
        $path = __DIR__ . '/../assets/image/' . $data['foto'];
        if (file_exists($path)) {
            unlink($path);
        }
    }
    $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Keragaman berhasil dihapus.'];
} else {
    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Gagal menghapus keragaman. Silakan coba lagi.'];
}

header('Location: ../admin/kelola_keragaman.php');
exit;
