<?php
require_once __DIR__ . '/../config/auth.php';
$dari   = $_GET['dari']   ?? date('Y-m-01');
$sampai = $_GET['sampai'] ?? date('Y-m-d');
$status = $_GET['status'] ?? '';
$sql = "SELECT s.*, p.nama_pelanggan, k.nama_kendaraan, k.plat_nomor,
  COALESCE((SELECT SUM(jumlah_bayar) FROM pembayaran b WHERE b.id_penyewaan=s.id_penyewaan),0) terbayar
  FROM penyewaan s JOIN pelanggan p ON p.id_pelanggan=s.id_pelanggan JOIN kendaraan k ON k.id_kendaraan=s.id_kendaraan
  WHERE s.tanggal_sewa BETWEEN ? AND ?";
$types = 'ss'; $params = [$dari, $sampai];
if (in_array($status, ['Menunggu Konfirmasi','Dikonfirmasi','Berjalan','Selesai','Batal'])) { $sql .= " AND s.status=?"; $types .= 's'; $params[] = $status; }
$sql .= " ORDER BY s.tanggal_sewa DESC, s.id_penyewaan DESC";
$st = $conn->prepare($sql); $st->bind_param($types, ...$params); $st->execute();
$rows = $st->get_result()->fetch_all(MYSQLI_ASSOC);
$tTagihan = array_sum(array_column($rows, 'total_biaya')); $tBayar = array_sum(array_column($rows, 'terbayar'));
$judul = 'Laporan Penyewaan';
include __DIR__ . '/../includes/header.php';
?>
<div class="card no-print">
  <h2>Filter Laporan</h2>
  <form method="get" class="validate">
    <div class="form-grid">
      <div class="field"><label>Dari Tanggal</label><input type="date" name="dari" required value="<?= e($dari) ?>"></div>
      <div class="field"><label>Sampai Tanggal</label><input type="date" name="sampai" required value="<?= e($sampai) ?>"></div>
      <div class="field"><label>Status</label><select name="status"><option value="">Semua</option>
        <?php foreach (['Menunggu Konfirmasi','Dikonfirmasi','Berjalan','Selesai','Batal'] as $s): ?><option <?= $status === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></div>
    </div>
    <div class="actions"><button class="btn">Tampilkan</button><button type="button" class="btn btn-ok" onclick="window.print()">🖨 Cetak</button></div>
  </form>
</div>
<div class="card">
  <h2>Laporan Penyewaan: <?= tgl($dari) ?> s/d <?= tgl($sampai) ?></h2>
  <div class="table-wrap"><table>
    <thead><tr><th>No</th><th>Tgl Sewa</th><th>Pelanggan</th><th>Kendaraan</th><th>Hari</th><th>Total</th><th>Terbayar</th><th>Sisa</th><th>Status</th></tr></thead>
    <tbody>
    <?php if (!$rows): ?><tr><td colspan="9" class="empty">Tidak ada data pada periode ini.</td></tr><?php endif; ?>
    <?php foreach ($rows as $i => $r): ?>
      <tr><td><?= $i + 1 ?></td><td><?= tgl($r['tanggal_sewa']) ?></td><td><?= e($r['nama_pelanggan']) ?></td><td><?= e($r['nama_kendaraan']) ?> (<?= e($r['plat_nomor']) ?>)</td>
      <td><?= $r['lama_sewa'] ?></td><td><?= rupiah($r['total_biaya']) ?></td><td><?= rupiah($r['terbayar']) ?></td><td><?= rupiah($r['total_biaya'] - $r['terbayar']) ?></td>
      <td><span class="badge <?= strtolower($r['status']) ?>"><?= e($r['status']) ?></span></td></tr>
    <?php endforeach; ?>
    </tbody>
    <?php if ($rows): ?><tfoot><tr><th colspan="5" class="text-right">Total (<?= count($rows) ?> transaksi)</th><th><?= rupiah($tTagihan) ?></th><th><?= rupiah($tBayar) ?></th><th><?= rupiah($tTagihan - $tBayar) ?></th><th></th></tr></tfoot><?php endif; ?>
  </table></div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
