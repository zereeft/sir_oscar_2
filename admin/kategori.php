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
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Kelola Kategori</h3>
        <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">&larr; Kembali</a>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form method="POST" class="row g-3 align-items-center">
                <?php if($edit): ?><input type="hidden" name="id" value="<?= $edit['id_kategori'] ?>"><?php endif; ?>
                <div class="col-md-8">
                    <input type="text" name="nama_kategori" class="form-control form-control-lg" placeholder="Nama Kategori Baru" value="<?= $edit ? htmlspecialchars($edit['nama_kategori']) : '' ?>" required>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" name="<?= $edit ? 'edit' : 'tambah' ?>" class="btn btn-warning btn-lg w-100 fw-bold">
                        <?= $edit ? 'Update' : 'Tambah' ?>
                    </button>
                    <?php if($edit): ?><a href="kategori.php" class="btn btn-secondary btn-lg">Batal</a><?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr><th>No</th><th>Nama Kategori</th><th class="text-center">Aksi</th></tr>
                </thead>
                <tbody>
                    <?php foreach($data as $i => $k): ?>
                    <tr>
                        <td><?= $i+1 ?></td>
                        <td class="fw-semibold"><?= htmlspecialchars($k['nama_kategori']) ?></td>
                        <td class="text-center">
                            <a href="?edit=<?= $k['id_kategori'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="?hapus=<?= $k['id_kategori'] ?>" class="btn btn-danger btn-sm btn-hapus">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require '../includes/footer.php'; ?>