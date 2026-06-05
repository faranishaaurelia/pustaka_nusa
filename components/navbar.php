<?php
// Pastikan session sudah dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);

// Deteksi apakah file ini diinclude dari subfolder atau root
// Caranya: cek apakah index.php ada di folder yang sama dengan file pemanggil
$base_url = '/pustaka_nusa/'; // Sesuaikan dengan nama folder proyekmu di htdocs
?>

<header>
    <a href="<?= $base_url ?>index.php" class="logo">
        <img src="<?= $base_url ?>assets/image/logo.png" alt="Logo">
    </a>
    <nav>
        <ul>
            <li>
                <a href="<?= $base_url ?>index.php"
                    class="<?= ($current_page == 'index.php') ? 'active' : '' ?>">
                    BERANDA
                </a>
            </li>
            <li>
                <a href="<?= $base_url ?>favorit.php"
                    class="<?= ($current_page == 'favorit.php') ? 'active' : '' ?>">
                    FAVORIT
                </a>
            </li>
            <li>
                <a href="<?= $base_url ?>tentang.php"
                    class="<?= ($current_page == 'tentang.php') ? 'active' : '' ?>">
                    TENTANG KAMI
                </a>
            </li>

            <?php if (isset($_SESSION['user_id'])): ?>
                <li>
                    <a href="<?= $base_url ?>profil.php"
                        class="<?= ($current_page == 'profil.php') ? 'active' : '' ?>">
                        PROFIL
                    </a>
                </li>
            <?php else: ?>
                <li>
                    <a href="<?= $base_url ?>login.php"
                        class="<?= ($current_page == 'login.php') ? 'active' : '' ?>">
                        MASUK
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
</header>