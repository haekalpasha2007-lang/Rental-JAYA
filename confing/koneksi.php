<?php
// Konfigurasi koneksi database (XAMPP default: user root, password kosong)
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'db_penyewaan_kendaraan'; // ganti sesuai nama database Anda

try {
    $conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $ex) {
    die('Koneksi database gagal: ' . htmlspecialchars($ex->getMessage()));
}

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rupiah($n) { return 'Rp ' . number_format((float)$n, 0, ',', '.'); }
function tgl($d) { return $d ? date('d-m-Y', strtotime($d)) : '-'; }
function flash($tipe, $pesan) { $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan]; }
function redirect($url) { header("Location: $url"); exit; }
function pesanError(mysqli_sql_exception $ex, $dup = 'Data sudah ada.') {
    if ($ex->getCode() == 1062) return $dup;
    if ($ex->getCode() == 1451) return 'Data tidak dapat dihapus karena masih dipakai data lain.';
    return 'Terjadi kesalahan database: ' . $ex->getMessage();
}
