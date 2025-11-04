<?php
require_once "../config/db.php";
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = hash('sha256', $_POST['password']);
    $role = 'admin'; // default new users are admins

    $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
    try {
        $stmt->execute([$username, $password, $role]);
        $success = "Account created successfully. You can now login.";
    } catch (PDOException $e) {
        // Error code 23000 is common for unique constraint violation (duplicate username)
        if ($e->getCode() == 23000) {
             $error = "Username already exists. Please choose a different one.";
        } else {
             $error = "An error occurred during registration.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register | Order Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* Custom CSS for the Gradient Background - Same as Login Page */
    body {
      background: linear-gradient(to right, #ece9e6, #ffffff); /* Light grey to white gradient */
      /* Centers the content vertically and horizontally */
      min-height: 100vh; 
      display: flex; 
      align-items: center;
      justify-content: center;
    }
    
    .card {
      /* Consistent shadow and rounded corners */
      border-radius: 1rem;
      box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important; 
    }
    
    .register-container {
        /* Vertical padding for spacing */
        padding-top: 2rem;
        padding-bottom: 2rem;
    }
  </style>
</head>
<body>

<div class="container register-container">
  <div class="row justify-content-center">
    <div class="col-sm-6 col-md-5 col-lg-4"> 
      <div class="card p-5">
        <h3 class="text-center mb-4 fw-bold">Register New Account</h3>
        
        <?php if (isset($success)): ?>
          <div class="alert alert-success text-center"><?= $success ?></div>
        <?php elseif (isset($error)): ?>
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
          <button type="submit" class="btn btn-success btn-lg w-100">Register</button>
          
          <div class="text-center mt-4">
            <a href="login.php" class="text-muted">Back to login</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>