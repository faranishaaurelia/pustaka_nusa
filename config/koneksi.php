<?php
// =====================================================
// config/koneksi.php
// File koneksi ke database MySQL
// =====================================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // ganti sesuai username MySQL kamu
define('DB_PASS', '');            // ganti sesuai password MySQL kamu
define('DB_NAME', 'pustaka_nusa');

$koneksi = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, 'utf8mb4');

require_once __DIR__ . '/helpers.php';
perbaiki_foto_hero_provinsi($koneksi);
