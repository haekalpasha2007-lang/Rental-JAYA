<?php
require_once __DIR__ . '/../config/auth.php';
$statusList = ['Tersedia', 'Disewa', 'Perawatan'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    try {
        if ($aksi === 'simpan') {
            $id = (int)($_POST['id'] ?? 0);
            $kat = (int)$_POST['id_kategori']; $nama = trim($_POST['nama_kendaraan'] ?? ''); $plat = strtoupper(trim($_POST['plat_nomor'] ?? ''));
            $merk = trim($_POST['merk'] ?? ''); $foto = trim($_POST['foto_kendaraan'] ?? ''); $tahun = (int)($_POST['tahun'] ?? 0); $harga = (float)($_POST['harga_sewa'] ?? 0); $status = $_POST['status'] ?? '';
            if ($kat <= 0 || $nama === '' || $plat === '' || $tahun < 1990 || $tahun > (int)date('Y') + 1 || $harga <= 0 || !in_array($status, $statusList)) {
                flash('error', 'Data kendaraan tidak valid.'); redirect('kendaraan.php');
            }
            if ($id) { $st = $conn->prepare("UPDATE kendaraan SET id_kategori=?, nama_kendaraan=?, plat_nomor=?, merk=?, tahun=?, harga_sewa=?, status=?, foto_kendaraan=? WHERE id_kendaraan=?"); $st->bind_param('isssidssi', $kat, $nama, $plat, $merk, $tahun, $harga, $status, $foto, $id); }
            else     { $st = $conn->prepare("INSERT INTO kendaraan (id_kategori, nama_kendaraan, foto_kendaraan, plat_nomor, merk, tahun, harga_sewa, status) VALUES (?,?,?,?,?,?,?,?)"); $st->bind_param('issssids', $kat, $nama, $foto, $plat, $merk, $tahun, $harga, $status); }
            $st->execute(); flash('success', 'Data kendaraan berhasil disimpan.');
        } elseif ($aksi === 'hapus') {
            $id = (int)$_POST['id'];
            $st = $conn->prepare("DELETE FROM kendaraan WHERE id_kendaraan=?"); $st->bind_param('i', $id); $st->execute();
            flash('success', 'Kendaraan berhasil dihapus.');
        }
    } catch (mysqli_sql_exception $ex) { flash('error', pesanError($ex, 'Plat nomor sudah terdaftar.')); }
    redirect('kendaraan.php');
}
$edit = null;
if (isset($_GET['edit'])) { $st = $conn->prepare("SELECT * FROM kendaraan WHERE id_kendaraan=?"); $i = (int)$_GET['edit']; $st->bind_param('i', $i); $st->execute(); $edit = $st->get_result()->fetch_assoc(); }
$kategori = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori");
$data = $conn->query("SELECT k.*, c.nama_kategori FROM kendaraan k JOIN kategori c ON c.id_kategori=k.id_kategori ORDER BY k.id_kendaraan DESC");
$judul = 'Data Kendaraan';
include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <h2><?= $edit ? 'Edit Kendaraan' : 'Tambah Kendaraan' ?></h2>
  <form method="post" class="validate">
    <input type="hidden" name="aksi" value="simpan"><input type="hidden" name="id" value="<?= $edit['id_kendaraan'] ?? '' ?>">
    <div class="form-grid">
      <div class="field"><label>Nama Kendaraan</label><input name="nama_kendaraan" required maxlength="100" value="<?= e($edit['nama_kendaraan'] ?? '') ?>"></div>
      <div class="field"><label>Kategori</label><select name="id_kategori" required>
        <option value="">-- Pilih --</option>
        <?php while ($c = $kategori->fetch_assoc()): ?><option value="<?= $c['id_kategori'] ?>" <?= ($edit['id_kategori'] ?? '') == $c['id_kategori'] ? 'selected' : '' ?>><?= e($c['nama_kategori']) ?></option><?php endwhile; ?>
      </select></div>
      <div class="field"><label>Plat Nomor</label><input name="plat_nomor" required maxlength="15" style="text-transform:uppercase" data-pattern="[A-Za-z]{1,2}\s?\d{1,4}\s?[A-Za-z]{0,3}" data-msg="Contoh format: BK 1234 AB" value="<?= e($edit['plat_nomor'] ?? '') ?>"></div>
      <div class="field"><label>Path Foto (contoh: uploads/kendaraan/avanza.jpg)</label><input name="foto_kendaraan" maxlength="255" value="<?= e($edit['foto_kendaraan'] ?? '') ?>"></div>
      <div class="field"><label>Merk</label><input name="merk" maxlength="50" value="<?= e($edit['merk'] ?? '') ?>"></div>
      <div class="field"><label>Tahun</label><input type="number" name="tahun" required min="1990" max="<?= date('Y') + 1 ?>" value="<?= e($edit['tahun'] ?? '') ?>"></div>
      <div class="field"><label>Harga Sewa / Hari (Rp)</label><input type="number" name="harga_sewa" required min="1" step="1000" value="<?= isset($edit['harga_sewa']) ? (int)$edit['harga_sewa'] : '' ?>"></div>
      <div class="field"><label>Status</label><select name="status" required>
        <?php foreach ($statusList as $s): ?><option <?= ($edit['status'] ?? 'Tersedia') === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?>
      </select></div>
    </div>
    <div class="actions"><button class="btn">Simpan</button><?php if ($edit): ?><a href="kendaraan.php" class="btn btn-gray">Batal</a><?php endif; ?></div>
  </form>
</div>
<div class="card">
  <div class="toolbar"><h2 style="margin:0">Daftar Kendaraan</h2><input id="cari" placeholder="Cari kendaraan..."></div>
  <div class="table-wrap"><table>
    <thead><tr><th>No</th><th>Nama</th><th>Kategori</th><th>Plat</th><th>Merk</th><th>Foto</th><th>Tahun</th><th>Harga/Hari</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php if ($data->num_rows === 0): ?><tr><td colspan="10" class="empty">Belum ada kendaraan.</td></tr><?php endif; $no = 1; ?>
    <?php while ($r = $data->fetch_assoc()): ?>
      <tr><td><?= $no++ ?></td><td><?= e($r['nama_kendaraan']) ?></td><td><?= e($r['nama_kategori']) ?></td><td><?= e($r['plat_nomor']) ?></td><td><?= e($r['merk']) ?></td><td><?= e($r['foto_kendaraan'] ?? '-') ?></td><td><?= e($r['tahun']) ?></td>
      <td><?= rupiah($r['harga_sewa']) ?></td><td><span class="badge <?= strtolower($r['status']) ?>"><?= e($r['status']) ?></span></td>
      <td><a class="btn btn-sm btn-warn" href="?edit=<?= $r['id_kendaraan'] ?>">Edit</a>
      <form method="post" data-confirm="Hapus kendaraan ini?"><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $r['id_kendaraan'] ?>"><button class="btn btn-sm btn-danger">Hapus</button></form></td></tr>
    <?php endwhile; ?>
    </tbody>
  </table></div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
