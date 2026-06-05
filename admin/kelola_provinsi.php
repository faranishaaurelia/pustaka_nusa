<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

paksaLogin();
paksaAdmin();

// =====================================================
// FILTER
// =====================================================

$pulau = $_GET['pulau'] ?? '';
$provinsi = $_GET['provinsi'] ?? '';
$sort = $_GET['sort'] ?? 'terbaru';
$q = trim($_GET['q'] ?? '');

// =====================================================
// QUERY DATA PROVINSI
// =====================================================

$query = "
SELECT 
    p.id,
    p.nama,
    pl.nama AS pulau,
    p.created_at
FROM provinsi p
JOIN pulau pl ON pl.id = p.pulau_id
WHERE 1=1
";

// FILTER PULAU
if ($pulau != '') {
    $query .= " AND pl.id = '$pulau'";
}

// FILTER PROVINSI
if ($provinsi != '') {
    $query .= " AND p.id = '$provinsi'";
}

// PENCARIAN
if ($q !== '') {
    $q_esc = mysqli_real_escape_string($koneksi, $q);
    $query .= " AND (p.nama LIKE '%$q_esc%' OR pl.nama LIKE '%$q_esc%')";
}

// SORTING
if ($sort == 'terlama') {
    $query .= " ORDER BY p.created_at ASC";
} else {
    $query .= " ORDER BY p.created_at DESC";
}

// =====================================================
// PAGINATION
// =====================================================

$per_halaman    = 6;
$halaman        = isset($_GET['halaman']) ? max(1, (int)$_GET['halaman']) : 1;

$result_count   = mysqli_query($koneksi, $query);
$total_filtered = mysqli_num_rows($result_count);

$total_halaman  = max(1, ceil($total_filtered / $per_halaman));

$halaman        = min($halaman, $total_halaman);

$offset         = ($halaman - 1) * $per_halaman;

$query_paged    = $query . " LIMIT $per_halaman OFFSET $offset";

$result         = mysqli_query($koneksi, $query_paged);

$list_provinsi = [];

while ($row = mysqli_fetch_assoc($result)) {
    $list_provinsi[] = $row;
}

// =====================================================
// TOTAL
// =====================================================

$total_provinsi = mysqli_fetch_assoc(mysqli_query(
    $koneksi,
    "SELECT COUNT(*) as total FROM provinsi"
))['total'];

$total_jawa = mysqli_fetch_assoc(mysqli_query(
    $koneksi,
    "SELECT COUNT(*) as total
     FROM provinsi p
     JOIN pulau pl ON pl.id = p.pulau_id
     WHERE pl.nama LIKE '%Jawa%'"
))['total'];

$total_sumatera = mysqli_fetch_assoc(mysqli_query(
    $koneksi,
    "SELECT COUNT(*) as total
     FROM provinsi p
     JOIN pulau pl ON pl.id = p.pulau_id
     WHERE pl.nama LIKE '%Sumatera%'"
))['total'];

$total_sulawesi = mysqli_fetch_assoc(mysqli_query(
    $koneksi,
    "SELECT COUNT(*) as total
     FROM provinsi p
     JOIN pulau pl ON pl.id = p.pulau_id
     WHERE pl.nama LIKE '%Sulawesi%'"
))['total'];

// =====================================================
// DROPDOWN FILTER
// =====================================================

