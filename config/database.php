<?php
// ============================================================
// ujian_kompetensi/config/database.php
// Koneksi database untuk aplikasi penjadwalan kapal.
// Database: penjadwalan_kapal
//   (hasil restore file database/penjadwalan_kapal.sql)
//
// Sesuaikan DB_USER / DB_PASS dengan server lokal kalian:
//   XAMPP   : user root, password kosong
//   Laragon : user root, password kosong
// ============================================================


mysqli_report(MYSQLI_REPORT_OFF);

const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'penjadwalan_kapal';

$koneksi = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$koneksi) {
    $pesan = htmlspecialchars(mysqli_connect_error(), ENT_QUOTES, 'UTF-8');
    die(
        '<div class="container py-5">' .
        '<div class="alert alert-danger">' .
        '<h1 class="h4">Koneksi database gagal</h1>' .
        '<p>Pesan MySQL: <strong>' . $pesan . '</strong></p>' .
        '<p>Periksa MySQL sudah menyala dan database <code>penjadwalan_kapal</code> ' .
        'sudah di-restore dari <code>database/penjadwalan_kapal.sql</code>.</p>' .
        '</div></div>'
    );
}

mysqli_set_charset($koneksi, 'utf8mb4');
