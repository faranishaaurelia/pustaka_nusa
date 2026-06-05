<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

paksaLogin();
paksaAdmin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    header('Location: kelola_keragaman.php');
    exit;
}

$result = mysqli_query($koneksi, "SELECT * FROM kategori_keragaman WHERE id = $id LIMIT 1");
$data = mysqli_fetch_assoc($result);

if (!$data) {
    header('Location: kelola_keragaman.php');
    exit;
}

$nav_active = 'konten';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Keragaman — <?= htmlspecialchars($data['nama']) ?></title>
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
                    <a href="kelola_keragaman.php" class="btn-back">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div>
                        <div class="admin-title">Detail Keragaman</div>
                        <div style="font-size:.76rem;color:#8fa08a;font-weight:500;margin-top:1px;">
                            Informasi lengkap kategori keragaman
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
                                class="detail-view-photo"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="detail-view-photo-placeholder" style="display:none;">
                                <i class="fa-regular fa-image"></i>
                            </div>
                        <?php else: ?>
                            <div class="detail-view-photo-placeholder">
                                <i class="fa-regular fa-image"></i>
                            </div>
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
                                <th>Tanggal Dibuat</th>
                                <td><?= date('d F Y, H:i', strtotime($data['created_at'])) ?></td>
                            </tr>
                        </table>

                        <?php if (!empty($data['deskripsi'])): ?>
                            <div class="detail-text-block">
                                <h4>Deskripsi</h4>
                                <p><?= tampil_teks($data['deskripsi']) ?></p>
                            </div>
                        <?php endif; ?>

                        <div class="detail-top-actions">
                            <a href="edit_keragaman.php?id=<?= (int)$data['id'] ?>" class="btn-detail-edit">
                                <i class="fa-solid fa-pen"></i> Edit Data
                            </a>
                            <a href="kelola_keragaman.php" class="btn-detail-back">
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
