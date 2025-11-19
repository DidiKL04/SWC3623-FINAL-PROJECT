<?php
session_start();
include('../config/db_connect.php');

// Check if user is logged in and is a patient
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'patient') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$name = $_SESSION['name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Patient Dashboard | Smart Healthcare</title>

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
      font-weight: 600;
      color: #fff !important;
    }
    .dashboard-container {
      margin-top: 50px;
    }
    .card {
      border: none;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      border-radius: 10px;
      transition: transform 0.2s ease-in-out;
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
    <a class="navbar-brand">👩‍⚕️ Patient Dashboard</a>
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
          <h5 class="card-title">Book Appointment</h5>
          <p class="card-text">Schedule an appointment with a doctor.</p>
          <a href="appointment.php" class="btn btn-primary w-100">Book Now</a>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-center p-3">
        <div class="card-body">
          <h5 class="card-title">My Appointments</h5>
          <p class="card-text">View upcoming and past appointments.</p>
          <a href="appointments.php" class="btn btn-primary w-100">View</a>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-center p-3">
        <div class="card-body">
          <h5 class="card-title">Medical Records</h5>
          <p class="card-text">Check your health history and prescriptions.</p>
          <a href="medical_records.php" class="btn btn-primary w-100">View</a>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-center p-3">
        <div class="card-body">
          <h5 class="card-title">Search Doctors</h5>
          <p class="card-text">Find a doctor by name or specialty.</p>
          <a href="doctors.php" class="btn btn-primary w-100">Search</a>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4 mt-3">
    <div class="col-md-3">
      <div class="card text-center p-3">
        <div class="card-body">
          <h5 class="card-title">Reminders</h5>
          <p class="card-text">View appointment or prescription reminders.</p>
          <a href="reminders.php" class="btn btn-primary w-100">View</a>
        </div>
      </div>
    </div>
  </div>
</div>

<a href="profile.php" class="btn btn-outline-primary">My Profile</a>

</body>
</html>
