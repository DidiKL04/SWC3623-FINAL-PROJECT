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

// Fetch medical records for this patient
$query = "
  SELECT m.*, d.name AS doctor_name 
  FROM medical_records m
  JOIN users d ON m.doctor_id = d.id
  WHERE m.patient_id = '$user_id'
  ORDER BY m.record_date DESC
";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Medical Records | Smart Healthcare</title>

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
    .table-container {
      margin-top: 50px;
    }
    table {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      overflow: hidden;
    }
    th {
      background-color: #007bff;
      color: #fff;
    }
    td {
      vertical-align: middle;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand">💊 My Medical Records</a>
    <div class="ms-auto">
      <a href="dashboard.php" class="btn btn-light btn-sm me-2">Dashboard</a>
      <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container table-container">
  <h3 class="text-center text-primary mb-4">Medical History</h3>

  <div class="table-responsive">
    <table class="table table-bordered table-hover text-center">
      <thead>
        <tr>
          <th>No</th>
          <th>Date</th>
          <th>Doctor Name</th>
          <th>Diagnosis</th>
          <th>Prescription</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$no}</td>
                        <td>{$row['record_date']}</td>
                        <td>{$row['doctor_name']}</td>
                        <td>".nl2br(htmlspecialchars($row['diagnosis']))."</td>
                        <td>".nl2br(htmlspecialchars($row['prescription']))."</td>
                      </tr>";
                $no++;
            }
        } else {
            echo "<tr><td colspan='5'>No medical records found.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
