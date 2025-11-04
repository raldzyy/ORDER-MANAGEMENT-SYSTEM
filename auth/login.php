<?php
session_start();
require_once "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // NOTE: Hashing in PHP should use password_verify/password_hash for better security.
    if ($user && hash('sha256', $password) === $user['password']) {
        if ($user['status'] === 'suspended') {
            $error = "Account suspended. Contact your superadmin.";
        } else {
            $_SESSION['user'] = $user;
            if ($user['role'] === 'superadmin') {
                header("Location: ../superadmin/index.php");
            } else {
                header("Location: ../admin/index.php");
            }
            exit;
        }
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Order Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* Custom CSS for the Gradient Background */
    body {
      background: linear-gradient(to right, #ece9e6, #ffffff); /* Light grey to white gradient */
      /* Full viewport height to ensure the background covers the whole page */
      min-height: 100vh; 
      display: flex; /* Centers the content vertically and horizontally */
      align-items: center;
      justify-content: center;
    }
    
    .card {
      /* Slightly more pronounced shadow and rounded corners */
      border-radius: 1rem;
      box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important; 
    }
    
    .login-container {
        /* A little vertical padding for spacing from edges */
        padding-top: 2rem;
        padding-bottom: 2rem;
    }

  </style>
</head>
<body>

<div class="container login-container">
  <div class="row justify-content-center">
    <div class="col-sm-6 col-md-5 col-lg-4"> 
      <div class="card p-5">
        <h3 class="text-center mb-4 fw-bold">Order Management Login</h3>
        
        <?php if (isset($error)): ?>
          <div class="alert alert-danger text-center"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST">
          <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" name="username" id="username" class="form-control form-control-lg" required>
          </div>
          <div class="mb-4">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control form-control-lg" required>
          </div>
          <button type="submit" class="btn btn-primary btn-lg w-100">Login</button>
          
          <div class="text-center mt-4">
            <a href="register.php" class="text-muted">Register new account</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>