
<?php
require_once '../includes/auth.php';
require_admin();

$error = '';
$edit = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $aksi = $_POST['aksi'] ?? '';

    try {
        if ($aksi === 'simpan') {
            $id = (int) ($_POST['id'] ?? 0);
            $nomor = (int) ($_POST['nomor_urut'] ?? 0);
            $nama = trim($_POST['nama'] ?? '');
            $kelas = trim($_POST['kelas'] ?? '');
            $visi = trim($_POST['visi'] ?? '');
            $misi = trim($_POST['misi'] ?? '');

            if ($nomor < 1 || $nama === '' || $kelas === '' ||
                $visi === '' || $misi === '') {
                throw new RuntimeException('Semua data kandidat wajib diisi.');
            }

            $fotoBaru = upload_foto($_FILES['foto'] ?? null);

            if ($id > 0) {
                $stmt = $pdo->prepare(
                    "SELECT foto FROM candidates WHERE id = ?"
                );
                $stmt->execute([$id]);
                $lama = $stmt->fetch();

                if (!$lama) {
                    throw new RuntimeException('Data kandidat tidak ditemukan.');
                }

                $foto = $fotoBaru ?: $lama['foto'];

                $stmt = $pdo->prepare("
                    UPDATE candidates
                    SET nomor_urut = ?, nama = ?, kelas = ?,
                        foto = ?, visi = ?, misi = ?
                    WHERE id = ?
                ");

                $stmt->execute([
                    $nomor, $nama, $kelas, $foto, $visi, $misi, $id
                ]);

                if ($fotoBaru && $lama['foto']) {
                    hapus_foto($lama['foto']);
                }

                set_flash('success', 'Data kandidat berhasil diperbarui.');
            } else {
                $stmt = $pdo->prepare("
                    INSERT INTO candidates
                    (nomor_urut, nama, kelas, foto, visi, misi)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");

                $stmt->execute([
                    $nomor, $nama, $kelas, $fotoBaru, $visi, $misi
                ]);

                set_flash('success', 'Kandidat berhasil ditambahkan.');
            }

            redirect('admin/kandidat.php');
        }

        if ($aksi === 'hapus') {
            $id = (int) ($_POST['id'] ?? 0);

            $stmt = $pdo->prepare(
                "SELECT foto FROM candidates WHERE id = ?"
            );
            $stmt->execute([$id]);
            $kandidat = $stmt->fetch();

            if (!$kandidat) {
                throw new RuntimeException('Kandidat tidak ditemukan.');
            }

            $stmt = $pdo->prepare(
                "SELECT COUNT(*) FROM votes WHERE candidate_id = ?"
            );
            $stmt->execute([$id]);

            if ((int) $stmt->fetchColumn() > 0) {
                throw new RuntimeException(
                    'Kandidat tidak dapat dihapus karena sudah memiliki suara.'
                );
            }

            $stmt = $pdo->prepare(
                "DELETE FROM candidates WHERE id = ?"
            );
            $stmt->execute([$id]);

            hapus_foto($kandidat['foto']);

            set_flash('success', 'Kandidat berhasil dihapus.');
            redirect('admin/kandidat.php');
        }
    } catch (Throwable $e) {
        $error = $e instanceof PDOException
            ? 'Nomor urut sudah digunakan atau terjadi kesalahan database.'
            : $e->getMessage();
    }
}

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare(
        "SELECT * FROM candidates WHERE id = ?"
    );
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch();

    if (!$edit) {
        set_flash('error', 'Kandidat tidak ditemukan.');
        redirect('admin/kandidat.php');
    }
}

$kandidat = $pdo->query(
    "SELECT * FROM candidates ORDER BY nomor_urut ASC"
)->fetchAll();

require_once '../includes/header.php';
require_once '../includes/footer.php';

page_header('Manajemen Kandidat', 'admin');
?>

<div class="page-intro">
    <h2>Data Kandidat</h2>
    <p>Kelola informasi calon ketua organisasi sekolah.</p>
</div>

<?php if ($error): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>

