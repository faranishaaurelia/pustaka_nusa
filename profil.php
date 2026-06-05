<?php
require_once 'config/koneksi.php';
require_once 'config/session.php';

// =====================================================
// HARUS LOGIN
// =====================================================
if (!sudahLogin()) {
    redirect('login.php');
}

$user_id = (int) $_SESSION['user_id'];

// =====================================================
// AMBIL DATA USER
// =====================================================
$query = "SELECT * FROM users WHERE id = $user_id LIMIT 1";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) === 0) {
    redirect('proses/proses_logout.php');
}

$user = mysqli_fetch_assoc($result);

// =====================================================
// TOTAL FAVORIT
// =====================================================
$q_fav = "SELECT COUNT(*) AS total FROM favorit WHERE user_id = $user_id";
$r_fav = mysqli_query($koneksi, $q_fav);
$total_favorit = mysqli_fetch_assoc($r_fav)['total'];

// =====================================================
// FORMAT TANGGAL INDONESIA
// =====================================================
$bulan = [
    1 => 'Januari',
    'Februari',
    'Maret',
    'April',
    'Mei',
    'Juni',
    'Juli',
    'Agustus',
    'September',
    'Oktober',
    'November',
    'Desember'
];

$tanggal          = date('d', strtotime($user['created_at']));
$bulan_indonesia  = $bulan[(int)date('m', strtotime($user['created_at']))];
$tahun            = date('Y', strtotime($user['created_at']));
$tanggal_indonesia = $tanggal . ' ' . $bulan_indonesia . ' ' . $tahun;

