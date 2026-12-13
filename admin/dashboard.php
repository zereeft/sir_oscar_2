<?php require '../includes/cek_login.php'; cekRole('admin');
require '../config/koneksi.php';

$totalMenu = $pdo->query("SELECT COUNT(*) FROM menu")->fetchColumn();
$totalKategori = $pdo->query("SELECT COUNT(*) FROM kategori")->fetchColumn();
$totalPesanan = $pdo->query("SELECT COUNT(*) FROM pesanan")->fetchColumn();
$totalPendapatan = $pdo->query("SELECT COALESCE(SUM(total),0) FROM pesanan WHERE status='selesai'")->fetchColumn();

require '../includes/header.php';
require '../includes/navbar.php';
?>
<h3>Dashboard Admin</h3>
<ul>
    <li>Total Menu: <strong><?= $totalMenu ?></strong></li>
    <li>Total Kategori: <strong><?= $totalKategori ?></strong></li>
    <li>Total Pesanan: <strong><?= $totalPesanan ?></strong></li>
    <li>Total Pendapatan (selesai): <strong>Rp <?= number_format($totalPendapatan,0,',','.') ?></strong></li>
</ul>
<p>
    <a href="kategori.php">Kelola Kategori</a> |
    <a href="menu.php">Kelola Menu</a> |
    <a href="pesanan.php">Data Pesanan</a>
</p>
<?php require '../includes/footer.php'; ?>