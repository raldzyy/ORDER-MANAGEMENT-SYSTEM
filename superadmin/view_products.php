<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'superadmin') {
    header("Location: ../auth/login.php");
    exit;
}

$stmt = $pdo->query("SELECT p.*, u.username FROM products p LEFT JOIN users u ON p.added_by = u.id ORDER BY p.date_added DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Products List</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    img.product-img { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; }
  </style>
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand">Products</a>
    <a href="add_product.php" class="btn btn-outline-light btn-sm">Add Product</a>
    <a href="../auth/logout.php" class="btn btn-danger btn-sm">Logout</a>
  </div>
</nav>

<div class="container mt-4">
  <h4>All Products</h4>
  <table class="table table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Image</th>
        <th>Name</th>
        <th>Price</th>
        <th>Added By</th>
        <th>Date Added</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($products as $p): ?>
        <tr>
          <td><?= $p['id'] ?></td>
          <td>
            <?php if ($p['image']): ?>
              <img src="../uploads/<?= htmlspecialchars($p['image']) ?>" class="product-img">
            <?php else: ?>
              <span>No Image</span>
            <?php endif; ?>
          </td>
          <td><?= htmlspecialchars($p['name']) ?></td>
          <td>₱<?= number_format($p['price'], 2) ?></td>
          <td><?= htmlspecialchars($p['username']) ?></td>
          <td><?= $p['date_added'] ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
