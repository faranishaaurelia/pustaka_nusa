<?php
require_once 'config/koneksi.php';
require_once 'config/session.php';

// =====================================================
// CEK LOGIN
// =====================================================
$belum_login = !sudahLogin();

// =====================================================
// JIKA SUDAH LOGIN
// AMBIL DATA FAVORIT
// =====================================================
$list_favorit = [];

if (!$belum_login) {

    $user_id = (int) $_SESSION['user_id'];

    $query = "SELECT k.*
            FROM favorit f
            JOIN konten_keragaman k
            ON k.id = f.konten_id
            WHERE f.user_id = $user_id
            ORDER BY f.id DESC";

    $result = mysqli_query($koneksi, $query);

    while ($row = mysqli_fetch_assoc($result)) {
        $list_favorit[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Pustaka Nusa - Favorit</title>

    <link rel="stylesheet"
        href="assets/css/style.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            background: #ffffff;
        }

        /* ================= TITLE ================= */
        .favorit-title {
            padding: 55px 7% 20px;
            text-align: center;
        }

        .favorit-title h2 {
            font-size: 2.2rem;
            font-weight: 800;
            color: #1f2d24;
            line-height: 1.1;
            letter-spacing: -1px;
        }

        /* ================= EMPTY STATE ================= */
        .empty-favorit-box {
            width: 100%;
            max-width: 560px;

            margin: 20px auto 80px;

            background: #ffffff;

            border: 1px solid #dfeee4;

            border-radius: 24px;

            padding: 50px 35px;

            text-align: center;

            box-shadow:
                0 4px 12px rgba(0, 0, 0, .04),
                0 12px 30px rgba(0, 0, 0, .05);
        }

        .empty-icon {
            width: 90px;
            height: 90px;

            margin: 0 auto 22px;

            border-radius: 50%;

            background: #eef8f1;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 2rem;
            color: #5f9f7f;
        }

        .empty-favorit-box h3 {
            font-size: 1.35rem;
            color: #1f2d24;
            margin-bottom: 12px;
            font-weight: 700;
        }

        .empty-desc {
            font-size: .92rem;
            line-height: 1.7;
            color: #6f7d74;
            margin-bottom: 28px;
        }

        .btn-green {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            padding: 13px 22px;

            border-radius: 15px;

            background: #5f9f7f;

            color: white;

            font-size: .9rem;
            font-weight: 700;

            text-decoration: none;

            transition: .2s;
        }

        .btn-green:hover {
            background: #4f8a6d;
            transform: translateY(-2px);
        }

        /* ================= GRID & CARD (selaras dengan cari.php) ================= */
        .favorit-wrapper {
            padding: 20px 7% 70px;
        }

        .favorit-wrapper .grid-container {
            display: grid;
            grid-template-columns: repeat(4, minmax(180px, 1fr));
            gap: 20px;
            padding: 0;
            margin: 0;
            overflow: visible;
        }

        .favorit-wrapper .grid-container .card {
            height: auto;
            min-height: 0;
        }

        .favorit-wrapper .grid-container .card img {
            flex-shrink: 0;
        }

        .favorit-wrapper .grid-container .card a {
            display: inline-block;
            margin: 8px auto 5px;
            font-size: 0.75rem;
            color: #5d7a5d;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid #5d7a5d;
            padding: 4px 12px;
            border-radius: 15px;
        }

        /* ================= RESPONSIVE ================= */
        @media (max-width: 1000px) {
            .favorit-wrapper .grid-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .favorit-title h2 {
                font-size: 1.8rem;
            }
        }

        @media (max-width: 600px) {
            .favorit-wrapper .grid-container {
                grid-template-columns: 1fr;
            }

            .empty-favorit-box {
                padding: 40px 22px;
            }
        }
    </style>

</head>

<body>

    <?php include 'components/navbar.php'; ?>

    <!-- JUDUL -->
    <div class="favorit-title">
        <h2>KONTEN<br>FAVORITMU</h2>
    </div>

    <!-- JIKA BELUM LOGIN -->
    <?php if ($belum_login): ?>

        <div class="empty-favorit-box">

            <div class="empty-icon">
                <i class="fas fa-user-lock"></i>
            </div>

            <h3>Masuk Untuk Melihat Favorit</h3>

            <p class="empty-desc">
                Login terlebih dahulu untuk menyimpan dan
                melihat daftar konten budaya favoritmu.
            </p>

            <a href="login.php" class="btn-green">
                <i class="fas fa-right-to-bracket"></i>
                Masuk / Daftar
            </a>

        </div>

    <?php else: ?>

        <div class="favorit-wrapper">

            <?php if (empty($list_favorit)): ?>

                <div class="empty-favorit-box">

                    <div class="empty-icon">
                        <i class="fas fa-heart"></i>
                    </div>

                    <h3>Belum Ada Konten Favorit</h3>

                    <p class="empty-desc">
                        Kamu belum menyimpan konten budaya apa pun.
                        Yuk jelajahi budaya Nusantara dan simpan
                        konten favoritmu di sini.
                    </p>

                    <a href="index.php" class="btn-green">
                        <i class="fas fa-compass"></i>
                        Jelajahi Konten
                    </a>

                </div>

            <?php else: ?>

                <div class="grid-container">

                    <?php foreach ($list_favorit as $fav): ?>

                        <div class="card">

                            <img src="assets/image/<?= htmlspecialchars($fav['foto_utama'] ?? 'placeholder.png') ?>"
                                alt="<?= htmlspecialchars($fav['nama']) ?>"
                                onerror="this.src='assets/image/placeholder.png'">

                            <h3>
                                <?= tampil_teks(strtoupper($fav['nama'])) ?>
                            </h3>

                            <a href="detail_konten.php?id=<?= (int)$fav['id'] ?>">
                                Lihat Penjelasan Lengkap
                            </a>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </div>

    <?php endif; ?>

    <?php include 'components/footer.php'; ?>

    <script src="assets/js/main.js"></script>

</body>

</html>