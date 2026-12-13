<nav class="mb-3 border-bottom pb-2">
    <strong>Sir Oscar II</strong> |
    <?php if (isset($_SESSION['role']) && $_SESSION['role']==='admin'): ?>
        <a href="/sir-oscar-ii/admin/dashboard.php">Dashboard</a> |
    <?php elseif (isset($_SESSION['role'])): ?>
        <a href="/sir-oscar-ii/pelanggan/beranda.php">Menu</a> |
        <a href="/sir-oscar-ii/pelanggan/riwayat.php">Riwayat</a> |
    <?php endif; ?>
    <?php if (isset($_SESSION['id_user'])): ?>
        Halo, <?= htmlspecialchars($_SESSION['nama']) ?> |
        <a href="/sir-oscar-ii/auth/logout.php">Logout</a>
    <?php else: ?>
        <a href="/sir-oscar-ii/auth/login.php">Login</a>
    <?php endif; ?>
</nav>