
<?php
require_once '../includes/auth.php';
require_admin();

$status = $pdo->query(
    "SELECT status_pemilihan FROM settings WHERE id = 1"
)->fetchColumn();

require_once '../includes/header.php';
require_once '../includes/footer.php';

page_header('Quick Count', 'admin');

if ($status !== 'ditutup'):
?>

<div class="panel locked-panel">
    <div class="locked-icon">▣</div>
    <h2>Hasil Belum Tersedia</h2>
    <p>
        Quick count akan ditampilkan setelah administrator
        menutup pemilihan.
    </p>
    <a href="<?= BASE_URL ?>admin/pengaturan.php"
       class="btn btn-primary">
        Pengaturan Pemilihan
    </a>
</div>

<?php
page_footer('admin');
return;
endif;

$data = $pdo->query("
    SELECT
        c.id,
        c.nomor_urut,
        c.nama,
        c.kelas,
        c.foto,
        COUNT(v.id) AS jumlah_suara
    FROM candidates c
    LEFT JOIN votes v ON v.candidate_id = c.id
    GROUP BY
        c.id, c.nomor_urut, c.nama, c.kelas, c.foto
    ORDER BY jumlah_suara DESC, c.nomor_urut ASC
")->fetchAll();

$totalSuara = (int) $pdo->query(
    "SELECT COUNT(*) FROM votes"
)->fetchColumn();

$warnaBerdasarkanUrutan = static function ($nomorUrut) {
    $urutan = max(1, (int) $nomorUrut);
    $hue = (int) round(fmod(220 + (($urutan - 1) * 137.508), 360));

    return "hsl($hue, 68%, 48%)";
};

$suaraTerbanyak = $data ? (int) $data[0]['jumlah_suara'] : 0;
$menang = [];

foreach ($data as $k) {
    if ((int) $k['jumlah_suara'] === $suaraTerbanyak && $totalSuara > 0) {
        $menang[] = $k['nama'];
    }
}
?>

<div class="page-intro">
    <h2>Hasil Pemilihan</h2>
    <p>Hasil perolehan suara setelah pemilihan ditutup.</p>
</div>

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon purple">▤</div>
        <div class="stat-information">
            <span>Total Suara Masuk</span>
            <h2><?= $totalSuara ?></h2>
            <small>Suara yang tersimpan</small>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">✓</div>
        <div class="stat-information">
            <span>Jumlah Kandidat</span>
            <h2><?= count($data) ?></h2>
            <small>Kandidat terdaftar</small>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon blue">★</div>
        <div class="stat-information">
            <span>Suara Terbanyak</span>
            <h2><?= $suaraTerbanyak ?></h2>
            <small>Perolehan tertinggi</small>
        </div>
    </div>
</div>

<div class="panel">
    <div class="panel-heading">
        <div>
            <h3>Perolehan Suara Kandidat</h3>
            <p>Jumlah dan persentase suara masing-masing kandidat.</p>
        </div>
        <span class="badge-success">Pemilihan Ditutup</span>
    </div>

    <?php foreach ($data as $k): ?>
        <?php
        $jumlah = (int) $k['jumlah_suara'];
        $persen = $totalSuara > 0
            ? round(($jumlah / $totalSuara) * 100, 2)
            : 0;
        ?>

        <div class="result-item">
            <div class="result-top">
                <div class="result-person">
                    <?php if ($k['foto']): ?>
                        <img
                            src="<?= BASE_URL ?>uploads/kandidat/<?= e($k['foto']) ?>"
                            alt="Foto kandidat">
                    <?php else: ?>
                        <div class="result-placeholder">
                            <?= e(substr($k['nama'], 0, 1)) ?>
                        </div>
                    <?php endif; ?>

                    <div>
                        <strong><?= e($k['nama']) ?></strong>
                        <small>
                            Nomor <?= e($k['nomor_urut']) ?> ·
                            <?= e($k['kelas']) ?>
                        </small>
                    </div>
                </div>

                <div class="result-number">
                    <strong><?= $jumlah ?> suara</strong>
                    <span><?= $persen ?>%</span>
                </div>
            </div>

            <div class="progress-track">
                <div class="progress-value"
                     style="width: <?= $persen ?>%; background-color: <?= e($warnaBerdasarkanUrutan($k['nomor_urut'])) ?>"></div>
            </div>
        </div>
    <?php endforeach; ?>

    <?php if (!$data): ?>
        <p class="empty-state">Belum ada kandidat.</p>
    <?php endif; ?>
</div>

<div class="panel">
    <div class="panel-heading">
        <div>
            <h3>Grafik Hasil Pemilihan</h3>
            <p>Visualisasi jumlah suara kandidat.</p>
        </div>
    </div>

    <canvas id="hasilChart" height="130"></canvas>
</div>

<div class="panel winner-panel">
    <div class="winner-icon">★</div>

    <div>
        <span class="eyebrow">HASIL TERTINGGI</span>

        <?php if ($totalSuara > 0): ?>
            <h2><?= e(implode(' dan ', $menang)) ?></h2>
            <p>
                Memperoleh <?= $suaraTerbanyak ?> suara.
                <?php if (count($menang) > 1): ?>
                    Terdapat hasil suara seri.
                <?php endif; ?>
            </p>
        <?php else: ?>
            <h2>Belum Ada Suara</h2>
            <p>Belum ada pemilih yang memberikan suara.</p>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const canvas = document.getElementById('hasilChart');

if (canvas) {
    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: <?= json_encode(
                array_map(
                    fn($k) => 'No. ' . $k['nomor_urut'] . ' - ' . $k['nama'],
                    $data
                ),
                JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
            ) ?>,
            datasets: [{
                label: 'Jumlah Suara',
                data: <?= json_encode(
                    array_map(fn($k) => (int) $k['jumlah_suara'], $data)
                ) ?>,
                borderRadius: 8,
                backgroundColor: <?= json_encode(
                    array_map(
                        $warnaBerdasarkanUrutan,
                        array_column($data, 'nomor_urut')
                    )
                ) ?>
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
}
</script>

<?php page_footer('admin'); ?>
