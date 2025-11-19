<?php
session_start();
include('../config/db_connect.php');

// Restrict to patient only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'patient') {
    header("Location: ../login.php");
    exit;
}

$patient_id = $_SESSION['user_id'];
$message = "";

// Handle appointment booking
if (isset($_POST['book'])) {
    $doctor_id = $_POST['doctor_id'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    if (!empty($doctor_id) && !empty($date) && !empty($time)) {
        $insert = "INSERT INTO appointments (patient_id, doctor_id, date, time, status)
                   VALUES ('$patient_id', '$doctor_id', '$date', '$time', 'pending')";
        if (mysqli_query($conn, $insert)) {
            $message = "<div class='alert alert-success text-center'>Appointment booked successfully! Waiting for doctor approval.</div>";
        } else {
            $message = "<div class='alert alert-danger text-center'>Error: " . mysqli_error($conn) . "</div>";
        }
    } else {
        $message = "<div class='alert alert-warning text-center'>Please fill in all fields.</div>";
    }
}

// Fetch list of doctors
$doctor_query = "SELECT * FROM users WHERE role='doctor' ORDER BY name ASC";
$doctor_result = mysqli_query($conn, $doctor_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Book Appointment | Smart Healthcare</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    body { background-color: #f8f9fa; font-family: 'Poppins', sans-serif; }
    .navbar { background-color: #007bff; }
    .navbar-brand { color: #fff !important; font-weight: 600; }
    .form-container {
      margin: 50px auto; max-width: 600px; background: #fff;
      border-radius: 12px; padding: 30px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand">🩺 Book Appointment</a>
    <div class="ms-auto">
      <a href="dashboard.php" class="btn btn-light btn-sm me-2">Dashboard</a>
      <a href="appointments.php" class="btn btn-light btn-sm me-2">My Appointments</a>
      <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container form-container">
  <h3 class="text-center text-primary mb-3">Schedule a New Appointment</h3>
  <?php echo $message; ?>

  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Select Doctor</label>
      <select name="doctor_id" class="form-select" required>
        <option value="">-- Choose Doctor --</option>
        <?php
        while ($doctor = mysqli_fetch_assoc($doctor_result)) {
            echo "<option value='{$doctor['id']}'>{$doctor['name']}</option>";
        }
        ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Appointment Date</label>
      <input type="date" name="date" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
    </div>

    <div class="mb-3">
      <label class="form-label">Appointment Time</label>
      <input type="time" name="time" class="form-control" required>
    </div>

    <button type="submit" name="book" class="btn btn-primary w-100">Book Appointment</button>
  </form>
</div>

</body>
</html>
