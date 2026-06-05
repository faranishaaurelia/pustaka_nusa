<?php

/**
 * Escape string untuk query SQL (tanda petik aman disimpan apa adanya).
 */
function escape_sql(mysqli $koneksi, ?string $nilai): string
{
    return mysqli_real_escape_string($koneksi, (string)($nilai ?? ''));
}

/**
 * Ambil teks dari POST lalu trim.
 */
function post_teks(string $kunci): string
{
    return trim((string)($_POST[$kunci] ?? ''));
}

/**
 * Tampilkan teks user di HTML (aman XSS, tanda petik tampil normal).
 * Mendukung data lama yang sempat tersimpan sebagai entitas HTML.
 */
function tampil_teks(?string $teks): string
{
    $teks = (string)($teks ?? '');
    if ($teks === '') {
        return '';
    }

    $teks = html_entity_decode($teks, ENT_QUOTES | ENT_HTML5, 'UTF-8');

    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}

/**
 * Mengembalikan nama file hero provinsi yang benar-benar ada di disk.
 */
function foto_hero_provinsi(array $provinsi): string
{
    $dir = __DIR__ . '/../assets/image/';

    foreach (['foto_hero', 'foto'] as $kolom) {
        $file = trim((string)($provinsi[$kolom] ?? ''));
        if ($file !== '' && is_file($dir . $file)) {
            return $file;
        }
    }

    return 'placeholder.png';
}

/**
 * Perbaiki kolom foto_hero di DB jika menunjuk ke file yang sudah tidak ada.
 */
function perbaiki_foto_hero_provinsi(mysqli $koneksi): void
{
    static $sudah = false;
    if ($sudah) {
        return;
    }
    $sudah = true;

    $dir = __DIR__ . '/../assets/image/';
    $q = mysqli_query($koneksi, 'SELECT id, foto, foto_hero FROM provinsi');
    if (!$q) {
        return;
    }

    while ($row = mysqli_fetch_assoc($q)) {
        $foto = trim((string)($row['foto'] ?? ''));
        $hero = trim((string)($row['foto_hero'] ?? ''));

        if ($hero !== '' && is_file($dir . $hero)) {
            continue;
        }

        if ($foto === '' || !is_file($dir . $foto)) {
            continue;
        }

        $id = (int)$row['id'];
        $fotoEsc = mysqli_real_escape_string($koneksi, $foto);
        mysqli_query(
            $koneksi,
            "UPDATE provinsi SET foto_hero = '$fotoEsc' WHERE id = $id"
        );
    }
}
