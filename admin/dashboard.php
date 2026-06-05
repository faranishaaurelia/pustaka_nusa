<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

paksaLogin();
paksaAdmin();

// Stats
$total_konten = (int)(mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS c FROM konten_keragaman"))['c'] ?? 0);
$total_provinsi = (int)(mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS c FROM provinsi"))['c'] ?? 0);
$total_user = (int)(mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS c FROM users"))['c'] ?? 0);
$total_saran = (int)(mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS c FROM saran"))['c'] ?? 0);

// =====================================================
// DATA KUNJUNGAN 6 BULAN TERAKHIR
// =====================================================

$data_kunjungan = [];

$nama_bulan = [
    1 => 'Jan',
    'Feb',
    'Mar',
    'Apr',
    'Mei',
    'Jun',
    'Jul',
    'Ags',
    'Sep',
    'Okt',
    'Nov',
    'Des'
];

for ($i = 5; $i >= 0; $i--) {

    $timestamp = strtotime("-$i month");

    $bulan = date('m', $timestamp);
    $tahun = date('Y', $timestamp);

    $query_visit = mysqli_query(
        $koneksi,
        "SELECT COUNT(*) as total
         FROM kunjungan
         WHERE MONTH(tanggal) = '$bulan'
         AND YEAR(tanggal) = '$tahun'"
    );

    $hasil = mysqli_fetch_assoc($query_visit);

    $data_kunjungan[] = [
        'bulan' => $nama_bulan[(int)$bulan],
        'total' => (int)$hasil['total']
    ];
}

// Latest suggestions
$saran_rows = [];
$r_saran = mysqli_query(
    $koneksi,
    "SELECT s.*, u.nama AS nama_user, u.foto_profil
     FROM saran s
     LEFT JOIN users u ON u.id = s.user_id
     ORDER BY s.created_at DESC
     LIMIT 3"
);
if ($r_saran) {
    while ($row = mysqli_fetch_assoc($r_saran)) {
        $saran_rows[] = $row;
    }
}

// Latest contents table
$konten_rows = [];
$r_konten = mysqli_query(
    $koneksi,
    "SELECT k.id, k.nama AS nama_konten,
            kk.nama AS nama_kategori,
            p.nama AS nama_provinsi,
            pl.nama AS nama_pulau,
            k.created_at
     FROM konten_keragaman k
     JOIN kategori_keragaman kk ON kk.id = k.kategori_id
     JOIN provinsi p ON p.id = k.provinsi_id
     JOIN pulau pl ON pl.id = p.pulau_id
     ORDER BY k.created_at DESC
     LIMIT 5"
);
if ($r_konten) {
    while ($row = mysqli_fetch_assoc($r_konten)) {
        $konten_rows[] = $row;
    }
}

function tanggal_id(string $datetime): string
{
    $ts = strtotime($datetime);
    if ($ts === false) return $datetime;
    $bulan = [
        1 => 'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ];
    $d = (int)date('d', $ts);
    $m = (int)date('m', $ts);
    $y = (int)date('Y', $ts);
    return $d . ' ' . ($bulan[$m] ?? '') . ' ' . $y;
}

$adminName = $_SESSION['nama'] ?? 'Admin';
$adminRole = 'Administrator';
$adminFoto = $_SESSION['foto'] ?? 'default-profile.png';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard | Admin - Pustaka Nusa</title>
    <link rel="stylesheet" href="../assets/css/style.css" />
    <link rel="stylesheet" href="../assets/css/admin.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
</head>

<body class="admin-body">
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <a href="../index.php" class="admin-brand">
                <img src="../assets/image/logo.png"
                    alt="Pustaka Nusa"
                    onerror="this.style.display='none'">
            </a>

            <nav class="admin-nav">
                <a class="active" href="dashboard.php"><i class="fa-solid fa-house"></i>Dashboard</a>
                <a href="kelola_konten.php">
                    <i class="fa-solid fa-book-open"></i>
                    Kelola Konten Budaya
                </a>
                <a href="kelola_provinsi.php">
                    <i class="fa-solid fa-map"></i>
                    Kelola Provinsi
                </a>
                <a href="kelola_user.php">
                    <i class="fa-solid fa-user-group"></i>
                    Kelola User
                </a>
                <a href="rating_saran.php">
                    <i class="fa-solid fa-comment-dots"></i> Rating & Saran
                </a>

                <div class="nav-sep"></div>
                <a href="../proses/proses_logout.php"><i class="fa-solid fa-right-from-bracket"></i>Keluar</a>
            </nav>
        </aside>

        <!-- Main -->
        <main class="admin-content">
            <div class="admin-topbar admin-topbar-dashboard">
                <div class="admin-topbar-title-search">
                    <div class="admin-title">Dashboard</div>
                    <form action="kelola_konten.php" method="GET" class="admin-search konten-search admin-search-inline">
                        <div class="search-wrap">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" name="q" placeholder="Cari Konten..."
                                value="<?= htmlspecialchars(trim($_GET['q'] ?? '')) ?>">
                        </div>
                    </form>
                </div>
                <?php require __DIR__ . '/inc/kunjungi_website.php'; ?>
            </div>

            <!-- Stats -->
            <section class="admin-stats">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-book"></i></div>
                    <div>
                        <div class="stat-title">Total Konten Budaya</div>
                        <div class="stat-value"><?= $total_konten ?></div>
                        <div class="stat-sub">+<?= $total_konten ?> Bulan ini</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-map"></i></div>
                    <div>
                        <div class="stat-title">Total Provinsi</div>
                        <div class="stat-value"><?= $total_provinsi ?></div>
                        <div class="stat-sub">+<?= $total_provinsi ?> Bulan ini</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-user"></i></div>
                    <div>
                        <div class="stat-title">Total User</div>
                        <div class="stat-value"><?= $total_user ?></div>
                        <div class="stat-sub">+<?= $total_user ?> Bulan ini</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-message"></i></div>
                    <div>
                        <div class="stat-title">Total Saran</div>
                        <div class="stat-value"><?= $total_saran ?></div>
                        <div class="stat-sub">+<?= $total_saran ?> Bulan ini</div>
                    </div>
                </div>
            </section>

            <!-- Panels -->
            <section class="admin-panels">
                <div class="panel">
                    <div class="panel-header">
                        <div class="panel-title">Aktivitas Kunjungan Website</div>
                    </div>
                    <div class="panel-body">
                        <div class="chart">
                            <?php
                            $max_kunjungan = 10;

                            foreach ($data_kunjungan as $d) {
                                if ($d['total'] > $max_kunjungan) {
                                    $max_kunjungan = $d['total'];
                                }
                            }
                            ?>

                            <div class="chart-grid">

                                <?php foreach ($data_kunjungan as $d): ?>

                                    <?php
                                    $height = ($d['total'] / $max_kunjungan) * 100;
                                    ?>

                                    <div class="bar"
                                        style="height: <?= $height ?>%;"
                                        title="<?= $d['total'] ?> Kunjungan">
                                    </div>

                                <?php endforeach; ?>

                            </div>

                            <div class="chart-labels">

                                <?php foreach ($data_kunjungan as $d): ?>

                                    <span title="<?= $d['total'] ?> pengunjung">
                                        <?= $d['bulan'] ?>
                                    </span>

                                <?php endforeach; ?>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel">
                    <div class="panel-header">
                        <div class="panel-title">Saran Terbaru</div>
                        <a class="btn-pill" href="rating_saran.php">Lihat Semua</a>
                    </div>
                    <div class="panel-body">
                        <div class="saran-list">
                            <?php if (empty($saran_rows)): ?>
                                <div style="font-weight:800; color:#777; padding:8px 2px;">Belum ada saran.</div>
                            <?php else: ?>
                                <?php foreach ($saran_rows as $s): ?>
                                    <?php
                                    $nama = $s['nama_user'] ?: (explode('@', $s['email'])[0] ?? 'User');
                                    $foto = $s['foto_profil'] ?: 'default-profile.png';
                                    $teks = $s['isi_saran'] ?? '';
                                    $waktu = $s['created_at'] ? tanggal_id($s['created_at']) : '';
                                    ?>
                                    <div class="saran-item">
                                        <img src="../assets/image/profile/<?= htmlspecialchars($foto) ?>"
                                            alt="<?= htmlspecialchars($nama) ?>"
                                            onerror="this.src='../assets/image/profile/default-profile.png'">
                                        <div style="flex:1;">
                                            <div class="who"><?= htmlspecialchars($nama) ?></div>
                                            <div class="when"><?= htmlspecialchars($waktu) ?></div>
                                            <div class="text"><?= htmlspecialchars($teks) ?></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Table -->
            <div class="admin-table-wrap">
                <div class="table-panel">
                    <div class="panel-header">
                        <div class="panel-title">Konten Keragaman Budaya</div>
                        <a class="btn-pill" href="kelola_konten.php">Lihat Semua</a>
                    </div>
                    <div class="panel-body" style="padding:0;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th style="width:60px;">No</th>
                                    <th>Konten</th>
                                    <th>Kategori</th>
                                    <th>Provinsi</th>
                                    <th>Pulau</th>
                                    <th style="width:160px;">Tanggal Dibuat</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($konten_rows)): ?>
                                    <tr>
                                        <td colspan="6" style="padding:16px; color:#777; font-weight:800;">Belum ada konten.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($konten_rows as $i => $k): ?>
                                        <tr>
                                            <td><?= $i + 1 ?></td>
                                            <td><?= htmlspecialchars($k['nama_konten']) ?></td>
                                            <td><?= htmlspecialchars($k['nama_kategori']) ?></td>
                                            <td><?= htmlspecialchars($k['nama_provinsi']) ?></td>
                                            <td><?= htmlspecialchars($k['nama_pulau']) ?></td>
                                            <td><?= htmlspecialchars(tanggal_id($k['created_at'] ?? '')) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>

</html>