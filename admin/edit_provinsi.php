<?php

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

paksaLogin();
paksaAdmin();

// VALIDASI ID
if (!isset($_GET['id'])) {
    header('Location: kelola_provinsi.php');
    exit;
}

$id = (int) $_GET['id'];

// AMBIL DATA PROVINSI
$query = mysqli_query(
    $koneksi,
    "SELECT * FROM provinsi WHERE id = '$id'"
);

$provinsi = mysqli_fetch_assoc($query);

if (!$provinsi) {
    header('Location: kelola_provinsi.php');
    exit;
}

// AMBIL DATA PULAU
$list_pulau = mysqli_query(
    $koneksi,
    "SELECT id, nama FROM pulau ORDER BY nama ASC"
);

// ARRAY PULAU
$opts_pulau = [];

while ($p = mysqli_fetch_assoc($list_pulau)) {
    $opts_pulau[] = [
        'id' => $p['id'],
        'nama' => $p['nama']
    ];
}

// LABEL ACTIVE
$label_pulau = 'Pilih Pulau';

foreach ($opts_pulau as $o) {
    if ($o['id'] == $provinsi['pulau_id']) {
        $label_pulau = $o['nama'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Provinsi</title>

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

            <!-- TOPBAR -->
            <div class="admin-topbar admin-topbar-split">
                <div class="topbar-left">
                    <a href="kelola_provinsi.php" class="btn-back">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div class="admin-title">Edit Provinsi</div>
                </div>
                <?php require __DIR__ . '/inc/kunjungi_website.php'; ?>
            </div>

            <!-- FORM -->
            <form action="../proses/proses_edit_provinsi.php"
                method="POST"
                enctype="multipart/form-data"
                id="mainForm">

                <input type="hidden" name="id"
                    value="<?= $provinsi['id'] ?>">

                <!-- hidden pulau -->
                <input type="hidden"
                    name="pulau_id"
                    id="val_pulau"
                    value="<?= htmlspecialchars($provinsi['pulau_id']) ?>">

                <div class="fk-grid">

                    <!-- KOLOM KIRI -->
                    <div class="fk-col">

                        <!-- INFORMASI -->
                        <div class="fk-section">

                            <div class="fk-section-title">
                                <i class="fa-solid fa-circle-info"></i>
                                Informasi Provinsi
                            </div>

                            <!-- NAMA -->
                            <div class="form-group">

                                <label>
                                    Nama Provinsi
                                    <span class="req">*</span>
                                </label>

                                <input type="text"
                                    name="nama"
                                    required
                                    value="<?= tampil_teks($provinsi['nama']) ?>">

                            </div>

                            <!-- PULAU -->
                            <div class="form-group">

                                <label>
                                    Pulau
                                    <span class="req">*</span>
                                </label>

                                <div class="cstm-select cstm-form"
                                    data-target="val_pulau"
                                    data-required="true">

                                    <div class="cstm-trigger">

                                        <i class="fa-solid fa-island-tropical"
                                            style="color:#7a9074;font-size:.8rem;"></i>

                                        <span class="cstm-label">
                                            <?= htmlspecialchars($label_pulau) ?>
                                        </span>

                                        <i class="fa-solid fa-chevron-down cstm-arrow"></i>

                                    </div>

                                    <ul class="cstm-menu">

                                        <?php foreach ($opts_pulau as $o): ?>

                                            <li class="cstm-item <?= ($o['id'] == $provinsi['pulau_id']) ? 'selected' : '' ?>"
                                                data-value="<?= htmlspecialchars($o['id']) ?>">

                                                <i class="fa-solid fa-island-tropical"></i>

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
                                Foto Provinsi
                            </div>

                            <div class="form-group">

                                <label>Foto Hero Provinsi</label>

                                <?php if ($provinsi['foto']): ?>

                                    <div class="preview-current">

                                        <img src="../assets/image/<?= htmlspecialchars($provinsi['foto']) ?>"
                                            class="preview-img"
                                            alt="Foto Provinsi">

                                        <span class="preview-caption">
                                            Foto saat ini
                                        </span>

                                    </div>

                                <?php endif; ?>

                                <label class="file-drop"
                                    id="drop_foto">

                                    <input type="file"
                                        name="foto"
                                        accept="image/*"
                                        onchange="previewFile(this,'prev_foto','drop_foto')">

                                    <div class="file-drop-inner"
                                        id="prev_foto">

                                        <i class="fa-solid fa-arrow-up-from-bracket"></i>

                                        <span>Ganti foto (opsional)</span>

                                        <small>
                                            Biarkan kosong jika tidak ingin mengubah
                                        </small>

                                    </div>

                                </label>

                            </div>

                        </div>

                    </div>

                    <!-- KOLOM KANAN -->
                    <div class="fk-col">

                        <div class="fk-section fk-section-full">

                            <div class="fk-section-title">
                                <i class="fa-solid fa-align-left"></i>
                                Deskripsi Provinsi
                            </div>

                            <!-- DESKRIPSI -->
                            <div class="form-group">

                                <label>
                                    Deskripsi
                                    <span class="req">*</span>
                                </label>

                                <textarea name="deskripsi"
                                    rows="10"
                                    required><?= tampil_teks($provinsi['deskripsi']) ?></textarea>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- ACTION -->
                <div class="form-action">

                    <a href="kelola_provinsi.php"
                        class="btn-batal">

                        <i class="fa-solid fa-xmark"></i>
                        Batal

                    </a>

                    <button type="submit"
                        class="btn-simpan">

                        <i class="fa-solid fa-floppy-disk"></i>
                        Update Provinsi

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
                            sel.classList.remove('cstm-error');

                            arrow.style.transform = '';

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

            // VALIDASI
            document.getElementById('mainForm')
                .addEventListener('submit', function(e) {

                    let valid = true;

                    document.querySelectorAll('.cstm-select[data-required="true"]')
                        .forEach(function(sel) {

                            const val = document.getElementById(sel.dataset.target)
                                .value;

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

                document.getElementById(dropId)
                    .classList.add('has-file');

            };

            reader.readAsDataURL(file);

        }
    </script>

</body>

</html>