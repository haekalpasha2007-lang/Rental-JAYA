<?php
require_once __DIR__ . '/../config/auth.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    try {
        if ($aksi === 'simpan') {
            $id = (int)($_POST['id'] ?? 0);
            $nama = trim($_POST['nama_kategori'] ?? ''); $des = trim($_POST['deskripsi'] ?? '');
            if ($nama === '') { flash('error', 'Nama kategori wajib diisi.'); redirect('kategori.php'); }
            if ($id) { $st = $conn->prepare("UPDATE kategori SET nama_kategori=?, deskripsi=? WHERE id_kategori=?"); $st->bind_param('ssi', $nama, $des, $id); }
            else     { $st = $conn->prepare("INSERT INTO kategori (nama_kategori, deskripsi) VALUES (?,?)"); $st->bind_param('ss', $nama, $des); }
            $st->execute(); flash('success', 'Kategori berhasil disimpan.');
        } elseif ($aksi === 'hapus') {
            $id = (int)$_POST['id'];
            $st = $conn->prepare("DELETE FROM kategori WHERE id_kategori=?"); $st->bind_param('i', $id); $st->execute();
            flash('success', 'Kategori berhasil dihapus.');
        }
    } catch (mysqli_sql_exception $ex) { flash('error', pesanError($ex)); }
    redirect('kategori.php');
}
$edit = null;
if (isset($_GET['edit'])) { $st = $conn->prepare("SELECT * FROM kategori WHERE id_kategori=?"); $i = (int)$_GET['edit']; $st->bind_param('i', $i); $st->execute(); $edit = $st->get_result()->fetch_assoc(); }
$data = $conn->query("SELECT c.*, (SELECT COUNT(*) FROM kendaraan k WHERE k.id_kategori=c.id_kategori) jml FROM kategori c ORDER BY c.nama_kategori");
$judul = 'Kategori Kendaraan';
include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <h2><?= $edit ? 'Edit Kategori' : 'Tambah Kategori' ?></h2>
  <form method="post" class="validate">
    <input type="hidden" name="aksi" value="simpan"><input type="hidden" name="id" value="<?= $edit['id_kategori'] ?? '' ?>">
    <div class="form-grid">
      <div class="field"><label>Nama Kategori</label><input name="nama_kategori" required maxlength="50" value="<?= e($edit['nama_kategori'] ?? '') ?>"></div>
      <div class="field"><label>Deskripsi</label><input name="deskripsi" maxlength="255" value="<?= e($edit['deskripsi'] ?? '') ?>"></div>
    </div>
    <div class="actions"><button class="btn">Simpan</button><?php if ($edit): ?><a href="kategori.php" class="btn btn-gray">Batal</a><?php endif; ?></div>
  </form>
</div>
<div class="card">
  <h2>Daftar Kategori</h2>
  <div class="table-wrap"><table>
    <thead><tr><th>No</th><th>Nama Kategori</th><th>Deskripsi</th><th>Jumlah Kendaraan</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php if ($data->num_rows === 0): ?><tr><td colspan="5" class="empty">Belum ada kategori.</td></tr><?php endif; $no = 1; ?>
    <?php while ($r = $data->fetch_assoc()): ?>
      <tr><td><?= $no++ ?></td><td><?= e($r['nama_kategori']) ?></td><td><?= e($r['deskripsi']) ?></td><td><?= $r['jml'] ?></td>
      <td><a class="btn btn-sm btn-warn" href="?edit=<?= $r['id_kategori'] ?>">Edit</a>
      <form method="post" data-confirm="Hapus kategori ini?"><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $r['id_kategori'] ?>"><button class="btn btn-sm btn-danger">Hapus</button></form></td></tr>
    <?php endwhile; ?>
    </tbody>
  </table></div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
