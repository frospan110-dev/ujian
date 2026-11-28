<?php
// ============================================================
// ujian_kompetensi/brief.php
// Brief / soal ujian kompetensi — dibaca oleh SISWA.
// Halaman ini berdiri sendiri (tidak memakai partials) supaya
// tetap bisa dibuka walau halaman aplikasi belum dibuat.
// Akses: http://localhost/smk4/ujian_kompetensi/brief.php
// ============================================================
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Brief Ujian Kompetensi — Penjadwalan Kapal</title>
  <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <main class="container py-4">

    <div class="page-hero p-4 p-md-5 mb-4">
      <h1 class="h2 fw-bold mb-2">Brief Ujian Kompetensi</h1>
      <p class="lead mb-1">Studi Kasus: Aplikasi Penjadwalan Kapal</p>
      <p class="mb-0 opacity-75">1 tabel master + 1 tabel transaksi &middot;
        PHP natif + MySQLi + Bootstrap 5</p>
    </div>

    <div class="card mb-4">
      <div class="card-body">
        <table class="table table-sm mb-0">
          <tr><th class="w-25">Mata Pelajaran</th><td>Pemrograman Web &amp; Basis Data</td></tr>
          <tr><th>Kompetensi Keahlian</th><td>Rekayasa Perangkat Lunak / PPLG</td></tr>
          <tr><th>Bentuk Soal</th><td>Penugasan Perorangan</td></tr>
          <tr><th>Alokasi Waktu</th><td>3 jam (180 menit)</td></tr>
          <tr><th>Database</th><td><code>penjadwalan_kapal</code> (hasil restore <code>database/penjadwalan_kapal.sql</code>)</td></tr>
          <tr><th>Pengumpulan</th><td>Push ke repository GitHub masing-masing + invite asesor sebagai collaborator</td></tr>
        </table>
      </div>
    </div>

    <h2 class="h4">1. Studi Kasus</h2>
    <p>
      <strong>PT Pelabuhan Nusantara</strong> mengelola keberangkatan kapal antar
      pelabuhan. Saat ini data jadwal keberangkatan masih dicatat manual sehingga
      sering salah dan sulit dicari. Perusahaan meminta kalian membuat
      <strong>aplikasi web sederhana</strong> untuk mengelola
      <strong>jadwal keberangkatan kapal</strong>, lengkap dengan
      <strong>dashboard ringkasan</strong> dan <strong>laporan</strong>.
    </p>

    <h2 class="h4">2. Kebutuhan Aplikasi</h2>
    <div class="row g-3 mb-2">
      <div class="col-md-4">
        <div class="card h-100">
          <div class="card-body">
            <h3 class="h6 text-primary">Transaksi — Jadwal (wajib)</h3>
            <ul class="mb-0">
              <li>Menampilkan daftar jadwal beserta <strong>nama kapal</strong> (relasi/JOIN)</li>
              <li>Menambah jadwal (memilih kapal lewat dropdown)</li>
              <li>Memvalidasi input (tanggal, jam, kapal wajib dipilih)</li>
              <li>Menampilkan detail sebuah jadwal</li>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100">
          <div class="card-body">
            <h3 class="h6 text-primary">Dashboard — <code>index.php</code> (wajib)</h3>
            <ul class="mb-0">
              <li>Kartu 1: <strong>Kapal Aktif</strong> (<code>COUNT</code>)</li>
              <li>Kartu 2: <strong>Jadwal Bulan Ini</strong> (<code>COUNT</code> + filter tanggal)</li>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100">
          <div class="card-body">
            <h3 class="h6 text-primary">Laporan — <code>laporan_jadwal.php</code> (wajib)</h3>
            <ul class="mb-0">
              <li>Filter jadwal per kapal (dropdown)</li>
              <li>Tabel laporan dengan relasi/JOIN</li>
              <li>Total pendapatan (<code>SUM</code>)</li>
              <li>Tombol <strong>Cetak</strong></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <div class="alert alert-secondary">
      <strong>Bonus (nilai tambah):</strong> modul master <code>kapal</code>.
      Halaman <code>kapal.php</code> (daftar) dan <code>kapal_tambah.php</code>
      (tambah) <strong>sudah disediakan</strong>. Tugas kalian: lengkapi
      <code>kapal_edit.php</code> (ubah data) dan <code>kapal_hapus.php</code>
      (hapus data, dengan pengecekan apakah kapal sudah dipakai di jadwal).
    </div>

    <div class="card mb-4 border-2 border-warning">
      <div class="card-header bg-warning-subtle fw-semibold">
        Contoh Tampilan &mdash; Dashboard (<code>index.php</code>)
      </div>
      <div class="card-body">
        <!-- replika navbar (samakan dengan partials/header.php) -->

        
    
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($judul) ?> - Penjadwalan Kapal</title>
  <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm sticky-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">Penjadwalan Kapal</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
              data-bs-target="#menuUtama" aria-controls="menuUtama"
              aria-expanded="false" aria-label="Buka menu">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="menuUtama">
        <ul class="navbar-nav me-auto">
          <li class="nav-item">
            <a class="nav-link <?= $halaman === 'dashboard' ? 'active' : '' ?>" href="index.php">Dashboard</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $halaman === 'kapal' ? 'active' : '' ?>" href="kapal.php">Kapal</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $halaman === 'jadwal' ? 'active' : '' ?>" href="jadwal.php">Jadwal</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $halaman === 'laporan' ? 'active' : '' ?>" href="laporan_jadwal.php">Laporan</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <main class="container py-4">

        <h1 class="h5 mb-3">Dashboard</h1>

        <div class="row g-3">
          <div class="col-md-4">
            <div class="card text-bg-primary border-0 h-100">
              <div class="card-body">
                <div class="text-uppercase small opacity-75">Kapal Aktif</div>
                <div class="display-6 fw-bold">5</div>
                <div class="small opacity-75">COUNT(*) &middot; kapal status aktif</div>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card text-bg-warning border-0 h-100">
              <div class="card-body">
                <div class="text-uppercase small opacity-75">Jadwal Bulan Ini</div>
                <div class="display-6 fw-bold">12</div>
                <div class="small opacity-75">COUNT(*) &middot; filter bulan berjalan</div>
              </div>
            </div>
          </div>
        </div>

        <p class="small text-secondary mt-3 mb-0">
          Angka <strong>5</strong> dan <strong>12</strong> hanya contoh. Kartu kiri
          menampilkan hasil <code>COUNT</code> kapal berstatus aktif; kartu kanan
          menampilkan <code>COUNT</code> jadwal yang tanggalnya berada di bulan berjalan.
        </p>
      </div>
    </div>

    <h2 class="h4">3. Urutan Kerja Wajib</h2>
    <p>Kerjakan <strong>berurutan dari atas</strong> supaya tidak nyangkut di awal:</p>
    <ol>
      <li><code>jadwal.php</code> — daftar jadwal + JOIN nama kapal</li>
      <li><code>jadwal_tambah.php</code> — form tambah + dropdown kapal</li>
      <li><code>jadwal_detail.php</code> — detail satu jadwal</li>
      <li><code>index.php</code> — dashboard 2 kartu</li>
      <li><code>laporan_jadwal.php</code> — laporan + total + cetak</li>
      <li>(bonus) <code>kapal_edit.php</code> &amp; <code>kapal_hapus.php</code></li>
    </ol>
    <div class="alert alert-info">
      <strong>Kolom yang wajib tampil di daftar jadwal:</strong>
      nama kapal &middot; tanggal &middot; asal &middot; tujuan &middot;
      jam berangkat &middot; jam tiba &middot; harga &middot; status
    </div>

    <h2 class="h4">4. Ketentuan Teknis</h2>
    <ul>
      <li>Bahasa: <strong>PHP natif</strong> + <strong>MySQLi</strong>.</li>
      <li>Semua query yang memakai input pengguna memakai <strong>prepared statement</strong>.</li>
      <li>Semua data yang ditampilkan memakai <strong><code>htmlspecialchars</code></strong>.</li>
      <li>Aksi yang mengubah data (tambah/ubah/hapus) memakai metode <strong>POST</strong>.</li>
      <li>Gunakan <code>config/database.php</code> untuk koneksi (jangan menulis koneksi berulang).</li>
      <li>Gunakan <code>partials/header.php</code> dan <code>partials/footer.php</code> di tiap halaman.</li>
      <li>Gunakan <strong>Bootstrap 5 lokal</strong> (sudah tersedia di <code>assets/bootstrap/</code>).</li>
    </ul>

    <h2 class="h4">5. Struktur Database</h2>
    <p>Database <code>penjadwalan_kapal</code> berisi dua tabel (sudah dibuat lewat file restore, dan sudah ada data contohnya):</p>
    <table class="table table-bordered align-middle">
      <thead class="table-light">
        <tr><th>Tabel</th><th>Jenis</th><th>Kolom penting</th><th>Keterangan</th></tr>
      </thead>
      <tbody>
        <tr>
          <td><code>kapal</code></td>
          <td><span class="badge text-bg-primary">Master</span></td>
          <td><code>id_kapal</code>, <code>kode_kapal</code>, <code>nama_kapal</code>, <code>jenis</code>, <code>kapasitas</code>, <code>status</code></td>
          <td>Daftar armada kapal (sudah diisi, tinggal dipakai dropdown)</td>
        </tr>
        <tr>
          <td><code>jadwal</code></td>
          <td><span class="badge text-bg-warning text-dark">Transaksi</span></td>
          <td><code>id_jadwal</code>, <code>id_kapal</code> (FK), <code>asal</code>, <code>tujuan</code>, <code>tanggal</code>, <code>jam_berangkat</code>, <code>jam_tiba</code>, <code>harga</code>, <code>status</code></td>
          <td>Keberangkatan kapal, menunjuk ke <code>kapal</code></td>
        </tr>
      </tbody>
    </table>

    <h2 class="h4">6. Kriteria Penilaian</h2>
    <p>Penilaian memakai 5 aspek (format Ujian Praktik Kejuruan):</p>
    <table class="table table-bordered align-middle">
      <thead class="table-light">
        <tr><th>Aspek</th><th class="text-center">Bobot</th></tr>
      </thead>
      <tbody>
        <tr><td>Persiapan Kerja</td><td class="text-center">10%</td></tr>
        <tr><td>Proses (Sistematika &amp; Cara Kerja)</td><td class="text-center">30%</td></tr>
        <tr><td>Hasil Kerja (transaksi + dashboard + laporan)</td><td class="text-center">30%</td></tr>
        <tr><td>Sikap Kerja</td><td class="text-center">10%</td></tr>
        <tr><td>Waktu</td><td class="text-center">20%</td></tr>
      </tbody>
    </table>
    <h2 class="h4">7. Pengumpulan</h2>
    <ol>
      <li>Buat repository baru di akun GitHub kalian.</li>
      <li><code>git init</code> &rarr; <code>git add .</code> &rarr; <code>git commit</code> &rarr; <code>git push</code>.</li>
      <li>Invite asesor sebagai <strong>collaborator</strong> di repository kalian.</li>
    </ol>

    <h2 class="h4">8. Aturan Ujian</h2>
    <ul>
      <li>Kerjakan secara <strong>mandiri</strong>.</li>
      <li><code>kasirsmk/</code> boleh dibuka sebagai <strong>referensi pola</strong> (produk, pembelian, JOIN, laporan), tetapi <strong>dilarang menyalin file mentah</strong> — kalian harus mengetik/mengadaptasi sendiri.</li>
      <li><code>contoh.php</code> dan <code>contoh_laporan.php</code> juga boleh dibuka sebagai referensi pola, tetapi tidak boleh disalin utuh (topiknya berbeda).</li>
      <li>Dilarang melihat pekerjaan peserta lain.</li>
      <li>Kerjakan sesuai alokasi waktu (3 jam) dan urutan kerja wajib.</li>
    </ul>

    <hr>
    <p class="text-secondary small mb-0">
      Selamat mengerjakan. Kerjakan dengan tenang dan teliti.
    </p>

  </main>
  <script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
