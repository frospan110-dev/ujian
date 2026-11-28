<?php
// ============================================================
// ujian_kompetensi/jadwal_detail.php
// TUGAS SISWA (wajib) — halaman ini masih kosong.
//
// Lengkapi halaman ini untuk MENAMPILKAN DETAIL SATU JADWAL.
// Alur yang benar:
//   1. Ambil id_jadwal dari $_GET['id'].
//   2. SELECT satu baris jadwal + JOIN tabel kapal (prepared statement)
//      supaya bisa menampilkan nama_kapal.
//   3. Tampilkan seluruh kolom jadwal dalam tabel detail.
//   4. Tambahkan tombol "Kembali" ke jadwal.php.
//
// Contoh pola: lihat contoh.php (bagian DETAIL).
// ============================================================

ini_set('display_errors', 1);
error_reporting(E_ALL);

require 'config/database.php';

$db_conn = $koneksi ?? $conn ?? null;

$detail = null;
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $stmt = mysqli_prepare(
        $db_conn,
        "SELECT j.*, k.kode_kapal, k.nama_kapal, k.jenis, k.kapasitas, k.status AS status_kapal
         FROM jadwal j
         JOIN kapal k ON j.id_kapal = k.id_kapal
         WHERE j.id_jadwal = ?"
    );
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $detail = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Jadwal Kapal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4" style="max-width: 720px;">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Detail Jadwal Kapal</h4>
            </div>
            <div class="card-body">
                <?php if ($detail): ?>
                    <h5 class="text-primary mb-3">Informasi Kapal</h5>
                    <table class="table table-sm table-borderless mb-3">
                        <tr>
                            <th style="width: 35%;">Kode Kapal</th>
                            <td>: <?= htmlspecialchars($detail['kode_kapal']) ?></td>
                        </tr>
                        <tr>
                            <th>Nama Kapal</th>
                            <td>: <?= htmlspecialchars($detail['nama_kapal']) ?></td>
                        </tr>
                        <tr>
                            <th>Jenis &amp; Kapasitas</th>
                            <td>: <?= htmlspecialchars($detail['jenis']) ?> (<?= (int) $detail['kapasitas'] ?> penumpang)</td>
                        </tr>
                        <tr>
                            <th>Status Kapal</th>
                            <td>: <span class="badge bg-secondary"><?= htmlspecialchars($detail['status_kapal']) ?></span></td>
                        </tr>
                    </table>

                    <hr>

                    <h5 class="text-primary mb-3">Informasi Keberangkatan</h5>
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <th style="width: 35%;">Rute</th>
                            <td>: <strong><?= htmlspecialchars($detail['asal']) ?> &rarr; <?= htmlspecialchars($detail['tujuan']) ?></strong></td>
                        </tr>
                        <tr>
                            <th>Tanggal</th>
                            <td>: <?= htmlspecialchars($detail['tanggal']) ?></td>
                        </tr>
                        <tr>
                            <th>Jam Berangkat - Tiba</th>
                            <td>: <?= htmlspecialchars(substr($detail['jam_berangkat'], 0, 5)) ?> - <?= htmlspecialchars(substr($detail['jam_tiba'], 0, 5)) ?></td>
                        </tr>
                        <tr>
                            <th>Harga Tiket</th>
                            <td>: <strong>Rp <?= number_format((float) $detail['harga'], 0, ',', '.') ?></strong></td>
                        </tr>
                        <tr>
                            <th>Status Jadwal</th>
                            <td>: <span class="badge bg-info text-dark"><?= htmlspecialchars($detail['status']) ?></span></td>
                        </tr>
                    </table>
                <?php else: ?>
                    <div class="alert alert-warning mb-0">
                        Data jadwal tidak ditemukan atau parameter <code>id</code> belum dipilih.
                    </div>
                <?php endif; ?>
            </div>
            <div class="card-footer">
                <a href="jadwal.php" class="btn btn-secondary">&larr; Kembali ke Daftar Jadwal</a>
            </div>
        </div>
    </div>
</body>
</html>