<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-warning" href="/sir_oscar_2/index.php">
            <i class="bi bi-shop"></i> Sir Oscar II
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <?php if (isset($_SESSION['role']) && $_SESSION['role']==='admin'): ?>
                    <li class="nav-item"><a class="nav-link" href="/sir_oscar_2/admin/dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="/sir_oscar_2/admin/kategori.php">Kategori</a></li>
                    <li class="nav-item"><a class="nav-link" href="/sir_oscar_2/admin/menu.php">Menu</a></li>
                    <li class="nav-item"><a class="nav-link" href="/sir_oscar_2/admin/pesanan.php">Pesanan</a></li>
                <?php elseif (isset($_SESSION['role'])): ?>
                    <li class="nav-item"><a class="nav-link" href="/sir_oscar_2/pelanggan/beranda.php">Menu Kami</a></li>
                    <li class="nav-item"><a class="nav-link" href="/sir_oscar_2/pelanggan/riwayat.php">Riwayat</a></li>
                <?php endif; ?>

                <?php if (isset($_SESSION['id_user'])): ?>
                    <li class="nav-item ms-lg-3">
                        <span class="text-white me-2"><i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['nama']) ?></span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-danger btn-sm" href="/sir_oscar_2/auth/logout.php">Logout</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>