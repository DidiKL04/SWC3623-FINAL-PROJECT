<?php
session_start();
include('../config/db_connect.php');

// Only allow admin access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$name = $_SESSION['name'];

// Fetch data for reports
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"))['total'];
$total_patients = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='patient'"))['total'];
$total_doctors = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='doctor'"))['total'];

$total_appointments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM appointments"))['total'];
$approved_appointments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM appointments WHERE status='approved'"))['total'];
$pending_appointments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM appointments WHERE status='pending'"))['total'];
$completed_appointments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM appointments WHERE status='completed'"))['total'];
$cancelled_appointments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM appointments WHERE status='cancelled'"))['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>System Reports | Smart Healthcare</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
    .report-card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      transition: transform 0.2s ease;
    }
    .report-card:hover {
      transform: scale(1.03);
    }
    .chart-container {
      margin-top: 50px;
      background: #fff;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand">📊 System Reports</a>
    <div class="ms-auto">
      <a href="dashboard.php" class="btn btn-light btn-sm me-2">Dashboard</a>
      <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <h3 class="text-center text-primary mb-4">Smart Healthcare System Report Overview</h3>

  <div class="row g-4 mb-5">
    <div class="col-md-3">
      <div class="card text-center report-card p-3">
        <h5>Total Users</h5>
        <p class="display-6 text-primary fw-bold"><?php echo $total_users; ?></p>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-center report-card p-3">
        <h5>Doctors</h5>
        <p class="display-6 text-primary fw-bold"><?php echo $total_doctors; ?></p>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-center report-card p-3">
        <h5>Patients</h5>
        <p class="display-6 text-primary fw-bold"><?php echo $total_patients; ?></p>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-center report-card p-3">
        <h5>Appointments</h5>
        <p class="display-6 text-primary fw-bold"><?php echo $total_appointments; ?></p>
      </div>
    </div>
  </div>

  <!-- Charts Section -->
  <div class="chart-container">
    <h4 class="text-center text-secondary mb-4">Appointment Status Distribution</h4>
    <canvas id="appointmentChart"></canvas>
  </div>

  <div class="chart-container mt-5">
    <h4 class="text-center text-secondary mb-4">User Role Breakdown</h4>
    <canvas id="userChart"></canvas>
  </div>
</div>

<!-- Chart Scripts -->
<script>
  // Appointment Chart
  const ctx1 = document.getElementById('appointmentChart');
  new Chart(ctx1, {
    type: 'doughnut',
    data: {
      labels: ['Approved', 'Pending', 'Completed', 'Cancelled'],
      datasets: [{
        data: [
          <?php echo $approved_appointments; ?>,
          <?php echo $pending_appointments; ?>,
          <?php echo $completed_appointments; ?>,
          <?php echo $cancelled_appointments; ?>
        ],
        backgroundColor: ['#198754', '#ffc107', '#6c757d', '#dc3545']
      }]
    },
    options: {
      plugins: {
        legend: { position: 'bottom' }
      }
    }
  });

  // User Chart
  const ctx2 = document.getElementById('userChart');
  new Chart(ctx2, {
    type: 'bar',
    data: {
      labels: ['Doctors', 'Patients'],
      datasets: [{
        label: 'User Count',
        data: [<?php echo $total_doctors; ?>, <?php echo $total_patients; ?>],
        backgroundColor: ['#0d6efd', '#20c997']
      }]
    },
    options: {
      scales: {
        y: { beginAtZero: true }
      },
      plugins: {
        legend: { display: false }
      }
    }
  });
</script>

</body>
</html>
