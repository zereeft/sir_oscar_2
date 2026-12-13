<?php
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: /sir-oscar-ii/auth/login.php");
    exit;
}

function cekRole($role) {
    if ($_SESSION['role'] !== $role) {
        header("Location: /sir-oscar-ii/index.php");
        exit;
    }
}