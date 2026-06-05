<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

paksaLogin();
paksaAdmin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    header('Location: kelola_pulau.php');
    exit;
}

$result = mysqli_query($koneksi, "SELECT * FROM pulau WHERE id = $id LIMIT 1");
$data = mysqli_fetch_assoc($result);

if (!$data) {
    header('Location: kelola_pulau.php');
    exit;
}

$total_provinsi = (int)(mysqli_fetch_assoc(mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS c FROM provinsi WHERE pulau_id = $id"
))['c'] ?? 0);

$total_konten = (int)(mysqli_fetch_assoc(mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS c FROM konten_keragaman k
     JOIN provinsi p ON p.id = k.provinsi_id
     WHERE p.pulau_id = $id"
))['c'] ?? 0);

$nav_active = 'konten';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pulau — <?= htmlspecialchars($data['nama']) ?></title>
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
                    <a href="kelola_pulau.php" class="btn-back">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div>
                        <div class="admin-title">Detail Pulau</div>
                        <div style="font-size:.76rem;color:#8fa08a;font-weight:500;margin-top:1px;">
                            Informasi lengkap pulau
                        </div>
                    </div>
                </div>
                <?php require __DIR__ . '/inc/kunjungi_website.php'; ?>
            </div>

            <div class="detail-view-card">
                <div class="detail-view-grid" style="grid-template-columns:1fr;">
                    <div>
                        <h1 class="detail-view-title"><?= tampil_teks($data['nama']) ?></h1>

                        <table class="detail-info-table">
                            <tr>
                                <th>ID</th>
                                <td>#<?= (int)$data['id'] ?></td>
                            </tr>
                            <tr>
                                <th>Urutan Tampil</th>
                                <td><?= (int)$data['urutan'] ?></td>
                            </tr>
                            <tr>
                                <th>Jumlah Provinsi</th>
                                <td><?= $total_provinsi ?> provinsi</td>
                            </tr>
                            <tr>
                                <th>Jumlah Konten</th>
                                <td><?= $total_konten ?> konten budaya</td>
                            </tr>
                            <tr>
                                <th>Tanggal Dibuat</th>
                                <td><?= date('d F Y, H:i', strtotime($data['created_at'])) ?></td>
                            </tr>
                        </table>

                        <div class="detail-top-actions">
                            <a href="edit_pulau.php?id=<?= (int)$data['id'] ?>" class="btn-detail-edit">
                                <i class="fa-solid fa-pen"></i> Edit Data
                            </a>
                            <a href="kelola_pulau.php" class="btn-detail-back">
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
