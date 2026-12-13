<?php require '../includes/cek_login.php'; cekRole('pelanggan');
require '../config/koneksi.php';

$stmt = $pdo->prepare("SELECT * FROM pesanan WHERE id_user=? ORDER BY id_pesanan DESC");
$stmt->execute([$_SESSION['id_user']]);
$data = $stmt->fetchAll();

require '../includes/header.php';
require '../includes/navbar.php';
?>
<h3>Riwayat Pesanan</h3>
<?php if (empty($data)): ?>
    <p>Belum ada pesanan.</p>
<?php endif; ?>
<?php foreach($data as $p): ?>
    <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
        <strong>Pesanan #<?= $p['id_pesanan'] ?></strong> — <?= $p['tanggal'] ?>
        — Status: <b><?= $p['status'] ?></b><br>
        Total: Rp <?= number_format($p['total'],0,',','.') ?><br>
        <?php
        $d = $pdo->prepare("SELECT dp.*, m.nama_menu FROM detail_pesanan dp JOIN menu m ON dp.id_menu=m.id_menu WHERE dp.id_pesanan=?");
        $d->execute([$p['id_pesanan']]);
        foreach($d as $row):
        ?>
            - <?= htmlspecialchars($row['nama_menu']) ?> x<?= $row['qty'] ?>
            = Rp <?= number_format($row['subtotal'],0,',','.') ?><br>
        <?php endforeach; ?>
    </div>
<?php endforeach; ?>
<?php require '../includes/footer.php'; ?>