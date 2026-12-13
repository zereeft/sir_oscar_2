<?php require '../includes/cek_login.php'; cekRole('admin');
require '../config/koneksi.php';

if (isset($_POST['ubah_status'])) {
    $stmt = $pdo->prepare("UPDATE pesanan SET status=? WHERE id_pesanan=?");
    $stmt->execute([$_POST['status'], $_POST['id']]);
    header("Location: pesanan.php"); exit;
}
$data = $pdo->query("SELECT p.*, u.nama FROM pesanan p JOIN users u ON p.id_user=u.id_user ORDER BY p.id_pesanan DESC")->fetchAll();

require '../includes/header.php';
require '../includes/navbar.php';
?>
<h3>Data Pesanan</h3>
<a href="dashboard.php">&larr; Dashboard</a>

<table border="1" cellpadding="5">
    <tr><th>ID</th><th>Pelanggan</th><th>Tanggal</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
    <?php foreach($data as $p): ?>
    <tr>
        <td>#<?= $p['id_pesanan'] ?></td>
        <td><?= htmlspecialchars($p['nama']) ?></td>
        <td><?= $p['tanggal'] ?></td>
        <td>Rp <?= number_format($p['total'],0,',','.') ?></td>
        <td><?= $p['status'] ?></td>
        <td>
            <form method="POST" style="display:inline">
                <input type="hidden" name="id" value="<?= $p['id_pesanan'] ?>">
                <select name="status">
                    <option <?= $p['status']=='pending'?'selected':'' ?>>pending</option>
                    <option <?= $p['status']=='diproses'?'selected':'' ?>>diproses</option>
                    <option <?= $p['status']=='selesai'?'selected':'' ?>>selesai</option>
                </select>
                <button type="submit" name="ubah_status">Ubah</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php require '../includes/footer.php'; ?>