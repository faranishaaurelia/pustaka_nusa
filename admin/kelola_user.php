<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

paksaLogin();
paksaAdmin();

// =====================================================
// SORT
// =====================================================

$sort = $_GET['sort'] ?? 'terbaru';
$q    = trim($_GET['q'] ?? '');

// =====================================================
// QUERY USER
// =====================================================

$query = "
SELECT 
    id,
    nama,
    email,
    role,
    status,
    foto_profil,
    bergabung_sejak
FROM users
WHERE 1=1
";

if ($q !== '') {
    $q_esc = mysqli_real_escape_string($koneksi, $q);
    $query .= " AND nama LIKE '%$q_esc%'";
}

// SORTING
if ($sort == 'terlama') {
    $query .= " ORDER BY bergabung_sejak ASC";
} else {
    $query .= " ORDER BY bergabung_sejak DESC";
}

$qs_parts = [];
if ($q !== '') {
    $qs_parts[] = 'q=' . urlencode($q);
}
if ($sort !== 'terbaru') {
    $qs_parts[] = 'sort=' . urlencode($sort);
}
$qs_prefix = $qs_parts ? implode('&', $qs_parts) . '&' : '';

// =====================================================
// PAGINATION
// =====================================================

$per_halaman = 6;

$halaman = isset($_GET['halaman'])
    ? max(1, (int)$_GET['halaman'])
    : 1;

$result_count = mysqli_query($koneksi, $query);

$total_user = mysqli_num_rows($result_count);

$total_halaman = max(1, ceil($total_user / $per_halaman));

$halaman = min($halaman, $total_halaman);

$offset = ($halaman - 1) * $per_halaman;

$query_paged = $query . " LIMIT $per_halaman OFFSET $offset";

$result = mysqli_query($koneksi, $query_paged);

$list_user = [];

while ($row = mysqli_fetch_assoc($result)) {

    $list_user[] = $row;
}

// =====================================================
// FORMAT TANGGAL
// =====================================================

