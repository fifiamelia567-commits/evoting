
<?php
require_once __DIR__ . '/../includes/auth.php';

require_admin();

$error = '';

$namaInput = '';
$kelasInput = '';
$uidInput = '';

/* ======================================
   PROSES TAMBAH PEMILIH DAN RFID
====================================== */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $aksi = $_POST['aksi'] ?? '';

    try {

        /* TAMBAH PEMILIH BARU */

        if ($aksi === 'tambah') {

            $nama = trim($_POST['nama'] ?? '');
            $kelas = trim($_POST['kelas'] ?? '');
            $uid = strtoupper(trim($_POST['rfid_uid'] ?? ''));

            $namaInput = $nama;
            $kelasInput = $kelas;
            $uidInput = $uid;

            if ($nama === '' || $kelas === '' || $uid === '') {
                throw new RuntimeException(
                    'Nama, kelas, dan UID RFID wajib diisi.'
                );
            }

            if (strlen($nama) > 100 || strlen($kelas) > 30) {
                throw new RuntimeException(
                    'Nama maksimal 100 karakter dan kelas maksimal 30 karakter.'
                );
            }

            if (strlen($uid) > 100) {
                throw new RuntimeException(
                    'UID RFID maksimal 100 karakter.'
                );
            }

            // Membuat token unik otomatis
            $token = '';

            for ($i = 0; $i < 5; $i++) {

                $calonToken = generate_token();

                $cek = $pdo->prepare(
                    "SELECT id FROM voters WHERE token = ?"
                );

                $cek->execute([$calonToken]);

                if (!$cek->fetch()) {
                    $token = $calonToken;
                    break;
                }
            }

            if ($token === '') {
                throw new RuntimeException(
                    'Token gagal dibuat. Silakan coba kembali.'
                );
            }

            // Menyimpan pemilih sekaligus UID RFID
            $stmt = $pdo->prepare("
                INSERT INTO voters
                (
                    nama,
                    kelas,
                    token,
                    rfid_uid,
                    status_memilih
                )
                VALUES (?, ?, ?, ?, 0)
            ");

            $stmt->execute([
                $nama,
                $kelas,
                $token,
                $uid
            ]);

            set_flash(
                'success',
                'Pemilih berhasil ditambahkan. Token pemilih: ' . $token
            );

            redirect('admin/daftar_rfid.php');
        }


        /* UPDATE UID RFID */

        if ($aksi === 'update_rfid') {

            $id = (int) ($_POST['id'] ?? 0);
            $uid = strtoupper(trim($_POST['rfid_uid'] ?? ''));

            if ($id < 1 || $uid === '') {
                throw new RuntimeException(
                    'Data pemilih dan UID RFID wajib diisi.'
                );
            }

            if (strlen($uid) > 100) {
                throw new RuntimeException(
                    'UID RFID maksimal 100 karakter.'
                );
            }

            $stmt = $pdo->prepare(
                "SELECT id FROM voters WHERE id = ?"
            );

            $stmt->execute([$id]);

            if (!$stmt->fetch()) {
                throw new RuntimeException(
                    'Data pemilih tidak ditemukan.'
                );
            }

            $stmt = $pdo->prepare("
                UPDATE voters
                SET rfid_uid = ?
                WHERE id = ?
            ");

            $stmt->execute([$uid, $id]);

            set_flash(
                'success',
                'UID RFID berhasil diperbarui.'
            );

            redirect('admin/daftar_rfid.php');
        }

    } catch (PDOException $e) {

        if ($e->getCode() === '23000') {
            $error = 'UID RFID atau token sudah digunakan oleh pemilih lain.';
        } else {
            $error = 'Terjadi kesalahan database. Silakan periksa kembali.';
        }

    } catch (Throwable $e) {

        $error = $e->getMessage();
    }
}


/* ======================================
   MENGAMBIL DATA PEMILIH
====================================== */

$pemilih = $pdo->query("
    SELECT
        id,
        nama,
        kelas,
        token,
        rfid_uid,
        status_memilih
    FROM voters
    ORDER BY id DESC
")->fetchAll();

$totalPemilih = count($pemilih);

$totalRFID = (int) $pdo->query("
    SELECT COUNT(*)
    FROM voters
    WHERE rfid_uid IS NOT NULL
    AND rfid_uid != ''
")->fetchColumn();

$belumRFID = $totalPemilih - $totalRFID;


/* ======================================
   TAMPILAN
====================================== */

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/footer.php';

page_header('Pendaftaran RFID', 'admin');

?>

<!-- JUDUL HALAMAN -->

<div class="page-intro">

    <h2>Manajemen Pemilih dan RFID</h2>

    <p>
        Tambahkan siswa sekaligus daftarkan kartu RFID
        untuk akses login E-Voting.
    </p>

</div>


<!-- PESAN ERROR -->

<?php if ($error): ?>

    <div class="alert alert-error">
        <?= e($error) ?>
    </div>

<?php endif; ?>


<!-- STATISTIK -->

<div class="stat-grid">

    <div class="stat-card">

        <div class="stat-icon blue">♧</div>

        <div class="stat-information">

            <span>Total Pemilih</span>

            <h2><?= $totalPemilih ?></h2>

            <small>Jumlah siswa terdaftar</small>

        </div>

    </div>


    <div class="stat-card">

        <div class="stat-icon green">▣</div>

        <div class="stat-information">

            <span>RFID Terdaftar</span>

            <h2><?= $totalRFID ?></h2>

            <small>Kartu sudah didaftarkan</small>

        </div>

    </div>


    <div class="stat-card">

        <div class="stat-icon orange">◷</div>

        <div class="stat-information">

            <span>Belum Terdaftar RFID</span>

            <h2><?= $belumRFID ?></h2>

            <small>Menunggu pendaftaran kartu</small>

        </div>

    </div>

</div>


<!-- FORM TAMBAH PEMILIH -->

<div class="panel">

    <div class="panel-heading">

        <div>

            <h3>Tambah Pemilih dan Daftarkan RFID</h3>

            <p>
                Isi identitas siswa dan tempelkan kartu RFID.
                Token akan dibuat secara otomatis.
            </p>

        </div>

        <span class="badge-success">
            Tambah Pemilih
        </span>

    </div>


    <form method="POST">

        <?= csrf_field() ?>

        <input type="hidden" name="aksi" value="tambah">


        <div class="form-grid">

            <div>

                <label>Nama Lengkap Siswa</label>

                <input
                    type="text"
                    name="nama"
                    placeholder="Masukkan nama lengkap siswa"
                    maxlength="100"
                    value="<?= e($namaInput) ?>"
                    required
                >

            </div>


            <div>

                <label>Kelas</label>

                <input
                    type="text"
                    name="kelas"
                    placeholder="Contoh: XII RPL 1"
                    maxlength="30"
                    value="<?= e($kelasInput) ?>"
                    required
                >

            </div>


            <div class="full-width">

                <label>UID Kartu RFID</label>

                <input
                    type="text"
                    name="rfid_uid"
                    id="inputRFIDBaru"
                    placeholder="Tempelkan kartu RFID pada reader di sini"
                    maxlength="100"
                    autocomplete="off"
                    value="<?= e($uidInput) ?>"
                    required
                >

                <small>
                    Tempelkan kartu pada RFID Reader USB.
                    UID juga dapat dimasukkan secara manual.
                </small>

            </div>

        </div>


        <div class="alert alert-info">

            Token pemilih akan dibuat otomatis setelah data berhasil disimpan.
            UID RFID dan token akan terhubung dengan satu identitas siswa.

        </div>


        <div class="form-actions">

            <button
                type="submit"
                class="btn btn-primary">

                + Tambah Pemilih dan Simpan RFID

            </button>

            <button
                type="reset"
                class="btn btn-light">

                Reset

            </button>

        </div>

    </form>

</div>


<!-- TABEL DAFTAR RFID -->

<div class="panel">

    <div class="panel-heading">

        <div>

            <h3>Daftar RFID Pemilih</h3>

            <p>
                Kelola UID RFID yang terhubung dengan masing-masing siswa.
            </p>

        </div>

        <span class="token-badge">
            <?= $totalPemilih ?> Pemilih
        </span>

    </div>


    <div class="table-responsive">

        <table>

            <thead>

                <tr>

                    <th>No</th>

                    <th>Nama Siswa</th>

                    <th>Kelas</th>

                    <th>Token Pemilih</th>

                    <th>UID Kartu RFID</th>

                    <th>Status RFID</th>

                    <th>Status Memilih</th>

                    <th>Aksi</th>

                </tr>

            </thead>


            <tbody>

                <?php if (!$pemilih): ?>

                    <tr>

                        <td colspan="8" class="empty-state">

                            Belum ada data pemilih.
                            Silakan tambahkan pemilih terlebih dahulu.

                        </td>

                    </tr>

                <?php else: ?>

                    <?php foreach ($pemilih as $i => $p): ?>

                        <tr>

                            <td>
                                <?= $i + 1 ?>
                            </td>


                            <td>
                                <strong>
                                    <?= e($p['nama']) ?>
                                </strong>
                            </td>


                            <td>
                                <?= e($p['kelas']) ?>
                            </td>


                            <td>

                                <span class="token-badge">
                                    <?= e($p['token']) ?>
                                </span>

                            </td>


                            <td>

                                <form
                                    method="POST"
                                    class="rfid-form">

                                    <?= csrf_field() ?>

                                    <input
                                        type="hidden"
                                        name="aksi"
                                        value="update_rfid"
                                    >

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int) $p['id'] ?>"
                                    >

                                    <input
                                        type="text"
                                        name="rfid_uid"
                                        value="<?= e($p['rfid_uid'] ?? '') ?>"
                                        placeholder="Tempelkan kartu RFID"
                                        maxlength="100"
                                        autocomplete="off"
                                        required
                                    >

                                    <button
                                        type="submit"
                                        class="btn btn-primary btn-small">

                                        Simpan

                                    </button>

                                </form>

                            </td>


                            <td>

                                <?php if (!empty($p['rfid_uid'])): ?>

                                    <span class="badge-success">
                                        Terdaftar
                                    </span>

                                <?php else: ?>

                                    <span class="badge-warning">
                                        Belum Terdaftar
                                    </span>

                                <?php endif; ?>

                            </td>


                            <td>

                                <?php if ((int) $p['status_memilih'] === 1): ?>

                                    <span class="badge-success">
                                        Sudah Memilih
                                    </span>

                                <?php else: ?>

                                    <span class="badge-warning">
                                        Belum Memilih
                                    </span>

                                <?php endif; ?>

                            </td>


                            <td>

                                <span class="muted">
                                    ID: <?= (int) $p['id'] ?>
                                </span>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>


<?php

page_footer('admin');

?>
