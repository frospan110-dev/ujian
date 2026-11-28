<?php
// ============================================================
// ujian_kompetensi/kapal_edit.php
// TUGAS SISWA (nilai bonus) — halaman ini masih kosong.
//
// Lengkapi halaman ini untuk MENGUBAH data kapal.
// Alur yang benar:
//   1. Ambil id_kapal dari $_GET['id'].
//   2. SELECT data kapal berdasarkan id (prepared statement).
//   3. Tampilkan form yang SUDAH TERISI .
//   4. Saat form di-submit (POST), jalankan UPDATE (prepared statement),
//      lalu arahkan kembali ke kapal.php?status=simpan.
//
// Contoh pola: lihat kasirsmk/produk_edit.php dan contoh.php.
// ============================================================
?>

<?php
// ============================================================
// ujian_kompetensi/kapal_edit.php
// ============================================================
require __DIR__ . '/config/database.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['id_kapal'] ?? 0);
$errors = [];
$kapal = null;

// 1 & 2. Ambil data kapal berdasarkan id_kapal (prepared statement)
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

// 4. Proses UPDATE saat form di-submit (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $kapal) {
    $id_kapal   = (int) $kapal['id_kapal'];
    $kode_kapal = trim($_POST['kode_kapal'] ?? '');
    $nama_kapal = trim($_POST['nama_kapal'] ?? '');
    $jenis      = trim($_POST['jenis'] ?? '');
    $kapasitas  = isset($_POST['kapasitas']) && $_POST['kapasitas'] !== '' ? (int) $_POST['kapasitas'] : 0;
    $status     = $_POST['status'] ?? 'aktif';

    // Validasi input wajib
    if ($kode_kapal === '') {
        $errors[] = 'Kode kapal wajib diisi.';
    }
    if ($nama_kapal === '') {
        $errors[] = 'Nama kapal wajib diisi.';
    }
    if ($jenis === '') {
        $errors[] = 'Jenis kapal wajib dipilih.';
    }
    if ($kapasitas < 0) {
        $errors[] = 'Kapasitas tidak boleh negatif.';
    }

    $status_valid = ['aktif', 'perbaikan', 'nonaktif'];
    if (!in_array($status, $status_valid, true)) {
        $status = 'aktif';
    }

    if (empty($errors)) {
        $stmt_upd = mysqli_prepare(
            $koneksi,
            'UPDATE kapal
             SET kode_kapal = ?, nama_kapal = ?, jenis = ?, kapasitas = ?, status = ?
             WHERE id_kapal = ?'
        );

        if ($stmt_upd) {
            // Tipe parameter: s (kode), s (nama), s (jenis), i (kapasitas), s (status), i (id_kapal)
            mysqli_stmt_bind_param(
                $stmt_upd,
                'sssisi',
                $kode_kapal,
                $nama_kapal,
                $jenis,
                $kapasitas,
                $status,
                $id_kapal
            );

            if (mysqli_stmt_execute($stmt_upd)) {
                mysqli_stmt_close($stmt_upd);
                header('Location: kapal.php?status=simpan');
                exit;
            } else {
                // Menangani error jika kode_kapal duplikat (UNIQUE)
                if (mysqli_errno($koneksi) === 1062) {
                    $errors[] = 'Kode kapal sudah digunakan oleh kapal lain.';
                } else {
                    $errors[] = 'Gagal memperbarui data kapal: ' . mysqli_stmt_error($stmt_upd);
                }
                mysqli_stmt_close($stmt_upd);
            }
        } else {
            $errors[] = 'Gagal menyiapkan query update: ' . mysqli_error($koneksi);
        }
    }

    // Jika ada error validasi, pertahankan isian terakhir user di form
    $kapal['kode_kapal'] = $kode_kapal;
    $kapal['nama_kapal'] = $nama_kapal;
    $kapal['jenis']      = $jenis;
    $kapal['kapasitas']  = $kapasitas;
    $kapal['status']     = $status;
}

$judul   = 'Edit Kapal';
$halaman = 'kapal';
require __DIR__ . '/partials/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <span class="badge text-bg-warning text-dark mb-2">Bonus &middot; Ubah Data</span>
    <h1 class="h3 mb-0">Edit Data Kapal</h1>
  </div>
  <a href="kapal.php" class="btn btn-outline-secondary">&larr; Kembali ke Daftar Kapal</a>
</div>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach ($errors as $err): ?>
        <li><?= htmlspecialchars($err) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<?php if (!$kapal): ?>
  <div class="alert alert-warning">
    Data kapal tidak ditemukan atau parameter <code>id</code> belum dipilih.
    <div class="mt-2">
      <a href="kapal.php" class="btn btn-sm btn-secondary">Kembali ke Daftar Kapal</a>
    </div>
  </div>
<?php else: ?>
  <!-- 3. Form yang SUDAH TERISI data kapal -->
  <div class="card shadow-sm" style="max-width: 640px;">
    <div class="card-body">
      <form method="post" action="kapal_edit.php?id=<?= (int) $kapal['id_kapal'] ?>">
        <input type="hidden" name="id_kapal" value="<?= (int) $kapal['id_kapal'] ?>">

        <div class="mb-3">
          <label for="kode_kapal" class="form-label">Kode Kapal <span class="text-danger">*</span></label>
          <input type="text" name="kode_kapal" id="kode_kapal" class="form-control"
                 maxlength="10" required
                 value="<?= htmlspecialchars($kapal['kode_kapal']) ?>">
        </div>

        <div class="mb-3">
          <label for="nama_kapal" class="form-label">Nama Kapal <span class="text-danger">*</span></label>
          <input type="text" name="nama_kapal" id="nama_kapal" class="form-control"
                 maxlength="50" required
                 value="<?= htmlspecialchars($kapal['nama_kapal']) ?>">
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="jenis" class="form-label">Jenis Kapal <span class="text-danger">*</span></label>
            <select name="jenis" id="jenis" class="form-select" required>
              <?php
              $daftar_jenis = ['Ferry', 'Kargo', 'Speedboat'];
              foreach ($daftar_jenis as $j):
              ?>
                <option value="<?= $j ?>" <?= $kapal['jenis'] === $j ? 'selected' : '' ?>>
                  <?= $j ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-6 mb-3">
            <label for="kapasitas" class="form-label">Kapasitas <span class="text-danger">*</span></label>
            <input type="number" name="kapasitas" id="kapasitas" class="form-control"
                   min="0" required
                   value="<?= (int) $kapal['kapasitas'] ?>">
          </div>
        </div>

        <div class="mb-4">
          <label for="status" class="form-label">Status Armada</label>
          <select name="status" id="status" class="form-select">
            <?php
            $daftar_status = [
                'aktif'     => 'Aktif',
                'perbaikan' => 'Perbaikan',
                'nonaktif'  => 'Nonaktif',
            ];
            foreach ($daftar_status as $val => $label):
            ?>
              <option value="<?= $val ?>" <?= $kapal['status'] === $val ? 'selected' : '' ?>>
                <?= $label ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
          <a href="kapal.php" class="btn btn-outline-secondary">Batal</a>
        </div>
      </form>
    </div>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/partials/footer.php'; ?>