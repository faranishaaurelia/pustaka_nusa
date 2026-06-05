<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

paksaLogin();
paksaAdmin();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Keragaman</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* ── char counter ── */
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

        /* ── tips box ── */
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

        /* ── name input counter ── */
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
                        <div class="admin-title">Tambah Keragaman</div>
                        <div style="font-size:.76rem; color:#8fa08a; font-weight:500; margin-top:1px;">
                            Isi detail kategori keragaman budaya baru
                        </div>
                    </div>
                </div>
                <?php require __DIR__ . '/inc/kunjungi_website.php'; ?>
            </div>

            <?php if (!empty($_SESSION['error'])): ?>
                <div style="margin-bottom:18px;padding:12px 16px;border-radius:12px;background:#fff5f5;border:1px solid #e74c3c;color:#c0392b;font-size:.88rem;font-weight:600;">
                    <?= htmlspecialchars($_SESSION['error']) ?>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <form action="../proses/proses_tambah_keragaman.php" method="POST"
                enctype="multipart/form-data" id="mainForm">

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
                                        placeholder="cth. Tarian Daerah, Rumah Adat …"
                                        required autocomplete="off">
                                    <span class="char-badge" id="namaBadge">0/100</span>
                                </div>
                            </div>

                            <!-- TIPS -->
                            <div class="tips-box">
                                <i class="fa-solid fa-lightbulb"></i>
                                <span>
                                    Gunakan nama yang jelas dan deskriptif agar mudah
                                    ditemukan. Contoh: <em>Tari Kecak</em>, <em>Batik Megamendung</em>,
                                    <em>Rumah Gadang</em>.
                                </span>
                            </div>
                        </div>

                        <!-- FOTO -->
                        <div class="fk-section">
                            <div class="fk-section-title">
                                <i class="fa-solid fa-image"></i>
                                Foto Keragaman <span class="req">*</span>
                            </div>

                            <div class="form-group">
                                <label class="file-drop" id="dropZone">
                                    <input type="file" name="foto" id="fotoInput" accept="image/*" required>
                                    <div class="file-drop-inner" id="dropInner">
                                        <i class="fa-solid fa-cloud-arrow-up"></i>
                                        <span>Klik untuk memilih foto</span>
                                        <small>JPG, PNG, WEBP · maks 2 MB</small>
                                    </div>
                                </label>
                            </div>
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
                                    placeholder="Tuliskan deskripsi singkat mengenai keragaman ini, termasuk asal daerah, sejarah singkat, dan keunikannya…"></textarea>
                                <div class="input-footer" id="deskFooter">0 / 1000 karakter</div>
                            </div>

                            <!-- Tips deskripsi -->
                            <div class="tips-box">
                                <i class="fa-solid fa-circle-info"></i>
                                <span>
                                    Deskripsi yang baik mencakup: asal daerah, ciri khas,
                                    fungsi budaya, dan fakta menarik. Minimal 50 karakter
                                    disarankan.
                                </span>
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
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Keragaman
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

        // ── File drop area ────────────────────────────────────────────────────────────
        const fotoInput = document.getElementById('fotoInput');
        const dropZone = document.getElementById('dropZone');
        const dropInner = document.getElementById('dropInner');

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

        // ── Submit loading state ──────────────────────────────────────────────────────
        document.getElementById('mainForm').addEventListener('submit', function() {
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan…';
        });
    </script>
</body>

</html>