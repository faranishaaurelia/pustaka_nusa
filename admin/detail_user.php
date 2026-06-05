<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

paksaLogin();
paksaAdmin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    header('Location: kelola_user.php');
    exit;
}

$result = mysqli_query($koneksi, "SELECT * FROM users WHERE id = $id LIMIT 1");
$data = mysqli_fetch_assoc($result);

if (!$data) {
    header('Location: kelola_user.php');
    exit;
}

$total_favorit = (int)(mysqli_fetch_assoc(mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS c FROM favorit WHERE user_id = $id"
))['c'] ?? 0);

$foto = trim((string)($data['foto_profil'] ?? ''));
if ($foto === '') {
    $foto = 'default.png';
}

$nav_active = 'user';

function format_tanggal_lengkap(?string $tanggal): string
{
    if ($tanggal === null || trim($tanggal) === '') {
        return '—';
    }

    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];

    $ts = strtotime($tanggal);
    $hari = date('d', $ts);
    $bulan_id = $bulan[(int)date('m', $ts)];
    $tahun = date('Y', $ts);
    $jam = date('H:i', $ts);

    return $hari . ' ' . $bulan_id . ' ' . $tahun . ', ' . $jam . ' WIB';
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail User — <?= htmlspecialchars($data['nama']) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .detail-user-photo {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #e8f0e8;
            box-shadow: 0 4px 16px rgba(0, 0, 0, .08);
        }

        .detail-user-photo-wrap {
            display: flex;
            justify-content: center;
            margin-bottom: 8px;
        }
    </style>
</head>

<body class="admin-body">
    <div class="admin-layout">
        <?php require __DIR__ . '/inc/sidebar_admin.php'; ?>

        <main class="admin-content">
            <div class="admin-topbar admin-topbar-split">
                <div class="topbar-left">
                    <a href="kelola_user.php" class="btn-back">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div>
                        <div class="admin-title">Detail User</div>
                        <div style="font-size:.76rem;color:#8fa08a;font-weight:500;margin-top:1px;">
                            Informasi lengkap akun pengguna
                        </div>
                    </div>
                </div>
                <?php require __DIR__ . '/inc/kunjungi_website.php'; ?>
            </div>

            <div class="detail-view-card">
                <div class="detail-view-grid">
                    <div>
                        <div class="detail-user-photo-wrap">
                            <img src="../assets/image/profile/<?= htmlspecialchars($foto) ?>"
                                alt="<?= htmlspecialchars($data['nama']) ?>"
                                class="detail-user-photo"
                                onerror="this.src='../assets/image/profile/default.png'">
                        </div>
                    </div>

                    <div>
                        <h1 class="detail-view-title"><?= htmlspecialchars($data['nama']) ?></h1>

                        <table class="detail-info-table">
                            <tr>
                                <th>ID</th>
                                <td>#<?= (int)$data['id'] ?></td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td><?= htmlspecialchars($data['email']) ?></td>
                            </tr>
                            <tr>
                                <th>Role</th>
                                <td><?= ucfirst(htmlspecialchars($data['role'])) ?></td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td><?= ucfirst(htmlspecialchars($data['status'])) ?></td>
                            </tr>
                            <tr>
                                <th>Konten Favorit</th>
                                <td><?= $total_favorit ?> konten</td>
                            </tr>
                            <tr>
                                <th>Bergabung Sejak</th>
                                <td><?= format_tanggal_lengkap($data['bergabung_sejak'] ?? null) ?></td>
                            </tr>
                            <tr>
                                <th>Terakhir Login</th>
                                <td><?= format_tanggal_lengkap($data['terakhir_login'] ?? null) ?></td>
                            </tr>
                            <tr>
                                <th>Akun Dibuat</th>
                                <td><?= format_tanggal_lengkap($data['created_at'] ?? null) ?></td>
                            </tr>
                            <tr>
                                <th>Terakhir Diperbarui</th>
                                <td><?= format_tanggal_lengkap($data['updated_at'] ?? null) ?></td>
                            </tr>
                        </table>

                        <div class="detail-top-actions">
                            <a href="kelola_user.php" class="btn-detail-back">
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
