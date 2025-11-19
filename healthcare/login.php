<?php
include('config/db_connect.php');
session_start();

$message = "";

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    $query = "SELECT * FROM users WHERE email='$email' AND role='$role'";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        // Store session data
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        // Redirect based on role
        if ($role == 'patient') {
            header("Location: patient/dashboard.php");
        } elseif ($role == 'doctor') {
            header("Location: doctor/dashboard.php");
        } elseif ($role == 'admin') {
            header("Location: admin/dashboard.php");
        }
        exit;
    } else {
        $message = "<div class='alert alert-danger text-center'>Invalid email, password, or role.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Smart Healthcare</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    body {
      background: linear-gradient(135deg, #007bff, #6c63ff);
      font-family: 'Poppins', sans-serif;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-container {
      background: #fff;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0px 5px 15px rgba(0,0,0,0.2);
      width: 400px;
    }
    .login-container h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #333;
      font-weight: 600;
    }
    .form-control {
      border-radius: 8px;
    }
    .btn-primary {
      width: 100%;
      border-radius: 8px;
      font-weight: 600;
    }
    .footer-text {
      text-align: center;
      margin-top: 15px;
    }
    .alert {
      font-size: 14px;
      padding: 8px;
    }
  </style>
</head>
<body>

<div class="login-container">
  <h2><i class="bi bi-hospital"></i> Login</h2>
  <?php echo $message; ?>

  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Email Address</label>
      <input type="email" name="email" class="form-control" placeholder="Enter email" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control" placeholder="Enter password" required>
    </div>

    <div class="mb-3">
      <label class="form-label">User Role</label>
      <select name="role" class="form-select" required>
        <option value="">Select Role</option>
        <option value="patient">Patient</option>
        <option value="doctor">Doctor</option>
        <option value="admin">Admin</option>
      </select>
    </div>

    <button type="submit" name="login" class="btn btn-primary">Login</button>
  </form>

  <div class="footer-text">
    <p>Don’t have an account? <a href="register.php">Register here</a></p>
  </div>
</div>

</body>
</html>
