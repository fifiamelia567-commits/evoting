
<?php
require_once 'includes/functions.php';

if (!empty($_SESSION['voter_id'])) {
    redirect('pemilih/kandidat.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $token = strtoupper(trim($_POST['token'] ?? ''));

    $stmt = $pdo->prepare(
        "SELECT * FROM voters WHERE token = ? LIMIT 1"
    );
    $stmt->execute([$token]);
    $voter = $stmt->fetch();

    if (!$voter) {
        $error = 'Token tidak terdaftar.';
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

page_header('Login Token');
?>

<div class="auth-card">
    <img class="auth-logo"
         src="<?= BASE_URL ?>assets/img/logo-pgri.png"
         alt="Logo SMK PGRI 2 Ponorogo">
    <span class="eyebrow">SMK PGRI 2 PONOROGO · LOGIN PEMILIH</span>

    <h2>Masuk dengan Token</h2>
    <p>Masukkan kode token yang telah diberikan oleh panitia.</p>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <?= csrf_field() ?>

        <label>Kode Token</label>
        <input
            type="text"
            name="token"
            placeholder="Contoh: EV1234567890"
            required
            autofocus
        >

        <button class="btn btn-primary btn-full" type="submit">
            Masuk ke Bilik Suara
        </button>
    </form>

    <a href="<?= BASE_URL ?>login_rfid.php" class="back-link">
        Login menggunakan RFID
    </a>
</div>

<?php page_footer(); ?>
