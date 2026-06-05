<?php

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

paksaLogin();
paksaAdmin();

// VALIDASI ID
if (!isset($_GET['id'])) {
    header('Location: kelola_konten.php');
    exit;
}

$id = $_GET['id'];

// AMBIL DATA KONTEN
$query = mysqli_query(
    $koneksi,
    "SELECT * FROM konten_keragaman WHERE id = '$id'"
);

$konten = mysqli_fetch_assoc($query);

if (!$konten) {
    header('Location: kelola_konten.php');
    exit;
}

// DROPDOWN
$list_kategori = mysqli_query(
    $koneksi,
    "SELECT id, nama FROM kategori_keragaman ORDER BY nama ASC"
);

$list_provinsi = mysqli_query(
    $koneksi,
    "SELECT id, nama FROM provinsi ORDER BY nama ASC"
);

// Kumpulkan ke array
$opts_kategori = [];
while ($k = mysqli_fetch_assoc($list_kategori)) {
    $opts_kategori[] = ['id' => $k['id'], 'nama' => $k['nama']];
}

$opts_provinsi = [];
while ($p = mysqli_fetch_assoc($list_provinsi)) {
    $opts_provinsi[] = ['id' => $p['id'], 'nama' => $p['nama']];
}

// Cari label aktif
$label_kategori = 'Pilih Kategori';
foreach ($opts_kategori as $o) {
    if ($o['id'] == $konten['kategori_id']) {
        $label_kategori = $o['nama'];
    }
}

