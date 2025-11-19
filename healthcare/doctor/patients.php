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

// Fetch distinct patients linked to this doctor’s appointments
$query = "
  SELECT DISTINCT u.id, u.name, u.email
  FROM users u
  JOIN appointments a ON a.patient_id = u.id
  WHERE a.doctor_id = '$doctor_id'
  ORDER BY u.name ASC
";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Patients | Smart Healthcare</title>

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
    .patient-card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      transition: transform 0.2s ease;
    }
    .patient-card:hover {
      transform: scale(1.03);
    }
    .btn-view {
      width: 100%;
      border-radius: 8px;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand">🧑‍⚕️ My Patients</a>
    <div class="ms-auto">
      <a href="dashboard.php" class="btn btn-light btn-sm me-2">Dashboard</a>
      <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <h3 class="text-center text-primary mb-4">Patient List</h3>

  <div class="row g-4">
    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($patient = mysqli_fetch_assoc($result)) {
            echo "
            <div class='col-md-4'>
              <div class='patient-card p-3'>
                <div class='card-body'>
                  <h5 class='fw-bold text-primary'>{$patient['name']}</h5>
                  <p class='mb-1'><strong>Email:</strong> {$patient['email']}</p>
                  <p class='text-muted'>View medical history or add new record.</p>
                  <a href='view_records.php?patient_id={$patient['id']}' class='btn btn-primary btn-view'>View Records</a>
                </div>
              </div>
            </div>";
        }
    } else {
        echo "<p class='text-center mt-3'>No patients found yet.</p>";
    }
    ?>
  </div>
</div>

</body>
</html>
