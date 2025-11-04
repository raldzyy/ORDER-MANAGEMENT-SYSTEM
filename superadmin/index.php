<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'superadmin') {
    header("Location: ../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Super Admin Dashboard | Order Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* 1. Consistent Gradient Background */
    body {
      background: linear-gradient(to right, #ece9e6, #ffffff); /* Light grey to white gradient */
      min-height: 100vh; /* Ensure background covers the whole screen */
    }
    
    /* 2. Enhanced Card Styling (Consistent with Login/Register) */
    .dashboard-card {
      border-radius: 1rem; /* Softer rounded corners */
      box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important; /* Prominent shadow */
      background: #fff;
      padding: 2.5rem; /* Slightly more padding */
      margin-top: 5rem !important; /* Push it down a bit from the navbar */
      margin-bottom: 5rem;
      border: none; /* Remove default Bootstrap border if any */
    }
    
    /* 3. Navbar Styling */
    .navbar-brand {
      font-weight: bold;
      font-size: 1.5rem;
      letter-spacing: 1px;
    }
    
    .welcome-text {
      font-size: 1.3rem; /* Slightly larger welcome text */
      font-weight: 500;
      color: #343a40;
    }
    
    .dashboard-actions .btn {
      /* Consistent button sizing */
      min-width: 160px;
      margin-bottom: 1rem;
      font-size: 1.1rem; /* Slightly larger text in buttons */
      padding: .75rem 1rem;
    }
    
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-lg"> <div class="container-fluid container"> <a class="navbar-brand">Super Admin Panel | Order Management</a>
    <div>
      <a href="manage_admins.php" class="btn btn-outline-light me-2">Manage Admins</a>
      <a href="add_product.php" class="btn btn-outline-light me-2">Manage Products</a>
      <a href="../auth/logout.php" class="btn btn-danger">Logout</a>
    </div>
  </div>
</nav>

<div class="container">
  <div class="dashboard-card mx-auto" style="max-width: 500px;">
    <h3 class="mb-4 text-center fw-bold">Dashboard Overview</h3>
    <p class="welcome-text text-center mb-5">
      Hello, <span class="text-primary"><?= htmlspecialchars($_SESSION['user']['username']) ?></span>! You have Super Admin access.
    </p>
    
    <div class="dashboard-actions d-grid gap-3"> <a href="manage_admins.php" class="btn btn-primary btn-lg">Manage User Accounts</a>
      <a href="manage_products.php" class="btn btn-success btn-lg">Product Inventory</a>
   
      
    </div>
    <hr class="my-5">
    <div class="text-center">
        <a href="../auth/logout.php" class="btn btn-outline-danger w-75">Secure Logout</a>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>