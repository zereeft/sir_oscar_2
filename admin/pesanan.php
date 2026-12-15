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
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Data Pesanan</h3>
        <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">&larr; Kembali</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-dark">
                    <tr><th>ID</th><th>Pelanggan</th><th>Tanggal</th><th>Total</th><th>Status</th><th class="text-center">Ubah Status</th></tr>
                </thead>
                <tbody>
                    <?php foreach($data as $p): ?>
                    <tr>
                        <td class="fw-bold">#<?= $p['id_pesanan'] ?></td>
                        <td><?= htmlspecialchars($p['nama']) ?></td>
                        <td><?= date('d M Y, H:i', strtotime($p['tanggal'])) ?></td>
                        <td class="text-success fw-bold">Rp <?= number_format($p['total'],0,',','.') ?></td>
                        <td>
                            <?php 
                                $badge = 'bg-secondary';
                                if($p['status'] == 'diproses') $badge = 'bg-warning text-dark';
                                if($p['status'] == 'selesai') $badge = 'bg-success';
                            ?>
                            <span class="badge <?= $badge ?>"><?= ucfirst($p['status']) ?></span>
                        </td>
                        <td class="text-center">
                            <form method="POST" class="d-flex justify-content-center gap-2">
                                <input type="hidden" name="id" value="<?= $p['id_pesanan'] ?>">
                                <select name="status" class="form-select form-select-sm w-auto">
                                    <option value="pending" <?= $p['status']=='pending'?'selected':'' ?>>Pending</option>
                                    <option value="diproses" <?= $p['status']=='diproses'?'selected':'' ?>>Diproses</option>
                                    <option value="selesai" <?= $p['status']=='selesai'?'selected':'' ?>>Selesai</option>
                                </select>
                                <button type="submit" name="ubah_status" class="btn btn-primary btn-sm">Ubah</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require '../includes/footer.php'; ?>