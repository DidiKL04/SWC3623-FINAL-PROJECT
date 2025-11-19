<?php
session_start();
include('../config/db_connect.php');

// Only allow patient access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'patient') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$name = $_SESSION['name'];

// Get today's and tomorrow's dates
$today = date('Y-m-d');
$tomorrow = date('Y-m-d', strtotime('+1 day'));

// Query for upcoming appointments
$query = "
  SELECT a.*, d.name AS doctor_name 
  FROM appointments a
  JOIN users d ON a.doctor_id = d.id
  WHERE a.patient_id = '$user_id' 
    AND (a.date = '$today' OR a.date = '$tomorrow')
  ORDER BY a.date, a.time
";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reminders | Smart Healthcare</title>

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
    .container {
      margin-top: 50px;
    }
    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      transition: transform 0.3s;
    }
    .card:hover {
      transform: scale(1.02);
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
    <a class="navbar-brand">⏰ Appointment Reminders</a>
    <div class="ms-auto">
      <a href="dashboard.php" class="btn btn-light btn-sm me-2">Dashboard</a>
      <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container">
  <h3 class="text-center text-primary mb-4">Upcoming Appointments</h3>

  <div class="row g-4">
    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $date = date("l, d M Y", strtotime($row['date']));
            $time = date("h:i A", strtotime($row['time']));
            $status = ucfirst($row['status']);
            $badge = ($row['status'] == 'approved') ? 'success' : (($row['status'] == 'pending') ? 'warning' : 'secondary');

            echo "
            <div class='col-md-4'>
              <div class='card p-3'>
                <div class='card-body'>
                  <h5 class='card-title'>Dr. {$row['doctor_name']}</h5>
                  <p class='card-text'>
                    <strong>Date:</strong> {$date}<br>
                    <strong>Time:</strong> {$time}<br>
                    <strong>Status:</strong> <span class='badge bg-{$badge}'>{$status}</span>
                  </p>
                  <p class='text-muted mb-0'>Please ensure to be on time for your consultation.</p>
                </div>
              </div>
            </div>";
        }
    } else {
        echo "<p class='text-center mt-4'>No upcoming appointments today or tomorrow.</p>";
    }
    ?>
  </div>

  <hr class="my-4">

  <h4 class="text-center text-secondary mt-4">💊 Medication Reminder</h4>
  <div class="alert alert-info text-center w-75 mx-auto mt-3">
    Don’t forget to take your prescribed medicines on time! <br>
    Check your <a href='medical_records.php'>Medical Records</a> for prescription details.
  </div>

</div>

</body>
</html>
