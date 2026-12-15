<?php
session_start();
require '../config/koneksi.php';

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $u = $stmt->fetch();

    if ($u && password_verify($pass, $u['password'])) {
        $_SESSION['id_user'] = $u['id_user'];
        $_SESSION['nama']    = $u['nama'];
        $_SESSION['role']    = $u['role'];
        header("Location: " . ($u['role']==='admin' ? "../admin/dashboard.php" : "../pelanggan/beranda.php"));
        exit;
    } else {
        $error = "Email atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sir Oscar II</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-bg d-flex align-items-center" style="height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-5">
                        <h3 class="text-center fw-bold mb-4">Login Sir Oscar</h3>
                        <?php if(!empty($error)) echo "<div class='alert alert-danger py-2 text-center'>$error</div>"; ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label text-muted">Email address</label>
                                <input type="email" name="email" class="form-control form-control-lg" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label text-muted">Password</label>
                                <input type="password" name="password" class="form-control form-control-lg" required>
                            </div>
                            <button type="submit" name="login" class="btn btn-warning btn-lg w-100 fw-bold">Login</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>