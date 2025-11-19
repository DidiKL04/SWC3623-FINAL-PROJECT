<?php
session_start();
include('../config/db_connect.php');

// Restrict access to doctors only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'doctor') {
    header("Location: ../login.php");
    exit;
}

$doctor_id = $_SESSION['user_id'];
$doctor_name = $_SESSION['name'];
$message = "";

// Get patient ID from URL
if (!isset($_GET['patient_id'])) {
    header("Location: patients.php");
    exit;
}

$patient_id = $_GET['patient_id'];

// Fetch patient details
$patient_query = "SELECT * FROM users WHERE id='$patient_id' AND role='patient'";
$patient_result = mysqli_query($conn, $patient_query);
$patient = mysqli_fetch_assoc($patient_result);

// Handle new medical record submission
if (isset($_POST['add_record'])) {
    $diagnosis = mysqli_real_escape_string($conn, $_POST['diagnosis']);
    $prescription = mysqli_real_escape_string($conn, $_POST['prescription']);
    $date = date('Y-m-d');

    if (!empty($diagnosis) && !empty($prescription)) {
        $insert = "
          INSERT INTO medical_records (patient_id, doctor_id, diagnosis, prescription, record_date)
          VALUES ('$patient_id', '$doctor_id', '$diagnosis', '$prescription', '$date')
        ";
        if (mysqli_query($conn, $insert)) {
            $message = "<div class='alert alert-success text-center'>Medical record added successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger text-center'>Error: " . mysqli_error($conn) . "</div>";
        }
    } else {
        $message = "<div class='alert alert-warning text-center'>Please fill in both fields.</div>";
    }
}

// Fetch all medical records for this patient
$records_query = "
  SELECT m.*, d.name AS doctor_name 
  FROM medical_records m
  JOIN users d ON m.doctor_id = d.id
  WHERE m.patient_id = '$patient_id'
  ORDER BY m.record_date DESC
";
$records_result = mysqli_query($conn, $records_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Patient Medical Records | Smart Healthcare</title>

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
    .record-form {
      background: #fff;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .table-container {
      margin-top: 30px;
    }
    table {
      background: #fff;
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
    <a class="navbar-brand">🩺 Patient Records</a>
    <div class="ms-auto">
      <a href="patients.php" class="btn btn-light btn-sm me-2">Back</a>
      <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <h3 class="text-primary text-center mb-3">Patient: <?php echo htmlspecialchars($patient['name']); ?></h3>
  <?php echo $message; ?>

  <!-- Add new record form -->
  <div class="record-form">
    <form method="POST">
      <div class="mb-3">
        <label class="form-label fw-bold">Diagnosis</label>
        <textarea name="diagnosis" class="form-control" rows="3" placeholder="Enter diagnosis..." required></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Prescription</label>
        <textarea name="prescription" class="form-control" rows="3" placeholder="Enter prescription..." required></textarea>
      </div>

      <button type="submit" name="add_record" class="btn btn-primary w-100">Add Medical Record</button>
    </form>
  </div>

  <!-- Display existing records -->
  <div class="table-container mt-5">
    <h4 class="text-center text-primary mb-3">Previous Medical Records</h4>
    <div class="table-responsive">
      <table class="table table-bordered text-center">
        <thead>
          <tr>
            <th>No</th>
            <th>Date</th>
            <th>Doctor</th>
            <th>Diagnosis</th>
            <th>Prescription</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          if (mysqli_num_rows($records_result) > 0) {
              while ($row = mysqli_fetch_assoc($records_result)) {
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
              echo "<tr><td colspan='5'>No medical records found for this patient.</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

</body>
</html>
