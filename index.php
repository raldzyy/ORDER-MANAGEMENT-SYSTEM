<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit;
}

if ($_SESSION['user']['role'] === 'superadmin') {
    header("Location: superadmin/index.php");
} else {
    header("Location: admin/index.php");
}
exit;
?>
