<?php
require_once "../config/db.php";
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

if (isset($_POST['place_order'])) {
    $customer_name = $_POST['customer_name'];
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    $stmt = $pdo->prepare("INSERT INTO orders (customer_name, product_id, quantity) VALUES (?, ?, ?)");
    $stmt->execute([$customer_name, $product_id, $quantity]);
}

header("Location: orders.php");
exit;
?>
