<?php

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

paksaLogin();
paksaAdmin();

// ── PAGINATION ───────────────────────────────────────────────────────────────
$per_page = 8;
$page     = max(1, (int)($_GET['page'] ?? 1));
$offset   = ($page - 1) * $per_page;

$total_row = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT COUNT(*) AS n FROM kategori_keragaman")
)['n'];

$total_page = max(1, (int)ceil($total_row / $per_page));
$page       = min($page, $total_page);

$query = mysqli_query(
    $koneksi,
    "SELECT * FROM kategori_keragaman
     ORDER BY created_at DESC
     LIMIT $per_page OFFSET $offset"
);

$list_keragaman = [];
while ($row = mysqli_fetch_assoc($query)) {
    $list_keragaman[] = $row;
}

// ── FLASH MESSAGE ────────────────────────────────────────────────────────────
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Keragaman</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* ── Toolbar ── */
        .kk-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        /* ── Tambah button — style sama seperti referensi ── */
        .btn-tambah {
            height: 44px;
            padding: 0 22px;
            border-radius: 12px;
            width: fit-content;
            background: #6f7f6a;
            color: #fff;
            text-decoration: none;
            font-family: 'Poppins', sans-serif;
            font-size: .86rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: .2s ease;
            white-space: nowrap;
        }

        .btn-tambah:hover {
            background: #5c6e57;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(111, 127, 106, .25);
        }

        /* ── Table img ── */
        .table-img-wrap {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            overflow: hidden;
            background: #eef4ec;
            border: 1px solid #dde5db;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .table-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .table-img-wrap i {
            font-size: 1.1rem;
            color: #b0c4ab;
        }

        /* ── Desc truncate ── */
        .desc-cell {
            max-width: 280px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            color: #888;
            display: block;
        }

        /* ── Action buttons — persis referensi ── */
        .aksi-wrap {
            display: flex;
            gap: 8px;
            align-items: center;
            justify-content: center;
        }

        .edit-btn,
        .detail-btn,
        .hapus-btn {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .9rem;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: .18s ease;
            flex-shrink: 0;
        }

        .edit-btn {
            background: #eef4ec;
            color: #5c7a58;
        }

        .edit-btn:hover {
            background: #d8edd2;
            color: #3a5e36;
            transform: translateY(-2px);
        }

        .detail-btn {
            background: #e8f4fc;
            color: #3d6a8c;
        }

        .detail-btn:hover {
            background: #d4ebfa;
            color: #2a5070;
            transform: translateY(-2px);
        }

        .hapus-btn {
            background: #fdecea;
            color: #c0392b;
        }

        .hapus-btn:hover {
            background: #fbd5d1;
            color: #a93226;
            transform: translateY(-2px);
        }

        /* ── Empty state ── */
        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            padding: 56px 20px;
            color: #b0c0ab;
        }

        .empty-state i {
            font-size: 2.8rem;
        }

        .empty-state p {
            font-size: .88rem;
            font-weight: 700;
            margin: 0;
            color: #8fa08a;
        }

        .empty-state small {
            font-size: .76rem;
        }

        /* ── Flash ── */
        .flash-msg {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 16px;
            border-radius: 13px;
            margin-bottom: 16px;
            font-size: .84rem;
            font-weight: 600;
        }

        .flash-success {
            background: #e8f5e3;
            color: #2e6b34;
            border: 1px solid #bddcb5;
        }

        .flash-error {
            background: #fdf0f0;
            color: #c0392b;
            border: 1px solid #f5c6c6;
        }

        /* ── Pagination ── */
        .pagination-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 20px 16px;
            border-top: 1px solid rgba(0, 0, 0, .05);
            flex-wrap: wrap;
            gap: 10px;
        }

        .pag-info {
            font-size: .78rem;
            color: #9aaa94;
            font-weight: 600;
        }

        .pag-btns {
            display: flex;
            gap: 5px;
            align-items: center;
        }

        .pag-btn {
            min-width: 36px;
            height: 36px;
            padding: 0 10px;
            border-radius: 10px;
            border: 1.5px solid #d8e2d5;
            background: #f8faf7;
            color: #4a5e46;
            font-family: 'Poppins', sans-serif;
            font-size: .8rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: .18s ease;
            cursor: pointer;
        }

        .pag-btn:hover:not(.disabled):not(.active) {
            background: #e6efe3;
            border-color: #9eb09a;
        }

        .pag-btn.active {
            background: #6f7f6a;
            border-color: #6f7f6a;
            color: #fff;
        }

        .pag-btn.disabled {
            opacity: .38;
            pointer-events: none;
        }

        .pag-dots {
            font-size: .82rem;
            color: #bbb;
            padding: 0 2px;
            line-height: 36px;
        }

        /* ── Table tweaks ── */
        .table th {
            font-size: .83rem;
        }

        .table td {
            vertical-align: middle;
        }

        .no-cell {
            color: #c0cabb;
            font-weight: 700;
            font-size: .82rem;
        }

        .nama-cell {
            font-weight: 700;
            color: #2a3a27;
        }

        .date-cell {
            font-size: .78rem;
            color: #9aaa94;
            font-weight: 600;
            white-space: nowrap;
        }
    </style>
