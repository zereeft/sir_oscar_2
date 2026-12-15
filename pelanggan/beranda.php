<?php require '../includes/cek_login.php'; cekRole('pelanggan');
require '../config/koneksi.php';
if (isset($_GET['tambah'])) {
    $id = (int)$_GET['tambah'];
    $_SESSION['keranjang'][$id] = ($_SESSION['keranjang'][$id] ?? 0) + 1;
    header("Location: beranda.php"); exit;
}
$cari = $_GET['cari'] ?? '';
if ($cari) {
    $stmt = $pdo->prepare("SELECT * FROM menu WHERE nama_menu LIKE ?");
    $stmt->execute(["%$cari%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM menu");
}
$menus = $stmt->fetchAll();

require '../includes/header.php';
require '../includes/navbar.php';
?>
<div class="container mt-4 mb-5 pb-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <h2 class="fw-bold mb-0">Menu Kami</h2>
        <form method="GET" class="d-flex" style="max-width: 350px;">
            <input type="text" name="cari" class="form-control me-2" placeholder="Cari makanan/minuman..." value="<?= htmlspecialchars($cari) ?>">
            <button type="submit" class="btn btn-dark"><i class="bi bi-search"></i></button>
        </form>
    </div>

    <div class="row g-4">
        <?php foreach($menus as $m): ?>
        <div class="col-lg-4 col-md-6">
            <div class="card card-menu h-100 shadow-sm">
                <img src="<?= $m['gambar'] ? '../assets/img/'.$m['gambar'] : 'https://via.placeholder.com/400x200?text='.urlencode($m['nama_menu']) ?>" class="card-img-top card-img-menu" alt="<?= $m['nama_menu'] ?>">
                <div class="card-body">
                    <h5 class="card-title fw-bold"><?= htmlspecialchars($m['nama_menu']) ?></h5>
                    <h5 class="text-success fw-bold">Rp <?= number_format($m['harga'],0,',','.') ?></h5>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <a href="?tambah=<?= $m['id_menu'] ?>" class="btn btn-warning w-100 fw-bold"><i class="bi bi-cart-plus"></i> Tambah Pesanan</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Floating Cart Button -->
    <a href="checkout.php" class="btn btn-dark btn-lg position-fixed bottom-0 end-0 m-4 shadow rounded-pill px-4 py-3" style="z-index: 999;">
        <i class="bi bi-cart3"></i> Keranjang (<?= array_sum($_SESSION['keranjang'] ?? []) ?>)
    </a>
</div>
<?php require '../includes/footer.php'; ?>