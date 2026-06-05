<?php
require_once 'config/koneksi.php';
require_once 'config/session.php';

$provinsi_id = isset($_GET['provinsi_id']) ? (int)$_GET['provinsi_id'] : 0;
$kategori_id = isset($_GET['kategori_id']) ? (int)$_GET['kategori_id'] : 0;

// Validasi provinsi
$q_prov = "SELECT p.*, pl.nama AS nama_pulau FROM provinsi p
            JOIN pulau pl ON pl.id = p.pulau_id
            WHERE p.id = $provinsi_id LIMIT 1";
$r_prov = mysqli_query($koneksi, $q_prov);
if (mysqli_num_rows($r_prov) === 0) {
    header("Location: index.php");
    exit;
}
$provinsi = mysqli_fetch_assoc($r_prov);

$heroFoto = foto_hero_provinsi($provinsi);

// Validasi kategori
$q_kat = "SELECT * FROM kategori_keragaman WHERE id = $kategori_id LIMIT 1";
$r_kat = mysqli_query($koneksi, $q_kat);
if (mysqli_num_rows($r_kat) === 0) {
    header("Location: index.php");
    exit;
}
$kategori = mysqli_fetch_assoc($r_kat);

// Ambil semua konten
$q_konten = "SELECT * FROM konten_keragaman
            WHERE provinsi_id = $provinsi_id AND kategori_id = $kategori_id
            ORDER BY nama ASC";
$r_konten = mysqli_query($koneksi, $q_konten);
$list_konten = [];
while ($row = mysqli_fetch_assoc($r_konten)) {
    $list_konten[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($kategori['nama']) ?> - <?= htmlspecialchars($provinsi['nama']) ?> | Pustaka Nusa</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>

<body>

    <?php include 'components/navbar.php'; ?>

    <!-- HERO: foto hero provinsi (tanpa overlay teks) -->
    <section class="hero hero-konten"
        style="background-image: url('assets/image/<?= htmlspecialchars($heroFoto) ?>');">
    </section>

    <!-- JUDUL + DESKRIPSI -->
    <div class="provinsi-info-block provinsi-info-block--hero-wide">
        <h1 class="provinsi-info-nama">
            <?= strtoupper($kategori['nama']) ?>
        </h1>
        <h2 class="provinsi-info-pulau">
            PROVINSI <?= strtoupper($provinsi['nama_pulau'] ?? '') ?> | <?= strtoupper($provinsi['nama'] ?? '') ?>
        </h2>
        <div class="provinsi-info-divider provinsi-info-divider--wide"></div>
        <?php if (!empty($provinsi['deskripsi'])): ?>
            <p class="provinsi-info-deskripsi">
                <?= tampil_teks($provinsi['deskripsi']) ?>
            </p>
        <?php endif; ?>
    </div>

    <!-- GRID KONTEN -->
    <div style="padding: 30px 7% 60px;">
        <?php if (empty($list_konten)): ?>
            <p style="text-align:center; color:#888; padding:60px 0;">
                Belum ada konten untuk kategori ini di provinsi ini.
            </p>
        <?php else: ?>
            <div class="grid-container" style="grid-template-columns: repeat(4, minmax(180px, 1fr));">
                <?php foreach ($list_konten as $konten): ?>
                    <div class="card">
                        <img src="assets/image/<?= htmlspecialchars($konten['foto_utama'] ?? 'placeholder.png') ?>"
                            alt="<?= htmlspecialchars($konten['nama']) ?>"
                            onerror="this.src='assets/image/placeholder.png'">
                        <h3><?= tampil_teks(strtoupper($konten['nama'])) ?></h3>
                        <a href="detail_konten.php?id=<?= $konten['id'] ?>"
                            style="display:inline-block; margin: 8px auto 5px; font-size:0.75rem;
                                color:#5d7a5d; font-weight:600; text-decoration:none; border:1px solid #5d7a5d;
                                padding:4px 12px; border-radius:15px;">
                            Lihat Penjelasan Lengkap
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- TOMBOL KEMBALI -->
    <div style="text-align:center; margin-bottom: 40px;">
        <a href="pilih_provinsi.php?kategori_id=<?= $kategori_id ?>"
            style="text-decoration:none; color:#5d7a5d; font-weight:600; font-size:0.9rem;">
            Kembali ke Pilih Provinsi
        </a>
    </div>

    <?php include 'components/footer.php'; ?>

</body>

</html>