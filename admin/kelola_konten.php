<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

paksaLogin();
paksaAdmin();

// =====================================================
// FILTER
// =====================================================

$kategori = $_GET['kategori'] ?? '';
$provinsi = $_GET['provinsi'] ?? '';
$pulau = $_GET['pulau'] ?? '';
$sort = $_GET['sort'] ?? 'terbaru';
$q = trim($_GET['q'] ?? '');

// =====================================================
// QUERY DATA KONTEN
// =====================================================

$query = "
SELECT 
    k.id,
    k.nama,
    kk.nama AS kategori,
    p.nama AS provinsi,
    pl.nama AS pulau,
    k.created_at
FROM konten_keragaman k
JOIN kategori_keragaman kk ON kk.id = k.kategori_id
JOIN provinsi p ON p.id = k.provinsi_id
JOIN pulau pl ON pl.id = p.pulau_id
WHERE 1=1
";

// FILTER KATEGORI
if ($kategori != '') {
    $query .= " AND kk.id = '$kategori'";
}

// FILTER PROVINSI
if ($provinsi != '') {
    $query .= " AND p.id = '$provinsi'";
}

// FILTER PULAU
if ($pulau != '') {
    $query .= " AND pl.id = '$pulau'";
}

// PENCARIAN
if ($q !== '') {
    $q_esc = mysqli_real_escape_string($koneksi, $q);
    $query .= " AND (
        k.nama LIKE '%$q_esc%'
        OR kk.nama LIKE '%$q_esc%'
        OR p.nama LIKE '%$q_esc%'
        OR pl.nama LIKE '%$q_esc%'
    )";
}

