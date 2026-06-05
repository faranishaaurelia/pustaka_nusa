<?php
$nav_active = $nav_active ?? '';
?>
<aside class="admin-sidebar">
    <a href="../index.php" class="admin-brand">
        <img src="../assets/image/logo.png" alt="Logo">
    </a>
    <nav class="admin-nav">
        <a href="dashboard.php" class="<?= $nav_active === 'dashboard' ? 'active' : '' ?>">
            <i class="fa-solid fa-house"></i> Dashboard
        </a>
        <a href="kelola_konten.php" class="<?= $nav_active === 'konten' ? 'active' : '' ?>">
            <i class="fa-solid fa-pen-to-square"></i> Kelola Konten Budaya
        </a>
        <a href="kelola_provinsi.php" class="<?= $nav_active === 'provinsi' ? 'active' : '' ?>">
            <i class="fa-solid fa-map"></i> Kelola Provinsi
        </a>
        <a href="kelola_user.php" class="<?= $nav_active === 'user' ? 'active' : '' ?>">
            <i class="fa-solid fa-user-group"></i> Kelola User
        </a>
        <a href="rating_saran.php" class="<?= $nav_active === 'rating' ? 'active' : '' ?>">
            <i class="fa-solid fa-comment-dots"></i> Rating & Saran
        </a>
        <div class="nav-sep"></div>
        <a href="../proses/proses_logout.php">
            <i class="fa-solid fa-right-from-bracket"></i> Keluar
        </a>
    </nav>
</aside>
