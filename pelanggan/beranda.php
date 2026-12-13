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
<h3>Menu Sir Oscar II</h3>
<form method="GET" class="my-2">
    <input type="text" name="cari" placeholder="Cari menu..." value="<?= htmlspecialchars($cari) ?>">
    <button type="submit">Cari</button>
</form>

<table border="1" cellpadding="5">
    <tr><th>Gambar</th><th>Nama</th><th>Harga</th><th>Aksi</th></tr>
    <?php foreach($menus as $m): ?>
    <tr>
        <td><?= $m['gambar'] ? "<img src='../assets/img/{$m['gambar']}' width='60'>" : '-' ?></td>
        <td><?= htmlspecialchars($m['nama_menu']) ?></td>
        <td>Rp <?= number_format($m['harga'],0,',','.') ?></td>
        <td><a href="?tambah=<?= $m['id_menu'] ?>">+ Keranjang</a></td>
    </tr>
    <?php endforeach; ?>
</table>

<p class="my-2">
    <a href="checkout.php">🛒 Checkout (<?= array_sum($_SESSION['keranjang'] ?? []) ?> item)</a>
</p>
<?php require '../includes/footer.php'; ?>