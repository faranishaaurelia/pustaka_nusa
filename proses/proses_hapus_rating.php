<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

paksaLogin();
paksaAdmin();

$id = (int)($_GET['id'] ?? 0);

$return = [
    'sort_saran'     => $_GET['sort_saran'] ?? 'terbaru',
    'halaman_saran'  => max(1, (int)($_GET['halaman_saran'] ?? 1)),
    'sort_rating'    => $_GET['sort_rating'] ?? 'terbaru',
    'halaman_rating' => max(1, (int)($_GET['halaman_rating'] ?? 1)),
];

$redirect = '../admin/rating_saran.php?' . http_build_query($return);

if (!$id) {
    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Data rating tidak valid.'];
    header('Location: ' . $redirect);
    exit;
}

$cek = mysqli_query($koneksi, "SELECT id FROM rating WHERE id = $id LIMIT 1");

if (!$cek || mysqli_num_rows($cek) === 0) {
    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Rating tidak ditemukan.'];
    header('Location: ' . $redirect);
    exit;
}

if (mysqli_query($koneksi, "DELETE FROM rating WHERE id = $id")) {
    $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Rating berhasil dihapus.'];
} else {
    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Gagal menghapus rating.'];
}

header('Location: ' . $redirect);
exit;
