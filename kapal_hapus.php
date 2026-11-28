<?php
// ============================================================
// ujian_kompetensi/kapal_hapus.php
// TUGAS SISWA (nilai bonus) — halaman ini masih kosong.
//
// Lengkapi halaman ini untuk MENGHAPUS data kapal.
// Alur yang benar:
//   1. Ambil id_kapal dari $_GET['id'] untuk menampilkan konfirmasi.
//   2. Tampilkan pesan: "Yakin hapus kapal ini?" + form konfirmasi (POST).
//   3. Saat form di-submit (POST), CEK DULU apakah kapal sudah dipakai:
//        SELECT COUNT(*) FROM jadwal WHERE id_kapal = ?
//   4. Kalau COUNT > 0, TOLAK (tampilkan: kapal sudah dipakai di jadwal).
//   5. Kalau COUNT = 0, baru jalankan DELETE (prepared statement),
//      lalu arahkan kembali ke kapal.php?status=simpan.
//
// Ingat: aksi hapus memakai POST, bukan link GET.
// Contoh pola: lihat kasirsmk/supplier_hapus.php.
// ============================================================
?>
<?php
// ============================================================
// ujian_kompetensi/kapal_hapus.php
// ============================================================
require __DIR__ . '/config/database.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['id_kapal'] ?? 0);
$error = '';
$kapal = null;

// Ambil data kapal yang akan dihapus untuk ditampilkan di konfirmasi
if ($id > 0) {
    $stmt = mysqli_prepare(
        $koneksi,
        'SELECT id_kapal, kode_kapal, nama_kapal, jenis, kapasitas, status
         FROM kapal
         WHERE id_kapal = ?'
    );
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $kapal = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);
    }
}

// Proses penghapusan saat form konfirmasi di-submit (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $kapal) {
    $id_kapal = (int) $kapal['id_kapal'];

    // 1. Cek apakah kapal sudah dipakai di tabel jadwal
    $stmt_cek = mysqli_prepare($koneksi, 'SELECT COUNT(*) AS total FROM jadwal WHERE id_kapal = ?');
    $jumlah_jadwal = 0;

    if ($stmt_cek) {
        mysqli_stmt_bind_param($stmt_cek, 'i', $id_kapal);
        mysqli_stmt_execute($stmt_cek);
        $res_cek = mysqli_stmt_get_result($stmt_cek);
        $row_cek = mysqli_fetch_assoc($res_cek);
        $jumlah_jadwal = (int) ($row_cek['total'] ?? 0);
        mysqli_stmt_close($stmt_cek);
    }

    // 2. Tolak jika COUNT > 0, hapus jika COUNT = 0
    if ($jumlah_jadwal > 0) {
        $error = "Kapal tidak dapat dihapus karena kapal sudah dipakai di jadwal ({$jumlah_jadwal} jadwal terdaftar).";
    } else {
        $stmt_del = mysqli_prepare($koneksi, 'DELETE FROM kapal WHERE id_kapal = ?');
        if ($stmt_del) {
            mysqli_stmt_bind_param($stmt_del, 'i', $id_kapal);
            if (mysqli_stmt_execute($stmt_del)) {
                mysqli_stmt_close($stmt_del);
                header('Location: kapal.php?status=simpan');
                exit;
            } else {
                $error = 'Gagal menghapus data kapal: ' . mysqli_stmt_error($stmt_del);
                mysqli_stmt_close($stmt_del);
            }
        } else {
            $error = 'Gagal menyiapkan perintah hapus: ' . mysqli_error($koneksi);
        }
    }
}

$judul   = 'Hapus Kapal';
$halaman = 'kapal';
require __DIR__ . '/partials/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <span class="badge text-bg-warning text-dark mb-2">Bonus &middot; Hapus Data</span>
    <h1 class="h3 mb-0">Hapus Data Kapal</h1>
  </div>
  <a href="kapal.php" class="btn btn-outline-secondary">&larr; Kembali ke Daftar Kapal</a>
</div>

<?php if ($error !== ''): ?>
  <div class="alert alert-danger">
    <strong>Penghapusan Ditolak!</strong>
    <div class="mt-1"><?= htmlspecialchars($error) ?></div>
  </div>
<?php endif; ?>

<?php if (!$kapal): ?>
  <div class="alert alert-warning">
    Data kapal tidak ditemukan atau parameter <code>id</code> tidak valid.
    <div class="mt-2">
      <a href="kapal.php" class="btn btn-sm btn-secondary">Kembali ke Daftar Kapal</a>
    </div>
  </div>
<?php else: ?>
  <div class="card border-danger shadow-sm" style="max-width: 600px;">
    <div class="card-header bg-danger text-white fw-semibold">
      Konfirmasi Penghapusan
    </div>
    <div class="card-body">
      <p class="fw-semibold fs-5 mb-3">Yakin hapus kapal ini?</p>

      <table class="table table-sm table-bordered mb-4">
        <tr>
          <th class="bg-light" style="width: 35%;">Kode Kapal</th>
          <td><code><?= htmlspecialchars($kapal['kode_kapal']) ?></code></td>
        </tr>
        <tr>
          <th class="bg-light">Nama Kapal</th>
          <td><strong><?= htmlspecialchars($kapal['nama_kapal']) ?></strong></td>
        </tr>
        <tr>
          <th class="bg-light">Jenis</th>
          <td><?= htmlspecialchars($kapal['jenis']) ?></td>
        </tr>
        <tr>
          <th class="bg-light">Kapasitas</th>
          <td><?= number_format((int) $kapal['kapasitas'], 0, ',', '.') ?></td>
        </tr>
        <tr>
          <th class="bg-light">Status</th>
          <td><?= htmlspecialchars($kapal['status']) ?></td>
        </tr>
      </table>

      <form method="post" action="kapal_hapus.php?id=<?= (int) $kapal['id_kapal'] ?>" class="d-flex gap-2">
        <input type="hidden" name="id_kapal" value="<?= (int) $kapal['id_kapal'] ?>">
        <button type="submit" class="btn btn-danger">Ya, Hapus Kapal</button>
        <a href="kapal.php" class="btn btn-outline-secondary">Batal</a>
      </form>
    </div>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/partials/footer.php'; ?>