<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

paksaLogin();
paksaAdmin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    header('Location: kelola_konten.php');
    exit;
}

$result = mysqli_query(
    $koneksi,
    "SELECT k.*, kk.nama AS nama_kategori, p.nama AS nama_provinsi, pl.nama AS nama_pulau
     FROM konten_keragaman k
     JOIN kategori_keragaman kk ON kk.id = k.kategori_id
     JOIN provinsi p ON p.id = k.provinsi_id
     JOIN pulau pl ON pl.id = p.pulau_id
     WHERE k.id = $id
     LIMIT 1"
);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    header('Location: kelola_konten.php');
    exit;
}

$nav_active = 'konten';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Konten — <?= htmlspecialchars($data['nama']) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="admin-body">
    <div class="admin-layout">
        <?php require __DIR__ . '/inc/sidebar_admin.php'; ?>

        <main class="admin-content">
            <div class="admin-topbar admin-topbar-split">
                <div class="topbar-left">
                    <a href="kelola_konten.php" class="btn-back">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div>
                        <div class="admin-title">Detail Konten Budaya</div>
                        <div style="font-size:.76rem;color:#8fa08a;font-weight:500;margin-top:1px;">
                            Informasi lengkap konten budaya
                        </div>
                    </div>
                </div>
                <?php require __DIR__ . '/inc/kunjungi_website.php'; ?>
            </div>

            <div class="detail-view-card">
                <div class="detail-view-grid">
                    <div>
                        <?php if (!empty($data['foto_utama'])): ?>
                            <img src="../assets/image/<?= htmlspecialchars($data['foto_utama']) ?>"
                                alt="<?= htmlspecialchars($data['nama']) ?>"
                                class="detail-view-photo">
                        <?php else: ?>
                            <div class="detail-view-photo-placeholder">
                                <i class="fa-regular fa-image"></i>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($data['foto_kedua'])): ?>
                            <img src="../assets/image/<?= htmlspecialchars($data['foto_kedua']) ?>"
                                alt="Foto kedua"
                                class="detail-view-photo"
                                style="margin-top:14px;">
                        <?php endif; ?>
                    </div>

                    <div>
                        <h1 class="detail-view-title"><?= tampil_teks($data['nama']) ?></h1>

                        <table class="detail-info-table">
                            <tr>
                                <th>ID</th>
                                <td>#<?= (int)$data['id'] ?></td>
                            </tr>
                            <tr>
                                <th>Keragaman</th>
                                <td><?= tampil_teks($data['nama_kategori']) ?></td>
                            </tr>
                            <tr>
                                <th>Provinsi</th>
                                <td><?= tampil_teks($data['nama_provinsi']) ?></td>
                            </tr>
                            <tr>
                                <th>Pulau</th>
                                <td><?= tampil_teks($data['nama_pulau']) ?></td>
                            </tr>
                            <tr>
                                <th>Dibuat</th>
                                <td><?= date('d F Y, H:i', strtotime($data['created_at'])) ?></td>
                            </tr>
                            <tr>
                                <th>Diperbarui</th>
                                <td><?= date('d F Y, H:i', strtotime($data['updated_at'])) ?></td>
                            </tr>
                        </table>

                        <?php
                        $blok_teks = [
                            'Pengertian' => $data['pengertian'] ?? '',
                            'Sejarah'    => $data['sejarah'] ?? '',
                            'Makna'      => $data['makna'] ?? '',
                            'Fungsi'     => $data['fungsi'] ?? '',
                        ];
                        foreach ($blok_teks as $judul => $isi):
                            if (trim((string)$isi) === '') {
                                continue;
                            }
                        ?>
                            <div class="detail-text-block">
                                <h4><?= htmlspecialchars($judul) ?></h4>
                                <p><?= tampil_teks($isi) ?></p>
                            </div>
                        <?php endforeach; ?>

                        <div class="detail-top-actions">
                            <a href="edit_konten.php?id=<?= (int)$data['id'] ?>" class="btn-detail-edit">
                                <i class="fa-solid fa-pen"></i> Edit Data
                            </a>
                            <a href="../detail_konten.php?id=<?= (int)$data['id'] ?>" class="btn-detail-back" target="_blank" rel="noopener">
                                <i class="fa-solid fa-eye"></i> Lihat di Website
                            </a>
                            <a href="kelola_konten.php" class="btn-detail-back">
                                <i class="fa-solid fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>

</html>
