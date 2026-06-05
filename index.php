<?php
require_once 'config/koneksi.php';
require_once 'config/session.php';

// Arahkan pencarian ke halaman hasil (index hanya menampilkan beranda, bukan hasil filter)
if (isset($_GET['q']) && trim($_GET['q']) !== '') {
    header('Location: cari.php?q=' . urlencode(trim($_GET['q'])));
    exit;
}

// =====================================================
// SIMPAN DATA KUNJUNGAN
// =====================================================
$ip = $_SERVER['REMOTE_ADDR'];
$tanggal = date('Y-m-d');

// cek apakah ip hari ini sudah tercatat
$cek_kunjungan = mysqli_query(
    $koneksi,
    "SELECT id FROM kunjungan
     WHERE ip_address='$ip'
     AND tanggal='$tanggal'"
);

if (mysqli_num_rows($cek_kunjungan) == 0) {

    mysqli_query(
        $koneksi,
        "INSERT INTO kunjungan(ip_address, tanggal)
         VALUES('$ip', '$tanggal')"
    );
}

// =====================================================
// Ambil data keragaman dari database
// =====================================================
$query_keragaman = "SELECT * FROM kategori_keragaman ORDER BY id ASC";
$result_keragaman = mysqli_query($koneksi, $query_keragaman);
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

// =====================================================
// Ambil data pulau dari database
// =====================================================
$query_pulau = "SELECT * FROM pulau ORDER BY urutan ASC";
$result_pulau = mysqli_query($koneksi, $query_pulau);
$list_pulau = [];
while ($row = mysqli_fetch_assoc($result_pulau)) {
    $list_pulau[] = $row;
}

// =====================================================
// Ambil data provinsi per pulau dari database
// =====================================================
$provinsi_per_pulau = [];
foreach ($list_pulau as $pulau) {
    $pulau_id = $pulau['id'];
    $q = "SELECT * FROM provinsi WHERE pulau_id = $pulau_id ORDER BY nama ASC";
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
    <title>Pustaka Nusa - Beranda</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">
</head>

<body>

    <?php include 'components/navbar.php'; ?>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="hero-text">
            <h1>PUSTAKA<br>KERAGAMAN<br>BUDAYA<br>NUSANTARA</h1>
            <p>AYO JELAJAHI KEKAYAAN KERAGAMAN BUDAYA INDONESIA</p>
        </div>
    </section>

    <!-- SEARCH BAR -->
    <div class="search-container">
        <form action="cari.php" method="GET" style="display:flex; gap:10px; align-items:center;">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" name="q" placeholder="Cari konten..."
                    value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">
            </div>
            <button type="submit" class="filter-btn" aria-label="Cari">
                <i class="fas fa-search"></i>
            </button>
        </form>
    </div>

    <!-- KERAGAMAN BUDAYA -->
    <section class="keragaman-section">
        <div class="section-title">
            <h2>Keragaman Budaya</h2>
            <p>Temukan Berbagai Macam Keragaman Budaya Indonesia</p>
        </div>
        <div class="grid-container">
            <?php foreach ($list_keragaman as $k): ?>
                <a href="pilih_provinsi.php?kategori_id=<?= $k['id'] ?>" class="card-link">
                    <div class="card">
                        <img src="assets/image/<?= htmlspecialchars($k['foto']) ?>"
                            alt="<?= htmlspecialchars($k['nama']) ?>"
                            onerror="this.src='assets/image/placeholder.png'">
                        <h3><?= htmlspecialchars($k['nama']) ?></h3>
                        <p>
                            <?php
                            $fallback = 'Jelajahi Berbagai ' . ($k['nama'] ?? '') . ' Daerah Nusantara';
                            $desc = !empty($k['deskripsi']) ? ringkas_teks((string)$k['deskripsi']) : $fallback;
                            echo htmlspecialchars($desc);
                            ?>
                        </p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- DAERAH PROVINSI -->
    <div class="section-title" style="margin-top: 80px; margin-bottom: 0px;">
        <h2>Daerah Provinsi</h2>
        <p>Temukan Keragaman Budaya di Berbagai Daerah Provinsi</p>
    </div>

    <!-- Header provinsi: judul pulau + tombol navigasi -->
    <div class="provinsi-header-container">
        <h3 id="judul-provinsi" class="provinsi-title">PROVINSI PULAU JAWA</h3>
        <div class="nav-buttons-right">
            <button class="nav-btn" onclick="navigasiProvinsi('prev')">
                <i class="fas fa-arrow-left"></i>
            </button>
            <button class="nav-btn" onclick="navigasiProvinsi('next')">
                <i class="fas fa-arrow-right"></i>
            </button>
        </div>
    </div>

    <!-- Grid provinsi (diisi JS dari data PHP) -->
    <div id="grid-provinsi" class="grid-provinsi"></div>

    <?php include 'components/footer.php'; ?>

    <!-- Data provinsi dari PHP dikirim ke JavaScript -->
    <script>
        // Data pulau dan provinsi dari database
        const dataPulau = <?= json_encode($list_pulau) ?>;
        const dataProvinsiPerPulau = <?= json_encode($provinsi_per_pulau) ?>;

        let indexPulau = 0; // mulai dari pulau pertama (Jawa)

        function gantiProvinsi(arah) {
            if (arah === 'next') {
                indexPulau = (indexPulau + 1) % dataPulau.length;
            } else if (arah === 'prev') {
                indexPulau = (indexPulau - 1 + dataPulau.length) % dataPulau.length;
            }
            renderProvinsi();
        }

        function navigasiProvinsi(arah) {
            gantiProvinsi(arah);
        }

        function renderProvinsi() {
            const pulau = dataPulau[indexPulau];
            const provinsiList = dataProvinsiPerPulau[pulau.id] || [];

            // Update judul
            document.getElementById('judul-provinsi').textContent =
                'PROVINSI PULAU ' + pulau.nama.toUpperCase();

            // Render kartu provinsi
            const grid = document.getElementById('grid-provinsi');
            grid.innerHTML = '';

            provinsiList.forEach(function(prov) {
                const provId = prov?.id ?? prov?.ID ?? prov?.['id'] ?? prov?.['ID'];
                const fotoSrc = 'assets/image/' + (prov.foto || 'placeholder.png');
                const html = `
                        <a href="pilih_keragaman.php?provinsi_id=${encodeURIComponent(provId)}" class="card-link">
                        <div class="card-provinsi">
                            <img src="${fotoSrc}" alt="${prov.nama}"
                                onerror="this.src='assets/image/placeholder.png'">
                            <h4>${prov.nama}</h4>
                        </div>
                    </a>`;
                grid.innerHTML += html;
            });
        }

        // Render saat halaman dimuat
        renderProvinsi();
    </script>

</body>

</html>