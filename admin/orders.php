<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Fetch all products
$stmt = $pdo->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch all orders with product info
$query = "
    SELECT o.id, o.customer_name, p.name AS product_name, o.quantity, 
            (o.quantity * p.price) AS total, o.order_date
    FROM orders o
    JOIN products p ON o.product_id = p.id
    ORDER BY o.order_date DESC
";

try {
    $orders = $pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Order query failed: " . $e->getMessage());
    $orders = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Receive Orders</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* Aesthetic Variables */
    :root {
      --aesthetic-primary: #81A296; /* Muted Sage Green */
      --aesthetic-secondary: #F0EAD6; /* Soft Cream/Beige */
      --aesthetic-success: #6D9773; /* Slightly darker green for 'Add Order' */
      --aesthetic-danger: #D86060; /* Muted Red for danger/logout */
      --aesthetic-text: #333333;
      --aesthetic-input-border: rgba(129, 162, 150, 0.5); /* Semi-transparent sage */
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

    /* Aesthetic Form Elements */
    .form-control, .form-select {
        border-radius: 0.5rem;
        border-color: var(--aesthetic-input-border);
        box-shadow: none;
        transition: border-color 0.2s;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--aesthetic-primary);
        box-shadow: 0 0 0 0.25rem rgba(129, 162, 150, 0.25); /* Subtle focus ring */
    }
    
    /* Aesthetic Success Button for 'Add Order' */
    .btn-aesthetic-success {
      background-color: var(--aesthetic-success);
      border-color: var(--aesthetic-success);
      color: white;
      border-radius: 0.5rem;
      font-weight: 500;
      transition: background-color 0.2s;
    }
    .btn-aesthetic-success:hover {
      background-color: #5b7f61; 
      border-color: #5b7f61;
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
    
  </style>
</head>
<body>

<!-- Navbar Updated to Aesthetic Style -->
<nav class="navbar navbar-expand-lg navbar-light navbar-aesthetic shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand">Receive Orders</a>
    <div>
      <!-- Buttons Updated to Aesthetic Outline & Danger -->
      <a href="add_product.php" class="btn btn-outline-aesthetic btn-sm me-2">Manage Products</a>
      <a href="orders.php" class="btn btn-outline-aesthetic btn-sm me-2">Orders</a>
      <a href="../auth/logout.php" class="btn btn-aesthetic-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <h4 class="mb-4">➕ Add New Order</h4>
  
  <!-- Form styled with aesthetic inputs and buttons -->
  <div class="p-4 bg-white rounded-3 shadow-sm mb-5">
    <form method="POST" action="process_order.php">
      <div class="row g-3 align-items-end">
        <div class="col-md-4">
            <label for="customer_name" class="form-label text-muted small">Customer Name</label>
            <input type="text" name="customer_name" id="customer_name" class="form-control" placeholder="E.g., Jane Doe" required>
        </div>
        <div class="col-md-4">
            <label for="product_id" class="form-label text-muted small">Select Product</label>
            <select name="product_id" id="product_id" class="form-select" required>
              <option value="">Select Product</option>
              <?php foreach ($products as $p): ?>
                <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?> (₱<?= number_format($p['price'], 2) ?>)</option>
              <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label for="quantity" class="form-label text-muted small">Quantity</label>
            <input type="number" name="quantity" id="quantity" class="form-control" placeholder="Qty" min="1" value="1" required>
        </div>
        <div class="col-md-2">
          <!-- Button Updated to Aesthetic Success -->
          <button type="submit" name="place_order" class="btn btn-aesthetic-success w-100 py-2">Add Order</button>
        </div>
      </div>
    </form>
  </div>

  <h4 class="mb-3">📄 Order History</h4>
  
  <!-- Table Updated to Aesthetic Style -->
  <div class="table-responsive table-aesthetic">
    <table class="table mb-0">
      <thead>
        <tr>
          <th>ID</th>
          <th>Customer</th>
          <th>Product</th>
          <th>Quantity</th>
          <th>Total (₱)</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($orders as $order): ?>
          <tr>
            <td><?= $order['id'] ?></td>
            <td><?= htmlspecialchars($order['customer_name']) ?></td>
            <td><?= htmlspecialchars($order['product_name']) ?></td>
            <td><?= $order['quantity'] ?></td>
            <td>**<?= number_format($order['total'], 2) ?>**</td>
            <td><?= date('M d, Y', strtotime($order['order_date'])) ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($orders)): ?>
            <tr>
                <td colspan="6" class="text-center text-muted py-4">No orders have been recorded yet.</td>
            </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>