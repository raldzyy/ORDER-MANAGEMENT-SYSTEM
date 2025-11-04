<?php
session_start();
require_once "../config/db.php";
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'superadmin') {
    header("Location: ../auth/login.php");
    exit;
}

// Fetch all admins
$stmt = $pdo->query("SELECT * FROM users WHERE role='admin'");
$admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Admins | Super Admin Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* 1. Consistent Gradient Background */
    body {
      background: linear-gradient(to right, #ece9e6, #ffffff); /* Light grey to white gradient */
      min-height: 100vh;
    }
    
    /* 2. Navbar Styling Consistency */
    .navbar-brand {
      font-weight: bold;
      font-size: 1.5rem;
      letter-spacing: 1px;
    }

    /* 3. Input Styling Consistency (using lg class on inputs) */
    .form-control-lg {
      height: calc(3.5rem + 2px); /* Maintain height consistency */
      padding: .75rem 1rem;
    }
    
    .card-shadow {
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
        border-radius: 1rem;
        border: none;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-lg"> 
  <div class="container-fluid container">
    <a class="navbar-brand">Super Admin Panel | Manage Admins</a>
    <div>
      <a href="index.php" class="btn btn-outline-light me-2">Dashboard</a> 
      <a href="../auth/logout.php" class="btn btn-danger">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
    
  <div class="card p-4 mb-5 card-shadow">
      <h4 class="mb-4 fw-bold text-primary">Register New Admin</h4>
      <form method="POST" action="process_admin.php">
        <div class="row g-3 align-items-end">
          <div class="col-md-5">
            <label class="form-label visually-hidden" for="username">Username</label>
            <input type="text" name="username" id="username" class="form-control form-control-lg" placeholder="Enter Username" required>
          </div>
          <div class="col-md-5">
            <label class="form-label visually-hidden" for="password">Password</label>
            <input type="password" name="password" id="password" class="form-control form-control-lg" placeholder="Enter Temporary Password" required>
          </div>
          <div class="col-md-2">
            <button type="submit" name="register" class="btn btn-success btn-lg w-100">Add Admin</button>
          </div>
        </div>
      </form>
  </div>
    
  <div class="card p-4 card-shadow">
    <h4 class="mb-4 fw-bold text-primary">Existing Admins List</h4>
    
    <div class="table-responsive">
        <table class="table table-hover mt-3">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Username</th>
              <th>Status</th>
              <th>Date Added</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($admins as $admin): ?>
              <tr>
                <td><?= $admin['id'] ?></td>
                <td><strong class="text-secondary"><?= htmlspecialchars($admin['username']) ?></strong></td>
                <td>
                  <span class="badge bg-<?= $admin['status'] === 'active' ? 'success' : 'warning' ?> p-2">
                    <?= ucfirst($admin['status']) ?>
                  </span>
                </td>
                <td><?= date('M d, Y', strtotime($admin['date_added'])) ?></td>
                <td>
                  <form method="POST" action="process_admin.php" class="d-inline">
                    <input type="hidden" name="id" value="<?= $admin['id'] ?>">
                    <?php if ($admin['status'] === 'active'): ?>
                      <button type="submit" name="suspend" class="btn btn-warning btn-sm">Suspend</button>
                    <?php else: ?>
                      <button type="submit" name="activate" class="btn btn-success btn-sm">Activate</button>
                    <?php endif; ?>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>