<div class="panel">
    <div class="panel-heading">
        <div>
            <h3><?= $edit ? 'Edit Kandidat' : 'Tambah Kandidat' ?></h3>
            <p>Isi informasi kandidat dengan benar.</p>
        </div>
    </div>

    <form method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="aksi" value="simpan">
        <input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">

        <div class="form-grid">
            <div>
                <label>Nomor Urut</label>
                <input type="number" name="nomor_urut"
                       min="1" required
                       value="<?= e($edit['nomor_urut'] ?? '') ?>">
            </div>

            <div>
                <label>Nama Kandidat</label>
                <input type="text" name="nama" required
                       value="<?= e($edit['nama'] ?? '') ?>">
            </div>

            <div>
                <label>Kelas</label>
                <input type="text" name="kelas" required
                       placeholder="Contoh: XII RPL 1"
                       value="<?= e($edit['kelas'] ?? '') ?>">
            </div>

            <div>
                <label>Foto Kandidat</label>
                <input type="file" name="foto"
                       accept=".jpg,.jpeg,.png,.webp">
                <small>Format JPG, PNG, WEBP. Maksimal 2 MB.</small>
            </div>
        </div>

        <?php if (!empty($edit['foto'])): ?>
            <div class="current-photo">
                <img src="<?= BASE_URL ?>uploads/kandidat/<?= e($edit['foto']) ?>"
                     alt="Foto kandidat">
                <span>Foto saat ini</span>
            </div>
        <?php endif; ?>

        <label>Visi</label>
        <textarea name="visi" rows="3" required><?= e($edit['visi'] ?? '') ?></textarea>

        <label>Misi</label>
        <textarea name="misi" rows="4" required><?= e($edit['misi'] ?? '') ?></textarea>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <?= $edit ? 'Simpan Perubahan' : 'Tambah Kandidat' ?>
            </button>

            <?php if ($edit): ?>
                <a href="<?= BASE_URL ?>admin/kandidat.php"
                   class="btn btn-light">Batal</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="panel">
    <div class="panel-heading">
        <div>
            <h3>Daftar Kandidat</h3>
            <p>Total <?= count($kandidat) ?> kandidat terdaftar.</p>
        </div>
    </div>

    <div class="candidate-admin-grid">
        <?php if (!$kandidat): ?>
            <p>Belum ada kandidat yang ditambahkan.</p>
        <?php endif; ?>

        <?php foreach ($kandidat as $k): ?>
            <div class="candidate-admin-card">
                <div class="candidate-number">
                    <?= e($k['nomor_urut']) ?>
                </div>

                <?php if ($k['foto']): ?>
                    <img
                        src="<?= BASE_URL ?>uploads/kandidat/<?= e($k['foto']) ?>"
                        alt="Foto <?= e($k['nama']) ?>"
                        class="candidate-photo">
                <?php else: ?>
                    <div class="candidate-photo photo-placeholder">
                        <?= e(strtoupper(substr($k['nama'], 0, 1))) ?>
                    </div>
                <?php endif; ?>

                <h3><?= e($k['nama']) ?></h3>
                <p><?= e($k['kelas']) ?></p>

                <div class="candidate-detail">
                    <strong>Visi</strong>
                    <p><?= nl2br(e($k['visi'])) ?></p>
                </div>

                <div class="candidate-detail">
                    <strong>Misi</strong>
                    <p><?= nl2br(e($k['misi'])) ?></p>
                </div>

                <div class="form-actions">
                    <a href="?edit=<?= (int) $k['id'] ?>"
                       class="btn btn-light">Edit</a>

                    <form method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus kandidat ini?')">
                        <?= csrf_field() ?>
                        <input type="hidden" name="aksi" value="hapus">
                        <input type="hidden" name="id" value="<?= (int) $k['id'] ?>">
                        <button class="btn btn-danger" type="submit">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if (count($kandidat) < 3): ?>
        <div class="alert alert-warning">
            Jobsheet mensyaratkan minimal 3 kandidat.
            Tambahkan kandidat hingga jumlahnya minimal 3.
        </div>
    <?php endif; ?>
</div>

<?php page_footer('admin'); ?>
