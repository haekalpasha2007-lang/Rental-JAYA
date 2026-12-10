<?php
require_once __DIR__ . '/../config/auth.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    try {
        if ($aksi === 'simpan') {
            $id = (int)($_POST['id'] ?? 0);
            $nama = trim($_POST['nama_pelanggan'] ?? ''); $nik = trim($_POST['nik'] ?? ''); $telp = trim($_POST['no_telp'] ?? ''); $alamat = trim($_POST['alamat'] ?? '');
            if ($nama === '' || ($nik !== '' && !preg_match('/^\d{16}$/', $nik)) || !preg_match('/^\d{10,15}$/', $telp)) { flash('error', 'Data tidak valid (NIK boleh kosong atau 16 digit, No. Telp 10-15 digit).'); redirect('pelanggan.php'); }
            if ($id) { $nikDb = ($nik === '') ? null : $nik; $st = $conn->prepare("UPDATE pelanggan SET nama_pelanggan=?, nik=?, no_telp=?, alamat=? WHERE id_pelanggan=?"); $st->bind_param('ssssi', $nama, $nikDb, $telp, $alamat, $id); }
            else     { $nikDb = ($nik === '') ? null : $nik; $st = $conn->prepare("INSERT INTO pelanggan (nama_pelanggan, nik, no_telp, alamat) VALUES (?,?,?,?)"); $st->bind_param('ssss', $nama, $nikDb, $telp, $alamat); }
            $st->execute(); flash('success', 'Data pelanggan berhasil disimpan.');
        } elseif ($aksi === 'hapus') {
            $id = (int)$_POST['id'];
            $st = $conn->prepare("DELETE FROM pelanggan WHERE id_pelanggan=?"); $st->bind_param('i', $id); $st->execute();
            flash('success', 'Pelanggan berhasil dihapus.');
        }
    } catch (mysqli_sql_exception $ex) { flash('error', pesanError($ex, 'NIK sudah terdaftar.')); }
    redirect('pelanggan.php');
}
$edit = null;
if (isset($_GET['edit'])) { $st = $conn->prepare("SELECT * FROM pelanggan WHERE id_pelanggan=?"); $i = (int)$_GET['edit']; $st->bind_param('i', $i); $st->execute(); $edit = $st->get_result()->fetch_assoc(); }
$data = $conn->query("SELECT * FROM pelanggan ORDER BY id_pelanggan DESC");
$judul = 'Data Pelanggan';
include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <h2><?= $edit ? 'Edit Pelanggan' : 'Tambah Pelanggan' ?></h2>
  <form method="post" class="validate">
    <input type="hidden" name="aksi" value="simpan"><input type="hidden" name="id" value="<?= $edit['id_pelanggan'] ?? '' ?>">
    <div class="form-grid">
      <div class="field"><label>Nama Lengkap</label><input name="nama_pelanggan" required maxlength="100" value="<?= e($edit['nama_pelanggan'] ?? '') ?>"></div>
      <div class="field"><label>NIK (opsional)</label><input name="nik" data-digits maxlength="16" data-pattern="\d{16}" data-msg="NIK harus 16 digit angka." value="<?= e($edit['nik'] ?? '') ?>"></div>
      <div class="field"><label>No. Telepon</label><input name="no_telp" required data-digits maxlength="15" data-pattern="\d{10,15}" data-msg="No. telepon 10-15 digit angka." value="<?= e($edit['no_telp'] ?? '') ?>"></div>
      <div class="field full"><label>Alamat</label><textarea name="alamat" rows="2"><?= e($edit['alamat'] ?? '') ?></textarea></div>
    </div>
    <div class="actions"><button class="btn">Simpan</button><?php if ($edit): ?><a href="pelanggan.php" class="btn btn-gray">Batal</a><?php endif; ?></div>
  </form>
</div>
<div class="card">
  <div class="toolbar"><h2 style="margin:0">Daftar Pelanggan</h2><input id="cari" placeholder="Cari pelanggan..."></div>
  <div class="table-wrap"><table>
    <thead><tr><th>No</th><th>Nama</th><th>NIK</th><th>No. Telp</th><th>Alamat</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php if ($data->num_rows === 0): ?><tr><td colspan="6" class="empty">Belum ada pelanggan.</td></tr><?php endif; $no = 1; ?>
    <?php while ($r = $data->fetch_assoc()): ?>
      <tr><td><?= $no++ ?></td><td><?= e($r['nama_pelanggan']) ?></td><td><?= e($r['nik']) ?></td><td><?= e($r['no_telp']) ?></td><td><?= e($r['alamat']) ?></td>
      <td><a class="btn btn-sm btn-warn" href="?edit=<?= $r['id_pelanggan'] ?>">Edit</a>
      <form method="post" data-confirm="Hapus pelanggan ini?"><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $r['id_pelanggan'] ?>"><button class="btn btn-sm btn-danger">Hapus</button></form></td></tr>
    <?php endwhile; ?>
    </tbody>
  </table></div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
