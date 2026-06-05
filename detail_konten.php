<?php
require_once 'config/koneksi.php';
require_once 'config/session.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data konten + nama provinsi + nama kategori
$q = "SELECT k.*, p.nama AS nama_provinsi, p.foto_hero, pl.nama AS nama_pulau,
             kat.nama AS nama_kategori, kat.id AS kategori_id
      FROM konten_keragaman k
      JOIN provinsi p ON p.id = k.provinsi_id
      JOIN pulau pl ON pl.id = p.pulau_id
      JOIN kategori_keragaman kat ON kat.id = k.kategori_id
      WHERE k.id = $id LIMIT 1";
$r = mysqli_query($koneksi, $q);

if (mysqli_num_rows($r) === 0) {
    header("Location: index.php");
    exit;
}
$konten = mysqli_fetch_assoc($r);

// Cek apakah sudah difavoritkan
$sudah_favorit = false;
if (sudahLogin()) {
    $uid = (int)$_SESSION['user_id'];
    $cek = mysqli_query($koneksi, "SELECT id FROM favorit WHERE user_id=$uid AND konten_id=$id");
    $sudah_favorit = mysqli_num_rows($cek) > 0;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= tampil_teks($konten['nama']) ?> | Pustaka Nusa</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        .detail-container {
            padding: 40px 7%;
        }

        .detail-back-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            margin-bottom: 20px;
            border: 2px solid #5d7a5d;
            border-radius: 12px;
            background: #fff;
            color: #5d7a5d;
            font-size: 1.1rem;
            cursor: pointer;
            transition: background 0.2s, color 0.2s;
        }

        .detail-back-btn:hover {
            background: #c2d5c4;
            color: #264736;
        }

        .detail-judul {
            font-size: 1.5rem;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .detail-subjudul {
            font-size: 0.95rem;
            color: #666;
            font-weight: 600;
            margin-bottom: 30px;
        }

        .detail-atas {
            display: flex;
            gap: 40px;
            align-items: flex-start;
            margin-bottom: 40px;
        }

        .detail-foto-utama {
            width: 45%;
            flex-shrink: 0;
        }

        .detail-foto-utama img {
            width: 100%;
            border-radius: 15px;
            object-fit: cover;
            max-height: 350px;
        }

        .detail-konten-kanan {
            flex: 1;
        }

        .detail-section {
            margin-bottom: 30px;
        }

        .detail-section h3 {
            font-size: 1rem;
            font-weight: 800;
            text-transform: uppercase;
            border-bottom: 2px solid #c2d5c4;
            padding-bottom: 6px;
            margin-bottom: 12px;
            color: #1a1a1a;
        }

        .detail-section p {
            font-size: 0.9rem;
            line-height: 1.8;
            color: #444;
        }

        .detail-foto-kedua {
            text-align: center;
            margin: 30px 0;
        }

        .detail-foto-kedua img {
            width: 60%;
            border-radius: 15px;
            object-fit: cover;
            max-height: 350px;
        }

        .btn-favorit {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 35px;
            background-color: <?= $sudah_favorit ? '#c2d5c4' : '#fff' ?>;
            border: 2px solid #5d7a5d;
            border-radius: 25px;
            font-weight: 700;
            font-size: 0.9rem;
            color: #5d7a5d;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-favorit:hover:not(:disabled) {
            background-color: #c2d5c4;
        }

        .btn-favorit:disabled {
            opacity: 0.65;
            cursor: wait;
        }
    </style>
</head>

<body>

    <?php include 'components/navbar.php'; ?>

    <div class="detail-container">

        <button type="button"
            class="detail-back-btn"
            onclick="kembaliKeHalamanSebelumnya()"
            aria-label="Kembali">
            <i class="fas fa-arrow-left"></i>
        </button>

        <!-- JUDUL -->
        <div class="detail-judul"><?= tampil_teks($konten['nama']) ?> | <?= tampil_teks($konten['nama_provinsi']) ?></div>
        <div class="detail-subjudul">
            <?= tampil_teks(strtoupper($konten['nama_kategori'])) ?> |
            <?= tampil_teks(strtoupper($konten['nama_pulau'])) ?> |
            <?= tampil_teks(strtoupper($konten['nama_provinsi'])) ?>
        </div>

        <!-- FOTO UTAMA + PENGERTIAN -->
        <div class="detail-atas">
            <?php if (!empty($konten['foto_utama'])): ?>
                <div class="detail-foto-utama">
                    <img src="assets/image/<?= htmlspecialchars($konten['foto_utama']) ?>"
                        alt="<?= tampil_teks($konten['nama']) ?>"
                        onerror="this.src='assets/image/placeholder.png'">
                </div>
            <?php endif; ?>
            <div class="detail-konten-kanan">
                <?php if (!empty($konten['pengertian'])): ?>
                    <div class="detail-section">
                        <h3>Pengertian</h3>
                        <p><?= nl2br(tampil_teks($konten['pengertian'])) ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- SEJARAH -->
        <?php if (!empty($konten['sejarah'])): ?>
            <div class="detail-section">
                <h3>Sejarah</h3>
                <p><?= nl2br(tampil_teks($konten['sejarah'])) ?></p>
            </div>
        <?php endif; ?>

        <!-- MAKNA -->
        <?php if (!empty($konten['makna'])): ?>
            <div class="detail-section">
                <h3>Makna</h3>
                <p><?= nl2br(tampil_teks($konten['makna'])) ?></p>
            </div>
        <?php endif; ?>

        <!-- FUNGSI -->
        <?php if (!empty($konten['fungsi'])): ?>
            <div class="detail-section">
                <h3>Fungsi</h3>
                <p><?= nl2br(tampil_teks($konten['fungsi'])) ?></p>
            </div>
        <?php endif; ?>

        <!-- FOTO KEDUA -->
        <?php if (!empty($konten['foto_kedua'])): ?>
            <div class="detail-foto-kedua">
                <img src="assets/image/<?= htmlspecialchars($konten['foto_kedua']) ?>"
                    alt="<?= htmlspecialchars($konten['nama']) ?> - foto 2"
                    onerror="this.src='assets/image/placeholder.png'">
            </div>
        <?php endif; ?>

        <!-- TOMBOL FAVORIT -->
        <div style="text-align:center; margin: 20px 0 40px;">
            <?php if (sudahLogin()): ?>
                <button type="button"
                    id="btn-favorit"
                    class="btn-favorit"
                    data-konten-id="<?= (int)$id ?>"
                    data-favorit="<?= $sudah_favorit ? '1' : '0' ?>">
                    <?= $sudah_favorit ? '★ SUDAH DI FAVORIT' : '+ TAMBAHKAN KE FAVORIT' ?>
                </button>
            <?php else: ?>
                <a href="login.php" class="btn-favorit">+ TAMBAHKAN KE FAVORIT</a>
                <p style="font-size:0.8rem; color:#888; margin-top:8px;">
                    <a href="login.php" style="color:#5d7a5d;">Login</a> untuk menambahkan ke favorit
                </p>
            <?php endif; ?>
        </div>

    </div>

    <?php include 'components/footer.php'; ?>

    <script>
        function kembaliKeHalamanSebelumnya() {
            if (window.history.length > 1) {
                history.back();
                return;
            }

            window.location.href =
                'daftar_konten.php?provinsi_id=<?= (int)$konten['provinsi_id'] ?>&kategori_id=<?= (int)$konten['kategori_id'] ?>';
        }

        (function() {
            const btn = document.getElementById('btn-favorit');
            if (!btn) {
                return;
            }

            btn.addEventListener('click', async function() {
                const kontenId = btn.dataset.kontenId;
                const sudahFavorit = btn.dataset.favorit === '1';
                const aksi = sudahFavorit ? 'hapus' : 'tambah';

                btn.disabled = true;

                try {
                    const body = new FormData();
                    body.append('konten_id', kontenId);
                    body.append('aksi', aksi);

                    const res = await fetch('proses/proses_favorit.php', {
                        method: 'POST',
                        body,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        credentials: 'same-origin'
                    });

                    const data = await res.json();

                    if (!res.ok || !data.ok) {
                        throw new Error(data.error || 'Gagal memperbarui favorit');
                    }

                    btn.dataset.favorit = data.favorit ? '1' : '0';
                    btn.textContent = data.favorit
                        ? '★ SUDAH DI FAVORIT'
                        : '+ TAMBAHKAN KE FAVORIT';
                    btn.style.backgroundColor = data.favorit ? '#c2d5c4' : '#fff';
                } catch (err) {
                    alert(err.message || 'Terjadi kesalahan. Silakan coba lagi.');
                } finally {
                    btn.disabled = false;
                }
            });
        })();
    </script>

</body>

</html>