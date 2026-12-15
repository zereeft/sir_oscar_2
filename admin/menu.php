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
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Kelola Menu</h3>
        <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">&larr; Kembali</a>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data" class="row g-3">
                <div class="col-md-3">
                    <select name="id_kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach($kategori as $k): ?>
                            <option value="<?= $k['id_kategori'] ?>"><?= htmlspecialchars($k['nama_kategori']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="text" name="nama_menu" class="form-control" placeholder="Nama Menu" required>
                </div>
                <div class="col-md-2">
                    <input type="number" name="harga" class="form-control" placeholder="Harga" required>
                </div>
                <div class="col-md-2">
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                </div>
                <div class="col-md-2">
                    <button type="submit" name="tambah" class="btn btn-warning w-100 fw-bold">Tambah</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-dark">
                    <tr><th>No</th><th>Gambar</th><th>Nama Menu</th><th>Kategori</th><th>Harga</th><th class="text-center">Aksi</th></tr>
                </thead>
                <tbody>
                    <?php foreach($data as $i => $m): ?>
                    <tr>
                        <td><?= $i+1 ?></td>
                        <td>
                            <?php if($m['gambar']): ?>
                                <img src="../assets/img/<?= $m['gambar'] ?>" width="60" class="rounded">
                            <?php else: ?>
                                <span class="badge bg-secondary">No Image</span>
                            <?php endif; ?>
                        </td>
                        <td class="fw-semibold"><?= htmlspecialchars($m['nama_menu']) ?></td>
                        <td><span class="badge bg-info text-dark"><?= htmlspecialchars($m['nama_kategori'] ?? '-') ?></span></td>
                        <td class="text-success fw-bold">Rp <?= number_format($m['harga'],0,',','.') ?></td>
                        <td class="text-center">
                            <a href="?hapus=<?= $m['id_menu'] ?>" class="btn btn-danger btn-sm btn-hapus">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require '../includes/footer.php'; ?>