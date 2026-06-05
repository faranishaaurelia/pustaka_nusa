<?php
require_once 'config/koneksi.php';
require_once 'config/session.php';

$kategori_id = isset($_GET['kategori_id']) ? (int)$_GET['kategori_id'] : 0;

// =====================================================
// Validasi kategori
// =====================================================
$q_kategori = "SELECT * FROM kategori_keragaman
                WHERE id = $kategori_id
                LIMIT 1";

$r_kategori = mysqli_query($koneksi, $q_kategori);

if (mysqli_num_rows($r_kategori) === 0) {
    header("Location: index.php");
    exit;
}

$kategori = mysqli_fetch_assoc($r_kategori);

// =====================================================
// Ambil data pulau
// =====================================================
$query_pulau = "SELECT * FROM pulau ORDER BY urutan ASC";

$result_pulau = mysqli_query($koneksi, $query_pulau);

$list_pulau = [];

while ($row = mysqli_fetch_assoc($result_pulau)) {
    $list_pulau[] = $row;
}

// =====================================================
// Ambil provinsi per pulau
// =====================================================
$provinsi_per_pulau = [];

foreach ($list_pulau as $pulau) {

    $pulau_id = $pulau['id'];

    $q = "SELECT *
            FROM provinsi
            WHERE pulau_id = $pulau_id
            ORDER BY nama ASC";

    $r = mysqli_query($koneksi, $q);

    $provinsi_per_pulau[$pulau_id] = [];

    while ($row = mysqli_fetch_assoc($r)) {
        $provinsi_per_pulau[$pulau_id][] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Pilih Provinsi |
        <?= htmlspecialchars($kategori['nama']) ?>
    </title>

    <link rel="stylesheet" href="assets/css/style.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">
</head>

<body>

    <?php include 'components/navbar.php'; ?>

    <!-- HERO + INFO WRAPPER -->
    <div class="hero-info-wrapper">

        <!-- HERO -->
        <section class="hero hero-provinsi"
            style="background-image: url('assets/image/<?= htmlspecialchars($kategori['foto'] ?? 'hero.png') ?>');">
        </section>

        <!-- JUDUL & DESKRIPSI KATEGORI -->
        <div class="provinsi-info-block provinsi-info-block--hero-wide">

            <h1 class="provinsi-info-nama">
                <?= strtoupper($kategori['nama']) ?>
            </h1>

            <div class="provinsi-info-divider provinsi-info-divider--hero-wide"></div>

            <?php if (!empty($kategori['deskripsi'])): ?>
                <p class="provinsi-info-deskripsi">
                    <?= htmlspecialchars($kategori['deskripsi']) ?>
                </p>
            <?php endif; ?>

        </div>

    </div>

    <!-- DAERAH PROVINSI -->
    <div class="section-title" style="margin-top: 80px; margin-bottom: 0px;">
        <h2>Daerah Provinsi</h2>
        <p>Pilih provinsi untuk melihat keragaman <?= htmlspecialchars($kategori['nama']) ?> di tiap daerah.</p>
    </div>

    <!-- HEADER PROVINSI -->
    <div class="provinsi-header-container">

        <h3 id="judul-provinsi" class="provinsi-title">
            PROVINSI PULAU JAWA
        </h3>

        <div class="nav-buttons-right">

            <button class="nav-btn"
                onclick="navigasiProvinsi('prev')">

                <i class="fas fa-arrow-left"></i>

            </button>

            <button class="nav-btn"
                onclick="navigasiProvinsi('next')">

                <i class="fas fa-arrow-right"></i>

            </button>

        </div>

    </div>

    <!-- GRID PROVINSI -->
    <div id="grid-provinsi" class="grid-provinsi"></div>

    <?php include 'components/footer.php'; ?>

    <script>
        const dataPulau =
            <?= json_encode($list_pulau) ?>;

        const dataProvinsiPerPulau =
            <?= json_encode($provinsi_per_pulau) ?>;

        let indexPulau = 0;

        function gantiProvinsi(arah) {

            if (arah === 'next') {

                indexPulau =
                    (indexPulau + 1) %
                    dataPulau.length;

            } else {

                indexPulau =
                    (indexPulau - 1 + dataPulau.length) %
                    dataPulau.length;
            }

            renderProvinsi();
        }

        function navigasiProvinsi(arah) {
            gantiProvinsi(arah);
        }

        function renderProvinsi() {

            const pulau =
                dataPulau[indexPulau];

            const provinsiList =
                dataProvinsiPerPulau[pulau.id] || [];

            document.getElementById('judul-provinsi')
                .textContent =
                'PROVINSI PULAU ' +
                pulau.nama.toUpperCase();

            const grid =
                document.getElementById('grid-provinsi');

            grid.innerHTML = '';

            provinsiList.forEach(function(prov) {

                const fotoSrc =
                    'assets/image/' +
                    (prov.foto || 'placeholder.png');

                const html = `

                <a href="
                    daftar_konten.php?
                    kategori_id=<?= $kategori_id ?>
                    &provinsi_id=${prov.id}
                " class="card-link">

                    <div class="card-provinsi">

                        <img src="${fotoSrc}"
                            alt="${prov.nama}"
                            onerror="this.src='assets/image/placeholder.png'">

                        <h4>${prov.nama}</h4>

                    </div>

                </a>

            `;

                grid.innerHTML += html;
            });
        }

        renderProvinsi();
    </script>

</body>

</html>