$label_provinsi = 'Pilih Provinsi';
foreach ($opts_provinsi as $o) {
    if ($o['id'] == $konten['provinsi_id']) {
        $label_provinsi = $o['nama'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Konten</title>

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
                <img src="../assets/image/logo.png" alt="">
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

            <!-- TOPBAR -->
            <div class="admin-topbar admin-topbar-split">
                <div class="topbar-left">
                    <a href="kelola_konten.php" class="btn-back">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div class="admin-title">Edit Konten Budaya</div>
                </div>
                <?php require __DIR__ . '/inc/kunjungi_website.php'; ?>
            </div>

            <form action="../proses/proses_edit_konten.php"
                method="POST"
                enctype="multipart/form-data"
                id="mainForm">

                <input type="hidden" name="id" value="<?= $konten['id'] ?>">

                <!-- Hidden inputs untuk custom dropdown -->
                <input type="hidden" name="kategori_id" id="val_kategori"
                    value="<?= htmlspecialchars($konten['kategori_id']) ?>">
                <input type="hidden" name="provinsi_id" id="val_provinsi"
                    value="<?= htmlspecialchars($konten['provinsi_id']) ?>">

                <div class="fk-grid">

                    <!-- ========================
                         KOLOM KIRI
                    ========================= -->
                    <div class="fk-col">

                        <div class="fk-section">
                            <div class="fk-section-title">
                                <i class="fa-solid fa-circle-info"></i>
                                Informasi Utama
                            </div>

                            <!-- NAMA -->
                            <div class="form-group">
                                <label>Nama Konten <span class="req">*</span></label>
                                <input type="text"
                                    name="nama"
                                    value="<?= tampil_teks($konten['nama']) ?>"
                                    required>
                            </div>

                            <!-- KATEGORI -->
                            <div class="form-group">
                                <label>Kategori <span class="req">*</span></label>
                                <div class="cstm-select cstm-form" data-target="val_kategori" data-required="true">
                                    <div class="cstm-trigger">
                                        <i class="fa-solid fa-tag" style="color:#7a9074;font-size:.8rem;"></i>
                                        <span class="cstm-label"><?= htmlspecialchars($label_kategori) ?></span>
                                        <i class="fa-solid fa-chevron-down cstm-arrow"></i>
                                    </div>
                                    <ul class="cstm-menu">
                                        <?php foreach ($opts_kategori as $o): ?>
                                            <li class="cstm-item <?= ($o['id'] == $konten['kategori_id']) ? 'selected' : '' ?>"
                                                data-value="<?= htmlspecialchars($o['id']) ?>">
                                                <i class="fa-solid fa-tag"></i>
                                                <?= htmlspecialchars($o['nama']) ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>

                            <!-- PROVINSI -->
                            <div class="form-group">
                                <label>Provinsi <span class="req">*</span></label>
                                <div class="cstm-select cstm-form" data-target="val_provinsi" data-required="true">
                                    <div class="cstm-trigger">
                                        <i class="fa-solid fa-location-dot" style="color:#7a9074;font-size:.8rem;"></i>
                                        <span class="cstm-label"><?= htmlspecialchars($label_provinsi) ?></span>
                                        <i class="fa-solid fa-chevron-down cstm-arrow"></i>
                                    </div>
                                    <ul class="cstm-menu">
                                        <?php foreach ($opts_provinsi as $o): ?>
                                            <li class="cstm-item <?= ($o['id'] == $konten['provinsi_id']) ? 'selected' : '' ?>"
                                                data-value="<?= htmlspecialchars($o['id']) ?>">
                                                <i class="fa-solid fa-location-dot"></i>
                                                <?= htmlspecialchars($o['nama']) ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>

                        </div>

                        <!-- FOTO -->
                        <div class="fk-section">
                            <div class="fk-section-title">
                                <i class="fa-solid fa-image"></i>
                                Foto
                            </div>

                            <!-- FOTO UTAMA -->
                            <div class="form-group">
                                <label>Foto Utama</label>
                                <?php if ($konten['foto_utama']): ?>
                                    <div class="preview-current">
                                        <img src="../assets/image/<?= htmlspecialchars($konten['foto_utama']) ?>"
                                            class="preview-img" alt="Foto Utama">
                                        <span class="preview-caption">Foto saat ini</span>
                                    </div>
                                <?php endif; ?>
                                <label class="file-drop" id="drop_utama">
                                    <input type="file" name="foto_utama" accept="image/*"
                                        onchange="previewFile(this,'prev_utama','drop_utama')">
                                    <div class="file-drop-inner" id="prev_utama">
                                        <i class="fa-solid fa-arrow-up-from-bracket"></i>
                                        <span>Ganti foto (opsional)</span>
                                        <small>Biarkan kosong jika tidak ingin mengubah</small>
                                    </div>
                                </label>
                            </div>

                            <!-- FOTO KEDUA -->
                            <div class="form-group">
                                <label>Foto Kedua</label>
                                <?php if ($konten['foto_kedua']): ?>
                                    <div class="preview-current">
                                        <img src="../assets/image/<?= htmlspecialchars($konten['foto_kedua']) ?>"
                                            class="preview-img" alt="Foto Kedua">
                                        <span class="preview-caption">Foto saat ini</span>
                                    </div>
                                <?php endif; ?>
                                <label class="file-drop" id="drop_kedua">
                                    <input type="file" name="foto_kedua" accept="image/*"
                                        onchange="previewFile(this,'prev_kedua','drop_kedua')">
                                    <div class="file-drop-inner" id="prev_kedua">
                                        <i class="fa-solid fa-arrow-up-from-bracket"></i>
                                        <span>Ganti foto (opsional)</span>
                                        <small>Biarkan kosong jika tidak ingin mengubah</small>
                                    </div>
                                </label>
                            </div>

                        </div>

                    </div>

                    <!-- ========================
                         KOLOM KANAN
                    ========================= -->
                    <div class="fk-col">

                        <div class="fk-section fk-section-full">
                            <div class="fk-section-title">
                                <i class="fa-solid fa-align-left"></i>
                                Deskripsi Konten
                            </div>

                            <div class="form-group">
                                <label>Pengertian <span class="req">*</span></label>
                                <textarea name="pengertian" rows="4" required><?= tampil_teks($konten['pengertian']) ?></textarea>
                            </div>

                            <div class="form-group">
                                <label>Sejarah</label>
                                <textarea name="sejarah" rows="4"><?= tampil_teks($konten['sejarah']) ?></textarea>
                            </div>

                            <div class="form-group">
                                <label>Makna</label>
                                <textarea name="makna" rows="4"><?= tampil_teks($konten['makna']) ?></textarea>
                            </div>

                            <div class="form-group">
                                <label>Fungsi</label>
                                <textarea name="fungsi" rows="4"><?= tampil_teks($konten['fungsi']) ?></textarea>
                            </div>

                        </div>

                    </div>

                </div>

                <!-- ACTIONS -->
                <div class="form-action">
                    <a href="kelola_konten.php" class="btn-batal">
                        <i class="fa-solid fa-xmark"></i> Batal
                    </a>
                    <button type="submit" class="btn-simpan">
                        <i class="fa-solid fa-floppy-disk"></i> Update Konten
                    </button>
                </div>

            </form>

        </main>

    </div>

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

                trigger.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const isOpen = sel.classList.contains('open');
                    document.querySelectorAll('.cstm-select.open').forEach(function(s) {
                        s.classList.remove('open');
                        s.querySelector('.cstm-arrow').style.transform = '';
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
                        menu.querySelectorAll('.cstm-item').forEach(function(i) {
                            i.classList.remove('selected');
                        });
                        item.classList.add('selected');
                        sel.classList.remove('open');
                        sel.classList.remove('cstm-error');
                        arrow.style.transform = '';
                    });
                });
            });

            document.addEventListener('click', function() {
                document.querySelectorAll('.cstm-select.open').forEach(function(s) {
                    s.classList.remove('open');
                    s.querySelector('.cstm-arrow').style.transform = '';
                });
            });

            // Validasi dropdown wajib
            document.getElementById('mainForm').addEventListener('submit', function(e) {
                let valid = true;
                document.querySelectorAll('.cstm-select[data-required="true"]').forEach(function(sel) {
                    const val = document.getElementById(sel.dataset.target).value;
                    if (!val) {
                        sel.classList.add('cstm-error');
                        valid = false;
                    }
                });
                if (!valid) e.preventDefault();
            });
        })();

        // =====================================================
        // PREVIEW FOTO
        // =====================================================
        function previewFile(input, prevId, dropId) {
            const file = input.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function(e) {
                const inner = document.getElementById(prevId);
                inner.innerHTML =
                    '<img src="' + e.target.result + '" class="file-preview-img" alt="preview">' +
                    '<span class="file-preview-name">' + file.name + '</span>';
                document.getElementById(dropId).classList.add('has-file');
            };
            reader.readAsDataURL(file);
        }
    </script>

</body>

</html>