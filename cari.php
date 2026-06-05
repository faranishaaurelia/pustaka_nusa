<?php
require_once 'config/koneksi.php';
require_once 'config/session.php';

$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
$hasil_konten = [];
$hasil_provinsi = [];
$total_hasil = 0;
$pesan_info = '';

/**
 * Cek apakah teks mengandung kata kunci sebagai kata utuh (bukan di tengah kata lain).
 * Contoh: "tari" cocok di "Tari Topeng", tidak cocok di "pertunjukan".
 */
function cocok_kata_kunci(string $keyword, ?string $teks): bool
{
    if ($teks === null || trim($teks) === '') {
        return false;
    }

    $keyword = trim($keyword);
    if ($keyword === '') {
        return false;
    }

    $pattern = '/(?<![\p{L}])' . preg_quote($keyword, '/') . '(?![\p{L}])/iu';

    return (bool) preg_match($pattern, $teks);
}

/**
 * Cocok jika salah satu kolom teks mengandung kata kunci.
 *
 * @param list<string> $kolom
 */
function cocok_di_salah_satu_kolom(string $keyword, array $row, array $kolom): bool
{
    foreach ($kolom as $nama_kolom) {
        if (cocok_kata_kunci($keyword, $row[$nama_kolom] ?? '')) {
            return true;
        }
    }

    return false;
}

if ($keyword !== '') {

    $panjang_keyword = function_exists('mb_strlen')
        ? mb_strlen($keyword, 'UTF-8')
        : strlen($keyword);

    if ($panjang_keyword < 2) {
        $pesan_info = 'Ketik minimal 2 karakter untuk mencari.';
    } else {

        $like = '%' . $keyword . '%';

        $sql = "
            SELECT
                k.*,
                p.nama AS nama_provinsi,
                kat.nama AS nama_kategori,
                pl.nama AS nama_pulau
            FROM konten_keragaman k
            INNER JOIN provinsi p ON p.id = k.provinsi_id
            INNER JOIN kategori_keragaman kat ON kat.id = k.kategori_id
            INNER JOIN pulau pl ON pl.id = p.pulau_id
            WHERE (
                k.nama LIKE ?
                OR k.pengertian LIKE ?
                OR k.sejarah LIKE ?
                OR k.makna LIKE ?
                OR k.fungsi LIKE ?
            )
            ORDER BY k.nama ASC
        ";

        $stmt = mysqli_prepare($koneksi, $sql);

        if ($stmt) {
            $params = array_fill(0, 5, $like);
            $types = str_repeat('s', 5);
            mysqli_stmt_bind_param($stmt, $types, ...$params);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            while ($row = mysqli_fetch_assoc($result)) {
                if (cocok_di_salah_satu_kolom($keyword, $row, [
                    'nama',
                    'pengertian',
                    'sejarah',
                    'makna',
                    'fungsi',
                ])) {
                    $hasil_konten[] = $row;
                }
            }

            mysqli_stmt_close($stmt);
        }

        $sqlProvinsi = "
            SELECT p.*
            FROM provinsi p
            WHERE p.nama LIKE ?
            ORDER BY p.nama ASC
        ";

        $stmtProv = mysqli_prepare($koneksi, $sqlProvinsi);

        if ($stmtProv) {
            mysqli_stmt_bind_param($stmtProv, 's', $like);
            mysqli_stmt_execute($stmtProv);
            $resultProv = mysqli_stmt_get_result($stmtProv);

            while ($row = mysqli_fetch_assoc($resultProv)) {
                if (cocok_kata_kunci($keyword, $row['nama'] ?? '')) {
                    $hasil_provinsi[] = $row;
                }
            }

            mysqli_stmt_close($stmtProv);
        }
    }
}

