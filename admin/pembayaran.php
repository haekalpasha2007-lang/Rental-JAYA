<?php
require_once __DIR__ . '/../config/auth.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    try {
        if ($aksi === 'tambah') {
            $id = (int)$_POST['id_penyewaan']; $tgl = $_POST['tanggal_bayar'] ?? ''; $jml = (float)($_POST['jumlah_bayar'] ?? 0); $metode = $_POST['metode'] ?? '';
            if ($id <= 0 || !date_create($tgl) || $jml <= 0 || $metode !== 'Tunai') { flash('error', 'Data pembayaran tidak valid.'); redirect('pembayaran.php'); }
            $st = $conn->prepare("SELECT total_biaya, status, COALESCE((SELECT SUM(jumlah_bayar) FROM pembayaran WHERE id_penyewaan=s.id_penyewaan),0) terbayar FROM penyewaan s WHERE id_penyewaan=?");
            $st->bind_param('i', $id); $st->execute(); $s = $st->get_result()->fetch_assoc();
            if (!$s || $s['status'] === 'Batal') { flash('error', 'Transaksi tidak ditemukan atau sudah dibatalkan.'); redirect('pembayaran.php'); }
            $sisa = $s['total_biaya'] - $s['terbayar'];
            if ($jml > $sisa) { flash('error', 'Jumlah bayar melebihi sisa tagihan (' . rupiah($sisa) . ').'); redirect('pembayaran.php'); }
            $st = $conn->prepare("INSERT INTO pembayaran (id_penyewaan, tanggal_bayar, jumlah_bayar, metode) VALUES (?,?,?,?)");
            $st->bind_param('isds', $id, $tgl, $jml, $metode); $st->execute();
            flash('success', 'Pembayaran berhasil dicatat.');
        } elseif ($aksi === 'hapus') {
            $id = (int)$_POST['id'];
            $st = $conn->prepare("DELETE FROM pembayaran WHERE id_pembayaran=?"); $st->bind_param('i', $id); $st->execute();
            flash('success', 'Pembayaran berhasil dihapus.');
        }
    } catch (mysqli_sql_exception $ex) { flash('error', pesanError($ex)); }
    redirect('pembayaran.php');
}
$tagihan = $conn->query("SELECT s.id_penyewaan, s.total_biaya, p.nama_pelanggan, k.nama_kendaraan,
  s.total_biaya - COALESCE((SELECT SUM(jumlah_bayar) FROM pembayaran b WHERE b.id_penyewaan=s.id_penyewaan),0) sisa
  FROM penyewaan s JOIN pelanggan p ON p.id_pelanggan=s.id_pelanggan JOIN kendaraan k ON k.id_kendaraan=s.id_kendaraan
  WHERE s.status IN ('Berjalan','Selesai') HAVING sisa>0 ORDER BY s.id_penyewaan DESC");
$data = $conn->query("SELECT b.*, p.nama_pelanggan, k.nama_kendaraan FROM pembayaran b
  JOIN penyewaan s ON s.id_penyewaan=b.id_penyewaan JOIN pelanggan p ON p.id_pelanggan=s.id_pelanggan JOIN kendaraan k ON k.id_kendaraan=s.id_kendaraan
  ORDER BY b.id_pembayaran DESC");
$judul = 'Pembayaran';
include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <h2>Catat Pembayaran</h2>
  <form method="post" class="validate">
    <input type="hidden" name="aksi" value="tambah">
    <div class="form-grid">
      <div class="field"><label>Transaksi</label><select name="id_penyewaan" id="id_penyewaan" required>
        <option value="">-- Pilih transaksi belum lunas --</option>
        <?php while ($r = $tagihan->fetch_assoc()): ?><option value="<?= $r['id_penyewaan'] ?>" data-sisa="<?= (int)$r['sisa'] ?>">#<?= $r['id_penyewaan'] ?> - <?= e($r['nama_pelanggan']) ?> - <?= e($r['nama_kendaraan']) ?></option><?php endwhile; ?>
      </select><div class="hint" id="info_sisa"></div></div>
      <div class="field"><label>Tanggal Bayar</label><input type="date" name="tanggal_bayar" required value="<?= date('Y-m-d') ?>"></div>
      <div class="field"><label>Jumlah Bayar (Rp)</label><input type="number" name="jumlah_bayar" id="jumlah_bayar" required min="1"></div>
      <div class="field"><label>Metode</label><select name="metode" required><option value="Tunai">Tunai</option></select></div>
    </div>
    <div class="actions"><button class="btn">Simpan Pembayaran</button></div>
  </form>
</div>
<div class="card">
  <div class="toolbar"><h2 style="margin:0">Riwayat Pembayaran</h2><input id="cari" placeholder="Cari pembayaran..."></div>
  <div class="table-wrap"><table>
    <thead><tr><th>ID</th><th>Transaksi</th><th>Pelanggan</th><th>Kendaraan</th><th>Tanggal</th><th>Metode</th><th>Jumlah</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php if ($data->num_rows === 0): ?><tr><td colspan="8" class="empty">Belum ada pembayaran.</td></tr><?php endif; ?>
    <?php while ($r = $data->fetch_assoc()): ?>
      <tr><td>#<?= $r['id_pembayaran'] ?></td><td>#<?= $r['id_penyewaan'] ?></td><td><?= e($r['nama_pelanggan']) ?></td><td><?= e($r['nama_kendaraan']) ?></td>
      <td><?= tgl($r['tanggal_bayar']) ?></td><td><?= e($r['metode']) ?></td><td><?= rupiah($r['jumlah_bayar']) ?></td>
      <td><form method="post" data-confirm="Hapus pembayaran ini?"><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $r['id_pembayaran'] ?>"><button class="btn btn-sm btn-danger">Hapus</button></form></td></tr>
    <?php endwhile; ?>
    </tbody>
  </table></div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
