
<?php
require_once '../includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $id = (int) ($_POST['id'] ?? 0);

    $stmt = $pdo->prepare(
        "SELECT status_memilih FROM voters WHERE id = ?"
    );
    $stmt->execute([$id]);
    $voter = $stmt->fetch();

    if (!$voter) {
        set_flash('error', 'Pemilih tidak ditemukan.');
    } elseif ((int) $voter['status_memilih'] === 1) {
        set_flash('error', 'Token tidak dapat diperbarui karena pemilih sudah memilih.');
    } else {
        $token = generate_token();

        $stmt = $pdo->prepare(
            "UPDATE voters SET token = ? WHERE id = ?"
        );
        $stmt->execute([$token, $id]);

        set_flash('success', 'Token baru berhasil dibuat: ' . $token);
    }

    redirect('admin/buat_token.php');
}

$pemilih = $pdo->query("
    SELECT id, nama, kelas, token, status_memilih
    FROM voters
    ORDER BY nama ASC
")->fetchAll();

require_once '../includes/header.php';
require_once '../includes/footer.php';

page_header('Buat Token Pemilih', 'admin');
?>

<div class="page-intro">
    <h2>Generator Token</h2>
    <p>Buat token unik untuk siswa yang belum menggunakan hak pilih.</p>
</div>

<div class="panel">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pemilih</th>
                    <th>Kelas</th>
                    <th>Token</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pemilih as $i => $p): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= e($p['nama']) ?></td>
                        <td><?= e($p['kelas']) ?></td>
                        <td><span class="token-badge"><?= e($p['token']) ?></span></td>
                        <td>
                            <?= $p['status_memilih']
                                ? '<span class="badge-success">Sudah Memilih</span>'
                                : '<span class="badge-warning">Belum Memilih</span>' ?>
                        </td>
                        <td>
                            <?php if (!$p['status_memilih']): ?>
                                <form method="POST"
                                      onsubmit="return confirm('Buat token baru untuk pemilih ini? Token lama tidak akan berlaku.')">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id"
                                           value="<?= (int) $p['id'] ?>">
                                    <button class="btn btn-primary btn-small">
                                        Buat Token
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="muted">Tidak tersedia</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (!$pemilih): ?>
                    <tr>
                        <td colspan="6" class="empty-state">
                            Belum ada pemilih.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php page_footer('admin'); ?>
