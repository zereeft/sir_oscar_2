<?php require '../includes/cek_login.php'; cekRole('admin');
require '../config/koneksi.php';

if (isset($_POST['tambah'])) {
    $stmt = $pdo->prepare("INSERT INTO kategori (nama_kategori) VALUES (?)");
    $stmt->execute([trim($_POST['nama_kategori'])]);
    header("Location: kategori.php"); exit;
}
if (isset($_POST['edit'])) {
    $stmt = $pdo->prepare("UPDATE kategori SET nama_kategori=? WHERE id_kategori=?");
    $stmt->execute([trim($_POST['nama_kategori']), $_POST['id']]);
    header("Location: kategori.php"); exit;
}
if (isset($_GET['hapus'])) {
    $stmt = $pdo->prepare("DELETE FROM kategori WHERE id_kategori=?");
    $stmt->execute([$_GET['hapus']]);
    header("Location: kategori.php"); exit;
}
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM kategori WHERE id_kategori=?");
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch();
}
$data = $pdo->query("SELECT * FROM kategori ORDER BY id_kategori DESC")->fetchAll();

require '../includes/header.php';
require '../includes/navbar.php';
?>
<h3>Kelola Kategori</h3>
<a href="dashboard.php">&larr; Dashboard</a>

<form method="POST" class="my-2">
    <?php if($edit): ?><input type="hidden" name="id" value="<?= $edit['id_kategori'] ?>"><?php endif; ?>
    <input type="text" name="nama_kategori" placeholder="Nama kategori" value="<?= $edit ? htmlspecialchars($edit['nama_kategori']) : '' ?>" required>
    <button type="submit" name="<?= $edit ? 'edit' : 'tambah' ?>"><?= $edit ? 'Update' : 'Tambah' ?></button>
    <?php if($edit): ?><a href="kategori.php">Batal</a><?php endif; ?>
</form>

<table border="1" cellpadding="5">
    <tr><th>No</th><th>Nama Kategori</th><th>Aksi</th></tr>
    <?php foreach($data as $i => $k): ?>
    <tr>
        <td><?= $i+1 ?></td>
        <td><?= htmlspecialchars($k['nama_kategori']) ?></td>
        <td>
            <a href="?edit=<?= $k['id_kategori'] ?>">Edit</a> |
            <a href="?hapus=<?= $k['id_kategori'] ?>" onclick="return confirm('Hapus?')">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php require '../includes/footer.php'; ?>