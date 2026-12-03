
<?php
require_once 'includes/functions.php';

if (!empty($_SESSION['admin_id'])) {
    redirect('admin/dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare(
        "SELECT * FROM admins WHERE username = ? LIMIT 1"
    );
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        session_regenerate_id(true);

        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];

        redirect('admin/dashboard.php');
    } else {
        $error = 'Username atau password salah.';
    }
}

require_once 'includes/header.php';
require_once 'includes/footer.php';

page_header('Login Administrator');
?>

<div class="auth-card">
    <img class="auth-logo"
         src="<?= BASE_URL ?>assets/img/logo-pgri.png"
         alt="Logo SMK PGRI 2 Ponorogo">
    <span class="eyebrow">SMK PGRI 2 PONOROGO · PANEL ADMINISTRATOR</span>

    <h2>Selamat Datang</h2>
    <p>Silakan login untuk mengelola pemilihan.</p>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <?= csrf_field() ?>

        <label>Username</label>
        <input type="text" name="username" placeholder="Masukkan username" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Masukkan password" required>

        <button class="btn btn-primary btn-full" type="submit">
            Login Administrator
        </button>
    </form>

    <a href="<?= BASE_URL ?>index.php" class="back-link">
        ← Kembali ke halaman utama
    </a>
</div>

<?php page_footer(); ?>
