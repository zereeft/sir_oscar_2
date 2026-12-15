<?php require '../includes/cek_login.php'; cekRole('pelanggan');
require '../config/koneksi.php';

$stmt = $pdo->prepare("SELECT * FROM pesanan WHERE id_user=? ORDER BY id_pesanan DESC");
$stmt->execute([$_SESSION['id_user']]);
$data = $stmt->fetchAll();

require '../includes/header.php';
require '../includes/navbar.php';
?>
<div class="container mt-5">
    <h3 class="fw-bold mb-4">Riwayat Pesanan Anda</h3>
    
    <?php if (empty($data)): ?>
        <div class="alert alert-info text-center py-4">
            <h5>Belum ada pesanan.</h5>
            <a href="beranda.php" class="btn btn-warning mt-2">Pesan Sekarang</a>
        </div>
    <?php endif; ?>

    <div class="row">
        <?php foreach($data as $p): ?>
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 border-bottom-0">
                        <span class="fw-bold fs-5">#<?= $p['id_pesanan'] ?></span>
                        <?php 
                            $badge = 'bg-secondary';
                            if($p['status'] == 'diproses') $badge = 'bg-warning text-dark';
                            if($p['status'] == 'selesai') $badge = 'bg-success';
                        ?>
                        <span class="badge <?= $badge ?> fs-6"><?= ucfirst($p['status']) ?></span>
                    </div>
                    <div class="card-body bg-light">
                        <p class="text-muted small mb-2"><i class="bi bi-calendar"></i> <?= date('d M Y, H:i', strtotime($p['tanggal'])) ?></p>
                        <ul class="list-group list-group-flush mb-3">
                            <?php
                            $d = $pdo->prepare("SELECT dp.*, m.nama_menu FROM detail_pesanan dp JOIN menu m ON dp.id_menu=m.id_menu WHERE dp.id_pesanan=?");
                            $d->execute([$p['id_pesanan']]);
                            foreach($d as $row): ?>
                                <li class="list-group-item d-flex justify-content-between bg-transparent px-0 py-1 border-0">
                                    <span><?= htmlspecialchars($row['nama_menu']) ?> <strong class="text-muted">x<?= $row['qty'] ?></strong></span>
                                    <span>Rp <?= number_format($row['subtotal'],0,',','.') ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <h5 class="mb-0 text-end">Total: <strong class="text-success">Rp <?= number_format($p['total'],0,',','.') ?></strong></h5>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php require '../includes/footer.php'; ?>