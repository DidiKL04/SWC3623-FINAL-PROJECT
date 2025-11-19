<?php
session_start();
include('../config/db_connect.php');

// Restrict access to doctors only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'doctor') {
    header("Location: ../login.php");
    exit;
}

$doctor_id = $_SESSION['user_id'];
$name = $_SESSION['name'];
$message = "";

// Handle delete request
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $delete_query = "DELETE FROM medical_records WHERE id='$delete_id' AND doctor_id='$doctor_id'";
    if (mysqli_query($conn, $delete_query)) {
        $message = "<div class='alert alert-success text-center'>Prescription deleted successfully.</div>";
    } else {
        $message = "<div class='alert alert-danger text-center'>Error deleting record: " . mysqli_error($conn) . "</div>";
    }
}

// Fetch all prescriptions created by this doctor
$query = "
  SELECT m.*, p.name AS patient_name 
  FROM medical_records m
  JOIN users p ON m.patient_id = p.id
  WHERE m.doctor_id = '$doctor_id'
  ORDER BY m.record_date DESC
";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Prescriptions | Smart Healthcare</title>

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
    table {
      background-color: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    th {
      background-color: #007bff;
      color: #fff;
      text-align: center;
    }
    td {
      vertical-align: middle;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand">💊 My Prescriptions</a>
    <div class="ms-auto">
      <a href="dashboard.php" class="btn btn-light btn-sm me-2">Dashboard</a>
      <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <h3 class="text-center text-primary mb-3">Prescriptions Issued by Dr. <?php echo htmlspecialchars($name); ?></h3>
  <?php echo $message; ?>

  <div class="table-responsive">
    <table class="table table-bordered text-center">
      <thead>
        <tr>
          <th>No</th>
          <th>Date</th>
          <th>Patient Name</th>
          <th>Diagnosis</th>
          <th>Prescription</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "
                <tr>
                  <td>{$no}</td>
                  <td>{$row['record_date']}</td>
                  <td>{$row['patient_name']}</td>
                  <td>".nl2br(htmlspecialchars($row['diagnosis']))."</td>
                  <td>".nl2br(htmlspecialchars($row['prescription']))."</td>
                  <td>
                    <a href='?delete_id={$row['id']}' 
                       class='btn btn-danger btn-sm'
                       onclick=\"return confirm('Are you sure you want to delete this prescription?');\">
                       Delete
                    </a>
                  </td>
                </tr>";
                $no++;
            }
        } else {
            echo "<tr><td colspan='6'>No prescriptions found.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
