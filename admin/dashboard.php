
<?php

require_once __DIR__ . '/../includes/auth.php';

require_admin();

/* ==========================================
   DATA STATISTIK PEMILIH
========================================== */

// Total pemilih
$totalPemilih = (int) $pdo->query("
    SELECT COUNT(*)
    FROM voters
")->fetchColumn();

// Pemilih yang sudah menggunakan hak pilih
$sudahMemilih = (int) $pdo->query("
    SELECT COUNT(*)
    FROM voters
    WHERE status_memilih = 1
")->fetchColumn();

// Pemilih yang belum menggunakan hak pilih
$belumMemilih = max(0, $totalPemilih - $sudahMemilih);

// Total suara masuk
$totalSuara = (int) $pdo->query("
    SELECT COUNT(*)
    FROM votes
")->fetchColumn();

// Total kandidat
$totalKandidat = (int) $pdo->query("
    SELECT COUNT(*)
    FROM candidates
")->fetchColumn();

/* ==========================================
   PERSENTASE PARTISIPASI
========================================== */

$partisipasi = $totalPemilih > 0
    ? round(($sudahMemilih / $totalPemilih) * 100, 2)
    : 0;

/* ==========================================
   STATUS PEMILIHAN
========================================== */

$status = $pdo->query("
    SELECT status_pemilihan
    FROM settings
    WHERE id = 1
")->fetchColumn();

// Jika data pengaturan belum tersedia,
// sistem menganggap pemilihan ditutup.
if (!in_array($status, ['dibuka', 'ditutup'], true)) {
    $status = 'ditutup';
}

/* ==========================================
   AKTIVITAS SUARA TERBARU
========================================== */

// Selama pemilihan berlangsung,
// nama kandidat tidak ditampilkan.
if ($status === 'dibuka') {

    $aktivitas = $pdo->query("
        SELECT
            v.created_at,
            p.nama AS nama_pemilih
        FROM votes v
        INNER JOIN voters p
            ON p.id = v.voter_id
        ORDER BY v.id DESC
        LIMIT 5
    ")->fetchAll();

} else {

    // Setelah pemilihan ditutup,
    // admin dapat melihat kandidat yang dipilih.
    $aktivitas = $pdo->query("
        SELECT
            v.created_at,
            p.nama AS nama_pemilih,
            c.nama AS nama_kandidat
        FROM votes v
        INNER JOIN voters p
            ON p.id = v.voter_id
        INNER JOIN candidates c
            ON c.id = v.candidate_id
        ORDER BY v.id DESC
        LIMIT 5
    ")->fetchAll();
}

/* ==========================================
   TAMPILAN
========================================== */

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/footer.php';

page_header('Dashboard Admin', 'admin');

?>

<!-- SELAMAT DATANG -->

<div class="welcome-panel">
    <div>
        <span class="eyebrow">ADMINISTRATOR PANEL</span>

        <h2>Selamat Datang di Dashboard E-Voting</h2>

        <p>
            Pantau aktivitas pemilihan ketua organisasi sekolah.
        </p>
    </div>

    <div class="status-label <?= $status === 'dibuka' ? 'status-open' : 'status-closed' ?>">
        <span></span>

        Pemilihan <?= e(ucfirst($status)) ?>
    </div>
</div>


<!-- STATISTIK DASHBOARD -->

<div class="stat-grid">

    <!-- TOTAL PEMILIH -->

    <div class="stat-card">
        <div class="stat-icon blue">♧</div>

        <div class="stat-information">
            <span>Total Pemilih</span>

            <h2><?= number_format($totalPemilih) ?></h2>

            <small>Data siswa terdaftar</small>
        </div>
    </div>


    <!-- SUDAH MEMILIH -->

    <div class="stat-card">
        <div class="stat-icon green">✓</div>

        <div class="stat-information">
            <span>Sudah Memilih</span>

            <h2><?= number_format($sudahMemilih) ?></h2>

            <small>Hak pilih telah digunakan</small>
        </div>
    </div>


    <!-- BELUM MEMILIH -->

    <div class="stat-card">
        <div class="stat-icon orange">◷</div>

        <div class="stat-information">
            <span>Belum Memilih</span>

            <h2><?= number_format($belumMemilih) ?></h2>

            <small>Menunggu memberikan suara</small>
        </div>
    </div>


    <!-- TOTAL SUARA -->

    <div class="stat-card">
        <div class="stat-icon purple">▤</div>

        <div class="stat-information">
            <span>Total Suara Masuk</span>

            <h2><?= number_format($totalSuara) ?></h2>

            <small>Suara tersimpan di database</small>
        </div>
    </div>

</div>


<!-- PARTISIPASI DAN INFORMASI -->

<div class="content-grid">

    <!-- PARTISIPASI PEMILIH -->

    <div class="panel">

        <div class="panel-heading">

            <div>
                <h3>Partisipasi Pemilih</h3>

                <p>
                    Persentase siswa yang sudah menggunakan hak pilih
                </p>
            </div>

            <strong class="percentage">
                <?= number_format($partisipasi, 2) ?>%
            </strong>

        </div>

        <div class="progress-track">

            <div
                class="progress-value"
                style="width: <?= $partisipasi ?>%">
            </div>

        </div>

        <div class="progress-caption">

            <span>
                <?= number_format($sudahMemilih) ?> Sudah Memilih
            </span>

            <span>
                <?= number_format($belumMemilih) ?> Belum Memilih
            </span>

        </div>

    </div>


    <!-- INFORMASI PEMILIHAN -->

    <div class="panel">

        <h3>Informasi Pemilihan</h3>

        <p class="muted">
            Ringkasan data pemilihan saat ini.
        </p>

        <div class="info-row">

            <span>Jumlah Kandidat</span>

            <strong>
                <?= number_format($totalKandidat) ?>
            </strong>

        </div>

        <div class="info-row">

            <span>Total Pemilih</span>

            <strong>
                <?= number_format($totalPemilih) ?>
            </strong>

        </div>

        <div class="info-row">

            <span>Sudah Memilih</span>

            <strong>
                <?= number_format($sudahMemilih) ?>
            </strong>

        </div>

        <div class="info-row">

            <span>Status Pemilihan</span>

            <strong class="<?= $status === 'dibuka' ? 'status-open' : 'status-closed' ?>">
                <?= e(ucfirst($status)) ?>
            </strong>

        </div>

        <a
            href="<?= BASE_URL ?>admin/pengaturan.php"
            class="btn btn-primary btn-full">

            Atur Pemilihan

        </a>

    </div>

</div>


<!-- AKTIVITAS SUARA TERBARU -->

<div class="panel">

    <div class="panel-heading">

        <div>

            <h3>Aktivitas Suara Terbaru</h3>

            <p>
                Catatan aktivitas pemilihan terakhir
            </p>

        </div>

        <span class="<?= $status === 'dibuka' ? 'badge-warning' : 'badge-success' ?>">

            <?= $status === 'dibuka'
                ? 'Pemilihan Berlangsung'
                : 'Pemilihan Ditutup' ?>

        </span>

    </div>


    <div class="table-responsive">

        <table>

            <thead>

                <tr>

                    <th>No</th>

                    <th>Waktu</th>

                    <th>Pemilih</th>

                    <?php if ($status === 'ditutup'): ?>

                        <th>Kandidat</th>

                    <?php else: ?>

                        <th>Status Suara</th>

                    <?php endif; ?>

                </tr>

            </thead>


            <tbody>

                <?php if (empty($aktivitas)): ?>

                    <tr>

                        <td colspan="4" class="empty-state">

                            <div>
                                Belum ada suara masuk.
                            </div>

                        </td>

                    </tr>

                <?php else: ?>

                    <?php foreach ($aktivitas as $i => $a): ?>

                        <tr>

                            <td>
                                <?= $i + 1 ?>
                            </td>

                            <td>
                                <?= e($a['created_at']) ?>
                            </td>

                            <td>
                                <strong>
                                    <?= e($a['nama_pemilih']) ?>
                                </strong>
                            </td>

                            <td>

                                <?php if ($status === 'ditutup'): ?>

                                    <?= e($a['nama_kandidat']) ?>

                                <?php else: ?>

                                    <span class="badge-success">
                                        Suara Diterima
                                    </span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>


<!-- INFORMASI TAMBAHAN -->

<div class="alert alert-info">

    <?php if ($status === 'dibuka'): ?>

        Pemilihan sedang berlangsung. Hasil perolehan suara belum
        dapat ditampilkan. Quick count akan tersedia setelah
        administrator menutup pemilihan.

    <?php else: ?>

        Pemilihan sudah ditutup. Administrator dapat melihat
        hasil perolehan suara melalui menu Quick Count.

    <?php endif; ?>

</div>


<?php

page_footer('admin');

?>
