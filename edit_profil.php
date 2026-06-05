<?php
require_once 'config/koneksi.php';
require_once 'config/session.php';

// Harus login
if (!sudahLogin()) {
    redirect('login.php');
}

$user_id = (int)$_SESSION['user_id'];

$query = mysqli_query($koneksi, "SELECT * FROM users WHERE id = $user_id LIMIT 1");

if (mysqli_num_rows($query) === 0) {
    redirect('login.php');
}

$user = mysqli_fetch_assoc($query);

$error_password = '';
if (!empty($_SESSION['error_password'])) {
    $error_password = $_SESSION['error_password'];
    unset($_SESSION['error_password']);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil | Pustaka Nusa</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --sand-50: #ffffff;
            --sand-100: #f4faf6;
            --sand-200: #dfeee4;
            --sand-300: #cfe2d6;

            --ink-900: #1f2d24;
            --ink-700: #395244;
            --ink-500: #6b7b72;
            --ink-300: #9ba8a0;

            --terracotta: #5f9f7f;
            --terracotta-hover: #4d8769;
            --terracotta-light: #e7f5ec;

            --gold: #79a88b;
            --gold-light: #eef8f1;

            --white: #ffffff;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background: #ffffff;
            font-family: 'Poppins', sans-serif;
        }

        /* ── wrapper ── */
        .edit-wrapper {
            padding: 55px 16px 72px;
            min-height: 80vh;

            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        /* ── card ── */
        .edit-card {
            width: 100%;
            max-width: 460px;
            background: var(--white);

            border-radius: 24px;
            overflow: hidden;

            border: 1px solid var(--sand-200);

            box-shadow:
                0 2px 8px rgba(26, 26, 24, .05),
                0 12px 35px rgba(26, 26, 24, .06);
        }

        /* ── card top banner ── */
        .card-banner {
            height: 8px;
            background: linear-gradient(90deg,
                    #5f9f7f 0%,
                    #7eb494 50%,
                    #b4d8c1 100%);
        }

        /* ── card body ── */
        .card-body {
            padding: 34px 38px 40px;
        }

        /* ── back button ── */
        .btn-kembali {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            text-decoration: none;
            color: var(--ink-500);
            font-size: 0.8rem;
            font-weight: 600;
            padding: 6px 12px 6px 8px;
            border-radius: 8px;
            border: 1.5px solid var(--sand-200);
            background: var(--white);
            margin-bottom: 28px;
            transition: all .18s;
            letter-spacing: 0.01em;
        }

        .btn-kembali i {
            font-size: 0.75rem;
        }

        .btn-kembali:hover {
            border-color: var(--sand-300);
            color: var(--ink-700);
            background: var(--sand-100);
        }

        /* ── header ── */
        .edit-header {
            text-align: center;
            margin-bottom: 28px;
        }

        .edit-header h2 {
            font-size: 1.55rem;
            font-weight: 800;
            color: var(--ink-900);
            letter-spacing: -0.03em;
            margin-bottom: 5px;
        }

        .edit-header p {
            font-size: 0.82rem;
            color: var(--ink-300);
        }

        /* ── foto area ── */
        .foto-area {
            position: relative;
            width: 110px;
            margin: 0 auto 32px;
        }

        .foto-preview {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--white);
            box-shadow: 0 4px 16px rgba(26, 26, 24, .15), 0 0 0 3px var(--sand-200);
            display: block;
        }

        .btn-camera {
            position: absolute;
            right: 2px;
            bottom: 4px;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--terracotta);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 3px solid var(--white);
            font-size: 0.75rem;
            transition: background .2s, transform .2s;
        }

        .btn-camera:hover {
            background: var(--terracotta-hover);
            transform: scale(1.08);
        }

        /* ── divider label ── */
        .section-label {
            font-size: 0.65rem;
            font-weight: 700;
            color: var(--ink-300);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 14px;
            padding-bottom: 8px;
            border-bottom: 1px solid var(--sand-100);
        }

        /* ── form ── */
        .form-section {
            width: 100%;
            margin-bottom: 24px;
        }

        .form-group {
            width: 100%;
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
            color: var(--ink-700);
            font-size: 0.82rem;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap .input-icon-left {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--ink-300);
            font-size: 0.85rem;
            pointer-events: none;
        }

        .input-wrap input {
            width: 100%;
            height: 52px;

            padding: 0 48px 0 46px;

            border-radius: 15px;
            border: 1.5px solid var(--sand-200);

            font-size: 0.92rem;
            font-family: 'Poppins', sans-serif;

            color: var(--ink-700);

            background: var(--white);

            transition:
                border-color .2s,
                box-shadow .2s;
        }

        .input-wrap input::placeholder {
            color: var(--ink-300);
        }

        .input-wrap input:focus {
            outline: none;
            border-color: var(--terracotta);

            box-shadow: 0 0 0 4px rgba(95, 159, 127, .12);
        }

        /* ── toggle password ── */
        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--ink-300);
            cursor: pointer;
            font-size: 0.85rem;
            transition: color .15s;
        }

        .toggle-password:hover {
            color: var(--ink-500);
        }

        /* ── hint ── */
        .field-hint {
            font-size: 0.7rem;
            color: var(--ink-300);
            margin-top: 5px;
            padding-left: 2px;
        }

        .password-section--error {
            background: #fff5f5;
            border: 1.5px solid #e74c3c;
            border-radius: 14px;
            padding: 16px 16px 4px;
            margin-bottom: 8px;
        }

        .password-section--error .section-label {
            color: #c0392b;
            border-bottom-color: #f5c6c6;
        }

        .password-section--error .input-wrap input {
            border-color: #e74c3c;
            background: #fff;
        }

        .password-section--error .input-wrap input:focus {
            border-color: #c0392b;
            box-shadow: 0 0 0 4px rgba(231, 76, 60, .12);
        }

        .password-error-msg {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #c0392b;
            margin-bottom: 14px;
        }

        .password-error-msg i {
            font-size: 0.9rem;
        }

        /* ── submit btn ── */
        .btn-simpan {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 14px;
            background: var(--terracotta);
            color: white;
            font-size: 0.9rem;
            font-weight: 700;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            letter-spacing: 0.01em;
            transition: background .2s, transform .18s, box-shadow .18s;
            margin-top: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-simpan:hover {
            background: var(--terracotta-hover);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(184, 92, 56, .28);
        }

        /* ── responsive ── */
        @media (max-width: 520px) {
            .card-body {
                padding: 24px 20px 28px;
            }

            .edit-header h2 {
                font-size: 1.3rem;
            }

            .foto-preview {
                width: 90px;
                height: 90px;
            }

            .foto-area {
                width: 90px;
            }
        }
    </style>
</head>

<body>

    <?php include 'components/navbar.php'; ?>

    <div class="edit-wrapper">
        <div class="edit-card">

            <div class="card-banner"></div>

            <div class="card-body">

                <!-- TOMBOL KEMBALI -->
                <a href="profil.php" class="btn-kembali">
                    <i class="fas fa-arrow-left"></i>
                    Kembali ke Profil
                </a>

                <!-- HEADER -->
                <div class="edit-header">
                    <h2>Edit Profil</h2>
                    <p>Perbarui informasi akun Pustaka Nusa kamu</p>
                </div>

                <form action="proses/proses_edit_profil.php" method="POST" enctype="multipart/form-data">

                <?php
                $foto = !empty($user['foto_profil'])
                    ? 'assets/image/profile/' . $user['foto_profil']
                    : 'assets/image/profile/default.png';
                ?>

                <!-- FOTO PROFIL -->
                <div class="foto-area">
                    <img src="<?= htmlspecialchars($foto) ?>"
                        id="preview-foto"
                        class="foto-preview"
                        onerror="this.src='assets/image/profile/default.png'">
                    <label for="inputFoto" class="btn-camera" title="Ganti foto">
                        <i class="fas fa-camera"></i>
                    </label>
                    <input type="file" id="inputFoto" name="foto" accept=".jpg,.jpeg,.png,.webp" hidden>
                </div>

                    <!-- INFO DASAR -->
                    <div class="form-section">
                        <div class="section-label">Informasi Dasar</div>

                        <div class="form-group">
                            <label for="nama">Nama Pengguna</label>
                            <div class="input-wrap">
                                <i class="fas fa-user input-icon-left"></i>
                                <input type="text" id="nama" name="nama"
                                    value="<?= htmlspecialchars($user['nama']) ?>"
                                    placeholder="Nama lengkap kamu" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="email">Email</label>
                            <div class="input-wrap">
                                <i class="fas fa-envelope input-icon-left"></i>
                                <input type="email" id="email" name="email"
                                    value="<?= htmlspecialchars($user['email']) ?>"
                                    placeholder="alamat@email.com" required>
                            </div>
                        </div>
                    </div>

                    <!-- GANTI PASSWORD -->
                    <div class="form-section password-section<?= $error_password !== '' ? ' password-section--error' : '' ?>">
                        <div class="section-label">Ganti Password</div>

                        <?php if ($error_password !== ''): ?>
                            <p class="password-error-msg" role="alert">
                                <i class="fas fa-circle-exclamation"></i>
                                <?= htmlspecialchars($error_password) ?>
                            </p>
                        <?php endif; ?>

                        <div class="form-group">
                            <label for="passwordLama">Password Lama</label>
                            <div class="input-wrap">
                                <i class="fas fa-lock input-icon-left"></i>
                                <input type="password" id="passwordLama" name="password_lama"
                                    placeholder="Masukkan password lama">
                                <i class="fas fa-eye toggle-password"
                                    onclick="togglePassword('passwordLama', this)"></i>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="passwordBaru">Password Baru</label>
                            <div class="input-wrap">
                                <i class="fas fa-lock input-icon-left"></i>
                                <input type="password" id="passwordBaru" name="password_baru"
                                    placeholder="Masukkan password baru">
                                <i class="fas fa-eye toggle-password"
                                    onclick="togglePassword('passwordBaru', this)"></i>
                            </div>
                            <p class="field-hint">Kosongkan jika tidak ingin mengganti password</p>
                        </div>
                    </div>

                    <button type="submit" class="btn-simpan">
                        <i class="fas fa-check"></i>
                        Simpan Perubahan
                    </button>

                </form>

            </div>
        </div>
    </div>

    <?php include 'components/footer.php'; ?>

    <script>
        // PREVIEW FOTO
        document.getElementById('inputFoto').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                document.getElementById('preview-foto').src = URL.createObjectURL(file);
            }
        });

        // SHOW / HIDE PASSWORD
        function togglePassword(id, icon) {
            const input = document.getElementById(id);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>

</body>

</html>