</head>

<body class="admin-body">
    <div class="admin-layout">

        <!-- SIDEBAR -->
        <aside class="admin-sidebar">
            <a href="../index.php" class="admin-brand">
                <img src="../assets/image/logo.png" alt="">
            </a>
            <nav class="admin-nav">
                <a href="dashboard.php">
                    <i class="fa-solid fa-house"></i> Dashboard
                </a>
                <a class="active" href="kelola_konten.php">
                    <i class="fa-solid fa-pen-to-square"></i> Kelola Konten Budaya
                </a>
                <a href="kelola_provinsi.php">
                    <i class="fa-solid fa-map"></i> Kelola Provinsi
                </a>
                <a href="kelola_user.php">
                    <i class="fa-solid fa-user-group"></i> Kelola User
                </a>
                <a href="rating_saran.php">
                    <i class="fa-solid fa-comment-dots"></i> Rating & Saran
                </a>
                <div class="nav-sep"></div>
                <a href="../proses/proses_logout.php">
                    <i class="fa-solid fa-right-from-bracket"></i> Keluar
                </a>
            </nav>
        </aside>

        <!-- CONTENT -->
        <main class="admin-content">

            <!-- TOPBAR -->
            <div class="admin-topbar admin-topbar-split">
                <div class="topbar-left">
                    <a href="kelola_konten.php" class="btn-back">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div class="admin-title">Kelola Keragaman</div>
                </div>
                <?php require __DIR__ . '/inc/kunjungi_website.php'; ?>
            </div>

            <!-- FLASH -->
            <?php if ($flash): ?>
                <div class="flash-msg flash-<?= $flash['type'] ?>">
                    <i class="fa-solid fa-<?= $flash['type'] === 'success' ? 'circle-check' : 'circle-xmark' ?>"></i>
                    <?= htmlspecialchars($flash['msg']) ?>
                </div>
            <?php endif; ?>

            <!-- TOOLBAR: tombol tambah -->
            <div style="margin-bottom:18px;">
                <a href="tambah_keragaman.php" class="btn-tambah">
                    <i class="fa-solid fa-plus"></i> Tambah Keragaman
                </a>
            </div>

            <!-- TABLE -->
            <div class="table-panel">
                <div class="panel-body" style="padding:0;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th style="width:52px;">No</th>
                                <th style="width:68px;">Foto</th>
                                <th>Nama Keragaman</th>
                                <th>Deskripsi</th>
                                <th style="width:130px;">Tanggal Dibuat</th>
                                <th style="width:100px; text-align:center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php if (empty($list_keragaman)): ?>
                                <tr>
                                    <td colspan="6" style="padding:0;">
                                        <div class="empty-state">
                                            <i class="fa-solid fa-layer-group"></i>
                                            <p>Belum ada data keragaman</p>
                                            <small>Klik "Tambah Keragaman" untuk memulai</small>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>

                            <?php foreach ($list_keragaman as $i => $k): ?>
                                <tr>
                                    <td class="no-cell"><?= $offset + $i + 1 ?></td>

                                    <td>
                                        <div class="table-img-wrap">
                                            <?php if ($k['foto']): ?>
                                                <img src="../assets/image/<?= htmlspecialchars($k['foto']) ?>" alt="">
                                            <?php else: ?>
                                                <i class="fa-regular fa-image"></i>
                                            <?php endif; ?>
                                        </div>
                                    </td>

                                    <td class="nama-cell">
                                        <?= htmlspecialchars($k['nama']) ?>
                                    </td>

                                    <td>
                                        <span class="desc-cell"
                                            title="<?= htmlspecialchars($k['deskripsi'] ?? '') ?>">
                                            <?= htmlspecialchars($k['deskripsi'] ?: '—') ?>
                                        </span>
                                    </td>

                                    <td class="date-cell">
                                        <?= date('d M Y', strtotime($k['created_at'])) ?>
                                    </td>

                                    <td>
                                        <div class="aksi-wrap">
                                            <a href="detail_keragaman.php?id=<?= $k['id'] ?>"
                                                class="detail-btn" title="Detail">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                            <a href="edit_keragaman.php?id=<?= $k['id'] ?>"
                                                class="edit-btn" title="Edit">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>
                                            <button class="hapus-btn" title="Hapus"
                                                onclick="konfirmasiHapus(<?= $k['id'] ?>, '<?= htmlspecialchars(addslashes($k['nama'])) ?>')">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        </tbody>
                    </table>
                </div>

                <!-- PAGINATION -->
                <?php if ($total_page >= 1): ?>
                    <div class="pagination-wrap">
                        <span class="pag-info">
                            Halaman <?= $page ?> dari <?= $total_page ?>
                            &nbsp;·&nbsp; <?= number_format($total_row) ?> total data
                        </span>
                        <div class="pag-btns">
                            <?php
                            $qs = isset($_GET['q']) && $_GET['q'] !== '' ? '&q=' . urlencode($_GET['q']) : '';

                            // Prev
                            $dis = $page <= 1 ? 'disabled' : '';
                            echo "<a class='pag-btn $dis' href='?page=" . ($page - 1) . "$qs'><i class='fa-solid fa-chevron-left'></i></a>";

                            // Pages
                            $s = max(1, $page - 2);
                            $e = min($total_page, $page + 2);
                            if ($s > 1) {
                                echo "<a class='pag-btn' href='?page=1$qs'>1</a>";
                                if ($s > 2) echo "<span class='pag-dots'>…</span>";
                            }
                            for ($p = $s; $p <= $e; $p++) {
                                echo "<a class='pag-btn " . ($p === $page ? 'active' : '') . "' href='?page=$p$qs'>$p</a>";
                            }
                            if ($e < $total_page) {
                                if ($e < $total_page - 1) echo "<span class='pag-dots'>…</span>";
                                echo "<a class='pag-btn' href='?page=$total_page$qs'>$total_page</a>";
                            }

                            // Next
                            $dis = $page >= $total_page ? 'disabled' : '';
                            echo "<a class='pag-btn $dis' href='?page=" . ($page + 1) . "$qs'><i class='fa-solid fa-chevron-right'></i></a>";
                            ?>
                        </div>
                    </div>
                <?php endif; ?>

            </div><!-- /table-panel -->

        </main>
    </div>

    <!-- ── MODAL KONFIRMASI HAPUS ─────────────────────────────────────────────── -->
    <div id="modalHapus" style="
    display:none; position:fixed; inset:0; z-index:9999;
    background:rgba(0,0,0,.40); align-items:center; justify-content:center;">
        <div style="
        background:#fff; border-radius:22px; padding:36px 30px;
        width:min(400px,92vw); box-shadow:0 24px 70px rgba(0,0,0,.16);
        text-align:center; animation:popIn .22s ease;">
            <div style="
            width:64px; height:64px; border-radius:50%; background:#fdecea;
            display:flex; align-items:center; justify-content:center;
            margin:0 auto 18px; font-size:1.7rem; color:#c0392b;">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <h3 style="font-size:1.08rem; font-weight:800; color:#1f2e1f; margin-bottom:8px;">
                Hapus Keragaman?
            </h3>
            <p style="font-size:.84rem; color:#888; margin-bottom:26px; line-height:1.7;">
                Data <strong id="namaHapus" style="color:#333;"></strong> akan dihapus
                secara permanen.<br>Tindakan ini tidak dapat dibatalkan.
            </p>
            <div style="display:flex; gap:10px; justify-content:center;">
                <button onclick="tutupModal()" style="
                height:44px; padding:0 24px; border-radius:12px; border:none;
                background:#edf2eb; color:#4f5f4b;
                font-family:'Poppins',sans-serif; font-size:.84rem; font-weight:700;
                cursor:pointer; transition:.18s;">
                    Batal
                </button>
                <a id="linkHapus" href="#" style="
                height:44px; padding:0 24px; border-radius:12px;
                background:#c0392b; color:#fff;
                font-family:'Poppins',sans-serif; font-size:.84rem; font-weight:700;
                display:flex; align-items:center; gap:8px; text-decoration:none;
                transition:.18s;">
                    <i class="fa-solid fa-trash"></i> Ya, Hapus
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
            document.getElementById('linkHapus').href = '../proses/proses_hapus_keragaman.php?id=' + id;
            document.getElementById('modalHapus').style.display = 'flex';
        }

        function tutupModal() {
            document.getElementById('modalHapus').style.display = 'none';
        }
        document.getElementById('modalHapus').addEventListener('click', function(e) {
            if (e.target === this) tutupModal();
        });
    </script>
</body>

</html>