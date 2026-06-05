<?php
// =====================================================
// proses/proses_favorit.php
// Tambah atau hapus konten dari favorit
// =====================================================

require_once '../config/koneksi.php';
require_once '../config/session.php';

$is_ajax = (
    !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
    && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
);

// Harus sudah login
if (!sudahLogin()) {
    if ($is_ajax) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code(401);
        echo json_encode(['ok' => false, 'error' => 'Silakan login terlebih dahulu']);
        exit;
    }
    redirect('../login.php');
}

$konten_id = isset($_POST['konten_id']) ? (int)$_POST['konten_id'] : (int)($_GET['konten_id'] ?? 0);
$aksi      = isset($_POST['aksi']) ? $_POST['aksi'] : ($_GET['aksi'] ?? 'tambah');
$user_id   = (int)$_SESSION['user_id'];

if ($aksi !== 'tambah' && $aksi !== 'hapus') {
    $aksi = 'tambah';
}

if ($konten_id <= 0) {
    if ($is_ajax) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Konten tidak valid']);
        exit;
    }
    redirect('../index.php');
}

// Pastikan variabel koneksi ada. Beberapa proyek menggunakan nama $conn atau $mysqli.
if (!isset($koneksi)) {
    if (isset($conn)) {
        $koneksi = $conn;
    } elseif (isset($mysqli)) {
        $koneksi = $mysqli;
    }
}

if (!isset($koneksi) || !$koneksi) {
    if ($is_ajax) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code(500);
        echo json_encode(['ok' => false, 'error' => 'Koneksi database tidak tersedia']);
        exit;
    }
    die('Koneksi database tidak ditemukan.');
}

if ($aksi === 'tambah') {
    $stmt = $koneksi->prepare("INSERT IGNORE INTO favorit (user_id, konten_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $user_id, $konten_id);
    $stmt->execute();
    $stmt->close();
} elseif ($aksi === 'hapus') {
    $stmt = $koneksi->prepare("DELETE FROM favorit WHERE user_id=? AND konten_id=?");
    $stmt->bind_param("ii", $user_id, $konten_id);
    $stmt->execute();
    $stmt->close();
}

$sudah_favorit = false;
$cek = mysqli_query($koneksi, "SELECT id FROM favorit WHERE user_id=$user_id AND konten_id=$konten_id LIMIT 1");
if ($cek && mysqli_num_rows($cek) > 0) {
    $sudah_favorit = true;
}

if ($is_ajax) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'ok'      => true,
        'favorit' => $sudah_favorit,
    ]);
    exit;
}

// Kembali ke halaman detail (fallback tanpa JavaScript)
redirect("../detail_konten.php?id=$konten_id");
