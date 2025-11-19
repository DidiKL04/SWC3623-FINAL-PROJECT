<?php
session_start();
include('../config/db_connect.php');

// Allow only doctors
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'doctor') {
    header("Location: ../login.php");
    exit;
}

$doctor_id = $_SESSION['user_id'];
$name = $_SESSION['name'];

// Fetch total appointments count
$appointments_query = "SELECT COUNT(*) AS total FROM appointments WHERE doctor_id='$doctor_id'";
$appointments_result = mysqli_fetch_assoc(mysqli_query($conn, $appointments_query))['total'];

// Fetch number of patients (distinct)
$patients_query = "SELECT COUNT(DISTINCT patient_id) AS total FROM appointments WHERE doctor_id='$doctor_id'";
$patients_result = mysqli_fetch_assoc(mysqli_query($conn, $patients_query))['total'];

// Fetch total prescriptions count
$prescription_query = "SELECT COUNT(*) AS total FROM medical_records WHERE doctor_id='$doctor_id'";
$prescription_result = mysqli_fetch_assoc(mysqli_query($conn, $prescription_query))['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Doctor Dashboard | Smart Healthcare</title>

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
      border-radius: 12px;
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
    <a class="navbar-brand">👨‍⚕️ Doctor Dashboard</a>
    <div class="ms-auto d-flex align-items-center">
      <span class="text-white me-3">Welcome, Dr. <?php echo htmlspecialchars($name); ?>!</span>
      <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container dashboard-container">
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card text-center p-3">
        <div class="card-body">
          <h5 class="card-title">Appointments</h5>
          <p class="display-6 fw-bold text-primary"><?php echo $appointments_result; ?></p>
          <p class="card-text">View and manage all patient appointments.</p>
          <a href="schedule.php" class="btn btn-primary w-100">View Schedule</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card text-center p-3">
        <div class="card-body">
          <h5 class="card-title">Patients</h5>
          <p class="display-6 fw-bold text-primary"><?php echo $patients_result; ?></p>
          <p class="card-text">See patient list and their medical history.</p>
          <a href="patients.php" class="btn btn-primary w-100">View Patients</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card text-center p-3">
        <div class="card-body">
          <h5 class="card-title">Prescriptions</h5>
          <p class="display-6 fw-bold text-primary"><?php echo $prescription_result; ?></p>
          <p class="card-text">Create and review prescriptions for patients.</p>
          <a href="prescription.php" class="btn btn-primary w-100">Manage</a>
        </div>
      </div>
    </div>
  </div>
</div>

<a href="profile.php" class="btn btn-outline-primary">My Profile</a>

</body>
</html>
