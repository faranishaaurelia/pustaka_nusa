<?php

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

paksaLogin();
paksaAdmin();

if (!isset($_GET['id'])) {
    header('Location: ../admin/kelola_provinsi.php');
    exit;
}

$id = (int) $_GET['id'];

// Ambil foto lama
$q = mysqli_query(
    $koneksi,
    "SELECT foto FROM provinsi WHERE id = '$id'"
);

$data = mysqli_fetch_assoc($q);

if ($data) {

    // Hapus file foto
    if (!empty($data['foto'])) {

        $path = __DIR__ . '/../assets/image/' . $data['foto'];

        if (file_exists($path)) {
            unlink($path);
        }
    }

    // Hapus data
    mysqli_query(
        $koneksi,
        "DELETE FROM provinsi WHERE id = '$id'"
    );

    $_SESSION['flash'] = [
        'type' => 'success',
        'msg'  => 'Provinsi berhasil dihapus.'
    ];
}

header('Location: ../admin/kelola_provinsi.php');
exit;
