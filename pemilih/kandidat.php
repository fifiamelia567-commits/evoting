
<?php
require_once '../includes/auth.php';
require_voter();

$stmt = $pdo->prepare(
    "SELECT id, nama, kelas, status_memilih FROM voters WHERE id = ?"
);
$stmt->execute([$_SESSION['voter_id']]);
$pemilih = $stmt->fetch();

if (!$pemilih) {
    unset($_SESSION['voter_id']);
    redirect('login_pemilih.php');
}

$status = $pdo->query(
    "SELECT status_pemilihan FROM settings WHERE id = 1"
)->fetchColumn();

$kandidat = [];

if ($status === 'dibuka' && (int) $pemilih['status_memilih'] === 0) {
    $kandidat = $pdo->query("
        SELECT * FROM candidates
        ORDER BY nomor_urut ASC
    ")->fetchAll();
}

require_once '../includes/header.php';
require_once '../includes/footer.php';

page_header('Bilik Suara Digital', 'voter');
?>

<div class="voter-welcome">
    <div>
        <span class="eyebrow">BILIK SUARA DIGITAL</span>
        <h2>Selamat datang, <?= e($pemilih['nama']) ?>!</h2>
        <p>
            <?= e($pemilih['kelas']) ?> ·
            Berikan suara untuk kandidat pilihanmu.
        </p>
    </div>

    <div class="voter-step">
        <span>01</span>
        HAK PILIH
    </div>
</div>

<?php if ($status !== 'dibuka'): ?>

    <div class="panel locked-panel">
        <div class="locked-icon">◷</div>
        <h2>Pemilihan Belum Dibuka</h2>
        <p>
            Saat ini pemilihan sedang ditutup.
            Silakan kembali ketika panitia sudah membuka pemilihan.
        </p>
    </div>

<?php elseif ((int) $pemilih['status_memilih'] === 1): ?>

    <div class="panel success-panel">
        <div class="success-icon">✓</div>
        <h2>Hak Pilih Sudah Digunakan</h2>
        <p>
            Suara Anda sudah berhasil tercatat di sistem.
            Terima kasih telah berpartisipasi dalam pemilihan.
        </p>
        <a href="<?= BASE_URL ?>logout.php" class="btn btn-primary">
            Logout
        </a>
    </div>

<?php elseif (!$kandidat): ?>

    <div class="panel locked-panel">
        <h2>Belum Ada Kandidat</h2>
        <p>Silakan hubungi administrator sekolah.</p>
    </div>

<?php else: ?>

    <div class="voting-instruction">
        <div class="instruction-icon">i</div>
        <div>
            <strong>Petunjuk Pemilihan</strong>
            <p>
                Pilih satu kandidat. Periksa kembali pilihanmu
                sebelum menekan tombol konfirmasi.
            </p>
        </div>
    </div>

    <form action="<?= BASE_URL ?>pemilih/simpan_suara.php"
          method="POST"
          id="votingForm">

        <?= csrf_field() ?>

        <div class="candidate-voting-grid">

            <?php foreach ($kandidat as $k): ?>
                <label class="voting-candidate">

                    <input type="radio"
                           name="candidate_id"
                           value="<?= (int) $k['id'] ?>"
                           required>

                    <div class="voting-candidate-inner">

                        <div class="candidate-choice">
                            <span class="choice-circle"></span>
                            Pilih Kandidat
                        </div>

                        <?php if ($k['foto']): ?>
                            <img
                                class="voting-photo"
                                src="<?= BASE_URL ?>uploads/kandidat/<?= e($k['foto']) ?>"
                                alt="Foto <?= e($k['nama']) ?>">
                        <?php else: ?>
                            <div class="voting-photo photo-placeholder">
                                <?= e(strtoupper(substr($k['nama'], 0, 1))) ?>
                            </div>
                        <?php endif; ?>

                        <div class="candidate-voting-info">
                            <span class="candidate-number">
                                NOMOR URUT <?= e($k['nomor_urut']) ?>
                            </span>

                            <h3><?= e($k['nama']) ?></h3>
                            <p><?= e($k['kelas']) ?></p>
                        </div>

                        <div class="candidate-detail">
                            <strong>Visi</strong>
                            <p><?= nl2br(e($k['visi'])) ?></p>
                        </div>

                        <div class="candidate-detail">
                            <strong>Misi</strong>
                            <p><?= nl2br(e($k['misi'])) ?></p>
                        </div>
                    </div>
                </label>
            <?php endforeach; ?>

        </div>

        <div class="vote-submit-area">
            <div>
                <strong>Sudah menentukan pilihan?</strong>
                <p>Pastikan pilihanmu sudah benar sebelum konfirmasi.</p>
            </div>

            <button type="submit" class="btn btn-primary btn-large">
                Konfirmasi Pilihan Saya →
            </button>
        </div>
    </form>

<?php endif; ?>

<?php page_footer('voter'); ?>
