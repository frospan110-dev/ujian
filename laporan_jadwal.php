<?php
// ============================================================
// ujian_kompetensi/laporan_jadwal.php
// TUGAS SISWA (wajib) — halaman ini masih kosong.
//
// Lengkapi halaman ini untuk MEMBUAT LAPORAN JADWAL.
// Alur yang benar:
//   1. require config/database.php.
//   2. SELECT daftar kapal untuk dropdown filter.
//   3. SELECT jadwal + JOIN kapal; bila filter kapal dipilih,
//      tambahkan WHERE id_kapal = ? (prepared statement).
//   4. Tampilkan tabel laporan + total pendapatan (SUM harga).
//   5. Tambahkan tombol "Cetak" (window.print()).
//
// Contoh pola: lihat contoh_laporan.php (filter + JOIN + total + cetak).
// ============================================================
?>

<?php
// ============================================================
// ujian_kompetensi/laporan_jadwal.php
// ============================================================
require 'config/database.php';

$judul   = 'Laporan Jadwal';
$halaman = 'laporan';

// Menyesuaikan nama variabel koneksi dari config/database.php ($koneksi atau $conn)
$db_conn = $koneksi ?? $conn ?? null;

// 1. Ambil daftar kapal untuk dropdown filter
$kapal_list = [];
$q_kapal = mysqli_query($db_conn, "SELECT id_kapal, kode_kapal, nama_kapal FROM kapal ORDER BY nama_kapal ASC");
if ($q_kapal) {
    while ($row = mysqli_fetch_assoc($q_kapal)) {
        $kapal_list[] = $row;
    }
}

// 2. Tangkap filter kapal dari URL ($_GET['id_kapal'])
$filter_kapal = isset($_GET['id_kapal']) && $_GET['id_kapal'] !== '' ? (int) $_GET['id_kapal'] : 0;

// 3. Query jadwal + JOIN kapal (gunakan prepared statement jika filter dipilih)
$laporan = [];
$total_pendapatan = 0;

if ($filter_kapal > 0) {
    $stmt = mysqli_prepare(
        $db_conn,
        "SELECT j.id_jadwal, j.tanggal, j.asal, j.tujuan, j.jam_berangkat, j.jam_tiba, j.harga, j.status,
                k.kode_kapal, k.nama_kapal
         FROM jadwal j
         JOIN kapal k ON j.id_kapal = k.id_kapal
         WHERE j.id_kapal = ?
         ORDER BY j.tanggal DESC, j.jam_berangkat ASC"
    );
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'i', $filter_kapal);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        while ($row = mysqli_fetch_assoc($res)) {
            $laporan[] = $row;
            $total_pendapatan += (float) $row['harga'];
        }
        mysqli_stmt_close($stmt);
    }
} else {
    $res = mysqli_query(
        $db_conn,
        "SELECT j.id_jadwal, j.tanggal, j.asal, j.tujuan, j.jam_berangkat, j.jam_tiba, j.harga, j.status,
                k.kode_kapal, k.nama_kapal
         FROM jadwal j
         JOIN kapal k ON j.id_kapal = k.id_kapal
         ORDER BY j.tanggal DESC, j.jam_berangkat ASC"
    );
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $laporan[] = $row;
            $total_pendapatan += (float) $row['harga'];
        }
    }
}

require 'partials/header.php';
?>

<!-- CSS khusus agar form filter & tombol tidak ikut tercetak saat window.print() -->
<style>
@media print {
    .no-print, nav.navbar {
        display: none !important;
    }
}
</style>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Laporan Jadwal Keberangkatan Kapal</h1>
    <button type="button" onclick="window.print()" class="btn btn-success no-print">
        Cetak Laporan
    </button>
</div>

<!-- Form Filter per Kapal -->
<div class="card shadow-sm mb-4 no-print">
    <div class="card-body">
        <form method="GET" action="" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label for="id_kapal" class="form-label fw-semibold">Filter Berdasarkan Kapal</label>
                <select name="id_kapal" id="id_kapal" class="form-select">
                    <option value="">-- Semua Kapal --</option>
                    <?php foreach ($kapal_list as $k): ?>
                        <option value="<?= (int) $k['id_kapal'] ?>" <?= $filter_kapal === (int) $k['id_kapal'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($k['kode_kapal']) ?> - <?= htmlspecialchars($k['nama_kapal']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Tampilkan</button>
                <?php if ($filter_kapal > 0): ?>
                    <a href="laporan_jadwal.php" class="btn btn-outline-secondary">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Laporan -->
<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="text-center" style="width: 50px;">No</th>
                    <th>Nama Kapal</th>
                    <th>Tanggal</th>
                    <th>Rute (Asal &rarr; Tujuan)</th>
                    <th>Jam</th>
                    <th>Status</th>
                    <th class="text-end">Harga</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($laporan)): ?>
                    <?php $no = 1; ?>
                    <?php foreach ($laporan as $row): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td>
                                <strong><?= htmlspecialchars($row['nama_kapal']) ?></strong><br>
                                <small class="text-muted"><?= htmlspecialchars($row['kode_kapal']) ?></small>
                            </td>
                            <td><?= htmlspecialchars($row['tanggal']) ?></td>
                            <td><?= htmlspecialchars($row['asal']) ?> &rarr; <?= htmlspecialchars($row['tujuan']) ?></td>
                            <td><?= htmlspecialchars(substr($row['jam_berangkat'], 0, 5)) ?> - <?= htmlspecialchars(substr($row['jam_tiba'], 0, 5)) ?></td>
                            <td><?= htmlspecialchars($row['status']) ?></td>
                            <td class="text-end">Rp <?= number_format((float) $row['harga'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-3">Tidak ada data jadwal untuk filter yang dipilih.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
            <tfoot class="table-warning fw-bold">
                <tr>
                    <td colspan="6" class="text-end">Total Pendapatan</td>
                    <td class="text-end">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<?php require 'partials/footer.php'; ?>