function tanggal_id($tanggal)
{
    $bulan = [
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

    $timestamp = strtotime($tanggal);

    $hari = date('d', $timestamp);
    $bulan_id = $bulan[(int)date('m', $timestamp)];
    $tahun = date('Y', $timestamp);

    return $hari . ' ' . $bulan_id . ' ' . $tahun;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="admin-body">

    <div class="admin-layout">

        <!-- SIDEBAR -->
        <aside class="admin-sidebar">

            <a href="../index.php" class="admin-brand">
                <img src="../assets/image/logo.png" alt="Logo">
            </a>

            <nav class="admin-nav">

                <a href="dashboard.php">
                    <i class="fa-solid fa-house"></i>
                    Dashboard
                </a>

                <a href="kelola_konten.php">
                    <i class="fa-solid fa-pen-to-square"></i>
                    Kelola Konten Budaya
                </a>

                <a href="kelola_provinsi.php">
                    <i class="fa-solid fa-map"></i>
                    Kelola Provinsi
                </a>

                <a class="active" href="kelola_user.php">
                    <i class="fa-solid fa-user-group"></i>
                    Kelola User
                </a>

                <a href="rating_saran.php">
                    <i class="fa-solid fa-comment-dots"></i>
                    Rating & Saran
                </a>

                <div class="nav-sep"></div>

                <a href="../proses/proses_logout.php">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Keluar
                </a>

            </nav>

        </aside>

        <!-- CONTENT -->
        <main class="admin-content">

            <div class="admin-topbar">
                <div class="admin-title">Kelola User</div>
                <?php require __DIR__ . '/inc/kunjungi_website.php'; ?>
            </div>

            <form method="GET" class="admin-search konten-search konten-search--compact">
                <div class="search-wrap">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="q" placeholder="Cari nama pengguna..."
                        value="<?= htmlspecialchars($q) ?>">
                </div>
                <?php if ($sort !== 'terbaru'): ?>
                    <input type="hidden" name="sort" value="<?= htmlspecialchars($sort) ?>">
                <?php endif; ?>
            </form>

            <div class="user-page-toolbar">
                <section class="konten-stats user-stats">
                    <div class="mini-card">
                        <div class="mini-icon">
                            <i class="fa-solid fa-user-group"></i>
                        </div>
                        <div>
                            <div class="mini-title">Total Pengguna</div>
                            <div class="mini-value"><?= $total_user ?></div>
                        </div>
                    </div>
                </section>

                <form method="GET" id="filterForm" style="margin:0;">
                    <?php if ($q !== ''): ?>
                        <input type="hidden" name="q" value="<?= htmlspecialchars($q) ?>">
                    <?php endif; ?>
                    <input type="hidden" name="sort" id="val_sort" value="<?= htmlspecialchars($sort) ?>">
                    <div class="sort-wrap-user">
                        <div class="sort-box">
                            <div class="cstm-select cstm-sort" data-target="val_sort" data-autosubmit="true">
                                <div class="cstm-trigger">
                                    <i class="fa-solid fa-arrow-up-wide-short" style="color:#6f7f6a;font-size:.82rem;"></i>
                                    <span class="cstm-label">
                                        <?= $sort == 'terlama' ? 'Urutkan : Terlama' : 'Urutkan : Terbaru' ?>
                                    </span>
                                    <i class="fa-solid fa-chevron-down cstm-arrow"></i>
                                </div>
                                <ul class="cstm-menu cstm-menu-right">
                                    <li class="cstm-item <?= $sort == 'terbaru' ? 'selected' : '' ?>" data-value="terbaru">
                                        <i class="fa-solid fa-clock-rotate-left"></i> Urutkan : Terbaru
                                    </li>
                                    <li class="cstm-item <?= $sort == 'terlama' ? 'selected' : '' ?>" data-value="terlama">
                                        <i class="fa-solid fa-hourglass-start"></i> Urutkan : Terlama
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="table-panel user-page-table">
                <div class="panel-body" style="padding:0;">

                    <table class="table">

                        <thead>

                            <tr>
                                <th>No</th>
                                <th>Foto</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Tanggal Daftar</th>
                                <th>Aksi</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php if (empty($list_user)): ?>

                                <tr>

                                    <td colspan="8"
                                        style="padding:20px; text-align:center; color:#777;">

                                        Tidak ada data user

                                    </td>

                                </tr>

                            <?php endif; ?>

                            <?php foreach ($list_user as $i => $u): ?>

                                <tr>

                                    <td>
                                        <?= ($halaman - 1) * $per_halaman + $i + 1 ?>
                                    </td>

                                    <td>

                                        <?php
                                        $foto = !empty($u['foto_profil'])
                                            ? $u['foto_profil']
                                            : 'default.png';
                                        ?>

                                        <img src="../assets/image/profile/<?= htmlspecialchars($foto) ?>"
                                            class="tbl-user-photo"
                                            alt="Foto">

                                    </td>

                                    <td>
                                        <?= htmlspecialchars($u['nama']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($u['email']) ?>
                                    </td>

                                    <td>

                                        <span class="role-badge <?= $u['role'] ?>">

                                            <?= ucfirst($u['role']) ?>

                                        </span>

                                    </td>

                                    <td>

                                        <span class="status-badge <?= $u['status'] ?>">

                                            <?= ucfirst($u['status']) ?>

                                        </span>

                                    </td>

                                    <td>
                                        <?= tanggal_id($u['bergabung_sejak']) ?> </td>

                                    <td>

                                        <div class="aksi-wrap">

                                            <a href="detail_user.php?id=<?= (int)$u['id'] ?>"
                                                class="detail-btn"
                                                title="Detail">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>

                                            <button class="hapus-btn"
                                                title="Hapus"
                                                onclick="konfirmasiHapus(
                                                <?= $u['id'] ?>,
                                                '<?= htmlspecialchars(addslashes($u['nama'])) ?>'
                                            )">

                                                <i class="fa-solid fa-trash"></i>

                                            </button>

                                        </div>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            </div>

            <!-- PAGINATION -->
            <div class="pagination-wrap">

                <!-- INFO -->
                <div class="page-info">

                    Menampilkan

                    <strong>
                        <?= ($halaman - 1) * $per_halaman + 1 ?>
                        –
                        <?= min($halaman * $per_halaman, $total_user) ?>
                    </strong>

                    dari

                    <strong><?= $total_user ?></strong>

                    data

                </div>

                <?php if ($total_halaman > 1): ?>

                    <div class="pagination">

                        <!-- PREV -->
                        <?php if ($halaman > 1): ?>

                            <a href="?<?= $qs_prefix ?>halaman=<?= $halaman - 1 ?>"
                                class="page-nav">

                                «

                            </a>

                        <?php else: ?>

                            <span class="page-nav page-nav-disabled">

                                «

                            </span>

                        <?php endif; ?>

                        <!-- PAGE -->
                        <?php
                        $range = 2;

                        $start = max(1, $halaman - $range);

                        $end = min($total_halaman, $halaman + $range);

                        if ($start > 1):
                        ?>

                            <a href="?<?= $qs_prefix ?>halaman=1" class="page-num">

                                1

                            </a>

                            <?php if ($start > 2): ?>

                                <span class="page-dots">…</span>

                            <?php endif; ?>

                        <?php endif; ?>

                        <?php for ($p = $start; $p <= $end; $p++): ?>

                            <a href="?<?= $qs_prefix ?>halaman=<?= $p ?>"
                                class="page-num <?= $p == $halaman ? 'active' : '' ?>">

                                <?= $p ?>

                            </a>

                        <?php endfor; ?>

                        <?php if ($end < $total_halaman): ?>

                            <?php if ($end < $total_halaman - 1): ?>

                                <span class="page-dots">…</span>

                            <?php endif; ?>

                            <a href="?<?= $qs_prefix ?>halaman=<?= $total_halaman ?>"
                                class="page-num">

                                <?= $total_halaman ?>

                            </a>

                        <?php endif; ?>

                        <!-- NEXT -->
                        <?php if ($halaman < $total_halaman): ?>

                            <a href="?<?= $qs_prefix ?>halaman=<?= $halaman + 1 ?>"
                                class="page-nav">

                                »

                            </a>

                        <?php else: ?>

                            <span class="page-nav page-nav-disabled">

                                »

                            </span>

                        <?php endif; ?>

                    </div>

                <?php endif; ?>

            </div>

        </main>

    </div>

    <!-- MODAL HAPUS -->
    <div id="modalHapus" style="
display:none;
position:fixed;
inset:0;
z-index:9999;
background:rgba(0,0,0,.40);
align-items:center;
justify-content:center;
">

        <div style="
background:#fff;
border-radius:22px;
padding:36px 30px;
width:min(400px,92vw);
box-shadow:0 24px 70px rgba(0,0,0,.16);
text-align:center;
animation:popIn .22s ease;
">

            <div style="
width:64px;
height:64px;
border-radius:50%;
background:#fdecea;
display:flex;
align-items:center;
justify-content:center;
margin:0 auto 18px;
font-size:1.7rem;
color:#c0392b;
">

                <i class="fa-solid fa-triangle-exclamation"></i>

            </div>

            <h3 style="
font-size:1.08rem;
font-weight:800;
color:#1f2e1f;
margin-bottom:8px;
">

                Hapus User?

            </h3>

            <p style="
font-size:.84rem;
color:#888;
margin-bottom:26px;
line-height:1.7;
">

                User

                <strong id="namaHapus"
                    style="color:#333;"></strong>

                akan dihapus secara permanen.

            </p>

            <div style="
display:flex;
gap:10px;
justify-content:center;
">

                <button onclick="tutupModal()" style="
height:44px;
padding:0 24px;
border-radius:12px;
border:none;
background:#edf2eb;
color:#4f5f4b;
font-family:'Poppins',sans-serif;
font-size:.84rem;
font-weight:700;
cursor:pointer;
transition:.18s;
">

                    Batal

                </button>

                <a id="linkHapus"
                    href="#"
                    style="
height:44px;
padding:0 24px;
border-radius:12px;
background:#c0392b;
color:#fff;
font-family:'Poppins',sans-serif;
font-size:.84rem;
font-weight:700;
display:flex;
align-items:center;
gap:8px;
text-decoration:none;
transition:.18s;
">

                    <i class="fa-solid fa-trash"></i>

                    Ya, Hapus

                </a>

            </div>

        </div>

    </div>

    <style>
        .role-badge {
            padding: 6px 12px;
            border-radius: 999px;
            font-size: .75rem;
            font-weight: 700;
            display: inline-block;
        }

        .role-badge.admin {
            background: #dff4e2;
            color: #2d6a35;
        }

        .role-badge.user {
            background: #edf2ff;
            color: #3556b3;
        }

        .tbl-user-photo {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 999px;
            font-size: .74rem;
            font-weight: 700;
            display: inline-block;
        }

        .status-badge.aktif {
            background: #dff4e2;
            color: #2d6a35;
        }

        .status-badge.nonaktif {
            background: #fdeaea;
            color: #b42318;
        }

        .sort-wrap-user {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 0;
        }

        .table-panel {
            margin-top: 0 !important;
        }

        .panel-body {
            margin-top: 0 !important;
        }

        .pagination-wrap {
            margin-top: 18px;
        }

        .konten-stats.user-stats {
            display: flex !important;
            grid-template-columns: unset !important;
        }

        @keyframes popIn {

            from {
                opacity: 0;
                transform: scale(.93) translateY(10px);
            }

            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }

        }
    </style>

    <script>
        (function() {

            const selects = document.querySelectorAll('.cstm-select');

            selects.forEach(function(sel) {

                const trigger = sel.querySelector('.cstm-trigger');
                const menu = sel.querySelector('.cstm-menu');
                const labelEl = sel.querySelector('.cstm-label');
                const arrow = sel.querySelector('.cstm-arrow');
                const targetId = sel.dataset.target;
                const autoSub = sel.dataset.autosubmit === 'true';

                trigger.addEventListener('click', function(e) {

                    e.stopPropagation();

                    const isOpen = sel.classList.contains('open');

                    document.querySelectorAll('.cstm-select.open')
                        .forEach(function(s) {

                            s.classList.remove('open');

                            s.querySelector('.cstm-arrow')
                                .style.transform = '';

                        });

                    if (!isOpen) {

                        sel.classList.add('open');

                        arrow.style.transform = 'rotate(180deg)';

                    }

                });

                menu.querySelectorAll('.cstm-item')
                    .forEach(function(item) {

                        item.addEventListener('click', function() {

                            labelEl.textContent =
                                item.textContent.trim();

                            document.getElementById(targetId).value =
                                item.dataset.value;

                            if (autoSub) {

                                document.getElementById('filterForm')
                                    .submit();

                            }

                        });

                    });

            });

            document.addEventListener('click', function() {

                document.querySelectorAll('.cstm-select.open')
                    .forEach(function(s) {

                        s.classList.remove('open');

                        s.querySelector('.cstm-arrow')
                            .style.transform = '';

                    });

            });

        })();
    </script>

    <script>
        function konfirmasiHapus(id, nama) {

            document.getElementById('namaHapus')
                .textContent = '"' + nama + '"';

            document.getElementById('linkHapus').href =
                '../proses/proses_hapus_user.php?id=' + id;

            document.getElementById('modalHapus')
                .style.display = 'flex';

        }

        function tutupModal() {

            document.getElementById('modalHapus')
                .style.display = 'none';

        }

        document.getElementById('modalHapus')
            .addEventListener('click', function(e) {

                if (e.target === this) {

                    tutupModal();

                }

            });
    </script>

</body>

</html>