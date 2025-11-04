<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --aesthetic-primary: #81A296; /* Muted Sage Green */
      --aesthetic-secondary: #F0EAD6; /* Soft Cream/Beige */
      --aesthetic-success: #6D9773; /* Slightly darker green for success */
      --aesthetic-warning: #D9AE73; /* Muted Gold/Tan for warning */
      --aesthetic-text: #333333;
    }

    body {
      /* Soft Cream/Light Beige background */
      background-color: var(--aesthetic-secondary); 
      min-height: 100vh;
      color: var(--aesthetic-text);
    }
    
    /* Overall Aesthetic Card Styling */
    .dashboard-card {
      background-color: #ffffff; /* White card background for contrast */
      /* Softer, more diffuse shadow */
      box-shadow: 0 4px 12px rgba(0,0,0,0.05); 
      border-radius: 0.75rem;
      transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
      border: 1px solid rgba(0,0,0,0.05); /* Very light border for definition */
    }
    .dashboard-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(0,0,0,0.1);
    }
    
    /* Navbar Styling */
    .navbar-aesthetic {
      background-color: #ffffff !important; /* White Navbar */
      border-bottom: 1px solid var(--aesthetic-secondary);
    }
    .navbar-brand, .welcome-text {
      font-weight: bold;
      letter-spacing: 0.5px;
      font-size: 1.4rem;
      color: var(--aesthetic-primary) !important;
    }
    .welcome-text {
      font-weight: 500;
      font-size: 1rem;
      color: var(--aesthetic-text) !important;
    }
    
    /* Button Styling */
    .btn-aesthetic-primary {
      background-color: var(--aesthetic-primary);
      border-color: var(--aesthetic-primary);
      color: white;
    }
    .btn-aesthetic-primary:hover {
      background-color: #6c8a7e; /* Slightly darker on hover */
      border-color: #6c8a7e;
    }
    .btn-aesthetic-success {
      background-color: var(--aesthetic-success);
      border-color: var(--aesthetic-success);
      color: white;
    }
    .btn-aesthetic-success:hover {
      background-color: #5b7f61; 
      border-color: #5b7f61;
    }
    .btn-aesthetic-warning {
      background-color: var(--aesthetic-warning);
      border-color: var(--aesthetic-warning);
      color: var(--aesthetic-text); /* Dark text for better contrast */
    }
    .btn-aesthetic-warning:hover {
      background-color: #c49962; 
      border-color: #c49962;
      color: var(--aesthetic-text);
    }
    .btn-light { /* For the logout button */
        color: var(--aesthetic-primary) !important;
        border: 1px solid var(--aesthetic-primary);
    }
    
    /* Text/Icon Colors in Cards */
    .text-aesthetic-primary { color: var(--aesthetic-primary) !important; }
    .text-aesthetic-success { color: var(--aesthetic-success) !important; }
    .text-aesthetic-warning { color: var(--aesthetic-warning) !important; }
    
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light navbar-aesthetic shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Admin Panel</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
      </ul>
      <div class="d-flex align-items-center gap-3">
        <span class="welcome-text">Welcome, <?= htmlspecialchars($user['username']) ?></span>
        <a href="../auth/logout.php" class="btn btn-light btn-sm">Logout</a>
      </div>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <div class="row g-4">
    <div class="col-md-4">
      <div class="dashboard-card p-4">
        <h5 class="mb-3"><i class="bi bi-box-seam text-aesthetic-primary"></i> Products</h5>
        <p>View, add, edit, or remove products from your store.</p>
        <a href="add_product.php" class="btn btn-aesthetic-primary">Go to Products</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="dashboard-card p-4">
        <h5 class="mb-3"><i class="bi bi-receipt text-aesthetic-success"></i> Orders</h5>
        <p>Manage customer orders and track order status.</p>
        <a href="orders.php" class="btn btn-aesthetic-success">Go to Orders</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="dashboard-card p-4">
        <h5 class="mb-3"><i class="bi bi-clock-history text-aesthetic-warning"></i> Transactions</h5>
        <p>View transaction history and sales analytics.</p>
        <a href="transactions.php" class="btn btn-aesthetic-warning">View Transactions</a>
      </div>
    </div>
  </div>
  <div class="mt-5">
    <h3>Dashboard Overview</h3>
    <p class="lead">Quickly manage products, orders, and view your store's performance.</p>
  </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>