
<?php
require_once 'includes/functions.php';

$jumlah = (int) $pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();

if ($jumlah > 0) {
    exit('Admin sudah tersedia. Hapus file buat_admin.php demi keamanan.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || strlen($username) < 4) {
        $error = 'Username minimal 4 karakter.';
    } elseif (strlen($password) < 8) {
        $error = 'Password minimal 8 karakter.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            "INSERT INTO admins (username, password) VALUES (?, ?)"
        );
        $stmt->execute([$username, $hash]);

        set_flash('success', 'Admin berhasil dibuat. Silakan login.');
        redirect('login_admin.php');
    }
}

require_once 'includes/header.php';
require_once 'includes/footer.php';

page_header('Buat Admin');
?>

<div class="auth-card">
    <img class="auth-logo"
         src="<?= BASE_URL ?>assets/img/logo-pgri.png"
         alt="Logo SMK PGRI 2 Ponorogo">
    <span class="eyebrow">SMK PGRI 2 PONOROGO</span>
    <h2>Buat Administrator</h2>
    <p>Buat akun admin pertama aplikasi E-Voting.</p>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <?= csrf_field() ?>

        <label>Username</label>
        <input type="text" name="username" required minlength="4">

        <label>Password</label>
        <input type="password" name="password" required minlength="8">

        <button type="submit" class="btn btn-primary btn-full">
            Buat Akun Admin
        </button>
    </form>
</div>

<?php page_footer(); ?>