// Inisial avatar dari nama
$nama_parts = explode(' ', trim($user['nama']));
$inisial = strtoupper(substr($nama_parts[0], 0, 1));
if (isset($nama_parts[1])) {
    $inisial .= strtoupper(substr($nama_parts[1], 0, 1));
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya | Pustaka Nusa</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --sand-50: #f4fbf6;
            --sand-100: #e8f5eb;
            --sand-200: #d2e9d8;
            --sand-300: #b8d8c0;

            --ink-900: #1f2d24;
            --ink-700: #395244;
            --ink-500: #617466;
            --ink-300: #95a59a;

            --terracotta: #5f9f7f;
            --terracotta-light: #e4f3ea;

            --gold: #7cad8d;
            --gold-light: #edf8f1;

            --sage: #4d7c62;
            --sage-light: #e8f4ed;

            --white: #ffffff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: #ffffff;
            font-family: 'Poppins', sans-serif;
        }

        /* ── page wrapper ── */
        .profile-wrapper {
            padding: 48px 16px 72px;
            min-height: 80vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        /* ── card ── */
        .profile-card {
            width: 100%;
            max-width: 460px;
            background: var(--white);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(26, 26, 24, .06), 0 12px 40px rgba(26, 26, 24, .08);
        }

        /* ── banner + avatar ── */
        .profile-banner {
            height: 100px;
            background: linear-gradient(135deg, #5f9f7f 0%, #79b394 50%, #a7d3b7 100%);
            position: relative;
        }

        .profile-banner::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .profile-avatar-wrap {
            position: absolute;
            bottom: -42px;
            left: 50%;
            transform: translateX(-50%);
        }

        .profile-avatar {
            width: 84px;
            height: 84px;
            border-radius: 50%;
            border: 4px solid var(--white);
            background: var(--sand-100);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'DM Serif Display', serif;
            font-size: 28px;
            color: var(--ink-700);
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(26, 26, 24, .15);
        }

        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        /* ── identity block ── */
        .profile-identity {
            padding: 56px 28px 20px;
            text-align: center;
            border-bottom: 1px solid var(--sand-200);
        }

        .profile-nama {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--ink-900);
            margin: 0 0 6px;
            letter-spacing: -0.02em;
        }

        .profile-role-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            background: var(--gold-light);
            color: var(--gold);
            border: 1px solid rgba(200, 150, 62, .2);
        }

        /* ── stats row ── */
        .profile-stats {
            display: flex;
            padding: 0 28px;
            border-bottom: 1px solid var(--sand-200);
        }

        .stat-item {
            flex: 1;
            padding: 18px 0;
            text-align: center;
        }

        .stat-item+.stat-item {
            border-left: 1px solid var(--sand-200);
        }

        .stat-value {
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--ink-900);
            line-height: 1;
            margin-bottom: 4px;
        }

        .stat-label {
            font-size: 0.67rem;
            color: var(--ink-300);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* ── info rows ── */
        .profile-info {
            padding: 8px 28px 20px;
        }

        .info-row {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 0;
            border-bottom: 1px solid var(--sand-100);
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-icon-wrap {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .info-icon-wrap.clr-terracotta {
            background: var(--terracotta-light);
            color: var(--terracotta);
        }

        .info-icon-wrap.clr-gold {
            background: var(--gold-light);
            color: var(--gold);
        }

        .info-icon-wrap.clr-sage {
            background: var(--sage-light);
            color: var(--sage);
        }

        .info-icon-wrap i {
            font-size: 0.85rem;
        }

        .info-text-label {
            font-size: 0.68rem;
            color: var(--ink-300);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 2px;
        }

        .info-text-value {
            font-size: 0.86rem;
            font-weight: 600;
            color: var(--ink-700);
        }

        .status-dot {
            display: inline-block;
            width: 7px;
            height: 7px;
            background: #6bbf7a;
            border-radius: 50%;
            margin-right: 5px;
            vertical-align: middle;
        }

        /* ── actions ── */
        .profile-actions {
            padding: 0 28px 28px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .btn-admin-dash {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 16px;
            border-radius: 12px;
            background: var(--ink-900);
            color: #fff;
            font-size: 0.83rem;
            font-weight: 600;
            text-decoration: none;
            letter-spacing: 0.01em;
            transition: opacity .18s;
        }

        .btn-admin-dash:hover {
            opacity: .82;
        }

        .btn-row {
            display: flex;
            gap: 10px;
        }

        .btn-edit-profil {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 11px 14px;
            border-radius: 12px;
            background: var(--terracotta);
            color: #fff;
            font-size: 0.83rem;
            font-weight: 600;
            text-decoration: none;
            transition: opacity .18s, transform .18s;
        }

        .btn-edit-profil:hover {
            opacity: .88;
            transform: translateY(-1px);
        }

        .btn-logout {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 11px 14px;
            border-radius: 12px;
            background: transparent;
            color: var(--ink-500);
            font-size: 0.83rem;
            font-weight: 600;
            text-decoration: none;
            border: 1.5px solid var(--sand-200);
            transition: background .18s, color .18s;
        }

        .btn-logout:hover {
            background: #fdf0f0;
            color: #b03030;
            border-color: #f0baba;
        }

        /* ── responsive ── */
        @media (max-width: 480px) {
            .profile-identity {
                padding: 54px 20px 18px;
            }

            .profile-stats {
                padding: 0 20px;
            }

            .profile-info {
                padding: 8px 20px 18px;
            }

            .profile-actions {
                padding: 0 20px 24px;
            }
        }
    </style>
</head>

<body>

    <?php include 'components/navbar.php'; ?>

    <div class="profile-wrapper">
        <div class="profile-card">

            <!-- BANNER + AVATAR -->
            <div class="profile-banner">
                <div class="profile-avatar-wrap">
                    <div class="profile-avatar">
                        <?php if (!empty($user['foto_profil'])): ?>
                            <img src="assets/image/profile/<?= htmlspecialchars($user['foto_profil']) ?>"
                                alt="Foto Profil"
                                onerror="this.parentElement.innerHTML='<?= $inisial ?>'">
                        <?php else: ?>
                            <?= $inisial ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- IDENTITY -->
            <div class="profile-identity">
                <p class="profile-nama"><?= htmlspecialchars($user['nama']) ?></p>
                <span class="profile-role-badge">
                    <i class="fas fa-<?= $user['role'] === 'admin' ? 'shield-halved' : 'user' ?>"></i>
                    <?= $user['role'] === 'admin' ? 'Administrator' : 'Pengguna' ?>
                </span>
            </div>

            <!-- STATS -->
            <div class="profile-stats">
                <div class="stat-item">
                    <div class="stat-value"><?= $total_favorit ?></div>
                    <div class="stat-label">Favorit</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value"><?= $tahun ?></div>
                    <div class="stat-label">Tahun Bergabung</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value" style="font-size:.9rem; padding-top:2px;">
                        <span class="status-dot"></span><?= ucfirst($user['status']) ?>
                    </div>
                    <div class="stat-label">Status</div>
                </div>
            </div>

            <!-- INFO -->
            <div class="profile-info">

                <div class="info-row">
                    <div class="info-icon-wrap clr-terracotta">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <div class="info-text-label">Email</div>
                        <div class="info-text-value"><?= htmlspecialchars($user['email']) ?></div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-icon-wrap clr-gold">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div>
                        <div class="info-text-label">Bergabung sejak</div>
                        <div class="info-text-value"><?= $tanggal_indonesia ?></div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-icon-wrap clr-sage">
                        <i class="fas fa-heart"></i>
                    </div>
                    <div>
                        <div class="info-text-label">Konten Favorit</div>
                        <div class="info-text-value"><?= $total_favorit ?> konten disimpan</div>
                    </div>
                </div>

            </div>

            <!-- ACTIONS -->
            <div class="profile-actions">

                <?php if (isAdmin()): ?>
                    <a href="admin/dashboard.php" class="btn-admin-dash">
                        <i class="fas fa-chart-line"></i>
                        Dashboard Admin
                    </a>
                <?php endif; ?>

                <div class="btn-row">
                    <a href="edit_profil.php" class="btn-edit-profil">
                        <i class="fas fa-pen"></i>
                        Edit Profil
                    </a>
                    <a href="proses/proses_logout.php" class="btn-logout">
                        <i class="fas fa-right-from-bracket"></i>
                        Keluar
                    </a>
                </div>

            </div>

        </div>
    </div>

    <?php include 'components/footer.php'; ?>

</body>

</html>