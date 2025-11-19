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
$message = "";

// Handle appointment status update (approve/complete/cancel)
if (isset($_POST['update_status'])) {
    $appointment_id = $_POST['appointment_id'];
    $status = $_POST['status'];

    $update = "UPDATE appointments SET status='$status' WHERE id='$appointment_id' AND doctor_id='$doctor_id'";
    if (mysqli_query($conn, $update)) {
        $message = "<div class='alert alert-success text-center'>Appointment status updated successfully.</div>";
    } else {
        $message = "<div class='alert alert-danger text-center'>Error updating status: " . mysqli_error($conn) . "</div>";
    }
}

// Fetch doctor’s appointments
$query = "
  SELECT a.*, p.name AS patient_name 
  FROM appointments a
  JOIN users p ON a.patient_id = p.id
  WHERE a.doctor_id = '$doctor_id'
  ORDER BY a.date DESC, a.time DESC
";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Doctor Schedule | Smart Healthcare</title>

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
      overflow: hidden;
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
    <a class="navbar-brand">📅 My Schedule</a>
    <div class="ms-auto">
      <a href="dashboard.php" class="btn btn-light btn-sm me-2">Dashboard</a>
      <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <h3 class="text-center text-primary mb-4">Manage Appointments</h3>
  <?php echo $message; ?>

  <div class="table-responsive">
    <table class="table table-bordered text-center">
      <thead>
        <tr>
          <th>No</th>
          <th>Patient Name</th>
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

            echo "
            <tr>
              <td>{$no}</td>
              <td>{$row['patient_name']}</td>
              <td>{$row['date']}</td>
              <td>{$row['time']}</td>
              <td><span class='badge bg-{$badge}'>{$row['status']}</span></td>
              <td>
                <form method='POST' class='d-flex justify-content-center align-items-center'>
                  <input type='hidden' name='appointment_id' value='{$row['id']}'>
                  <select name='status' class='form-select form-select-sm me-2' required>
                    <option value='pending' ".($row['status']=='pending'?'selected':'').">Pending</option>
                    <option value='approved' ".($row['status']=='approved'?'selected':'').">Approved</option>
                    <option value='completed' ".($row['status']=='completed'?'selected':'').">Completed</option>
                    <option value='cancelled' ".($row['status']=='cancelled'?'selected':'').">Cancelled</option>
                  </select>
                  <button type='submit' name='update_status' class='btn btn-sm btn-primary'>Update</button>
                </form>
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
