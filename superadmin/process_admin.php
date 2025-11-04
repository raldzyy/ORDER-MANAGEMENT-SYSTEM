<?php
require_once "../config/db.php";
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'superadmin') {
    header("Location: ../auth/login.php");
    exit;
}

// Register new admin
if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = hash('sha256', $_POST['password']);
    $role = 'admin';
    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->execute([$username, $password, $role]);
        header("Location: manage_admins.php");
    } catch (PDOException $e) {
        echo "<script>alert('Username already exists.'); window.location='manage_admins.php';</script>";
    }
    exit;
}

// Suspend / Activate admin
if (isset($_POST['suspend'])) {
    $stmt = $pdo->prepare("UPDATE users SET status='suspended' WHERE id=?");
    $stmt->execute([$_POST['id']]);
}
if (isset($_POST['activate'])) {
    $stmt = $pdo->prepare("UPDATE users SET status='active' WHERE id=?");
    $stmt->execute([$_POST['id']]);
}
header("Location: manage_admins.php");
exit;
?>
