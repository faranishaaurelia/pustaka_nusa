<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

paksaLogin();
paksaAdmin();

$per_halaman = 6;

$sort_saran   = $_GET['sort_saran'] ?? 'terbaru';
$halaman_saran = max(1, (int)($_GET['halaman_saran'] ?? 1));

$sort_rating   = $_GET['sort_rating'] ?? 'terbaru';
$halaman_rating = max(1, (int)($_GET['halaman_rating'] ?? 1));

function tanggal_id($tanggal)
{
    $bulan = [
        1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des',
    ];
    $timestamp = strtotime($tanggal);
    return date('d', $timestamp) . ' '
        . $bulan[(int)date('m', $timestamp)] . ' '
        . date('Y', $timestamp);
}

function paginate_query(mysqli $koneksi, string $base_sql, int $page, int $per_page): array
{
    $count_result = mysqli_query($koneksi, $base_sql);
    $total_rows = $count_result ? mysqli_num_rows($count_result) : 0;
    $total_halaman = max(1, (int)ceil($total_rows / $per_page));
    $page = min($page, $total_halaman);
    $offset = ($page - 1) * $per_page;

    $data_sql = $base_sql . " LIMIT $per_page OFFSET $offset";
    $result = mysqli_query($koneksi, $data_sql);
    $rows = [];

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
    }

    return [
        'rows' => $rows,
        'total_rows' => $total_rows,
        'total_halaman' => $total_halaman,
        'halaman' => $page,
    ];
}

function build_page_url(array $params): string
{
    $filtered = array_filter($params, static fn($v) => $v !== null && $v !== '');
    return 'rating_saran.php' . ($filtered ? '?' . http_build_query($filtered) : '');
}

function hapus_return_qs(): string
{
    global $sort_saran, $halaman_saran, $sort_rating, $halaman_rating;
    return http_build_query([
        'sort_saran'     => $sort_saran,
        'halaman_saran'  => $halaman_saran,
        'sort_rating'    => $sort_rating,
        'halaman_rating' => $halaman_rating,
    ]);
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$hapus_qs = hapus_return_qs();

// ── SARAN ─────────────────────────────────────────────────────────────────────
$sql_saran = "
SELECT
    s.id,
    COALESCE(u.nama, SUBSTRING_INDEX(s.email, '@', 1)) AS nama_user,
    s.email,
    s.isi_saran,
    s.created_at
FROM saran s
LEFT JOIN users u ON u.id = s.user_id
";

if ($sort_saran === 'terlama') {
    $sql_saran .= ' ORDER BY s.created_at ASC';
} elseif ($sort_saran === 'nama_az') {
    $sql_saran .= ' ORDER BY nama_user ASC, s.created_at DESC';
} else {
    $sql_saran .= ' ORDER BY s.created_at DESC';
}

$pag_saran = paginate_query($koneksi, $sql_saran, $halaman_saran, $per_halaman);
$list_saran = $pag_saran['rows'];

// ── RATING ────────────────────────────────────────────────────────────────────
$sql_rating = "
SELECT
    r.id,
    r.nilai,
    r.created_at,
    u.nama AS nama_user,
    u.email
FROM rating r
JOIN users u ON u.id = r.user_id
";

if ($sort_rating === 'tertinggi') {
    $sql_rating .= ' ORDER BY r.nilai DESC, r.created_at DESC';
} elseif ($sort_rating === 'terendah') {
    $sql_rating .= ' ORDER BY r.nilai ASC, r.created_at DESC';
} else {
    $sql_rating .= ' ORDER BY r.created_at DESC';
}

$pag_rating = paginate_query($koneksi, $sql_rating, $halaman_rating, $per_halaman);
$list_rating = $pag_rating['rows'];

// ── STATISTIK ─────────────────────────────────────────────────────────────────
$total_saran = (int)(mysqli_fetch_assoc(
    mysqli_query($koneksi, 'SELECT COUNT(*) AS total FROM saran')
)['total'] ?? 0);

$total_rating = (int)(mysqli_fetch_assoc(
    mysqli_query($koneksi, 'SELECT COUNT(*) AS total FROM rating')
)['total'] ?? 0);

$avg_row = mysqli_fetch_assoc(mysqli_query($koneksi, 'SELECT AVG(nilai) AS rata FROM rating'));
$rata_rating = $avg_row['rata'] !== null
    ? number_format((float)$avg_row['rata'], 1)
    : '0.0';

$label_sort_saran = match ($sort_saran) {
    'terlama' => 'Terlama',
    'nama_az' => 'Nama A–Z',
    default => 'Terbaru',
};

$label_sort_rating = match ($sort_rating) {
    'tertinggi' => 'Rating : Tertinggi',
    'terendah'  => 'Rating : Terendah',
    default     => 'Terbaru',
};
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rating & Saran</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .user-stats {
            display: flex;
            gap: 18px;
            margin-bottom: 18px !important;
            flex-wrap: wrap;
        }

        .section-block {
            margin-bottom: 36px;
        }

        .section-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
            flex-wrap: wrap;
        }

        .section-head h2 {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 800;
            color: #2a3a27;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-head h2 i {
            color: #6f7f6a;
        }

        .rating-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #fff5d7;
            color: #c28b00;
            padding: 7px 14px;
            border-radius: 999px;
            font-weight: 700;
            font-size: .82rem;
        }

        .saran-text {
            max-width: 480px;
            line-height: 1.7;
            color: #555;
        }

        .email-sub {
            display: block;
            font-size: .72rem;
            color: #9aaa94;
            font-weight: 600;
            margin-top: 2px;
        }

        .sort-wrap-user {
            display: flex;
            justify-content: flex-end;
        }

        .table-panel {
            margin-top: 0 !important;
        }

        .aksi-wrap {
            display: flex;
            gap: 8px;
            align-items: center;
            justify-content: center;
        }

        .hapus-btn {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .9rem;
            border: none;
            cursor: pointer;
            background: #fdecea;
            color: #c0392b;
            transition: .18s ease;
        }

        .hapus-btn:hover {
            background: #fbd5d1;
            color: #a93226;
            transform: translateY(-2px);
        }
    </style>
