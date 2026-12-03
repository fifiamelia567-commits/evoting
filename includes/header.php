
<?php
require_once __DIR__ . '/functions.php';

function page_header($title, $role = 'public')
{
    $base = BASE_URL;
    $current = basename($_SERVER['PHP_SELF']);
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= e($title) ?> - E-Voting SMK PGRI 2 Ponorogo</title>
        <link rel="stylesheet" href="<?= $base ?>assets/css/style.css?v=5">
    </head>
    <body>

    <?php if ($role === 'admin'): ?>

        <div class="app-shell">
            <aside class="sidebar">
                <div class="brand">
                    <img class="brand-icon"
                         src="<?= $base ?>assets/img/logo-pgri.png"
                         alt="Logo SMK PGRI 2 Ponorogo">
                    <div>
                        <h2>E-VOTING</h2>
                        <small>SMK PGRI 2 PONOROGO</small>
                    </div>
                </div>

                <div class="sidebar-label">MENU UTAMA</div>

                <nav class="sidebar-nav">
                    <a class="<?= $current === 'dashboard.php' ? 'active' : '' ?>"
                       href="<?= $base ?>admin/dashboard.php">
                        <span>▦</span> Dashboard
                    </a>

                    <a class="<?= $current === 'kandidat.php' ? 'active' : '' ?>"
                       href="<?= $base ?>admin/kandidat.php">
                        <span>♙</span> Data Kandidat
                    </a>

                    <a class="<?= $current === 'pemilih.php' ? 'active' : '' ?>"
                       href="<?= $base ?>admin/pemilih.php">
                        <span>♧</span> Data Pemilih
                    </a>

                    <a class="<?= $current === 'buat_token.php' ? 'active' : '' ?>"
                       href="<?= $base ?>admin/buat_token.php">
                        <span>⌑</span> Buat Token
                    </a>

                    <a class="<?= $current === 'daftar_rfid.php' ? 'active' : '' ?>"
                       href="<?= $base ?>admin/daftar_rfid.php">
                        <span>▣</span> Daftar RFID
                    </a>

                    <div class="sidebar-label">PEMILIHAN</div>

                    <a class="<?= $current === 'pengaturan.php' ? 'active' : '' ?>"
                       href="<?= $base ?>admin/pengaturan.php">
                        <span>⚙</span> Pengaturan
                    </a>

                    <a class="<?= $current === 'hasil.php' ? 'active' : '' ?>"
                       href="<?= $base ?>admin/hasil.php">
                        <span>▤</span> Quick Count
                    </a>
                </nav>

                <div class="sidebar-bottom">
                    <a href="<?= $base ?>logout.php" class="logout-link">
                        ↪ Keluar
                    </a>
                    <small>© <?= date('Y') ?> SMK PGRI 2 Ponorogo</small>
                </div>
            </aside>

            <div class="main-area">
                <header class="topbar">
                    <div>
                        <h1><?= e($title) ?></h1>
                        <p>Panel Administrator E-Voting</p>
                    </div>
                    <div class="admin-profile">
                        <div class="profile-avatar">A</div>
                        <div>
                            <strong>Administrator</strong>
                            <small>Admin</small>
                        </div>
                    </div>
                </header>

                <main class="content">

    <?php elseif ($role === 'voter'): ?>

        <header class="voter-topbar">
            <a href="<?= $base ?>pemilih/kandidat.php" class="brand">
                <img class="brand-icon"
                     src="<?= $base ?>assets/img/logo-pgri.png"
                     alt="Logo SMK PGRI 2 Ponorogo">
                <div>
                    <h2>E-VOTING</h2>
                    <small>SMK PGRI 2 PONOROGO</small>
                </div>
            </a>

            <a href="<?= $base ?>logout.php" class="btn btn-light">
                Keluar
            </a>
        </header>

        <main class="voter-content">

    <?php else: ?>

        <main class="public-content">

    <?php endif; ?>

    <?php
    $flash = get_flash();

    if ($flash):
    ?>
        <div class="alert alert-<?= e($flash['type']) ?>">
            <?= e($flash['message']) ?>
        </div>
    <?php endif; ?>
    <?php
}
