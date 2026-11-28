<?php
// ============================================================
// ujian_kompetensi/jadwal.php
// TUGAS SISWA (wajib) — halaman ini masih kosong.
//
// Lengkapi halaman ini untuk MENAMPILKAN DAFTAR JADWAL.
// Alur yang benar:
//   1. require config/database.php.
//   2. SELECT dari tabel jadwal + JOIN tabel kapal
//      (tampilkan nama_kapal, bukan id_kapal).
//   3. Kolom yang wajib tampil: nama kapal, tanggal, asal, tujuan,
//      jam_berangkat, jam_tiba, harga, status.
//   4. Tambahkan tombol "Tambah" (ke jadwal_tambah.php) dan
//      link "Detail" (ke jadwal_detail.php?id=...).
//
// Contoh pola: lihat contoh.php (bagian daftar dengan JOIN).
// ============================================================



ini_set('display_errors', 1);
error_reporting(E_ALL);

require 'config/database.php';

// Sesuaikan jika di config/database.php nama variabelnya $conn
$db_conn = $koneksi ?? $conn ?? null;

$sql = "SELECT j.id_jadwal, j.tanggal, j.asal, j.tujuan, j.jam_berangkat, j.jam_tiba, j.harga, j.status,
               k.nama_kapal
        FROM jadwal j
        JOIN kapal k ON j.id_kapal = k.id_kapal
        ORDER BY j.tanggal DESC, j.jam_berangkat ASC";

$result = mysqli_query($db_conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Jadwal Kapal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="mb-0">Daftar Jadwal Kapal</h2>
            <a href="jadwal_tambah.php" class="btn btn-primary">+ Tambah Jadwal</a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Kapal</th>
                            <th>Tanggal</th>
                            <th>Asal</th>
                            <th>Tujuan</th>
                            <th>Berangkat</th>
                            <th>Tiba</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && mysqli_num_rows($result) > 0): ?>
                            <?php $no = 1; ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><strong><?= htmlspecialchars($row['nama_kapal']) ?></strong></td>
                                    <td><?= htmlspecialchars($row['tanggal']) ?></td>
                                    <td><?= htmlspecialchars($row['asal']) ?></td>
                                    <td><?= htmlspecialchars($row['tujuan']) ?></td>
                                    <td><?= htmlspecialchars(substr($row['jam_berangkat'], 0, 5)) ?></td>
                                    <td><?= htmlspecialchars(substr($row['jam_tiba'], 0, 5)) ?></td>
                                    <td>Rp <?= number_format((float) $row['harga'], 0, ',', '.') ?></td>
                                    <td>
                                        <span class="badge bg-info text-dark">
                                            <?= htmlspecialchars($row['status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="jadwal_detail.php?id=<?= (int) $row['id_jadwal'] ?>" class="btn btn-sm btn-outline-primary">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="10" class="text-center text-muted py-3">Belum ada data jadwal.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>