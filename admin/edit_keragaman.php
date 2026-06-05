<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

paksaLogin();
paksaAdmin();

// ── Ambil data ────────────────────────────────────────────────────────────────
$id = (int)($_GET['id'] ?? 0);

if (!$id) {
    header('Location: kelola_keragaman.php');
    exit;
}

$result = mysqli_query(
    $koneksi,
    "SELECT * FROM kategori_keragaman WHERE id = $id LIMIT 1"
);

$data = mysqli_fetch_assoc($result);

if (!$data) {
    header('Location: kelola_keragaman.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Keragaman — <?= htmlspecialchars($data['nama']) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .input-footer {
            display: flex;
            justify-content: flex-end;
            font-size: .72rem;
            color: #aab8a6;
            font-weight: 600;
            margin-top: 4px;
        }

        .input-footer.warn {
            color: #c0392b;
        }

        .tips-box {
            background: #f0f7ee;
            border: 1px solid #c9dfc5;
            border-radius: 12px;
            padding: 12px 14px;
            display: flex;
            gap: 10px;
            font-size: .78rem;
            color: #4a6e4c;
            line-height: 1.6;
        }

        .tips-box i {
            color: #6f7f6a;
            margin-top: 2px;
            flex-shrink: 0;
        }

        .input-wrap {
            position: relative;
        }

        .char-badge {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: .7rem;
            font-weight: 700;
            color: #aab8a6;
            pointer-events: none;
        }

        .form-group input[type="text"] {
            padding-right: 54px;
        }

        /* Foto existing */
        .foto-existing {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            background: #f6faf5;
            border: 1.5px solid #d6dfd3;
            border-radius: 14px;
            padding: 12px;
        }

        .foto-existing img {
            width: 80px;
            height: 80px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid #dde5db;
            flex-shrink: 0;
        }

        .foto-existing-info {
            flex: 1;
            min-width: 0;
        }

        .foto-existing-info span {
            display: block;
            font-size: .76rem;
            font-weight: 700;
            color: #4a6e4c;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .foto-existing-info small {
            font-size: .72rem;
            color: #8fa08a;
        }

        .foto-actions {
            display: flex;
            gap: 8px;
            margin-top: 8px;
        }

        .btn-ganti,
        .btn-hapus-foto {
            height: 30px;
            padding: 0 12px;
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: .74rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: .2s;
        }

        .btn-ganti {
            background: #e8f0e4;
            color: #4a6e4c;
        }

        .btn-ganti:hover {
            background: #d4e8cc;
        }

        .btn-hapus-foto {
            background: #fdf0f0;
            color: #c0392b;
        }

        .btn-hapus-foto:hover {
            background: #fddede;
        }

        /* badge edit mode */
        .edit-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #fff8e6;
            border: 1px solid #f0d89e;
            border-radius: 8px;
            padding: 4px 10px;
            font-size: .72rem;
            font-weight: 700;
            color: #8a6800;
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
                <a href="dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
                <a class="active" href="kelola_konten.php"><i class="fa-solid fa-pen-to-square"></i> Kelola Konten Budaya</a>
                <a href="kelola_provinsi.php"><i class="fa-solid fa-map"></i> Kelola Provinsi</a>
                <a href="kelola_user.php"><i class="fa-solid fa-user-group"></i> Kelola User</a>
                <a href="rating_saran.php">
                    <i class="fa-solid fa-comment-dots"></i> Rating & Saran
                </a>
                <div class="nav-sep"></div>
                <a href="../proses/proses_logout.php"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a>
            </nav>
        </aside>

        <!-- CONTENT -->
        <main class="admin-content">

            <!-- TOPBAR -->
            <div class="admin-topbar admin-topbar-split">
                <div class="topbar-left">
                    <a href="kelola_keragaman.php" class="btn-back">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div>
                        <div class="admin-title">Edit Keragaman</div>
                    </div>
                </div>
                <?php require __DIR__ . '/inc/kunjungi_website.php'; ?>
            </div>

            <form action="../proses/proses_edit_keragaman.php" method="POST"
                enctype="multipart/form-data" id="editForm">

                <input type="hidden" name="id" value="<?= $data['id'] ?>">
                <input type="hidden" name="hapus_foto" id="hapusFotoInput" value="0">
                <input type="hidden" name="foto_lama" value="<?= htmlspecialchars($data['foto'] ?? '') ?>">

                <div class="fk-grid">

                    <!-- KIRI -->
                    <div class="fk-col">

                        <!-- Informasi -->
                        <div class="fk-section">
                            <div class="fk-section-title">
                                <i class="fa-solid fa-layer-group"></i>
                                Informasi Keragaman
                            </div>

                            <!-- NAMA -->
                            <div class="form-group">
                                <label>Nama Keragaman <span class="req">*</span></label>
                                <div class="input-wrap">
                                    <input type="text" name="nama" id="namaInput"
                                        maxlength="100"
                                        value="<?= tampil_teks($data['nama']) ?>"
                                        required autocomplete="off">
                                    <span class="char-badge" id="namaBadge">
                                        <?= mb_strlen($data['nama']) ?>/100
                                    </span>
                                </div>
                            </div>

                            <div class="tips-box">
                                <i class="fa-solid fa-lightbulb"></i>
                                <span>Ubah nama hanya jika diperlukan. Pastikan nama tetap deskriptif dan mudah dicari.</span>
                            </div>
                        </div>

                        <!-- FOTO -->
                        <div class="fk-section">
                            <div class="fk-section-title">
                                <i class="fa-solid fa-image"></i>
                                Foto Keragaman
                                <span class="opt" style="margin-left:auto;">(opsional)</span>
                            </div>

                            <?php if ($data['foto']): ?>
                                <!-- Ada foto lama -->
                                <div id="fotoExisting">
                                    <div class="foto-existing">
                                        <img src="../assets/image/<?= htmlspecialchars($data['foto']) ?>"
                                            alt="Foto" id="fotoExistingImg">
                                        <div class="foto-existing-info">
                                            <span><?= htmlspecialchars($data['foto']) ?></span>
                                            <small>Foto saat ini</small>
                                            <div class="foto-actions">
                                                <button type="button" class="btn-ganti" onclick="gantiMode()">
                                                    <i class="fa-solid fa-arrows-rotate"></i> Ganti Foto
                                                </button>
                                                <button type="button" class="btn-hapus-foto" onclick="hapusFoto()">
                                                    <i class="fa-solid fa-trash"></i> Hapus
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Input ganti foto (hidden by default) -->
                                <div id="fotoGantiWrap" style="display:none;">
                                    <label class="file-drop" id="dropZone">
                                        <input type="file" name="foto" id="fotoInput" accept="image/*">
                                        <div class="file-drop-inner" id="dropInner">
                                            <i class="fa-solid fa-cloud-arrow-up"></i>
                                            <span>Pilih foto pengganti</span>
                                            <small>JPG, PNG, WEBP · maks 2 MB</small>
                                        </div>
                                    </label>
                                    <button type="button"
                                        onclick="batalGanti()"
                                        style="
                                    margin-top:8px; height:32px; padding:0 14px;
                                    background:#edf2eb; border:none; border-radius:9px;
                                    font-family:'Poppins',sans-serif; font-size:.76rem;
                                    font-weight:600; color:#4f5f4b; cursor:pointer;">
                                        <i class="fa-solid fa-xmark"></i> Batal Ganti
                                    </button>
                                </div>

                            <?php else: ?>
                                <!-- Tidak ada foto lama -->
                                <div class="form-group">
                                    <label class="file-drop" id="dropZone">
                                        <input type="file" name="foto" id="fotoInput" accept="image/*">
                                        <div class="file-drop-inner" id="dropInner">
                                            <i class="fa-solid fa-cloud-arrow-up"></i>
                                            <span>Klik untuk memilih foto</span>
                                            <small>JPG, PNG, WEBP · maks 2 MB</small>
                                        </div>
                                    </label>
                                </div>
                            <?php endif; ?>

                        </div>

                    </div>

                    <!-- KANAN -->
                    <div class="fk-col">
                        <div class="fk-section fk-section-full">
                            <div class="fk-section-title">
                                <i class="fa-solid fa-align-left"></i>
                                Deskripsi
                            </div>

                            <div class="form-group">
                                <label>Deskripsi Keragaman <span class="opt">(opsional)</span></label>
                                <textarea name="deskripsi" id="deskInput"
                                    rows="10" maxlength="1000"
                                    placeholder="Tuliskan deskripsi keragaman ini…"><?= tampil_teks($data['deskripsi'] ?? '') ?></textarea>
                                <div class="input-footer" id="deskFooter">
                                    <?= mb_strlen($data['deskripsi'] ?? '') ?> / 1000 karakter
                                </div>
                            </div>

                            <!-- Info dibuat -->
                            <div style="
                            background:#f8faf7; border:1px solid #dde5db; border-radius:12px;
                            padding:12px 14px; font-size:.76rem; color:#7a9074; line-height:1.8;">
                                <div><i class="fa-regular fa-calendar" style="width:16px;"></i>
                                    Dibuat: <strong><?= date('d F Y, H:i', strtotime($data['created_at'])) ?></strong>
                                </div>
                                <?php if (!empty($data['updated_at'])): ?>
                                    <div><i class="fa-regular fa-clock" style="width:16px;"></i>
                                        Diperbarui: <strong><?= date('d F Y, H:i', strtotime($data['updated_at'])) ?></strong>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- ACTION -->
                <div class="form-action">
                    <a href="kelola_keragaman.php" class="btn-batal">
                        <i class="fa-solid fa-xmark"></i> Batal
                    </a>
                    <button type="submit" class="btn-simpan" id="submitBtn">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                    </button>
                </div>

            </form>
        </main>
    </div>

    <script>
        // ── Char counter nama ─────────────────────────────────────────────────────────
        const namaInput = document.getElementById('namaInput');
        const namaBadge = document.getElementById('namaBadge');
        namaInput.addEventListener('input', function() {
            const n = this.value.length;
            namaBadge.textContent = n + '/100';
            namaBadge.style.color = n > 90 ? '#c0392b' : '#aab8a6';
        });

        // ── Char counter deskripsi ────────────────────────────────────────────────────
        const deskInput = document.getElementById('deskInput');
        const deskFooter = document.getElementById('deskFooter');
        deskInput.addEventListener('input', function() {
            const n = this.value.length;
            deskFooter.textContent = n + ' / 1000 karakter';
            deskFooter.className = 'input-footer' + (n > 950 ? ' warn' : '');
        });

        // ── Foto management ───────────────────────────────────────────────────────────
        function gantiMode() {
            document.getElementById('fotoExisting').style.display = 'none';
            document.getElementById('fotoGantiWrap').style.display = 'block';
        }

        function batalGanti() {
            document.getElementById('fotoExisting').style.display = 'block';
            document.getElementById('fotoGantiWrap').style.display = 'none';
            const fi = document.getElementById('fotoInput');
            if (fi) {
                fi.value = '';
            }
            // reset drop inner
            const di = document.getElementById('dropInner');
            if (di) di.innerHTML = `
        <i class="fa-solid fa-cloud-arrow-up"></i>
        <span>Pilih foto pengganti</span>
        <small>JPG, PNG, WEBP · maks 2 MB</small>`;
            const dz = document.getElementById('dropZone');
            if (dz) dz.classList.remove('has-file');
            document.getElementById('hapusFotoInput').value = '0';
        }

        function hapusFoto() {
            if (!confirm('Hapus foto keragaman ini?')) return;
            document.getElementById('hapusFotoInput').value = '1';
            document.getElementById('fotoExisting').style.display = 'none';
            // show upload area instead
            const wrap = document.getElementById('fotoGantiWrap');
            if (wrap) wrap.style.display = 'block';
        }

        // ── File drop ─────────────────────────────────────────────────────────────────
        function initDrop() {
            const fotoInput = document.getElementById('fotoInput');
            const dropZone = document.getElementById('dropZone');
            const dropInner = document.getElementById('dropInner');
            if (!fotoInput) return;

            fotoInput.addEventListener('change', previewFile);

            ['dragover', 'dragenter'].forEach(e => dropZone.addEventListener(e, ev => {
                ev.preventDefault();
                dropZone.classList.add('has-file');
            }));
            ['dragleave', 'dragend'].forEach(e => dropZone.addEventListener(e, () => {
                if (!fotoInput.files.length) dropZone.classList.remove('has-file');
            }));
            dropZone.addEventListener('drop', ev => {
                ev.preventDefault();
                const files = ev.dataTransfer.files;
                if (files.length && files[0].type.startsWith('image/')) {
                    const dt = new DataTransfer();
                    dt.items.add(files[0]);
                    fotoInput.files = dt.files;
                    previewFile();
                }
            });

            function previewFile() {
                const file = fotoInput.files[0];
                if (!file) return;
                const url = URL.createObjectURL(file);
                dropZone.classList.add('has-file');
                dropInner.innerHTML = `
            <img src="${url}" class="file-preview-img" alt="preview">
            <span class="file-preview-name">
                <i class="fa-solid fa-check" style="color:#6f7f6a;margin-right:4px;"></i>
                ${file.name}
            </span>`;
            }
        }
        initDrop();

        // ── Submit loading ────────────────────────────────────────────────────────────
        document.getElementById('editForm').addEventListener('submit', function() {
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan…';
        });
    </script>
</body>

</html>