$total_hasil = count($hasil_konten) + count($hasil_provinsi);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pencarian | Pustaka Nusa</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        body {
            background: #fff;
        }

        .search-page {
            padding: 50px 7% 70px;
        }

        .search-title {
            text-align: center;
            margin-bottom: 40px;
        }

        .search-title h2 {
            font-size: 2rem;
            font-weight: 800;
            color: #264736;
            margin-bottom: 10px;
        }

        .search-title p {
            color: #6c7d74;
            font-size: .95rem;
        }

        .search-box-page {
            max-width: 650px;
            margin: 0 auto 50px;
        }

        .search-form {
            display: flex;
            gap: 12px;
        }

        .search-input {
            flex: 1;
            position: relative;
        }

        .search-input i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #8ba295;
        }

        .search-input input {
            width: 100%;
            height: 54px;
            border-radius: 18px;
            border: 1.5px solid #dce9e1;
            padding: 0 18px 0 48px;
            font-size: .95rem;
            outline: none;
        }

        .search-input input:focus {
            border-color: #5f9f7f;
        }

        .btn-search {
            width: 58px;
            border: none;
            border-radius: 18px;
            background: #5f9f7f;
            color: white;
            cursor: pointer;
            font-size: 1rem;
        }

        .hasil-info {
            margin-bottom: 25px;
            font-size: .95rem;
            color: #666;
            text-align: center;
        }

        .search-page .grid-container {
            display: grid;
            grid-template-columns: repeat(4, minmax(180px, 1fr));
            gap: 20px;
            padding: 0;
            overflow: visible;
        }

        .search-page .grid-container .card {
            height: auto;
            min-height: 0;
        }

        .search-page .grid-container .card img {
            flex-shrink: 0;
        }

        .search-page .grid-container .card a {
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

        .search-section-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #264736;
            margin: 0 0 18px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .search-section {
            margin-bottom: 40px;
        }

        .search-page .grid-provinsi {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
            padding: 0;
            margin: 0 0 10px;
        }

        @media(max-width:1000px) {
            .search-page .grid-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width:600px) {
            .search-page .grid-container {
                grid-template-columns: 1fr;
            }
        }
    </style>

</head>

<body>

    <?php include 'components/navbar.php'; ?>

    <div class="search-page">

        <div class="search-title">
            <h2>HASIL PENCARIAN</h2>
            <p>Cari berbagai informasi budaya Nusantara</p>
        </div>

        <div class="search-box-page">

            <form action="cari.php" method="GET" class="search-form">

                <div class="search-input">
                    <i class="fas fa-search"></i>

                    <input type="text"
                        name="q"
                        placeholder="Cari konten..."
                        value="<?= htmlspecialchars($keyword) ?>"
                        minlength="2"
                        required>
                </div>

                <button type="submit" class="btn-search" aria-label="Cari">
                    <i class="fas fa-search"></i>
                </button>

            </form>

        </div>

        <div class="hasil-info">

            <?php if ($pesan_info !== ''): ?>

                <?= htmlspecialchars($pesan_info) ?>

            <?php elseif ($keyword !== ''): ?>

                Menampilkan <strong><?= $total_hasil ?></strong> hasil untuk:
                <strong>"<?= htmlspecialchars($keyword) ?>"</strong>
                <?php if ($total_hasil > 0): ?>
                    (<?= count($hasil_konten) ?> konten, <?= count($hasil_provinsi) ?> provinsi)
                <?php endif; ?>

            <?php endif; ?>

        </div>

        <?php if ($keyword !== '' && $pesan_info === '' && $total_hasil === 0): ?>

            <div class="empty-favorit-box">

                <h3>Hasil Tidak Ditemukan</h3>

                <p style="margin-top:10px; color:#777;">
                    Tidak ada konten atau provinsi yang mengandung kata kunci tersebut.
                    Coba kata kunci lain.
                </p>

            </div>

        <?php elseif ($keyword !== '' && $pesan_info === ''): ?>

            <?php if (!empty($hasil_provinsi)): ?>

                <section class="search-section">
                    <h3 class="search-section-title">Provinsi</h3>
                    <div class="grid-provinsi">
                        <?php foreach ($hasil_provinsi as $prov): ?>
                            <a href="pilih_keragaman.php?provinsi_id=<?= (int)$prov['id'] ?>" class="card-link">
                                <div class="card-provinsi">
                                    <img src="assets/image/<?= htmlspecialchars($prov['foto'] ?? 'placeholder.png') ?>"
                                        alt="<?= tampil_teks($prov['nama']) ?>"
                                        onerror="this.src='assets/image/placeholder.png'">
                                    <h4><?= tampil_teks($prov['nama']) ?></h4>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </section>

            <?php endif; ?>

            <?php if (!empty($hasil_konten)): ?>

                <section class="search-section">
                    <h3 class="search-section-title">Konten Budaya</h3>
                    <div class="grid-container">
                        <?php foreach ($hasil_konten as $item): ?>
                            <div class="card">
                                <img src="assets/image/<?= htmlspecialchars($item['foto_utama'] ?? 'placeholder.png') ?>"
                                    alt="<?= tampil_teks($item['nama']) ?>"
                                    onerror="this.src='assets/image/placeholder.png'">
                                <h3>
                                    <?= tampil_teks(strtoupper($item['nama'])) ?>
                                </h3>
                                <p style="font-size:.75rem;color:#777;margin:4px 12px 0;">
                                    <?= tampil_teks($item['nama_kategori']) ?> ·
                                    <?= tampil_teks($item['nama_provinsi']) ?>
                                </p>
                                <a href="detail_konten.php?id=<?= (int)$item['id'] ?>">
                                    Lihat Penjelasan Lengkap
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>

            <?php endif; ?>

        <?php endif; ?>

    </div>

    <?php include 'components/footer.php'; ?>

</body>

</html>
