
<?php
require_once '../includes/auth.php';
require_admin();

$error = '';
$edit = null;
$pageInput = $_GET['page'] ?? ($_POST['page'] ?? 1);
$requestedPage = filter_var($pageInput, FILTER_VALIDATE_INT);

if ($requestedPage === false || $requestedPage < 1) {
    $requestedPage = 1;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $aksi = $_POST['aksi'] ?? '';

    try {
        if ($aksi === 'simpan') {
            $id = (int) ($_POST['id'] ?? 0);
            $nama = trim($_POST['nama'] ?? '');
            $kelas = trim($_POST['kelas'] ?? '');
            $token = strtoupper(trim($_POST['token'] ?? ''));

            if ($nama === '' || $kelas === '') {
                throw new RuntimeException('Nama dan kelas wajib diisi.');
            }

            if ($id > 0) {
                $stmt = $pdo->prepare(
                    "SELECT * FROM voters WHERE id = ?"
                );
                $stmt->execute([$id]);
                $lama = $stmt->fetch();

                if (!$lama) {
                    throw new RuntimeException('Pemilih tidak ditemukan.');
                }

                if ($token === '') {
                    $token = $lama['token'];
                }

                $stmt = $pdo->prepare("
                    UPDATE voters
                    SET nama = ?, kelas = ?, token = ?
                    WHERE id = ?
                ");
                $stmt->execute([$nama, $kelas, $token, $id]);

                set_flash('success', 'Data pemilih berhasil diperbarui.');
            } else {
                if ($token === '') {
                    $token = generate_token();
                }

                $stmt = $pdo->prepare("
                    INSERT INTO voters (nama, kelas, token)
                    VALUES (?, ?, ?)
                ");
                $stmt->execute([$nama, $kelas, $token]);

                set_flash('success', 'Pemilih berhasil ditambahkan.');
            }

            redirect('admin/pemilih.php?page=' . $requestedPage);
        }

        if ($aksi === 'hapus') {
            $id = (int) ($_POST['id'] ?? 0);

            $stmt = $pdo->prepare(
                "SELECT COUNT(*) FROM votes WHERE voter_id = ?"
            );
            $stmt->execute([$id]);

            if ((int) $stmt->fetchColumn() > 0) {
                throw new RuntimeException(
                    'Pemilih yang sudah memberikan suara tidak dapat dihapus.'
                );
            }

            $stmt = $pdo->prepare(
                "DELETE FROM voters WHERE id = ?"
            );
            $stmt->execute([$id]);

            set_flash('success', 'Data pemilih berhasil dihapus.');
            redirect('admin/pemilih.php?page=' . $requestedPage);
        }
    } catch (PDOException $e) {
        $error = 'Token sudah digunakan atau terjadi kesalahan database.';
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare(
        "SELECT * FROM voters WHERE id = ?"
    );
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch();

    if (!$edit) {
        set_flash('error', 'Data pemilih tidak ditemukan.');
        redirect('admin/pemilih.php?page=' . $requestedPage);
    }
}

$totalPemilih = (int) $pdo->query(
    "SELECT COUNT(*) FROM voters"
)->fetchColumn();
$perHalaman = 10;
$totalHalaman = max(1, (int) ceil($totalPemilih / $perHalaman));
$halaman = min($requestedPage, $totalHalaman);
$offset = ($halaman - 1) * $perHalaman;

$stmt = $pdo->prepare("
    SELECT * FROM voters
    ORDER BY nama ASC, id ASC
    LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':limit', $perHalaman, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$pemilih = $stmt->fetchAll();
$barisAwal = $totalPemilih > 0 ? $offset + 1 : 0;
$barisAkhir = min($offset + $perHalaman, $totalPemilih);
$halamanAwal = max(1, $halaman - 2);
$halamanAkhir = min($totalHalaman, $halaman + 2);

require_once '../includes/header.php';
require_once '../includes/footer.php';

page_header('Manajemen Pemilih', 'admin');
?>

<div class="page-intro">
    <h2>Data Pemilih</h2>
    <p>Kelola data siswa yang berhak memberikan suara.</p>
</div>

<?php if ($error): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>

<div class="panel">
    <div class="panel-heading">
        <div>
            <h3><?= $edit ? 'Edit Pemilih' : 'Tambah Pemilih' ?></h3>
            <p>Token otomatis dibuat ketika kolom token dikosongkan.</p>
        </div>
    </div>

    <form method="POST">
        <?= csrf_field() ?>
        <input type="hidden" name="aksi" value="simpan">
        <input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
        <input type="hidden" name="page" value="<?= $halaman ?>">

        <div class="form-grid">
            <div>
                <label>Nama Siswa</label>
                <input type="text" name="nama" required
                       value="<?= e($edit['nama'] ?? '') ?>">
            </div>

            <div>
                <label>Kelas</label>
                <input type="text" name="kelas" required
                       placeholder="Contoh: XII RPL 1"
                       value="<?= e($edit['kelas'] ?? '') ?>">
            </div>

            <div class="full-width">
                <label>Token Pemilih</label>
                <input type="text" name="token"
                       placeholder="Kosongkan untuk membuat token otomatis"
                       value="<?= e($edit['token'] ?? '') ?>">
            </div>
        </div>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">
                <?= $edit ? 'Simpan Perubahan' : 'Tambah Pemilih' ?>
            </button>

            <?php if ($edit): ?>
                <a href="<?= BASE_URL ?>admin/pemilih.php?page=<?= $halaman ?>"
                   class="btn btn-light">Batal</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="panel">
    <div class="panel-heading">
        <div>
            <h3>Daftar Pemilih</h3>
            <p>Total <?= $totalPemilih ?> siswa terdaftar.</p>
        </div>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Token</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!$pemilih): ?>
                    <tr>
                        <td colspan="6" class="empty-state">
                            Belum ada data pemilih.
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($pemilih as $i => $p): ?>
                    <tr>
                        <td><?= $offset + $i + 1 ?></td>
                        <td><?= e($p['nama']) ?></td>
                        <td><?= e($p['kelas']) ?></td>
                        <td>
                            <span class="token-badge">
                                <?= e($p['token']) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($p['status_memilih']): ?>
                                <span class="badge-success">Sudah Memilih</span>
                            <?php else: ?>
                                <span class="badge-warning">Belum Memilih</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="table-actions">
                                <a href="?edit=<?= (int) $p['id'] ?>&amp;page=<?= $halaman ?>"
                                   class="btn btn-light btn-small">Edit</a>

                                <form method="POST"
                                      onsubmit="return confirm('Hapus pemilih ini?')">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="aksi" value="hapus">
                                    <input type="hidden" name="id"
                                           value="<?= (int) $p['id'] ?>">
                                    <input type="hidden" name="page"
                                           value="<?= $halaman ?>">
                                    <button type="submit"
                                            class="btn btn-danger btn-small">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="pagination">
        <span>Menampilkan <?= $barisAwal ?>–<?= $barisAkhir ?> dari <?= $totalPemilih ?> siswa</span>

        <?php if ($totalHalaman > 1): ?>
            <nav class="pagination-links" aria-label="Navigasi halaman data pemilih">
                <?php if ($halaman > 1): ?>
                    <a href="?page=<?= $halaman - 1 ?>" aria-label="Halaman sebelumnya">
                        Sebelumnya
                    </a>
                <?php else: ?>
                    <span class="pagination-disabled">Sebelumnya</span>
                <?php endif; ?>

                <?php if ($halamanAwal > 1): ?>
                    <a href="?page=1">1</a>
                    <?php if ($halamanAwal > 2): ?>
                        <span class="pagination-ellipsis">…</span>
                    <?php endif; ?>
                <?php endif; ?>

                <?php for ($nomorHalaman = $halamanAwal; $nomorHalaman <= $halamanAkhir; $nomorHalaman++): ?>
                    <?php if ($nomorHalaman === $halaman): ?>
                        <span class="pagination-current" aria-current="page">
                            <?= $nomorHalaman ?>
                        </span>
                    <?php else: ?>
                        <a href="?page=<?= $nomorHalaman ?>">
                            <?= $nomorHalaman ?>
                        </a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($halamanAkhir < $totalHalaman): ?>
                    <?php if ($halamanAkhir < $totalHalaman - 1): ?>
                        <span class="pagination-ellipsis">…</span>
                    <?php endif; ?>
                    <a href="?page=<?= $totalHalaman ?>"><?= $totalHalaman ?></a>
                <?php endif; ?>

                <?php if ($halaman < $totalHalaman): ?>
                    <a href="?page=<?= $halaman + 1 ?>" aria-label="Halaman berikutnya">
                        Selanjutnya
                    </a>
                <?php else: ?>
                    <span class="pagination-disabled">Selanjutnya</span>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    </div>
</div>

<?php page_footer('admin'); ?>
