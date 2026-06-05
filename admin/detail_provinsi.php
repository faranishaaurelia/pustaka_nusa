<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

paksaLogin();
paksaAdmin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    header('Location: kelola_provinsi.php');
    exit;
}

$result = mysqli_query(
    $koneksi,
    "SELECT p.*, pl.nama AS nama_pulau
     FROM provinsi p
     JOIN pulau pl ON pl.id = p.pulau_id
     WHERE p.id = $id
     LIMIT 1"
);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    header('Location: kelola_provinsi.php');
    exit;
}

$heroFoto = foto_hero_provinsi($data);
$nav_active = 'provinsi';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Provinsi — <?= htmlspecialchars($data['nama']) ?></title>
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
                    <a href="kelola_provinsi.php" class="btn-back">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div>
                        <div class="admin-title">Detail Provinsi</div>
                        <div style="font-size:.76rem;color:#8fa08a;font-weight:500;margin-top:1px;">
                            Informasi lengkap provinsi
                        </div>
                    </div>
                </div>
                <?php require __DIR__ . '/inc/kunjungi_website.php'; ?>
            </div>

            <div class="detail-view-card">
                <div class="detail-view-grid">
                    <div>
                        <?php if (!empty($data['foto'])): ?>
                            <img src="../assets/image/<?= htmlspecialchars($data['foto']) ?>"
                                alt="<?= htmlspecialchars($data['nama']) ?>"
                                class="detail-view-photo">
                        <?php else: ?>
                            <div class="detail-view-photo-placeholder">
                                <i class="fa-regular fa-image"></i>
                            </div>
                        <?php endif; ?>

                        <?php if ($heroFoto !== ($data['foto'] ?? '') && $heroFoto !== 'placeholder.png'): ?>
                            <p style="font-size:.72rem;color:#8fa08a;margin:10px 0 4px;font-weight:600;">Foto Hero</p>
                            <img src="../assets/image/<?= htmlspecialchars($heroFoto) ?>"
                                alt="Hero <?= htmlspecialchars($data['nama']) ?>"
                                class="detail-view-photo">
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

                        <?php if (!empty($data['deskripsi'])): ?>
                            <div class="detail-text-block">
                                <h4>Deskripsi</h4>
                                <p><?= tampil_teks($data['deskripsi']) ?></p>
                            </div>
                        <?php endif; ?>

                        <div class="detail-top-actions">
                            <a href="edit_provinsi.php?id=<?= (int)$data['id'] ?>" class="btn-detail-edit">
                                <i class="fa-solid fa-pen"></i> Edit Data
                            </a>
                            <a href="kelola_provinsi.php" class="btn-detail-back">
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