$list_pulau = mysqli_query(
    $koneksi,
    "SELECT id, nama FROM pulau ORDER BY nama ASC"
);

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
    <title>Kelola Provinsi</title>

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

                <a class="active" href="kelola_provinsi.php">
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

                <a href="../proses/proses_logout.php">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Keluar
                </a>

            </nav>

        </aside>

        <!-- CONTENT -->
        <main class="admin-content">

            <!-- TITLE -->
            <div class="admin-topbar">
                <div class="admin-title">Kelola Provinsi</div>
                <?php require __DIR__ . '/inc/kunjungi_website.php'; ?>
            </div>

            <form method="GET" class="admin-search konten-search konten-search--compact">
                <div class="search-wrap">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="q" placeholder="Cari Provinsi..."
                        value="<?= htmlspecialchars($q) ?>">
                </div>
                <?php if ($pulau !== ''): ?><input type="hidden" name="pulau" value="<?= htmlspecialchars($pulau) ?>"><?php endif; ?>
                <?php if ($provinsi !== ''): ?><input type="hidden" name="provinsi" value="<?= htmlspecialchars($provinsi) ?>"><?php endif; ?>
                <?php if ($sort !== 'terbaru'): ?><input type="hidden" name="sort" value="<?= htmlspecialchars($sort) ?>"><?php endif; ?>
            </form>

            <!-- STATS -->
            <section class="konten-stats">

                <div class="mini-card">
                    <div class="mini-icon">
                        <i class="fa-solid fa-map-location-dot"></i>
                    </div>

                    <div>
                        <div class="mini-title">Total Provinsi</div>
                        <div class="mini-value"><?= $total_provinsi ?></div>
                    </div>
                </div>

                <div class="mini-card">
                    <div class="mini-icon">
                        <i class="fa-solid fa-landmark"></i>
                    </div>

                    <div>
                        <div class="mini-title">Pulau Jawa</div>
                        <div class="mini-value"><?= $total_jawa ?></div>
                    </div>
                </div>

                <div class="mini-card">
                    <div class="mini-icon">
                        <i class="fa-solid fa-water"></i>
                    </div>

                    <div>
                        <div class="mini-title">Pulau Sumatera</div>
                        <div class="mini-value"><?= $total_sumatera ?></div>
                    </div>
                </div>

                <div class="mini-card">
                    <div class="mini-icon">
                        <i class="fa-solid fa-earth-asia"></i>
                    </div>

                    <div>
                        <div class="mini-title">Pulau Sulawesi</div>
                        <div class="mini-value"><?= $total_sulawesi ?></div>
                    </div>
                </div>

            </section>

            <!-- BUTTON -->
            <div class="action-buttons">

                <a href="tambah_provinsi.php" class="btn-pill">
                    <i class="fa-solid fa-plus"></i>
                    Tambah Provinsi
                </a>

                <a href="kelola_pulau.php" class="btn-pill">
                    <i class="fa-solid fa-globe"></i>
                    Kelola Pulau
                </a>

            </div>

            <!-- FILTER -->
            <form method="GET" id="filterForm" class="filter-top">

                <?php if ($q !== ''): ?>
                    <input type="hidden" name="q" value="<?= htmlspecialchars($q) ?>">
                <?php endif; ?>
                <input type="hidden" name="pulau" id="val_pulau" value="<?= htmlspecialchars($pulau) ?>">
                <input type="hidden" name="sort" id="val_sort" value="<?= htmlspecialchars($sort) ?>">

                <div class="filter-wrap">

                    <!-- PROVINSI -->
                    <?php
                    $list_semua_provinsi = mysqli_query(
                        $koneksi,
                        "SELECT id, nama FROM provinsi ORDER BY nama ASC"
                    );

                    $opts_provinsi = [['id' => '', 'nama' => 'Semua Provinsi']];

                    while ($pr = mysqli_fetch_assoc($list_semua_provinsi)) {
                        $opts_provinsi[] = [
                            'id' => $pr['id'],
                            'nama' => $pr['nama']
                        ];
                    }

                    $label_provinsi = 'Semua Provinsi';

                    foreach ($opts_provinsi as $o) {
                        if ($o['id'] == ($_GET['provinsi'] ?? '') && $o['id'] != '') {
                            $label_provinsi = $o['nama'];
                        }
                    }
                    ?>

                    <input type="hidden"
                        name="provinsi"
                        id="val_provinsi"
                        value="<?= htmlspecialchars($_GET['provinsi'] ?? '') ?>">

                    <div class="cstm-select" data-target="val_provinsi">

                        <div class="cstm-trigger">

                            <span class="cstm-label">
                                <?= htmlspecialchars($label_provinsi) ?>
                            </span>

                            <i class="fa-solid fa-chevron-down cstm-arrow"></i>

                        </div>

                        <ul class="cstm-menu">

                            <?php foreach ($opts_provinsi as $o): ?>

                                <li class="cstm-item
                <?= ($o['id'] == ($_GET['provinsi'] ?? ''))
                                    ? 'selected'
                                    : '' ?>"

                                    data-value="<?= htmlspecialchars($o['id']) ?>">

                                    <?= ($o['id'] == '')
                                        ? '<i class="fa-solid fa-map"></i>'
                                        : '<i class="fa-solid fa-location-dot"></i>' ?>

                                    <?= htmlspecialchars($o['nama']) ?>

                                </li>

                            <?php endforeach; ?>

                        </ul>

                    </div>

                    <!-- PULAU -->
                    <?php
                    $opts_pulau = [['id' => '', 'nama' => 'Semua Pulau']];

                    mysqli_data_seek($list_pulau, 0);

                    while ($pl = mysqli_fetch_assoc($list_pulau)) {
                        $opts_pulau[] = [
                            'id' => $pl['id'],
                            'nama' => $pl['nama']
                        ];
                    }

                    $label_pulau = 'Semua Pulau';

                    foreach ($opts_pulau as $o) {
                        if ($o['id'] == $pulau && $o['id'] != '') {
                            $label_pulau = $o['nama'];
                        }
                    }
                    ?>

                    <div class="cstm-select" data-target="val_pulau">

                        <div class="cstm-trigger">

                            <span class="cstm-label">
                                <?= htmlspecialchars($label_pulau) ?>
                            </span>

                            <i class="fa-solid fa-chevron-down cstm-arrow"></i>

                        </div>

                        <ul class="cstm-menu">

                            <?php foreach ($opts_pulau as $o): ?>

                                <li class="cstm-item <?= ($o['id'] == $pulau) ? 'selected' : '' ?>"
                                    data-value="<?= htmlspecialchars($o['id']) ?>">

                                    <?= ($o['id'] == '')
                                        ? '<i class="fa-solid fa-globe"></i>'
                                        : '<i class="fa-solid fa-location-dot"></i>' ?>

                                    <?= htmlspecialchars($o['nama']) ?>

                                </li>

                            <?php endforeach; ?>

                        </ul>

                    </div>

                    <button type="submit" class="filter-reset">
                        <i class="fa-solid fa-filter"></i> Filter
                    </button>

                    <a href="kelola_provinsi.php"
                        class="filter-reset filter-reset-link">
                        <i class="fa-solid fa-rotate-left"></i> Reset
                    </a>

                </div>

                <!-- SORT -->
                <div class="sort-box">

                    <div class="cstm-select cstm-sort"
                        data-target="val_sort"
                        data-autosubmit="true">

                        <div class="cstm-trigger">

                            <i class="fa-solid fa-arrow-up-wide-short"
                                style="color:#6f7f6a;font-size:.82rem;"></i>

                            <span class="cstm-label">

                                <?= $sort == 'terlama'
                                    ? 'Urutkan : Terlama'
                                    : 'Urutkan : Terbaru' ?>

                            </span>

                            <i class="fa-solid fa-chevron-down cstm-arrow"></i>

                        </div>

                        <ul class="cstm-menu cstm-menu-right">

                            <li class="cstm-item <?= $sort == 'terbaru' ? 'selected' : '' ?>"
                                data-value="terbaru">

                                <i class="fa-solid fa-clock-rotate-left"></i>
                                Urutkan : Terbaru

                            </li>

                            <li class="cstm-item <?= $sort == 'terlama' ? 'selected' : '' ?>"
                                data-value="terlama">

                                <i class="fa-solid fa-hourglass-start"></i>
                                Urutkan : Terlama

                            </li>

                        </ul>

                    </div>

                </div>

            </form>

            <!-- TABLE -->
            <div class="table-panel">

                <div class="panel-body" style="padding:0;">

                    <table class="table">

                        <thead>

                            <tr>
                                <th>No</th>
                                <th>Nama Provinsi</th>
                                <th>Pulau</th>
                                <th>Tanggal Dibuat</th>
                                <th>Aksi</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php if (empty($list_provinsi)): ?>

                                <tr>

                                    <td colspan="5"
                                        style="padding:20px; text-align:center; color:#777;">

                                        Tidak ada data provinsi

                                    </td>

                                </tr>

                            <?php endif; ?>

                            <?php foreach ($list_provinsi as $i => $p): ?>

                                <tr>

                                    <td><?= ($halaman - 1) * $per_halaman + $i + 1 ?></td>
                                    <td><?= htmlspecialchars($p['nama']) ?></td>

                                    <td><?= htmlspecialchars($p['pulau']) ?></td>

                                    <td><?= tanggal_id($p['created_at']) ?></td>

                                    <td>

                                        <div class="aksi-wrap">

                                            <a href="detail_provinsi.php?id=<?= $p['id'] ?>"
                                                class="detail-btn" title="Detail">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>

                                            <a href="edit_provinsi.php?id=<?= $p['id'] ?>"
                                                class="edit-btn" title="Edit">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>

                                            <button class="hapus-btn"
                                                title="Hapus"
                                                onclick="konfirmasiHapus(
        <?= $p['id'] ?>,
        '<?= htmlspecialchars(addslashes($p['nama'])) ?>'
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

                <!-- Info -->
                <div class="page-info">

                    Menampilkan
                    <strong>
                        <?= ($halaman - 1) * $per_halaman + 1 ?>
                        –
                        <?= min($halaman * $per_halaman, $total_filtered) ?>
                    </strong>

                    dari
                    <strong><?= $total_filtered ?></strong>
                    data

                </div>

                <?php if ($total_halaman > 1): ?>

                    <?php
                    $qp = $_GET;

                    unset($qp['halaman']);

                    $qs = http_build_query($qp);

                    $base = 'kelola_provinsi.php?' . ($qs ? $qs . '&' : '');
                    ?>

                    <div class="pagination">

                        <!-- PREV -->
                        <?php if ($halaman > 1): ?>

                            <a href="<?= $base ?>halaman=<?= $halaman - 1 ?>"
                                class="page-nav">

                                «

                            </a>

                        <?php else: ?>

                            <span class="page-nav page-nav-disabled">«</span>

                        <?php endif; ?>

                        <!-- NOMOR -->
                        <?php
                        $range = 2;

                        $start = max(1, $halaman - $range);

                        $end = min($total_halaman, $halaman + $range);

                        if ($start > 1):
                        ?>

                            <a href="<?= $base ?>halaman=1"
                                class="page-num">

                                1

                            </a>

                            <?php if ($start > 2): ?>

                                <span class="page-dots">…</span>

                            <?php endif; ?>

                        <?php endif; ?>

                        <?php for ($p = $start; $p <= $end; $p++): ?>

                            <a href="<?= $base ?>halaman=<?= $p ?>"
                                class="page-num <?= $p == $halaman ? 'active' : '' ?>">

                                <?= $p ?>

                            </a>

                        <?php endfor; ?>

                        <?php if ($end < $total_halaman): ?>

                            <?php if ($end < $total_halaman - 1): ?>

                                <span class="page-dots">…</span>

                            <?php endif; ?>

                            <a href="<?= $base ?>halaman=<?= $total_halaman ?>"
                                class="page-num">

                                <?= $total_halaman ?>

                            </a>

                        <?php endif; ?>

                        <!-- NEXT -->
                        <?php if ($halaman < $total_halaman): ?>

                            <a href="<?= $base ?>halaman=<?= $halaman + 1 ?>"
                                class="page-nav">

                                »

                            </a>

                        <?php else: ?>

                            <span class="page-nav page-nav-disabled">»</span>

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
justify-content:center;">

        <div style="
    background:#fff;
    border-radius:22px;
    padding:36px 30px;
    width:min(400px,92vw);
    box-shadow:0 24px 70px rgba(0,0,0,.16);
    text-align:center;
    animation:popIn .22s ease;">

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
        color:#c0392b;">

                <i class="fa-solid fa-triangle-exclamation"></i>

            </div>

            <h3 style="
        font-size:1.08rem;
        font-weight:800;
        color:#1f2e1f;
        margin-bottom:8px;">

                Hapus Provinsi?

            </h3>

            <p style="
        font-size:.84rem;
        color:#888;
        margin-bottom:26px;
        line-height:1.7;">

                Data
                <strong id="namaHapus"
                    style="color:#333;"></strong>

                akan dihapus secara permanen.
                <br>
                Tindakan ini tidak dapat dibatalkan.

            </p>

            <div style="
        display:flex;
        gap:10px;
        justify-content:center;">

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
            cursor:pointer;">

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
                text-decoration:none;">

                    <i class="fa-solid fa-trash"></i>
                    Ya, Hapus

                </a>

            </div>

        </div>

    </div>

    <script>
        function konfirmasiHapus(id, nama) {

            document.getElementById('namaHapus')
                .textContent = '"' + nama + '"';

            document.getElementById('linkHapus')
                .href =
                '../proses/proses_hapus_provinsi.php?id=' + id;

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

    <script>
        // =====================================================
        // CUSTOM DROPDOWN
        // =====================================================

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

                            menu.querySelectorAll('.cstm-item')
                                .forEach(function(i) {

                                    i.classList.remove('selected');

                                });

                            item.classList.add('selected');

                            sel.classList.remove('open');

                            arrow.style.transform = '';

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

</body>

</html>