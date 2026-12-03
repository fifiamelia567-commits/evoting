
<?php
require_once 'includes/functions.php';

if (!empty($_SESSION['voter_id'])) {
    redirect('pemilih/kandidat.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $uid = strtoupper(trim($_POST['rfid_uid'] ?? ''));

    $stmt = $pdo->prepare(
        "SELECT * FROM voters WHERE rfid_uid = ? LIMIT 1"
    );
    $stmt->execute([$uid]);
    $voter = $stmt->fetch();

    if (!$voter) {
        $error = 'UID RFID tidak terdaftar.';
    } elseif ((int) $voter['status_memilih'] === 1) {
        $error = 'Anda sudah menggunakan hak pilih.';
    } else {
        session_regenerate_id(true);

        $_SESSION['voter_id'] = $voter['id'];

        redirect('pemilih/kandidat.php');
    }
}

require_once 'includes/header.php';
require_once 'includes/footer.php';

page_header('Login RFID');
?>

<div class="auth-card">
    <img class="auth-logo"
         src="<?= BASE_URL ?>assets/img/logo-pgri.png"
         alt="Logo SMK PGRI 2 Ponorogo">
    <span class="eyebrow">SMK PGRI 2 PONOROGO · LOGIN RFID</span>

    <h2>Tempelkan Kartu RFID</h2>
    <p>Tempelkan kartu pada reader atau masukkan UID secara manual.</p>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <?= csrf_field() ?>

        <label>UID Kartu RFID</label>

        <input
            type="text"
            name="rfid_uid"
            id="rfid_uid"
            placeholder="Tempelkan kartu RFID di sini"
            autocomplete="off"
            required
            autofocus
        >

        <button class="btn btn-primary btn-full" type="submit">
            Verifikasi Kartu
        </button>
    </form>

    <a href="<?= BASE_URL ?>login_pemilih.php" class="back-link">
        Login menggunakan Token
    </a>
</div>

<?php page_footer(); ?>
