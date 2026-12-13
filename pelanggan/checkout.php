<?php require '../includes/cek_login.php'; cekRole('pelanggan');
require '../config/koneksi.php';

$keranjang = $_SESSION['keranjang'] ?? [];
if (empty($keranjang)) {
    echo "<script>alert('Keranjang kosong!');location='beranda.php';</script>"; exit;
}

$ids = implode(',', array_map('intval', array_keys($keranjang)));
$menus = $pdo->query("SELECT * FROM menu WHERE id_menu IN ($ids)")->fetchAll();
$total = 0;
foreach($menus as $m) $total += $m['harga'] * $keranjang[$m['id_menu']];

if (isset($_POST['checkout'])) {
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("INSERT INTO pesanan (id_user,total,status) VALUES (?,?,'pending')");
        $stmt->execute([$_SESSION['id_user'], $total]);
        $id_pesanan = $pdo->lastInsertId();

        $stmtD = $pdo->prepare("INSERT INTO detail_pesanan (id_pesanan,id_menu,qty,subtotal) VALUES (?,?,?,?)");
        foreach($menus as $m) {
            $qty = $keranjang[$m['id_menu']];
            $stmtD->execute([$id_pesanan, $m['id_menu'], $qty, $m['harga']*$qty]);
        }
        $pdo->commit();
        unset($_SESSION['keranjang']);
        header("Location: riwayat.php"); exit;
    } catch(Exception $e) {
        $pdo->rollBack();
        die("Error: ".$e->getMessage());
    }
}

require '../includes/header.php';
require '../includes/navbar.php';
?>
<h3>Checkout</h3>
<table border="1" cellpadding="5">
    <tr><th>Menu</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr>
    <?php foreach($menus as $m): $q=$keranjang[$m['id_menu']]; ?>
    <tr>
        <td><?= htmlspecialchars($m['nama_menu']) ?></td>
        <td>Rp <?= number_format($m['harga'],0,',','.') ?></td>
        <td><?= $q ?></td>
        <td>Rp <?= number_format($m['harga']*$q,0,',','.') ?></td>
    </tr>
    <?php endforeach; ?>
    <tr><th colspan="3">Total</th><th>Rp <?= number_format($total,0,',','.') ?></th></tr>
</table>
<form method="POST" class="my-2">
    <button type="submit" name="checkout">Konfirmasi Pesanan</button>
</form>
<?php require '../includes/footer.php'; ?>