
<?php
require_once '../includes/auth.php';
require_voter();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('pemilih/kandidat.php');
}

verify_csrf();

$voterId = (int) $_SESSION['voter_id'];
$candidateId = (int) ($_POST['candidate_id'] ?? 0);

if ($candidateId < 1) {
    set_flash('error', 'Silakan pilih salah satu kandidat.');
    redirect('pemilih/kandidat.php');
}

try {
    $pdo->beginTransaction();

    /*
     * Mengunci pengaturan pemilihan.
     * Perubahan status buka/tutup menunggu transaksi ini selesai.
     */
    $stmt = $pdo->query("
        SELECT status_pemilihan
        FROM settings
        WHERE id = 1
        FOR UPDATE
    ");

    $setting = $stmt->fetch();

    if (!$setting || $setting['status_pemilihan'] !== 'dibuka') {
        throw new RuntimeException(
            'Pemilihan sudah ditutup. Suara tidak dapat disimpan.'
        );
    }

    /*
     * Mengunci baris pemilih agar dua permintaan
     * dari siswa yang sama tidak dapat memproses suara bersamaan.
     */
    $stmt = $pdo->prepare("
        SELECT id, status_memilih
        FROM voters
        WHERE id = ?
        FOR UPDATE
    ");
    $stmt->execute([$voterId]);
    $voter = $stmt->fetch();

    if (!$voter) {
        throw new RuntimeException('Data pemilih tidak ditemukan.');
    }

    if ((int) $voter['status_memilih'] === 1) {
        throw new RuntimeException(
            'Anda sudah menggunakan hak pilih sebelumnya.'
        );
    }

    /*
     * Pemeriksaan tambahan terhadap tabel votes.
     */
    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM votes WHERE voter_id = ?"
    );
    $stmt->execute([$voterId]);

    if ((int) $stmt->fetchColumn() > 0) {
        throw new RuntimeException(
            'Suara Anda sudah tercatat. Anda tidak dapat memilih kembali.'
        );
    }

    /*
     * Pastikan kandidat masih tersedia.
     */
    $stmt = $pdo->prepare(
        "SELECT id FROM candidates WHERE id = ?"
    );
    $stmt->execute([$candidateId]);

    if (!$stmt->fetch()) {
        throw new RuntimeException('Kandidat tidak ditemukan.');
    }

    /*
     * Simpan suara.
     * UNIQUE pada voter_id mencegah suara ganda.
     */
    $stmt = $pdo->prepare("
        INSERT INTO votes (voter_id, candidate_id, created_at)
        VALUES (?, ?, NOW())
    ");
    $stmt->execute([$voterId, $candidateId]);

    /*
     * Ubah status pemilih menjadi sudah memilih.
     */
    $stmt = $pdo->prepare("
        UPDATE voters
        SET status_memilih = 1
        WHERE id = ?
    ");
    $stmt->execute([$voterId]);

    $pdo->commit();

    set_flash(
        'success',
        'Suara berhasil disimpan. Terima kasih telah menggunakan hak pilih.'
    );

    redirect('pemilih/kandidat.php');

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    set_flash('error', $e instanceof PDOException
        ? 'Suara tidak dapat disimpan. Hak pilih mungkin sudah digunakan.'
        : $e->getMessage());

    redirect('pemilih/kandidat.php');
}
