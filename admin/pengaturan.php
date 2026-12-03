
<?php
require_once '../includes/auth.php';
require_admin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'buka') {
        $jumlahKandidat = (int) $pdo->query(
            "SELECT COUNT(*) FROM candidates"
        )->fetchColumn();

        if ($jumlahKandidat < 3) {
            $error = 'Pemilihan belum dapat dibuka. Tambahkan minimal 3 kandidat.';
        } else {
            $stmt = $pdo->prepare("
                UPDATE settings
                SET status_pemilihan = 'dibuka'
                WHERE id = 1
            ");
            $stmt->execute();

            set_flash('success', 'Pemilihan berhasil dibuka.');
            redirect('admin/pengaturan.php');
        }
    }

    if ($aksi === 'tutup') {
        $stmt = $pdo->prepare("
            UPDATE settings
            SET status_pemilihan = 'ditutup'
            WHERE id = 1
        ");
        $stmt->execute();

        set_flash('success', 'Pemilihan berhasil ditutup.');
        redirect('admin/pengaturan.php');
    }
}

$status = $pdo->query(
    "SELECT status_pemilihan FROM settings WHERE id = 1"
)->fetchColumn();

$totalKandidat = (int) $pdo->query(
    "SELECT COUNT(*) FROM candidates"
)->fetchColumn();

$totalSuara = (int) $pdo->query(
    "SELECT COUNT(*) FROM votes"
)->fetchColumn();

require_once '../includes/header.php';
require_once '../includes/footer.php';

page_header('Pengaturan Pemilihan', 'admin');
?>

<div class="page-intro">
    <h2>Pengaturan Pemilihan</h2>
    <p>Atur kapan siswa dapat memberikan suara.</p>
</div>

<?php if ($error): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>

<div class="settings-card">
    <span class="eyebrow">STATUS SISTEM</span>

    <?php if ($status === 'dibuka'): ?>
        <div class="large-status status-open">
            <span></span>
            PEMILIHAN SEDANG DIBUKA
        </div>
        <p>Siswa dapat login dan memberikan suara.</p>
    <?php else: ?>
        <div class="large-status status-closed">
            <span></span>
            PEMILIHAN SEDANG DITUTUP
        </div>
        <p>Siswa tidak dapat mengirimkan suara.</p>
    <?php endif; ?>

    <div class="settings-stats">
        <div>
            <strong><?= $totalKandidat ?></strong>
            <span>Jumlah Kandidat</span>
        </div>
        <div>
            <strong><?= $totalSuara ?></strong>
            <span>Suara Masuk</span>
        </div>
    </div>

    <?php if ($status === 'ditutup'): ?>
        <form method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="aksi" value="buka">
            <button class="btn btn-success btn-full" type="submit"
                    onclick="return confirm('Buka pemilihan sekarang?')">
                Buka Pemilihan
            </button>
        </form>
    <?php else: ?>
        <form method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="aksi" value="tutup">
            <button class="btn btn-danger btn-full" type="submit"
                    onclick="return confirm('Tutup pemilihan sekarang?')">
                Tutup Pemilihan
            </button>
        </form>
    <?php endif; ?>
</div>

<div class="alert alert-info">
    Quick count hanya dapat diakses administrator ketika status pemilihan
    sudah ditutup. Suara pemilih yang sudah tersimpan tidak dihapus
    ketika status pemilihan diubah.
</div>

<?php page_footer('admin'); ?>
