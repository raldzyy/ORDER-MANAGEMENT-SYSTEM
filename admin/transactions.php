<?php
session_start();
// NOTE: Make sure the path to db.php is correct based on your file structure.
require_once "../config/db.php"; 

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Fetch all transactions (orders joined with products)
$query = "
    SELECT o.id, o.customer_name, p.name AS product_name, p.price, o.quantity, 
            (o.quantity * p.price) AS total, o.order_date
    FROM orders o
    JOIN products p ON o.product_id = p.id
    ORDER BY o.order_date DESC
";

try {
    // Assuming $pdo is correctly initialized in db.php
    $transactions = $pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Basic error handling for database query failure
    error_log("Transaction query failed: " . $e->getMessage());
    $transactions = []; // Empty array to prevent errors in the loop
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Transaction History</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* Aesthetic Variables */
    :root {
      --aesthetic-primary: #81A296; /* Muted Sage Green */
      --aesthetic-secondary: #F0EAD6; /* Soft Cream/Beige */
      --aesthetic-danger: #D86060; /* Muted Red for danger/report actions */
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

    /* Aesthetic Danger Button (for Download PDF/Logout) */
    .btn-aesthetic-danger {
        background-color: var(--aesthetic-danger);
        border-color: var(--aesthetic-danger);
        color: white;
    }
    .btn-aesthetic-danger:hover {
        background-color: #c44f4f; /* Slightly darker on hover */
        border-color: #c44f4f;
    }
    
    /* Aesthetic Table Styling */
    .table-aesthetic {
        background-color: white;
        border-radius: 0.75rem;
        overflow: hidden; /* Ensures rounded corners look correct */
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
        background-color: rgba(129, 162, 150, 0.1); /* Very light sage hover */
    }
    .table-aesthetic td, .table-aesthetic th {
        vertical-align: middle;
        border-top: none; 
    }
    
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light navbar-aesthetic shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand">Transaction History</a>
    <div>
      <a href="products.php" class="btn btn-outline-aesthetic btn-sm me-2">Products</a>
      <a href="orders.php" class="btn btn-outline-aesthetic btn-sm me-2">Orders</a>
      <a href="transactions.php" class="btn btn-outline-aesthetic btn-sm me-2">Transactions</a>
      <a href="../auth/logout.php" class="btn btn-aesthetic-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <h4 class="mb-3">💸 Transaction History</h4>
  
  <a href="generate_pdf.php" class="btn btn-aesthetic-danger mb-3">Download PDF Report</a>

  <div class="table-responsive table-aesthetic">
      <table class="table mb-0"> <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Product</th>
            <th>Price (₱)</th>
            <th>Qty</th>
            <th>Total (₱)</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($transactions as $t): ?>
            <tr>
              <td><?= $t['id'] ?></td>
              <td><?= htmlspecialchars($t['customer_name']) ?></td>
              <td><?= htmlspecialchars($t['product_name']) ?></td>
              <td><?= number_format($t['price'], 2) ?></td>
              <td><?= $t['quantity'] ?></td>
              <td>**<?= number_format($t['total'], 2) ?>**</td>
              <td><?= date('M d, Y', strtotime($t['order_date'])) ?></td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($transactions)): ?>
            <tr>
                <td colspan="7" class="text-center text-muted py-4">No transactions found.</td>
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