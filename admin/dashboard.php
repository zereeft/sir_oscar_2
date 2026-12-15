<?php require '../includes/cek_login.php'; cekRole('admin');
require '../config/koneksi.php';
$totalMenu = $pdo->query("SELECT COUNT(*) FROM menu")->fetchColumn();
$totalKategori = $pdo->query("SELECT COUNT(*) FROM kategori")->fetchColumn();
$totalPesanan = $pdo->query("SELECT COUNT(*) FROM pesanan")->fetchColumn();
$totalPendapatan = $pdo->query("SELECT COALESCE(SUM(total),0) FROM pesanan WHERE status='selesai'")->fetchColumn();

require '../includes/header.php';
require '../includes/navbar.php';
?>
<div class="container mt-5">
    <h2 class="mb-4 fw-bold">Dashboard Admin</h2>
    <div class="row g-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white shadow border-0">
                <div class="card-body p-4">
                    <h6 class="text-uppercase text-white-50">Total Menu</h6>
                    <h2 class="display-5 fw-bold mb-0"><?= $totalMenu ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white shadow border-0">
                <div class="card-body p-4">
                    <h6 class="text-uppercase text-white-50">Kategori</h6>
                    <h2 class="display-5 fw-bold mb-0"><?= $totalKategori ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark shadow border-0">
                <div class="card-body p-4">
                    <h6 class="text-uppercase text-muted">Pesanan</h6>
                    <h2 class="display-5 fw-bold mb-0"><?= $totalPesanan ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white shadow border-0">
                <div class="card-body p-4">
                    <h6 class="text-uppercase text-white-50">Pendapatan</h6>
                    <h4 class="fw-bold mt-3">Rp <?= number_format($totalPendapatan,0,',','.') ?></h4>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require '../includes/footer.php'; ?>