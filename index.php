<?php
session_start();
if (isset($_SESSION['role'])) {
    header("Location: " . ($_SESSION['role']==='admin' ? "admin/dashboard.php" : "pelanggan/beranda.php"));
} else {
    header("Location: auth/login.php");
}
exit;