<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $added_by = $_SESSION['user']['id'];
    $imageName = null;

    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . '_' . basename($_FILES['image']['name']);
        // NOTE: Ensure the '../uploads/' directory exists and is writable.
        $targetPath = "../uploads/" . $imageName;
        move_uploaded_file($_FILES['image']['tmp_name'], $targetPath);
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO products (name, price, image, added_by) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $price, $imageName, $added_by]);
    } catch (PDOException $e) {
        error_log("Product insertion failed: " . $e->getMessage());
        // You might add a user-friendly error message here
    }

    header("Location: view_products.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Product (Admin)</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* Aesthetic Variables */
    :root {
      --aesthetic-primary: #81A296; /* Muted Sage Green */
      --aesthetic-secondary: #F0EAD6; /* Soft Cream/Beige */
      --aesthetic-success: #6D9773; /* Slightly darker green for 'Save' */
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

    /* Aesthetic Form Elements and Container */
    .form-container {
        background-color: #ffffff;
        padding: 2.5rem;
        border-radius: 1rem;
        box-shadow: 0 6px 16px rgba(0,0,0,0.08);
        border: 1px solid rgba(0,0,0,0.05);
    }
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

    /* Aesthetic Success Button for 'Save Product' */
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
    
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light navbar-aesthetic shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand">📦 Admin - Add Product</a>
    <div>
      <a href="view_products.php" class="btn btn-outline-aesthetic btn-sm me-2">View Products</a>
      <a href="../auth/logout.php" class="btn btn-aesthetic-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
    <h4 class="mb-4">Enter New Product Details</h4>
    
    <div class="form-container">
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-4">
                <label class="form-label">Product Name</label>
                <input type="text" name="name" class="form-control" placeholder="E.g., Organic Coffee Beans" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Price (₱)</label>
                <input type="number" name="price" class="form-control" step="0.01" placeholder="0.00" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Product Image</label>
                <input type="file" name="image" class="form-control">
                <small class="form-text text-muted">Upload an image file (e.g., JPG, PNG).</small>
            </div>
            <button type="submit" class="btn btn-aesthetic-success w-100 mt-2 py-2">Save Product</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>