// SORTING
if ($sort == 'terlama') {
    $query .= " ORDER BY k.created_at ASC";
} else {
    $query .= " ORDER BY k.created_at DESC";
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

$list_konten = [];

while ($row = mysqli_fetch_assoc($result)) {
    $list_konten[] = $row;
}

// =====================================================
// TOTAL
// =====================================================

$total_konten = mysqli_fetch_assoc(mysqli_query(
    $koneksi,
    "SELECT COUNT(*) as total FROM konten_keragaman"
))['total'];

$total_tarian = mysqli_fetch_assoc(mysqli_query(
    $koneksi,
    "SELECT COUNT(*) as total 
     FROM konten_keragaman k
     JOIN kategori_keragaman kk ON kk.id = k.kategori_id
     WHERE kk.nama LIKE '%Tarian%'"
))['total'];

$total_rumah = mysqli_fetch_assoc(mysqli_query(
    $koneksi,
    "SELECT COUNT(*) as total 
     FROM konten_keragaman k
     JOIN kategori_keragaman kk ON kk.id = k.kategori_id
     WHERE kk.nama LIKE '%Rumah%'"
))['total'];

$total_makanan = mysqli_fetch_assoc(mysqli_query(
    $koneksi,
    "SELECT COUNT(*) as total 
     FROM konten_keragaman k
     JOIN kategori_keragaman kk ON kk.id = k.kategori_id
     WHERE kk.nama LIKE '%Makanan%'"
))['total'];

$total_pakaian = mysqli_fetch_assoc(mysqli_query(
    $koneksi,
    "SELECT COUNT(*) as total 
     FROM konten_keragaman k
     JOIN kategori_keragaman kk ON kk.id = k.kategori_id
     WHERE kk.nama LIKE '%Pakaian%'"
))['total'];

// =====================================================
// DROPDOWN FILTER
// =====================================================

$list_kategori = mysqli_query(
    $koneksi,
    "SELECT id, nama FROM kategori_keragaman ORDER BY nama ASC"
);

$list_provinsi = mysqli_query(
    $koneksi,
    "SELECT id, nama FROM provinsi ORDER BY nama ASC"
);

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
    <title>Kelola Konten Budaya</title>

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

                <a class="active" href="kelola_konten.php">
                    <i class="fa-solid fa-pen-to-square"></i>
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
                <div class="admin-title">Semua Konten</div>
                <?php require __DIR__ . '/inc/kunjungi_website.php'; ?>
            </div>

            <form method="GET" class="admin-search konten-search konten-search--compact">
                <div class="search-wrap">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="q" placeholder="Cari Konten..."
                        value="<?= htmlspecialchars($q) ?>">
                </div>
                <?php if ($kategori !== ''): ?><input type="hidden" name="kategori" value="<?= htmlspecialchars($kategori) ?>"><?php endif; ?>
                <?php if ($provinsi !== ''): ?><input type="hidden" name="provinsi" value="<?= htmlspecialchars($provinsi) ?>"><?php endif; ?>
                <?php if ($pulau !== ''): ?><input type="hidden" name="pulau" value="<?= htmlspecialchars($pulau) ?>"><?php endif; ?>
                <?php if ($sort !== 'terbaru'): ?><input type="hidden" name="sort" value="<?= htmlspecialchars($sort) ?>"><?php endif; ?>
            </form>

            <!-- STATS -->
            <section class="konten-stats">

                <div class="mini-card">
                    <div class="mini-icon">
                        <i class="fa-solid fa-book"></i>
                    </div>

                    <div>
                        <div class="mini-title">Total Konten Budaya</div>
                        <div class="mini-value"><?= $total_konten ?></div>
                    </div>
                </div>

                <div class="mini-card">
                    <div class="mini-icon">
                        <i class="fa-solid fa-person-walking"></i>
                    </div>

                    <div>
                        <div class="mini-title">Tarian Daerah</div>
                        <div class="mini-value"><?= $total_tarian ?></div>
                    </div>
                </div>

                <div class="mini-card">
                    <div class="mini-icon">
                        <i class="fa-solid fa-house"></i>
                    </div>

                    <div>
                        <div class="mini-title">Rumah Adat</div>
                        <div class="mini-value"><?= $total_rumah ?></div>
                    </div>
                </div>

                <div class="mini-card">
                    <div class="mini-icon">
                        <i class="fa-solid fa-utensils"></i>
                    </div>

                    <div>
                        <div class="mini-title">Makanan Khas</div>
                        <div class="mini-value"><?= $total_makanan ?></div>
                    </div>
                </div>

                <div class="mini-card">
                    <div class="mini-icon">
                        <i class="fa-solid fa-shirt"></i>
                    </div>

                    <div>
                        <div class="mini-title">Pakaian Adat</div>
                        <div class="mini-value"><?= $total_pakaian ?></div>
                    </div>
                </div>

            </section>

            <!-- BUTTON -->
            <div class="action-buttons">

                <a href="tambah_konten.php" class="btn-pill"> <i class="fa-solid fa-plus"></i>
                    Tambah Konten
                </a>


                <a href="kelola_keragaman.php" class="btn-pill">
                    <i class="fa-solid fa-layer-group"></i>
                    Kelola Keragaman
                </a>

            </div>

            <!-- FILTER -->
            <form method="GET" id="filterForm" class="filter-top">

                <!-- Hidden inputs — diisi JS saat submit -->
                <input type="hidden" name="kategori" id="val_kategori" value="<?= htmlspecialchars($kategori) ?>">
                <input type="hidden" name="provinsi" id="val_provinsi" value="<?= htmlspecialchars($provinsi) ?>">
                <input type="hidden" name="pulau" id="val_pulau" value="<?= htmlspecialchars($pulau) ?>">
                <input type="hidden" name="sort" id="val_sort" value="<?= htmlspecialchars($sort) ?>">

                <div class="filter-wrap">

                    <!-- KATEGORI -->
                    <?php
                    // Kumpulkan opsi kategori ke array untuk dipakai di custom dropdown
                    $opts_kategori = [['id' => '', 'nama' => 'Semua Keragaman']];
                    mysqli_data_seek($list_kategori, 0);
                    while ($k = mysqli_fetch_assoc($list_kategori)) {
                        $opts_kategori[] = ['id' => $k['id'], 'nama' => $k['nama']];
                    }
                    $label_kategori = 'Semua Keragaman';
                    foreach ($opts_kategori as $o) {
                        if ($o['id'] == $kategori && $o['id'] != '') {
                            $label_kategori = $o['nama'];
                        }
                    }
                    ?>
                    <div class="cstm-select" data-target="val_kategori">
                        <div class="cstm-trigger">
                            <span class="cstm-label"><?= htmlspecialchars($label_kategori) ?></span>
                            <i class="fa-solid fa-chevron-down cstm-arrow"></i>
                        </div>
                        <ul class="cstm-menu">
                            <?php foreach ($opts_kategori as $o): ?>
                                <li class="cstm-item <?= ($o['id'] == $kategori) ? 'selected' : '' ?>"
                                    data-value="<?= htmlspecialchars($o['id']) ?>">
                                    <?= ($o['id'] == '') ? '<i class="fa-solid fa-layer-group"></i>' : '<i class="fa-solid fa-tag"></i>' ?>
                                    <?= htmlspecialchars($o['nama']) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <!-- PROVINSI -->
                    <?php
                    $opts_provinsi = [['id' => '', 'nama' => 'Semua Provinsi']];
                    mysqli_data_seek($list_provinsi, 0);
                    while ($p = mysqli_fetch_assoc($list_provinsi)) {
                        $opts_provinsi[] = ['id' => $p['id'], 'nama' => $p['nama']];
                    }
                    $label_provinsi = 'Semua Provinsi';
                    foreach ($opts_provinsi as $o) {
                        if ($o['id'] == $provinsi && $o['id'] != '') {
                            $label_provinsi = $o['nama'];
                        }
                    }
                    ?>
                    <div class="cstm-select" data-target="val_provinsi">
                        <div class="cstm-trigger">
                            <span class="cstm-label"><?= htmlspecialchars($label_provinsi) ?></span>
                            <i class="fa-solid fa-chevron-down cstm-arrow"></i>
                        </div>
                        <ul class="cstm-menu">
                            <?php foreach ($opts_provinsi as $o): ?>
                                <li class="cstm-item <?= ($o['id'] == $provinsi) ? 'selected' : '' ?>"
                                    data-value="<?= htmlspecialchars($o['id']) ?>">
                                    <?= ($o['id'] == '') ? '<i class="fa-solid fa-map"></i>' : '<i class="fa-solid fa-location-dot"></i>' ?>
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
                        $opts_pulau[] = ['id' => $pl['id'], 'nama' => $pl['nama']];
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
                            <span class="cstm-label"><?= htmlspecialchars($label_pulau) ?></span>
                            <i class="fa-solid fa-chevron-down cstm-arrow"></i>
                        </div>
                        <ul class="cstm-menu">
                            <?php foreach ($opts_pulau as $o): ?>
                                <li class="cstm-item <?= ($o['id'] == $pulau) ? 'selected' : '' ?>"
                                    data-value="<?= htmlspecialchars($o['id']) ?>">
                                    <?= ($o['id'] == '') ? '<i class="fa-solid fa-water"></i>' : '<i class="fa-solid fa-island-tropical"></i>' ?>
                                    <?= htmlspecialchars($o['nama']) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <button type="submit" class="filter-reset">
                        <i class="fa-solid fa-filter"></i> Filter
                    </button>

                    <a href="kelola_konten.php"
                        class="filter-reset filter-reset-link">
                        <i class="fa-solid fa-rotate-left"></i> Reset
                    </a>

                </div>

                <!-- SORT -->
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

            </form>

            <!-- TABLE -->
            <div class="table-panel">

                <div class="panel-body" style="padding:0;">

                    <table class="table">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Konten</th>
                                <th>Kategori</th>
                                <th>Provinsi</th>
                                <th>Pulau</th>
                                <th>Tanggal Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (empty($list_konten)): ?>

                                <tr>
                                    <td colspan="7"
                                        style="padding:20px; text-align:center; color:#777;">

                                        Tidak ada data konten

                                    </td>
                                </tr>

                            <?php endif; ?>

                            <?php foreach ($list_konten as $i => $k): ?>

                                <tr>

                                    <td><?= ($halaman - 1) * $per_halaman + $i + 1 ?></td>

                                    <td><?= htmlspecialchars($k['nama']) ?></td>

                                    <td><?= htmlspecialchars($k['kategori']) ?></td>

                                    <td><?= htmlspecialchars($k['provinsi']) ?></td>

                                    <td><?= htmlspecialchars($k['pulau']) ?></td>

                                    <td><?= tanggal_id($k['created_at']) ?></td>

                                    <td>

                                        <div class="aksi-wrap">

                                            <a href="detail_konten.php?id=<?= $k['id'] ?>"
                                                class="detail-btn" title="Detail">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>

                                            <a href="edit_konten.php?id=<?= $k['id'] ?>"
                                                class="edit-btn" title="Edit">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>

                                            <button class="hapus-btn"
                                                title="Hapus"
                                                onclick="konfirmasiHapus(
        <?= $k['id'] ?>,
        '<?= htmlspecialchars(addslashes($k['nama'])) ?>'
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

                <!-- Info teks kiri -->
                <div class="page-info">
                    Menampilkan
                    <strong><?= ($halaman - 1) * $per_halaman + 1 ?>–<?= min($halaman * $per_halaman, $total_filtered) ?></strong>
                    dari <strong><?= $total_filtered ?></strong> data
                </div>

                <?php if ($total_halaman > 1): ?>
                    <?php
                    $qp = $_GET;
                    unset($qp['halaman']);
                    $qs   = http_build_query($qp);
                    $base = 'kelola_konten.php?' . ($qs ? $qs . '&' : '');
                    ?>

                    <!-- Grup tombol kanan -->
                    <div class="pagination">

                        <!-- « Prev -->
                        <?php if ($halaman > 1): ?>
                            <a href="<?= $base ?>halaman=<?= $halaman - 1 ?>" class="page-nav" title="Halaman sebelumnya">«</a>
                        <?php else: ?>
                            <span class="page-nav page-nav-disabled">«</span>
                        <?php endif; ?>

                        <!-- Nomor halaman -->
                        <?php
                        $range = 2;
                        $start = max(1, $halaman - $range);
                        $end   = min($total_halaman, $halaman + $range);

                        if ($start > 1): ?>
                            <a href="<?= $base ?>halaman=1" class="page-num">1</a>
                            <?php if ($start > 2): ?><span class="page-dots">…</span><?php endif; ?>
                        <?php endif; ?>

                        <?php for ($p = $start; $p <= $end; $p++): ?>
                            <a href="<?= $base ?>halaman=<?= $p ?>"
                                class="page-num <?= $p == $halaman ? 'active' : '' ?>">
                                <?= $p ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($end < $total_halaman): ?>
                            <?php if ($end < $total_halaman - 1): ?><span class="page-dots">…</span><?php endif; ?>
                            <a href="<?= $base ?>halaman=<?= $total_halaman ?>" class="page-num"><?= $total_halaman ?></a>
                        <?php endif; ?>

                        <!-- » Next -->
                        <?php if ($halaman < $total_halaman): ?>
                            <a href="<?= $base ?>halaman=<?= $halaman + 1 ?>" class="page-nav" title="Halaman berikutnya">»</a>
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
                Hapus Konten?
            </h3>

            <p style="
        font-size:.84rem;
        color:#888;
        margin-bottom:26px;
        line-height:1.7;
        ">
                Konten
                <strong id="namaHapus" style="color:#333;"></strong>
                akan dihapus secara permanen.
                <br>
                Tindakan ini tidak dapat dibatalkan.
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
        function konfirmasiHapus(id, nama) {
            document.getElementById('namaHapus').textContent = '"' + nama + '"';

            document.getElementById('linkHapus').href =
                '../proses/proses_hapus_konten.php?id=' + id;

            document.getElementById('modalHapus').style.display = 'flex';
        }

        function tutupModal() {
            document.getElementById('modalHapus').style.display = 'none';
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

                // Buka / tutup
                trigger.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const isOpen = sel.classList.contains('open');

                    // Tutup semua dropdown lain
                    document.querySelectorAll('.cstm-select.open').forEach(function(s) {
                        s.classList.remove('open');
                        s.querySelector('.cstm-arrow').style.transform = '';
                    });

                    if (!isOpen) {
                        sel.classList.add('open');
                        arrow.style.transform = 'rotate(180deg)';
                    }
                });

                // Pilih item
                menu.querySelectorAll('.cstm-item').forEach(function(item) {
                    item.addEventListener('click', function() {
                        // Update label
                        labelEl.textContent = item.textContent.trim();

                        // Update hidden input
                        document.getElementById(targetId).value = item.dataset.value;

                        // Tandai selected
                        menu.querySelectorAll('.cstm-item').forEach(function(i) {
                            i.classList.remove('selected');
                        });
                        item.classList.add('selected');

                        // Tutup
                        sel.classList.remove('open');
                        arrow.style.transform = '';

                        // Auto submit untuk sort
                        if (autoSub) {
                            document.getElementById('filterForm').submit();
                        }
                    });
                });
            });

            // Klik luar → tutup semua
            document.addEventListener('click', function() {
                document.querySelectorAll('.cstm-select.open').forEach(function(s) {
                    s.classList.remove('open');
                    s.querySelector('.cstm-arrow').style.transform = '';
                });
            });
        })();
    </script>

</body>

</html>