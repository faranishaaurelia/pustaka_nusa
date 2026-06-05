<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';

paksaLogin();
paksaAdmin();

// ── Ambil data ─────────────────────────────────────────────
$id = (int)($_GET['id'] ?? 0);

if (!$id) {
    header('Location: kelola_pulau.php');
    exit;
}

$result = mysqli_query(
    $koneksi,
    "SELECT * FROM pulau WHERE id = $id LIMIT 1"
);

$data = mysqli_fetch_assoc($result);

if (!$data) {
    header('Location: kelola_pulau.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pulau — <?= htmlspecialchars($data['nama']) ?></title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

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

                    <a href="kelola_pulau.php" class="btn-back">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>

                    <div>
                        <div class="admin-title">Edit Pulau</div>
                    </div>

                </div>

                <?php require __DIR__ . '/inc/kunjungi_website.php'; ?>

            </div>

            <form action="../proses/proses_edit_pulau.php"
                method="POST"
                id="editForm">

                <input type="hidden" name="id" value="<?= $data['id'] ?>">

                <div class="fk-grid">

                    <!-- KIRI -->
                    <div class="fk-col">

                        <!-- INFORMASI -->
                        <div class="fk-section">

                            <div class="fk-section-title">
                                <i class="fa-solid fa-island-tropical"></i>
                                Informasi Pulau
                            </div>

                            <!-- NAMA -->
                            <div class="form-group">

                                <label>Nama Pulau <span class="req">*</span></label>

                                <div class="input-wrap">

                                    <input type="text"
                                        name="nama"
                                        id="namaInput"
                                        maxlength="100"
                                        value="<?= htmlspecialchars($data['nama']) ?>"
                                        required
                                        autocomplete="off">

                                    <span class="char-badge" id="namaBadge">
                                        <?= mb_strlen($data['nama']) ?>/100
                                    </span>

                                </div>

                            </div>

                            <!-- URUTAN -->
                            <div class="form-group">

                                <label>Urutan Tampil <span class="opt">(opsional)</span></label>

                                <input type="number"
                                    name="urutan"
                                    min="1"
                                    max="999"
                                    value="<?= (int)$data['urutan'] ?>"
                                    placeholder="Contoh: 1">

                            </div>

                            <!-- TIPS -->
                            <div class="tips-box">

                                <i class="fa-solid fa-lightbulb"></i>

                                <span>
                                    Urutan lebih kecil akan tampil lebih dulu
                                    di halaman utama website.
                                </span>

                            </div>

                        </div>

                    </div>

                    <!-- KANAN -->
                    <div class="fk-col">

                        <div class="fk-section fk-section-full">

                            <div class="fk-section-title">
                                <i class="fa-solid fa-circle-info"></i>
                                Informasi Data
                            </div>

                            <div style="
                                background:#f8faf7;
                                border:1px solid #dde5db;
                                border-radius:12px;
                                padding:12px 14px;
                                font-size:.76rem;
                                color:#7a9074;
                                line-height:1.8;">

                                <div>
                                    <i class="fa-regular fa-calendar" style="width:16px;"></i>
                                    Dibuat:
                                    <strong>
                                        <?= date('d F Y, H:i', strtotime($data['created_at'])) ?>
                                    </strong>
                                </div>

                                <?php if (!empty($data['updated_at'])): ?>

                                    <div>
                                        <i class="fa-regular fa-clock" style="width:16px;"></i>
                                        Diperbarui:
                                        <strong>
                                            <?= date('d F Y, H:i', strtotime($data['updated_at'])) ?>
                                        </strong>
                                    </div>

                                <?php endif; ?>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- ACTION -->
                <div class="form-action">

                    <a href="kelola_pulau.php" class="btn-batal">
                        <i class="fa-solid fa-xmark"></i>
                        Batal
                    </a>

                    <button type="submit"
                        class="btn-simpan"
                        id="submitBtn">

                        <i class="fa-solid fa-floppy-disk"></i>
                        Simpan Perubahan

                    </button>

                </div>

            </form>

        </main>

    </div>

    <script>
        // ── Counter nama ─────────────────────────────
        const namaInput = document.getElementById('namaInput');
        const namaBadge = document.getElementById('namaBadge');

        namaInput.addEventListener('input', function() {

            const n = this.value.length;

            namaBadge.textContent = n + '/100';

            namaBadge.style.color =
                n > 90 ? '#c0392b' : '#aab8a6';

        });

        // ── Submit loading ───────────────────────────
        document.getElementById('editForm')
            .addEventListener('submit', function() {

                const btn =
                    document.getElementById('submitBtn');

                btn.disabled = true;

                btn.innerHTML =
                    '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan…';

            });
    </script>

</body>

</html>