<?php
require_once 'config/koneksi.php';
require_once 'config/session.php';

$provinsi_id = isset($_GET['provinsi_id'])
    ? (int)$_GET['provinsi_id']
    : 0;

// =====================================================
// Validasi provinsi
// =====================================================
$q_provinsi = "SELECT p.*, pl.nama AS nama_pulau
                FROM provinsi p
                JOIN pulau pl
                ON pl.id = p.pulau_id
                WHERE p.id = $provinsi_id
                LIMIT 1";

$r_provinsi = mysqli_query($koneksi, $q_provinsi);

if (mysqli_num_rows($r_provinsi) === 0) {

    header("Location: index.php");
    exit;
}

$provinsi = mysqli_fetch_assoc($r_provinsi);

$heroFoto = foto_hero_provinsi($provinsi);

// =====================================================
// Ambil kategori keragaman
// =====================================================
$query_keragaman =
    "SELECT *
    FROM kategori_keragaman
    ORDER BY id ASC";

$result_keragaman =
    mysqli_query($koneksi, $query_keragaman);

$list_keragaman = [];

while ($row = mysqli_fetch_assoc($result_keragaman)) {

    $list_keragaman[] = $row;
}

function ringkas_teks(string $text, int $max = 75): string
{
    $text = trim(preg_replace('/\s+/', ' ', $text) ?? '');
    if ($text === '') {
        return '';
    }

    if (function_exists('mb_strlen') && function_exists('mb_substr')) {
        if (mb_strlen($text) <= $max) {
            return $text;
        }
        return rtrim(mb_substr($text, 0, $max)) . '...';
    }

    if (strlen($text) <= $max) {
        return $text;
    }
    return rtrim(substr($text, 0, $max)) . '...';
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        Pilih Keragaman |
        <?= htmlspecialchars($provinsi['nama']) ?>
    </title>

    <link rel="stylesheet"
        href="assets/css/style.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">

</head>

<body>

    <?php include 'components/navbar.php'; ?>

    <!-- HERO -->
    <section class="hero hero-provinsi"
        style="background-image: url('assets/image/<?= htmlspecialchars($heroFoto) ?>');">
    </section>

    <!-- JUDUL & DESKRIPSI PROVINSI -->
    <div class="provinsi-info-block provinsi-info-block--hero-wide">

        <h2 class="provinsi-info-pulau">
            PROVINSI <?= strtoupper($provinsi['nama_pulau'] ?? '') ?>
        </h2>

        <h1 class="provinsi-info-nama">
            <?= strtoupper($provinsi['nama']) ?>
        </h1>

        <div class="provinsi-info-divider provinsi-info-divider--hero-wide"></div>

        <?php if (!empty($provinsi['deskripsi'])): ?>
            <p class="provinsi-info-deskripsi">
                <?= tampil_teks($provinsi['deskripsi']) ?>
            </p>
        <?php endif; ?>

    </div>

    <!-- KERAGAMAN -->
    <section class="keragaman-section">

        <div class="section-title">

            <h2>
                Keragaman Budaya
            </h2>

            <p>
                Pilih keragaman budaya
                dari Provinsi
                <?= htmlspecialchars($provinsi['nama']) ?>
            </p>

        </div>

        <div class="grid-container">

            <?php foreach ($list_keragaman as $k): ?>

                <a href="
                daftar_konten.php?
                kategori_id=<?= $k['id'] ?>
                &provinsi_id=<?= $provinsi_id ?>
            "
                    class="card-link">

                    <div class="card">

                        <img src="
                        assets/image/<?= htmlspecialchars($k['foto']) ?>
                    "

                            alt="
                        <?= htmlspecialchars($k['nama']) ?>
                    "

                            onerror="
                        this.src='assets/image/placeholder.png'
                    ">

                        <h3>
                            <?= htmlspecialchars($k['nama']) ?>
                        </h3>

                        <p>

                            <?php
                            $fallback = 'Jelajahi berbagai budaya nusantara';
                            $desc = !empty($k['deskripsi']) ? ringkas_teks((string)$k['deskripsi']) : $fallback;
                            echo htmlspecialchars($desc);
                            ?>

                        </p>

                    </div>

                </a>

            <?php endforeach; ?>

        </div>

    </section>

    <?php include 'components/footer.php'; ?>

</body>

</html>