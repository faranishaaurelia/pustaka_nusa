<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

paksaLogin();
paksaAdmin();

$id = (int)($_GET['id'] ?? 0);

if (!$id) {
    header('Location: ../admin/kelola_pulau.php');
    exit;
}

$cek = mysqli_query($koneksi, "SELECT id, nama FROM pulau WHERE id = $id LIMIT 1");
$data = mysqli_fetch_assoc($cek);

if (!$data) {
    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Data pulau tidak ditemukan.'];
    header('Location: ../admin/kelola_pulau.php');
    exit;
}

$cek_provinsi = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS jumlah FROM provinsi WHERE pulau_id = $id"
);
$jumlah_provinsi = (int)(mysqli_fetch_assoc($cek_provinsi)['jumlah'] ?? 0);

if ($jumlah_provinsi > 0) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'msg'  => 'Pulau tidak dapat dihapus karena masih memiliki ' . $jumlah_provinsi . ' provinsi terkait.',
    ];
    header('Location: ../admin/kelola_pulau.php');
    exit;
}

$hapus = mysqli_query($koneksi, "DELETE FROM pulau WHERE id = $id");

if ($hapus) {
    $_SESSION['flash'] = [
        'type' => 'success',
        'msg'  => 'Pulau "' . $data['nama'] . '" berhasil dihapus.',
    ];
} else {
    $_SESSION['flash'] = [
        'type' => 'error',
        'msg'  => 'Gagal menghapus pulau. Silakan coba lagi.',
    ];
}

header('Location: ../admin/kelola_pulau.php');
exit;
