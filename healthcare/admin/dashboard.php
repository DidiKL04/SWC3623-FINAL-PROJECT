<?php
session_start();
include('../config/db_connect.php');

// Allow only admins
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$name = $_SESSION['name'];

// Fetch quick stats
$users_query = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"))['total'];
$patients_query = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='patient'"))['total'];
$doctors_query = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='doctor'"))['total'];
$appointments_query = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM appointments"))['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard | Smart Healthcare</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Poppins', sans-serif;
    }
    .navbar {
      background-color: #007bff;
    }
    .navbar-brand {
      color: #fff !important;
      font-weight: 600;
    }
    .dashboard-container {
      margin-top: 50px;
    }
    .card {
      border: none;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      border-radius: 12px;
      transition: transform 0.2s ease;
    }
    .card:hover {
      transform: scale(1.03);
    }
    .card-title {
      color: #007bff;
      font-weight: 600;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand">🛠️ Admin Dashboard</a>
    <div class="ms-auto d-flex align-items-center">
      <span class="text-white me-3">Welcome, <?php echo htmlspecialchars($name); ?>!</span>
      <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container dashboard-container">
  <div class="row g-4">
    <div class="col-md-3">
      <div class="card text-center p-3">
        <div class="card-body">
          <h5 class="card-title">Total Users</h5>
          <p class="display-6 fw-bold text-primary"><?php echo $users_query; ?></p>
          <a href="manage_users.php" class="btn btn-primary w-100">Manage Users</a>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-center p-3">
        <div class="card-body">
          <h5 class="card-title">Doctors</h5>
          <p class="display-6 fw-bold text-primary"><?php echo $doctors_query; ?></p>
          <a href="verify_doctors.php" class="btn btn-primary w-100">Verify Doctors</a>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-center p-3">
        <div class="card-body">
          <h5 class="card-title">Patients</h5>
          <p class="display-6 fw-bold text-primary"><?php echo $patients_query; ?></p>
          <a href="manage_users.php?type=patient" class="btn btn-primary w-100">View Patients</a>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-center p-3">
        <div class="card-body">
          <h5 class="card-title">Appointments</h5>
          <p class="display-6 fw-bold text-primary"><?php echo $appointments_query; ?></p>
          <a href="appointments.php" class="btn btn-primary w-100">View Appointments</a>
        </div>
      </div>
    </div>
  </div>

  <div class="text-center mt-5">
    <h5 class="text-muted">System Overview | Smart Healthcare v1.0</h5>
  </div>
</div>

</body>
</html>
