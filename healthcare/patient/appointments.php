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

// Handle appointment cancellation
if (isset($_GET['cancel_id'])) {
    $cancel_id = $_GET['cancel_id'];
    $update = "UPDATE appointments SET status='cancelled' WHERE id='$cancel_id' AND patient_id='$patient_id'";
    if (mysqli_query($conn, $update)) {
        $message = "<div class='alert alert-success text-center'>Appointment cancelled successfully.</div>";
    } else {
        $message = "<div class='alert alert-danger text-center'>Error cancelling appointment.</div>";
    }
}

// Fetch patient’s appointments
$query = "
  SELECT a.*, d.name AS doctor_name 
  FROM appointments a
  JOIN users d ON a.doctor_id = d.id
  WHERE a.patient_id = '$patient_id'
  ORDER BY a.date DESC, a.time DESC
";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Appointments | Smart Healthcare</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    body { background-color: #f8f9fa; font-family: 'Poppins', sans-serif; }
    .navbar { background-color: #007bff; }
    .navbar-brand { color: #fff !important; font-weight: 600; }
    table {
      background: #fff; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    th { background-color: #007bff; color: #fff; text-align: center; }
    td { vertical-align: middle; }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand">📅 My Appointments</a>
    <div class="ms-auto">
      <a href="dashboard.php" class="btn btn-light btn-sm me-2">Dashboard</a>
      <a href="appointment.php" class="btn btn-light btn-sm me-2">Book Appointment</a>
      <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <h3 class="text-center text-primary mb-4">My Appointment History</h3>
  <?php echo $message; ?>

  <div class="table-responsive">
    <table class="table table-bordered text-center">
      <thead>
        <tr>
          <th>No</th>
          <th>Doctor</th>
          <th>Date</th>
          <th>Time</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $badge = ($row['status'] == 'approved') ? 'success' :
                         (($row['status'] == 'pending') ? 'warning' :
                         (($row['status'] == 'completed') ? 'secondary' : 'danger'));
                $disable = ($row['status'] == 'cancelled' || $row['status'] == 'completed') ? 'disabled' : '';
                
                echo "
                <tr>
                  <td>{$no}</td>
                  <td>Dr. {$row['doctor_name']}</td>
                  <td>{$row['date']}</td>
                  <td>{$row['time']}</td>
                  <td><span class='badge bg-{$badge}'>{$row['status']}</span></td>
                  <td>
                    <a href='?cancel_id={$row['id']}' 
                       class='btn btn-danger btn-sm {$disable}' 
                       onclick=\"return confirm('Cancel this appointment?');\">Cancel</a>
                  </td>
                </tr>";
                $no++;
            }
        } else {
            echo "<tr><td colspan='6'>No appointments found.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
