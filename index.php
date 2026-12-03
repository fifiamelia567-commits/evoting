
<?php
require_once 'includes/functions.php';

if (!empty($_SESSION['admin_id'])) {
    redirect('admin/dashboard.php');
}

if (!empty($_SESSION['voter_id'])) {
    redirect('pemilih/kandidat.php');
}

require_once 'includes/header.php';
require_once 'includes/footer.php';

page_header('E-Voting Sekolah');
?>

<section class="hero">
    <div class="hero-content">
        <div class="hero-brand">
            <img class="school-emblem"
                 width="38"
                 height="48"
                 src="<?= BASE_URL ?>assets/img/logo-pgri.png"
                 alt="Logo SMK PGRI 2 Ponorogo">
            <span class="hero-badge">SMK PGRI 2 PONOROGO · SISTEM PEMILIHAN DIGITAL</span>
        </div>

        <h1>Suaramu Menentukan<br>
            <span>Masa Depan Organisasi.</span>
        </h1>

        <p>
            Selamat datang di aplikasi E-Voting SMK PGRI 2 Ponorogo.
            Pilih kandidat terbaik secara mudah, aman, dan transparan.
        </p>

        <div class="hero-buttons">
            <a href="<?= BASE_URL ?>login_pemilih.php"
               class="btn btn-primary">
                Login dengan Token
            </a>

            <a href="<?= BASE_URL ?>login_rfid.php"
               class="btn btn-outline">
                Login dengan RFID
            </a>
        </div>
    </div>

    <div class="hero-visual">
        <div class="voting-card">
            <div class="voting-icon">✓</div>
            <h3>Satu Suara</h3>
            <p>Satu siswa hanya memiliki satu hak pilih.</p>
            <div class="voting-line"></div>
            <div class="mini-stat">
                <span>PEMILIHAN</span>
                <strong>E-VOTING SEKOLAH</strong>
            </div>
        </div>
    </div>
</section>

<section class="login-options">
    <div class="section-heading">
        <span class="eyebrow">PILIH METODE LOGIN</span>
        <h2>Mulai Berikan Suaramu</h2>
        <p>Gunakan salah satu metode login yang telah didaftarkan panitia.</p>
    </div>

    <div class="option-grid">
        <a href="<?= BASE_URL ?>login_pemilih.php" class="option-card">
            <div class="option-icon">01</div>
            <h3>Login Token</h3>
            <p>Masuk dengan memasukkan kode unik pemilih.</p>
            <span>Masuk sekarang →</span>
        </a>

        <a href="<?= BASE_URL ?>login_rfid.php" class="option-card">
            <div class="option-icon">02</div>
            <h3>Login RFID</h3>
            <p>Masuk menggunakan kartu RFID yang telah terdaftar.</p>
            <span>Masuk sekarang →</span>
        </a>

        <a href="<?= BASE_URL ?>login_admin.php" class="option-card">
            <div class="option-icon">03</div>
            <h3>Administrator</h3>
            <p>Kelola kandidat, pemilih, dan hasil pemilihan.</p>
            <span>Login admin →</span>
        </a>
    </div>
</section>

<?php page_footer(); ?>
