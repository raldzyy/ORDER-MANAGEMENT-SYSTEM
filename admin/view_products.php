<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// Fetch all products
$stmt = $pdo->query("SELECT p.*, u.username FROM products p LEFT JOIN users u ON p.added_by = u.id ORDER BY p.date_added DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Products List (Admin)</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* Aesthetic Variables */
    :root {
      --aesthetic-primary: #81A296; /* Muted Sage Green */
      --aesthetic-secondary: #F0EAD6; /* Soft Cream/Beige */
      --aesthetic-success: #6D9773; 
      --aesthetic-danger: #D86060; /* Muted Red for danger/logout */
      --aesthetic-text: #333333;
    }

    body {
      background-color: var(--aesthetic-secondary); 
      min-height: 100vh;
      color: var(--aesthetic-text);
    }
    
    /* Aesthetic Navbar Styling */
    .navbar-aesthetic {
      background-color: #ffffff !important; /* White Navbar */
      border-bottom: 1px solid var(--aesthetic-secondary);
    }
    .navbar-brand {
      font-weight: bold;
      letter-spacing: 0.5px;
      font-size: 1.4rem;
      color: var(--aesthetic-primary) !important;
    }
    .btn-outline-aesthetic {
        border-color: var(--aesthetic-primary);
        color: var(--aesthetic-primary);
    }
    .btn-outline-aesthetic:hover {
        background-color: var(--aesthetic-primary);
        color: white;
    }
    .btn-aesthetic-danger {
        background-color: var(--aesthetic-danger);
        border-color: var(--aesthetic-danger);
        color: white;
    }
    .btn-aesthetic-danger:hover {
        background-color: #c44f4f; 
        border-color: #c44f4f;
    }
    .btn-aesthetic-primary {
      background-color: var(--aesthetic-primary);
      border-color: var(--aesthetic-primary);
      color: white;
      border-radius: 0.5rem;
      font-weight: 500;
      transition: background-color 0.2s;
    }
    .btn-aesthetic-primary:hover {
      background-color: #6c8a7e; 
      border-color: #6c8a7e;
    }


    /* Aesthetic Table Styling */
    .table-aesthetic {
        background-color: white;
        border-radius: 0.75rem;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
    .table-aesthetic thead {
      background-color: var(--aesthetic-primary);
      color: white;
    }
    .table-aesthetic tbody tr:nth-of-type(odd) {
        background-color: rgba(240, 234, 214, 0.4); /* Subtle cream stripe */
    }
    .table-aesthetic tbody tr:hover {
        background-color: rgba(129, 162, 150, 0.1); 
    }
    .table-aesthetic td, .table-aesthetic th {
        vertical-align: middle;
        border-top: none; 
    }
    
    /* Product Image Styling */
    img.product-img { 
        width: 60px; 
        height: 60px; 
        object-fit: cover; 
        border-radius: 8px; 
        border: 1px solid rgba(0, 0, 0, 0.1);
    }
    
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light navbar-aesthetic shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand">📦 Products List</a>
    <div>
      <a href="add_product.php" class="btn btn-aesthetic-primary btn-sm me-2">Add Product</a>
      <a href="../auth/logout.php" class="btn btn-aesthetic-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <h4 class="mb-4">All Products in Store</h4>
  
  <div class="table-responsive table-aesthetic">
    <table class="table mb-0">
      <thead>
        <tr>
          <th>ID</th>
          <th style="width: 80px;">Image</th>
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
                <img src="../uploads/<?= htmlspecialchars($p['image']) ?>" class="product-img" alt="<?= htmlspecialchars($p['name']) ?>">
              <?php else: ?>
                <span class="text-muted small">No Image</span>
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($p['name']) ?></td>
            <td>**₱<?= number_format($p['price'], 2) ?>**</td>
            <td><?= htmlspecialchars($p['username']) ?></td>
            <td><?= date('M d, Y', strtotime($p['date_added'])) ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($products)): ?>
            <tr>
                <td colspan="6" class="text-center text-muted py-4">No products found. Add a new product to get started!</td>
            </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>