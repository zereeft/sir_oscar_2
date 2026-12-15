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
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow border-0">
                <div class="card-header bg-warning text-dark fw-bold py-3">
                    <h5 class="mb-0"><i class="bi bi-cart-check"></i> Konfirmasi Pesanan</h5>
                </div>
                <div class="card-body p-4">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr><th>Menu</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr>
                        </thead>
                        <tbody>
                        <?php foreach($menus as $m): $q=$keranjang[$m['id_menu']]; ?>
                            <tr>
                                <td class="fw-semibold"><?= htmlspecialchars($m['nama_menu']) ?></td>
                                <td>Rp <?= number_format($m['harga'],0,',','.') ?></td>
                                <td><?= $q ?></td>
                                <td>Rp <?= number_format($m['harga']*$q,0,',','.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr class="table-dark">
                                <th colspan="3" class="text-end fs-5">Total Pembayaran:</th>
                                <th class="fs-5 text-warning">Rp <?= number_format($total,0,',','.') ?></th>
                            </tr>
                        </tfoot>
                    </table>
                    <form method="POST" class="mt-4">
                        <button type="submit" name="checkout" class="btn btn-success btn-lg w-100 fw-bold">
                            <i class="bi bi-check-circle"></i> Konfirmasi & Pesan Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require '../includes/footer.php'; ?>