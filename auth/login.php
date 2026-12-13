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
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<h3>Login Sir Oscar II</h3>
<?php if(!empty($error)) echo "<p style='color:red'>$error</p>"; ?>
<form method="POST">
    <p>Email: <input type="email" name="email" required></p>
    <p>Password: <input type="password" name="password" required></p>
    <button type="submit" name="login">Login</button>
</form>
<p><small>Admin: admin@sir.com | Pelanggan: budi@sir.com (pass: rahasia)</small></p>
</body>
</html>