</head>

<body class="admin-body">
    <div class="admin-layout">

        <aside class="admin-sidebar">
            <a href="../index.php" class="admin-brand">
                <img src="../assets/image/logo.png" alt="Logo">
            </a>
            <nav class="admin-nav">
                <a href="dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
                <a href="kelola_konten.php"><i class="fa-solid fa-pen-to-square"></i> Kelola Konten Budaya</a>
                <a href="kelola_provinsi.php"><i class="fa-solid fa-map"></i> Kelola Provinsi</a>
                <a href="kelola_user.php"><i class="fa-solid fa-user-group"></i> Kelola User</a>
                <a class="active" href="rating_saran.php"><i class="fa-solid fa-comment-dots"></i> Rating & Saran</a>
                <div class="nav-sep"></div>
                <a href="../proses/proses_logout.php"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a>
            </nav>
        </aside>

        <main class="admin-content">
            <div class="admin-topbar">
                <div class="admin-title">Rating & Saran</div>
                <?php require __DIR__ . '/inc/kunjungi_website.php'; ?>
            </div>

            <?php if ($flash): ?>
                <div class="flash-msg flash-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>"
                    style="margin-bottom:14px;padding:12px 16px;border-radius:12px;font-weight:600;font-size:.86rem;
                    background:<?= $flash['type'] === 'success' ? '#e8f5eb' : '#fdecea' ?>;
                    color:<?= $flash['type'] === 'success' ? '#2d6a35' : '#c0392b' ?>;">
                    <?= htmlspecialchars($flash['msg']) ?>
                </div>
            <?php endif; ?>

            <section class="konten-stats user-stats">
                <div class="mini-card">
                    <div class="mini-icon"><i class="fa-solid fa-comments"></i></div>
                    <div>
                        <div class="mini-title">Total Saran</div>
                        <div class="mini-value"><?= $total_saran ?></div>
                    </div>
                </div>
                <div class="mini-card">
                    <div class="mini-icon"><i class="fa-solid fa-star"></i></div>
                    <div>
                        <div class="mini-title">Total Rating</div>
                        <div class="mini-value"><?= $total_rating ?></div>
                    </div>
                </div>
                <div class="mini-card">
                    <div class="mini-icon"><i class="fa-solid fa-chart-line"></i></div>
                    <div>
                        <div class="mini-title">Rata-rata Rating</div>
                        <div class="mini-value"><?= $rata_rating ?></div>
                    </div>
                </div>
            </section>

            <!-- TABEL SARAN -->
            <section class="section-block">
                <div class="section-head">
                    <h2><i class="fa-solid fa-comments"></i> Daftar Saran</h2>
                    <form method="GET" id="filterFormSaran" class="sort-wrap-user" style="margin:0;">
                        <input type="hidden" name="sort_rating" value="<?= htmlspecialchars($sort_rating) ?>">
                        <input type="hidden" name="halaman_rating" value="<?= $pag_rating['halaman'] ?>">
                        <input type="hidden" name="halaman_saran" value="1">
                        <input type="hidden" name="sort_saran" id="val_sort_saran" value="<?= htmlspecialchars($sort_saran) ?>">
                        <div class="sort-box">
                            <div class="cstm-select cstm-sort" data-target="val_sort_saran" data-form="filterFormSaran" data-autosubmit="true">
                                <div class="cstm-trigger">
                                    <i class="fa-solid fa-arrow-up-wide-short"></i>
                                    <span class="cstm-label"><?= htmlspecialchars($label_sort_saran) ?></span>
                                    <i class="fa-solid fa-chevron-down cstm-arrow"></i>
                                </div>
                                <ul class="cstm-menu cstm-menu-right">
                                    <li class="cstm-item" data-value="terbaru"><i class="fa-solid fa-clock"></i> Terbaru</li>
                                    <li class="cstm-item" data-value="terlama"><i class="fa-solid fa-clock-rotate-left"></i> Terlama</li>
                                    <li class="cstm-item" data-value="nama_az"><i class="fa-solid fa-arrow-down-a-z"></i> Nama A–Z</li>
                                </ul>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="table-panel">
                    <div class="panel-body" style="padding:0;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Saran</th>
                                    <th>Tanggal</th>
                                    <th style="width:90px;text-align:center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($list_saran)): ?>
                                    <tr>
                                        <td colspan="6" style="padding:20px;text-align:center;color:#777;">Belum ada saran</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($list_saran as $i => $s): ?>
                                        <tr>
                                            <td><?= ($pag_saran['halaman'] - 1) * $per_halaman + $i + 1 ?></td>
                                            <td><?= htmlspecialchars($s['nama_user']) ?></td>
                                            <td><?= htmlspecialchars($s['email']) ?></td>
                                            <td class="saran-text"><?= htmlspecialchars($s['isi_saran']) ?></td>
                                            <td><?= tanggal_id($s['created_at']) ?></td>
                                            <td>
                                                <div class="aksi-wrap">
                                                    <button type="button" class="hapus-btn" title="Hapus"
                                                        onclick="konfirmasiHapusSaran(<?= (int)$s['id'] ?>, '<?= htmlspecialchars(addslashes($s['nama_user'])) ?>')">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <?php if ($pag_saran['total_halaman'] > 1): ?>
                    <div class="pagination-wrap">
                        <div class="pagination">
                            <?php for ($p = 1; $p <= $pag_saran['total_halaman']; $p++): ?>
                                <a href="<?= build_page_url([
                                    'sort_saran' => $sort_saran,
                                    'halaman_saran' => $p,
                                    'sort_rating' => $sort_rating,
                                    'halaman_rating' => $pag_rating['halaman'],
                                ]) ?>" class="page-num <?= $p === $pag_saran['halaman'] ? 'active' : '' ?>"><?= $p ?></a>
                            <?php endfor; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </section>

            <!-- TABEL RATING -->
            <section class="section-block">
                <div class="section-head">
                    <h2><i class="fa-solid fa-star"></i> Daftar Rating</h2>
                    <form method="GET" id="filterFormRating" class="sort-wrap-user" style="margin:0;">
                        <input type="hidden" name="sort_saran" value="<?= htmlspecialchars($sort_saran) ?>">
                        <input type="hidden" name="halaman_saran" value="<?= $pag_saran['halaman'] ?>">
                        <input type="hidden" name="halaman_rating" value="1">
                        <input type="hidden" name="sort_rating" id="val_sort_rating" value="<?= htmlspecialchars($sort_rating) ?>">
                        <div class="sort-box">
                            <div class="cstm-select cstm-sort" data-target="val_sort_rating" data-form="filterFormRating" data-autosubmit="true">
                                <div class="cstm-trigger">
                                    <i class="fa-solid fa-arrow-up-wide-short"></i>
                                    <span class="cstm-label"><?= htmlspecialchars($label_sort_rating) ?></span>
                                    <i class="fa-solid fa-chevron-down cstm-arrow"></i>
                                </div>
                                <ul class="cstm-menu cstm-menu-right">
                                    <li class="cstm-item" data-value="terbaru"><i class="fa-solid fa-clock"></i> Terbaru</li>
                                    <li class="cstm-item" data-value="tertinggi"><i class="fa-solid fa-star"></i> Rating Tertinggi</li>
                                    <li class="cstm-item" data-value="terendah"><i class="fa-solid fa-star-half-stroke"></i> Rating Terendah</li>
                                </ul>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="table-panel">
                    <div class="panel-body" style="padding:0;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Rating</th>
                                    <th>Tanggal</th>
                                    <th style="width:90px;text-align:center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($list_rating)): ?>
                                    <tr>
                                        <td colspan="6" style="padding:20px;text-align:center;color:#777;">Belum ada rating</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($list_rating as $i => $r): ?>
                                        <tr>
                                            <td><?= ($pag_rating['halaman'] - 1) * $per_halaman + $i + 1 ?></td>
                                            <td><?= htmlspecialchars($r['nama_user']) ?></td>
                                            <td><?= htmlspecialchars($r['email']) ?></td>
                                            <td>
                                                <div class="rating-badge">
                                                    <i class="fa-solid fa-star"></i>
                                                    <?= (int)$r['nilai'] ?>
                                                </div>
                                            </td>
                                            <td><?= tanggal_id($r['created_at']) ?></td>
                                            <td>
                                                <div class="aksi-wrap">
                                                    <button type="button" class="hapus-btn" title="Hapus"
                                                        onclick="konfirmasiHapusRating(<?= (int)$r['id'] ?>, '<?= htmlspecialchars(addslashes($r['nama_user'])) ?>')">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <?php if ($pag_rating['total_halaman'] > 1): ?>
                    <div class="pagination-wrap">
                        <div class="pagination">
                            <?php for ($p = 1; $p <= $pag_rating['total_halaman']; $p++): ?>
                                <a href="<?= build_page_url([
                                    'sort_saran' => $sort_saran,
                                    'halaman_saran' => $pag_saran['halaman'],
                                    'sort_rating' => $sort_rating,
                                    'halaman_rating' => $p,
                                ]) ?>" class="page-num <?= $p === $pag_rating['halaman'] ? 'active' : '' ?>"><?= $p ?></a>
                            <?php endfor; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </section>
        </main>
    </div>

    <div id="modalHapus" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,.40);align-items:center;justify-content:center;">
        <div style="background:#fff;border-radius:22px;padding:36px 30px;width:min(400px,92vw);box-shadow:0 24px 70px rgba(0,0,0,.16);text-align:center;">
            <div style="width:64px;height:64px;border-radius:50%;background:#fdecea;display:flex;align-items:center;justify-content:center;margin:0 auto 18px;font-size:1.7rem;color:#c0392b;">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <h3 id="judulModalHapus" style="font-size:1.08rem;font-weight:800;color:#1f2e1f;margin-bottom:8px;">Hapus?</h3>
            <p style="font-size:.84rem;color:#888;margin-bottom:26px;line-height:1.7;">
                Data <strong id="namaHapus" style="color:#333;"></strong> akan dihapus secara permanen.
            </p>
            <div style="display:flex;gap:10px;justify-content:center;">
                <button type="button" onclick="tutupModalHapus()" style="height:44px;padding:0 24px;border-radius:12px;border:none;background:#edf2eb;color:#4f5f4b;font-family:'Poppins',sans-serif;font-size:.84rem;font-weight:700;cursor:pointer;">Batal</button>
                <a id="linkHapus" href="#" style="height:44px;padding:0 24px;border-radius:12px;background:#c0392b;color:#fff;font-family:'Poppins',sans-serif;font-size:.84rem;font-weight:700;display:flex;align-items:center;gap:8px;text-decoration:none;">
                    <i class="fa-solid fa-trash"></i> Ya, Hapus
                </a>
            </div>
        </div>
    </div>

    <script>
        const hapusReturnQs = <?= json_encode($hapus_qs) ?>;

        function konfirmasiHapusSaran(id, nama) {
            document.getElementById('judulModalHapus').textContent = 'Hapus Saran?';
            document.getElementById('namaHapus').textContent = '"' + nama + '"';
            document.getElementById('linkHapus').href =
                '../proses/proses_hapus_saran.php?id=' + id + '&' + hapusReturnQs;
            document.getElementById('modalHapus').style.display = 'flex';
        }

        function konfirmasiHapusRating(id, nama) {
            document.getElementById('judulModalHapus').textContent = 'Hapus Rating?';
            document.getElementById('namaHapus').textContent = '"' + nama + '"';
            document.getElementById('linkHapus').href =
                '../proses/proses_hapus_rating.php?id=' + id + '&' + hapusReturnQs;
            document.getElementById('modalHapus').style.display = 'flex';
        }

        function tutupModalHapus() {
            document.getElementById('modalHapus').style.display = 'none';
        }

        document.getElementById('modalHapus').addEventListener('click', function(e) {
            if (e.target === this) tutupModalHapus();
        });
    </script>

    <script>
        (function() {
            document.querySelectorAll('.cstm-select').forEach(function(sel) {
                const trigger = sel.querySelector('.cstm-trigger');
                const menu = sel.querySelector('.cstm-menu');
                const labelEl = sel.querySelector('.cstm-label');
                const arrow = sel.querySelector('.cstm-arrow');
                const targetId = sel.dataset.target;
                const formId = sel.dataset.form;
                const autoSub = sel.dataset.autosubmit === 'true';

                trigger.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const isOpen = sel.classList.contains('open');
                    document.querySelectorAll('.cstm-select.open').forEach(function(s) {
                        s.classList.remove('open');
                        const a = s.querySelector('.cstm-arrow');
                        if (a) a.style.transform = '';
                    });
                    if (!isOpen) {
                        sel.classList.add('open');
                        arrow.style.transform = 'rotate(180deg)';
                    }
                });

                menu.querySelectorAll('.cstm-item').forEach(function(item) {
                    item.addEventListener('click', function() {
                        labelEl.textContent = item.textContent.trim();
                        document.getElementById(targetId).value = item.dataset.value;
                        if (autoSub && formId) {
                            const form = document.getElementById(formId);
                            const halamanInput = form.querySelector('[name^="halaman_"]');
                            if (halamanInput) halamanInput.value = '1';
                            form.submit();
                        }
                    });
                });
            });

            document.addEventListener('click', function() {
                document.querySelectorAll('.cstm-select.open').forEach(function(s) {
                    s.classList.remove('open');
                    const a = s.querySelector('.cstm-arrow');
                    if (a) a.style.transform = '';
                });
            });
        })();
    </script>
</body>

</html>
