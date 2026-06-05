<?php
require_once 'config/session.php';

// Jika sudah login, langsung redirect
if (sudahLogin()) {
    redirect('index.php');
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Pustaka Nusa</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>

<body>

    <?php include 'components/navbar.php'; ?>

    <section class="login-section">
        <div class="login-art">
            <img src="assets/image/login.png" alt="Register Art">
        </div>
        <div class="login-wrapper">
            <div class="login-header">
                <h2>SELAMAT DATANG</h2>
                <p>BUAT AKUN ANDA</p>
            </div>

            <!-- Tampilkan pesan error jika ada -->
            <?php if (isset($_SESSION['error'])): ?>
                <div style="background:#ffe0e0; color:#cc0000; padding:10px 15px; border-radius:10px; margin-bottom:15px; font-size:0.85rem; text-align:center;">
                    <?= $_SESSION['error'];
                    unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <div class="login-form-box">
                <form action="proses/proses_register.php" method="POST">
                    <div class="input-group">
                        <label>Nama Pengguna</label>
                        <input type="text" name="nama" placeholder="Masukkan nama" required>
                    </div>
                    <div class="input-group">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="Masukkan email" required>
                    </div>
                    <div class="input-group">
                        <label>Password</label>
                        <div class="password-wrapper">
                            <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" required>
                            <button type="button" class="toggle-password" aria-label="Lihat password" onclick="togglePassword('password', this)">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn-login">Daftar</button>
                </form>
                <div class="register-link">
                    Sudah Punya Akun? <a href="login.php">Masuk</a>
                </div>
            </div>
        </div>
    </section>

    <?php include 'components/footer.php'; ?>

    <script>
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            if (!input) return;

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';

            const icon = btn && btn.querySelector('i');
            if (icon) {
                icon.className = isHidden ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
            }
            btn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Lihat password');
        }
    </script>

</body>

</html>