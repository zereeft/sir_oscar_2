<?php require '../includes/cek_login.php'; cekRole('admin');
require '../config/koneksi.php';

if (isset($_POST['tambah'])) {
    $gambar = null;
    if (!empty($_FILES['gambar']['name'])) {
        $gambar = time() . '_' . basename($_FILES['gambar']['name']);
        move_uploaded_file($_FILES['gambar']['tmp_name'], "../assets/img/$gambar");
    }
    $stmt = $pdo->prepare("INSERT INTO menu (id_kategori,nama_menu,harga,gambar) VALUES (?,?,?,?)");
    $stmt->execute([$_POST['id_kategori'], $_POST['nama_menu'], $_POST['harga'], $gambar]);
    header("Location: menu.php"); exit;
}
if (isset($_GET['hapus'])) {
    $stmt = $pdo->prepare("DELETE FROM menu WHERE id_menu=?");
    $stmt->execute([$_GET['hapus']]);
    header("Location: menu.php"); exit;
}
$kategori = $pdo->query("SELECT * FROM kategori")->fetchAll();
$data = $pdo->query("SELECT m.*, k.nama_kategori FROM menu m LEFT JOIN kategori k ON m.id_kategori=k.id_kategori ORDER BY m.id_menu DESC")->fetchAll();

require '../includes/header.php';
require '../includes/navbar.php';
?>
<h3>Kelola Menu</h3>
<a href="dashboard.php">&larr; Dashboard</a>

<form method="POST" enctype="multipart/form-data" class="my-2">
    <select name="id_kategori" required>
        <option value="">-- Pilih Kategori --</option>
        <?php foreach($kategori as $k): ?>
            <option value="<?= $k['id_kategori'] ?>"><?= htmlspecialchars($k['nama_kategori']) ?></option>
        <?php endforeach; ?>
    </select>
    <input type="text" name="nama_menu" placeholder="Nama menu" required>
    <input type="number" name="harga" placeholder="Harga" required>
    <input type="file" name="gambar" accept="image/*">
    <button type="submit" name="tambah">Tambah</button>
</form>

<table border="1" cellpadding="5">
    <tr><th>No</th><th>Gambar</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Aksi</th></tr>
    <?php foreach($data as $i => $m): ?>
    <tr>
        <td><?= $i+1 ?></td>
        <td><?= $m['gambar'] ? "<img src='../assets/img/{$m['gambar']}' width='50'>" : '-' ?></td>
        <td><?= htmlspecialchars($m['nama_menu']) ?></td>
        <td><?= htmlspecialchars($m['nama_kategori'] ?? '-') ?></td>
        <td>Rp <?= number_format($m['harga'],0,',','.') ?></td>
        <td><a href="?hapus=<?= $m['id_menu'] ?>" onclick="return confirm('Hapus?')">Hapus</a></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php require '../includes/footer.php'; ?>