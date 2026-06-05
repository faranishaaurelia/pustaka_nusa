-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 29 Bulan Mei 2026 pada 17.38
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pustaka_nusa`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `favorit`
--

CREATE TABLE `favorit` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `konten_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `favorit`
--

INSERT INTO `favorit` (`id`, `user_id`, `konten_id`, `created_at`) VALUES
(3, 2, 1, '2026-05-28 22:52:10'),
(4, 4, 1, '2026-05-29 12:10:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_keragaman`
--

CREATE TABLE `kategori_keragaman` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kategori_keragaman`
--

INSERT INTO `kategori_keragaman` (`id`, `nama`, `deskripsi`, `foto`, `created_at`) VALUES
(1, 'Tarian Daerah', 'Tarian daerah adalah tarian tradisional yang berasal dari suatu daerah tertentu di Indonesia. Gerakan, kostum, dan musik pengiringnya mencerminkan kehidupan, kepercayaan, dan nilai-nilai masyarakat di daerah asalnya.', 'tarian.png', '2026-05-27 15:03:12'),
(2, 'Pakaian Adat', 'Pakaian adat merupakan busana tradisional khas suatu daerah yang mencerminkan identitas, nilai, dan filosofi masyarakat setempat. Motif, warna, dan bentuknya memiliki makna yang diwariskan turun-temurun.', 'pakaian.png', '2026-05-27 15:03:12'),
(3, 'Rumah Adat', 'Rumah adat adalah rumah tradisional yang mencerminkan kearifan lokal, tata kehidupan, dan kondisi alam suatu daerah. Arsitektur, bahan, dan tata ruangnya menyimpan makna budaya yang kuat.', 'rumah.png', '2026-05-27 15:03:12'),
(4, 'Makanan Khas Daerah', 'Makanan khas daerah adalah kuliner tradisional yang menjadi ciri suatu wilayah. Bahan, bumbu, dan cara memasaknya menunjukkan kekayaan alam serta kebiasaan masyarakat setempat.', 'makanan.png', '2026-05-27 15:03:12'),
(6, 'hhh', 'ggg', 'keragaman_1780059436.jpeg', '2026-05-29 19:57:16');

-- --------------------------------------------------------

--
-- Struktur dari tabel `konten_keragaman`
--

CREATE TABLE `konten_keragaman` (
  `id` int(11) NOT NULL,
  `provinsi_id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `nama` varchar(200) NOT NULL,
  `pengertian` text DEFAULT NULL,
  `sejarah` text DEFAULT NULL,
  `makna` text DEFAULT NULL,
  `fungsi` text DEFAULT NULL,
  `foto_utama` varchar(255) DEFAULT NULL,
  `foto_kedua` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `konten_keragaman`
--

INSERT INTO `konten_keragaman` (`id`, `provinsi_id`, `kategori_id`, `nama`, `pengertian`, `sejarah`, `makna`, `fungsi`, `foto_utama`, `foto_kedua`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Tari Topeng Betawi', 'Tari Topeng Betawi merupakan salah satu seni tradisional yang khas dari masyarakat Betawi di Jakarta.', 'Tari Topeng Betawi memiliki sejarah yang panjang dan kaya, berakar dari tradisi seni pertunjukan masyarakat Betawi di Jakarta.', 'Makna Tari Topeng Betawi sangat kaya dan memiliki nilai filosofis serta spiritual yang dalam.', 'Tari Topeng Betawi bukan hanya hiburan tradisional, tetapi juga sarana pelestarian budaya Betawi.', 'topeng.png', 'betawi.png', '2026-05-27 15:03:12', '2026-05-27 16:15:05'),
(2, 5, 4, 'hai', 'hh', 'hiih', 'haaa', 'uu', 'budaya_1780027878_1.png', 'budaya_1780027878_2.jpg', '2026-05-29 11:11:18', '2026-05-29 11:11:18'),
(5, 5, 4, 'jnje', 'm', 'd', 'd', 'f', 'budaya_1780050120_1.jpg', '', '2026-05-29 17:22:00', '2026-05-29 17:22:00'),
(6, 7, 4, 'eddedede', 'de', 'w', 'q', 'p', 'budaya_1780050156_1.jpg', '', '2026-05-29 17:22:36', '2026-05-29 17:22:36'),
(7, 5, 4, 'qw', 'hwkw', 'qwqw', 'as', 'frf', 'budaya_1780050198_1.png', '', '2026-05-29 17:23:18', '2026-05-29 17:23:18'),
(8, 5, 4, ' d m', 'mkmd', ' dmed ', 'ed', 'wm s', 'budaya_1780050235_1.jpg', '', '2026-05-29 17:23:55', '2026-05-29 17:23:55'),
(9, 19, 4, 'hah', 'sa', 'e3e', 'e3e', 'e3e', 'budaya_1780050285_1.jpg', '', '2026-05-29 17:24:45', '2026-05-29 17:24:45');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kunjungan`
--

CREATE TABLE `kunjungan` (
  `id` int(11) NOT NULL,
  `ip_address` varchar(100) DEFAULT NULL,
  `tanggal` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kunjungan`
--

INSERT INTO `kunjungan` (`id`, `ip_address`, `tanggal`) VALUES
(1, '::1', '2026-05-28'),
(2, '::1', '2026-05-29');

-- --------------------------------------------------------

--
-- Struktur dari tabel `provinsi`
--

CREATE TABLE `provinsi` (
  `id` int(11) NOT NULL,
  `pulau_id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `foto_hero` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `provinsi`
--

INSERT INTO `provinsi` (`id`, `pulau_id`, `nama`, `deskripsi`, `foto`, `foto_hero`, `created_at`, `updated_at`) VALUES
(1, 1, 'DKI Jakarta', 'Sebagai ibu kota negara, DKI Jakarta memiliki keragaman budaya yang tumbuh dari pertemuan berbagai suku, tradisi, dan pengaruh modern.', 'jakarta.png', 'herojkt.png', '2026-05-27 15:03:12', '2026-05-28 06:23:17'),
(2, 1, 'Banten', 'Banten dikenal dengan tradisi masyarakat pesisir dan jejak sejarah Kesultanan Banten yang membentuk kekayaan budayanya.', 'banten.png', 'banten.png', '2026-05-27 15:03:12', '2026-05-28 06:23:17'),
(3, 1, 'Jawa Barat', 'Jawa Barat kaya akan budaya Sunda dengan seni, bahasa, dan tradisi yang beragam di tiap wilayahnya.', 'jabar.png', 'jabar.png', '2026-05-27 15:03:12', '2026-05-28 06:23:17'),
(4, 1, 'Jawa Tengah', 'Jawa Tengah memiliki warisan budaya Jawa yang kuat, terlihat dalam kesenian, upacara adat, dan nilai-nilai kehidupan masyarakatnya.', 'jateng.png', 'jateng.png', '2026-05-27 15:03:12', '2026-05-28 06:23:17'),
(5, 1, 'Jawa Timur', 'Jawa Timur menghadirkan keragaman budaya yang dipengaruhi berbagai tradisi lokal, dari pesisir hingga pegunungan.', 'jatim.png', 'jatim.png', '2026-05-27 15:03:12', '2026-05-28 06:23:17'),
(6, 1, 'Daerah Istimewa Yogyakarta', 'Yogyakarta dikenal sebagai pusat budaya Jawa dengan tradisi keraton, seni pertunjukan, dan kearifan lokal yang tetap lestari.', 'diy.png', 'diy.png', '2026-05-27 15:03:12', '2026-05-28 06:23:17'),
(7, 2, 'Aceh', 'Aceh memiliki budaya yang kental dengan nilai religius, tradisi adat, dan seni yang tumbuh dari sejarah panjang daerahnya.', 'aceh.png', NULL, '2026-05-27 15:03:12', '2026-05-28 06:23:17'),
(8, 2, 'Sumatera Utara', 'Sumatera Utara dikenal dengan keragaman etnis dan budaya, termasuk tradisi Batak yang kaya akan seni dan upacara adat.', 'sumutara.png', NULL, '2026-05-27 15:03:12', '2026-05-28 06:23:17'),
(9, 2, 'Sumatera Barat', 'Sumatera Barat identik dengan budaya Minangkabau yang kuat, terkenal dengan adat, arsitektur, dan seni tradisionalnya.', 'sumbar.png', NULL, '2026-05-27 15:03:12', '2026-05-28 06:23:17'),
(10, 2, 'Sumatera Selatan', 'Sumatera Selatan memiliki budaya yang dipengaruhi sejarah Sriwijaya, dengan tradisi, kuliner, dan seni yang beragam.', 'sumsel.png', NULL, '2026-05-27 15:03:12', '2026-05-28 06:23:17'),
(11, 2, 'Riau', 'Riau memiliki kekayaan budaya Melayu yang terlihat pada tradisi, bahasa, kesenian, serta kehidupan masyarakat pesisir dan sungai.', 'riau.png', NULL, '2026-05-27 15:03:12', '2026-05-28 06:23:17'),
(12, 2, 'Kepulauan Riau', 'Kepulauan Riau kaya akan tradisi Melayu maritim, dengan budaya yang berkembang di wilayah kepulauan dan pesisir.', 'kepriau.png', NULL, '2026-05-27 15:03:12', '2026-05-28 06:23:17'),
(13, 2, 'Jambi', 'Jambi memiliki budaya yang berakar pada tradisi Melayu dan sejarah kerajaan-kerajaan di Sumatera, dengan beragam kesenian daerah.', 'jambi.png', NULL, '2026-05-27 15:03:12', '2026-05-28 06:23:17'),
(14, 2, 'Bengkulu', 'Bengkulu menyimpan kekayaan budaya pesisir dan tradisi masyarakat setempat yang unik, termasuk berbagai upacara adat.', 'bengkulu.png', NULL, '2026-05-27 15:03:12', '2026-05-28 06:23:17'),
(15, 2, 'Bangka Belitung', 'Bangka Belitung memiliki budaya kepulauan yang dipengaruhi kehidupan maritim serta tradisi masyarakat pesisir.', 'bangka.png', NULL, '2026-05-27 15:03:12', '2026-05-28 06:23:17'),
(16, 2, 'Lampung', 'Lampung dikenal dengan ragam budaya dan tradisi masyarakatnya, termasuk seni, adat, serta warisan kain tapis yang khas.', 'lampung.png', NULL, '2026-05-27 15:03:12', '2026-05-28 06:23:17'),
(17, 3, 'Gorontalo', 'Gorontalo memiliki tradisi lokal yang kuat dengan nilai adat dan kesenian daerah yang tumbuh dari kearifan masyarakatnya.', 'gorontalo.png', NULL, '2026-05-27 15:03:12', '2026-05-28 06:23:17'),
(18, 3, 'Sulawesi Barat', 'Sulawesi Barat kaya akan budaya Mandar dan tradisi pesisir yang berkembang dalam kehidupan maritim masyarakat setempat.', 'sulbar.png', NULL, '2026-05-27 15:03:12', '2026-05-28 06:23:17'),
(19, 3, 'Sulawesi Tengah', 'Sulawesi Tengah memiliki keragaman budaya dari berbagai suku dan wilayah, tercermin pada seni, adat, dan tradisi setempat.', 'sulteng.png', NULL, '2026-05-27 15:03:12', '2026-05-28 06:23:17'),
(20, 3, 'Sulawesi Tenggara', 'Sulawesi Tenggara memiliki ragam budaya daerah yang kuat, dengan tradisi masyarakat pesisir dan kepulauan yang khas.', 'sultenggara.png', NULL, '2026-05-27 15:03:12', '2026-05-28 06:23:17'),
(21, 3, 'Sulawesi Utara', 'Sulawesi Utara memiliki budaya yang beragam, dikenal dengan tradisi, seni, dan kearifan lokal masyarakat Minahasa dan sekitarnya.', 'sulutara.png', NULL, '2026-05-27 15:03:12', '2026-05-28 06:23:17'),
(22, 3, 'Sulawesi Selatan', 'Sulawesi Selatan kaya akan budaya Bugis, Makassar, Toraja, dan tradisi lokal lainnya yang hidup dalam keseharian masyarakat.', 'sulsel.png', NULL, '2026-05-27 15:03:12', '2026-05-28 06:23:17');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pulau`
--

CREATE TABLE `pulau` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `urutan` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pulau`
--

INSERT INTO `pulau` (`id`, `nama`, `urutan`, `created_at`) VALUES
(1, 'Jawa', 1, '2026-05-27 15:03:12'),
(2, 'Sumatera', 2, '2026-05-27 15:03:12'),
(3, 'Sulawesi', 3, '2026-05-27 15:03:12');

-- --------------------------------------------------------

--
-- Struktur dari tabel `rating`
--

CREATE TABLE `rating` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `nilai` int(11) NOT NULL CHECK (`nilai` >= 1 and `nilai` <= 5),
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `rating`
--

INSERT INTO `rating` (`id`, `user_id`, `nilai`, `created_at`) VALUES
(4, 2, 2, '2026-05-28 14:18:36'),
(5, 4, 4, '2026-05-29 12:11:12');

-- --------------------------------------------------------

--
-- Struktur dari tabel `saran`
--

CREATE TABLE `saran` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `isi_saran` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `saran`
--

INSERT INTO `saran` (`id`, `user_id`, `email`, `isi_saran`, `created_at`) VALUES
(2, 3, 'adminn@gmail.com', 'bagus', '2026-05-28 23:10:36'),
(3, 4, 'budiyah@gmail.com', 'mantap', '2026-05-29 12:11:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `foto_profil` varchar(255) DEFAULT 'default.png',
  `role` enum('admin','user') DEFAULT 'user',
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `bergabung_sejak` datetime DEFAULT current_timestamp(),
  `terakhir_login` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `foto_profil`, `role`, `status`, `bergabung_sejak`, `terakhir_login`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@gmail.com', 'admin', 'default.png', 'admin', 'aktif', '2026-05-27 15:03:12', NULL, '2026-05-27 15:03:12', '2026-05-27 17:18:59'),
(2, 'fara', 'aurel@gmail.com', '74ad0d1e7743b55f5c5a0571ee22e3b750519aa0528ada5378f108c862f3b5fd', 'user_1779952687.jpeg', 'user', 'aktif', '2026-05-28 14:16:37', '2026-05-28 22:10:12', '2026-05-28 14:16:37', '2026-05-28 22:10:12'),
(3, 'admin', 'adminn@gmail.com', '240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9', 'default.png', 'admin', 'aktif', '2026-05-28 15:06:27', '2026-05-29 22:35:45', '2026-05-28 15:06:27', '2026-05-29 22:35:45'),
(4, 'bu diyah', 'budiyah@gmail.com', '9168a7e10ef5263476b3dbf8b2b3d7932c7ef504bab98a35cc4f884b5c4b04dc', 'default.png', 'user', 'aktif', '2026-05-29 12:10:05', '2026-05-29 12:10:31', '2026-05-29 12:10:05', '2026-05-29 12:10:31');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `favorit`
--
ALTER TABLE `favorit`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_favorit` (`user_id`,`konten_id`),
  ADD KEY `konten_id` (`konten_id`);

--
-- Indeks untuk tabel `kategori_keragaman`
--
ALTER TABLE `kategori_keragaman`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `konten_keragaman`
--
ALTER TABLE `konten_keragaman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `provinsi_id` (`provinsi_id`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indeks untuk tabel `kunjungan`
--
ALTER TABLE `kunjungan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `provinsi`
--
ALTER TABLE `provinsi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pulau_id` (`pulau_id`);

--
-- Indeks untuk tabel `pulau`
--
ALTER TABLE `pulau`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `rating`
--
ALTER TABLE `rating`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_rating` (`user_id`);

--
-- Indeks untuk tabel `saran`
--
ALTER TABLE `saran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `favorit`
--
ALTER TABLE `favorit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `kategori_keragaman`
--
ALTER TABLE `kategori_keragaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `konten_keragaman`
--
ALTER TABLE `konten_keragaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `kunjungan`
--
ALTER TABLE `kunjungan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `provinsi`
--
ALTER TABLE `provinsi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT untuk tabel `pulau`
--
ALTER TABLE `pulau`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `rating`
--
ALTER TABLE `rating`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `saran`
--
ALTER TABLE `saran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `favorit`
--
ALTER TABLE `favorit`
  ADD CONSTRAINT `favorit_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favorit_ibfk_2` FOREIGN KEY (`konten_id`) REFERENCES `konten_keragaman` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `konten_keragaman`
--
ALTER TABLE `konten_keragaman`
  ADD CONSTRAINT `konten_keragaman_ibfk_1` FOREIGN KEY (`provinsi_id`) REFERENCES `provinsi` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `konten_keragaman_ibfk_2` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_keragaman` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `provinsi`
--
ALTER TABLE `provinsi`
  ADD CONSTRAINT `provinsi_ibfk_1` FOREIGN KEY (`pulau_id`) REFERENCES `pulau` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `rating`
--
ALTER TABLE `rating`
  ADD CONSTRAINT `rating_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `saran`
--
ALTER TABLE `saran`
  ADD CONSTRAINT `saran_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
