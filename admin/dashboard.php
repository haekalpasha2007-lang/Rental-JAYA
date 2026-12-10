<?php
require_once __DIR__ . '/../config/auth.php';
$judul = 'Dashboard';
$jmlKendaraan = $conn->query("SELECT COUNT(*) c FROM kendaraan")->fetch_assoc()['c'];
$jmlPelanggan = $conn->query("SELECT COUNT(*) c FROM pelanggan")->fetch_assoc()['c'];
$jmlSewa      = $conn->query("SELECT COUNT(*) c FROM penyewaan")->fetch_assoc()['c'];
$jmlBooking   = $conn->query("SELECT COUNT(*) c FROM penyewaan WHERE status='Menunggu Konfirmasi'")->fetch_assoc()['c'];
$pendapatan   = $conn->query("SELECT COALESCE(SUM(jumlah_bayar),0) t FROM pembayaran")->fetch_assoc()['t'];
$terbaru = $conn->query("SELECT s.*, p.nama_pelanggan, k.nama_kendaraan FROM penyewaan s
  JOIN pelanggan p ON p.id_pelanggan=s.id_pelanggan JOIN kendaraan k ON k.id_kendaraan=s.id_kendaraan
  ORDER BY s.id_penyewaan DESC LIMIT 5");
include __DIR__ . '/../includes/header.php';
?>
<div class="stats">
  <div class="stat"><div class="icon">🚗</div><div><small>Jumlah Kendaraan</small><b><?= $jmlKendaraan ?></b></div></div>
  <div class="stat"><div class="icon">👥</div><div><small>Jumlah Pelanggan</small><b><?= $jmlPelanggan ?></b></div></div>
  <div class="stat"><div class="icon">📝</div><div><small>Jumlah Penyewaan</small><b><?= $jmlSewa ?></b></div></div><div class="stat"><div class="icon">🔔</div><div><small>Booking Menunggu</small><b><?= $jmlBooking ?></b></div></div>
  <div class="stat"><div class="icon">💰</div><div><small>Total Pendapatan</small><b><?= rupiah($pendapatan) ?></b></div></div>
</div>
<div class="card">
  <h2>Penyewaan Terbaru</h2>
  <div class="table-wrap"><table>
    <thead><tr><th>ID</th><th>Pelanggan</th><th>Kendaraan</th><th>Tgl Sewa</th><th>Total</th><th>Status</th></tr></thead>
    <tbody>
    <?php if ($terbaru->num_rows === 0): ?><tr><td colspan="6" class="empty">Belum ada transaksi.</td></tr><?php endif; ?>
    <?php while ($r = $terbaru->fetch_assoc()): ?>
      <tr><td>#<?= $r['id_penyewaan'] ?></td><td><?= e($r['nama_pelanggan']) ?></td><td><?= e($r['nama_kendaraan']) ?></td>
      <td><?= tgl($r['tanggal_sewa']) ?></td><td><?= rupiah($r['total_biaya']) ?></td>
      <td><span class="badge <?= strtolower($r['status']) ?>"><?= e($r['status']) ?></span></td></tr>
    <?php endwhile; ?>
    </tbody>
  </table></div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
