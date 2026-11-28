<?php
// ============================================================
// ujian_kompetensi/jadwal_tambah.php
// TUGAS SISWA (wajib) — halaman ini masih kosong.
//
// Lengkapi halaman ini untuk MENAMBAH jadwal baru.
// Alur yang benar:
//   1. require config/database.php.
//   2. SELECT daftar kapal untuk mengisi dropdown (SELECT).
//   3. Tampilkan form: pilih kapal (dropdown), asal, tujuan, tanggal
//      (type=date), jam_berangkat, jam_tiba (type=time), harga, status.
//   4. Validasi: kapal wajib dipilih, tanggal & jam wajib diisi.
//   5. Saat submit (POST), jalankan INSERT (prepared statement),
//      lalu arahkan kembali ke jadwal.php?status=simpan.
//
// Contoh pola: lihat contoh.php (bagian form tambah + dropdown).
// ============================================================

// ============================================================
// ujian_kompetensi/jadwal_tambah.php
// ============================================================
ini_set('display_errors', 1);
error_reporting(E_ALL);

require 'config/database.php';

// Menyesuaikan nama variabel koneksi dari config/database.php ($koneksi atau $conn)
$db_conn = $koneksi ?? $conn ?? null;

$errors = [];

// 1. Ambil daftar kapal untuk dropdown (utamakan kapal yang statusnya 'aktif')
$kapal_list = [];
$q_kapal = mysqli_query($db_conn, "SELECT id_kapal, kode_kapal, nama_kapal, jenis FROM kapal WHERE status = 'aktif' ORDER BY nama_kapal ASC");
if ($q_kapal) {
    while ($row = mysqli_fetch_assoc($q_kapal)) {
        $kapal_list[] = $row;
    }
}

// 2. Proses form saat disubmit (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_kapal      = isset($_POST['id_kapal']) ? (int) $_POST['id_kapal'] : 0;
    $asal          = trim($_POST['asal'] ?? '');
    $tujuan        = trim($_POST['tujuan'] ?? '');
    $tanggal       = trim($_POST['tanggal'] ?? '');
    $jam_berangkat = trim($_POST['jam_berangkat'] ?? '');
    $jam_tiba      = trim($_POST['jam_tiba'] ?? '');
    $harga         = isset($_POST['harga']) && $_POST['harga'] !== '' ? (float) $_POST['harga'] : 0;
    $status        = $_POST['status'] ?? 'terjadwal';

    // Validasi sesuai instruksi: kapal wajib dipilih, tanggal & jam wajib diisi
    if ($id_kapal <= 0) {
        $errors[] = "Kapal wajib dipilih.";
    }
    if ($asal === '' || $tujuan === '') {
        $errors[] = "Pelabuhan asal dan tujuan wajib diisi.";
    }
    if ($tanggal === '') {
        $errors[] = "Tanggal keberangkatan wajib diisi.";
    }
    if ($jam_berangkat === '' || $jam_tiba === '') {
        $errors[] = "Jam berangkat dan jam tiba wajib diisi.";
    }

    // Validasi nilai ENUM status agar sesuai skema database
    $status_valid = ['terjadwal', 'berangkat', 'selesai', 'batal'];
    if (!in_array($status, $status_valid, true)) {
        $status = 'terjadwal';
    }

    // 3. Jalankan INSERT dengan prepared statement jika tidak ada error
    if (empty($errors)) {
        $stmt = mysqli_prepare(
            $db_conn,
            "INSERT INTO jadwal (id_kapal, asal, tujuan, tanggal, jam_berangkat, jam_tiba, harga, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );

        if ($stmt) {
            // Tipe parameter: i = integer, s = string, d = double/decimal
            mysqli_stmt_bind_param(
                $stmt,
                'isssssds',
                $id_kapal,
                $asal,
                $tujuan,
                $tanggal,
                $jam_berangkat,
                $jam_tiba,
                $harga,
                $status
            );

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: jadwal.php?status=simpan");
                exit;
            } else {
                $errors[] = "Gagal menyimpan data jadwal: " . mysqli_stmt_error($stmt);
                mysqli_stmt_close($stmt);
            }
        } else {
            $errors[] = "Gagal menyiapkan query: " . mysqli_error($db_conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Jadwal Kapal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4" style="max-width: 720px;">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Tambah Jadwal Kapal Baru</h4>
            </div>
            <div class="card-body">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $err): ?>
                                <li><?= htmlspecialchars($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <!-- Dropdown Pilih Kapal -->
                    <div class="mb-3">
                        <label for="id_kapal" class="form-label">Pilih Kapal <span class="text-danger">*</span></label>
                        <select name="id_kapal" id="id_kapal" class="form-select" required>
                            <option value="">-- Pilih Kapal --</option>
                            <?php foreach ($kapal_list as $k): ?>
                                <option value="<?= (int) $k['id_kapal'] ?>"
                                    <?= (isset($_POST['id_kapal']) && (int) $_POST['id_kapal'] === (int) $k['id_kapal']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($k['kode_kapal']) ?> - <?= htmlspecialchars($k['nama_kapal']) ?> (<?= htmlspecialchars($k['jenis']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Asal & Tujuan -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="asal" class="form-label">Pelabuhan Asal <span class="text-danger">*</span></label>
                            <input type="text" name="asal" id="asal" class="form-control"
                                   placeholder="Contoh: Tanjung Priok"
                                   value="<?= htmlspecialchars($_POST['asal'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tujuan" class="form-label">Pelabuhan Tujuan <span class="text-danger">*</span></label>
                            <input type="text" name="tujuan" id="tujuan" class="form-control"
                                   placeholder="Contoh: Tanjung Perak"
                                   value="<?= htmlspecialchars($_POST['tujuan'] ?? '') ?>" required>
                        </div>
                    </div>

                    <!-- Tanggal, Jam Berangkat, Jam Tiba -->
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal" id="tanggal" class="form-control"
                                   value="<?= htmlspecialchars($_POST['tanggal'] ?? date('Y-m-d')) ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="jam_berangkat" class="form-label">Jam Berangkat <span class="text-danger">*</span></label>
                            <input type="time" name="jam_berangkat" id="jam_berangkat" class="form-control"
                                   value="<?= htmlspecialchars($_POST['jam_berangkat'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="jam_tiba" class="form-label">Jam Tiba <span class="text-danger">*</span></label>
                            <input type="time" name="jam_tiba" id="jam_tiba" class="form-control"
                                   value="<?= htmlspecialchars($_POST['jam_tiba'] ?? '') ?>" required>
                        </div>
                    </div>

                    <!-- Harga & Status -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="harga" class="form-label">Harga Tiket (Rp)</label>
                            <input type="number" name="harga" id="harga" class="form-control"
                                   min="0" step="1000" placeholder="Contoh: 500000"
                                   value="<?= htmlspecialchars($_POST['harga'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status Jadwal</label>
                            <select name="status" id="status" class="form-select">
                                <?php
                                $opsi_status = ['terjadwal', 'berangkat', 'selesai', 'batal'];
                                $selected_status = $_POST['status'] ?? 'terjadwal';
                                foreach ($opsi_status as $st):
                                ?>
                                    <option value="<?= $st ?>" <?= $selected_status === $st ? 'selected' : '' ?>>
                                        <?= ucfirst($st) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-3">
                        <a href="jadwal.php" class="btn btn-secondary">&larr; Batal / Kembali</a>
                        <button type="submit" class="btn btn-success">Simpan Jadwal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>