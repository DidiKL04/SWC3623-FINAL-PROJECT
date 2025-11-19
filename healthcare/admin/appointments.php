<?php
session_start();
include('../config/db_connect.php');

// Restrict to admin only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$name = $_SESSION['name'];
$message = "";

// Handle delete appointment
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $delete_query = "DELETE FROM appointments WHERE id='$delete_id'";
    if (mysqli_query($conn, $delete_query)) {
        $message = "<div class='alert alert-success text-center'>Appointment deleted successfully.</div>";
    } else {
        $message = "<div class='alert alert-danger text-center'>Error deleting appointment: " . mysqli_error($conn) . "</div>";
    }
}

// Fetch all appointments with patient and doctor names
$query = "
  SELECT a.*, 
         p.name AS patient_name, 
         d.name AS doctor_name
  FROM appointments a
  JOIN users p ON a.patient_id = p.id
  JOIN users d ON a.doctor_id = d.id
  ORDER BY a.date DESC, a.time DESC
";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Appointments | Smart Healthcare</title>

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
    <a class="navbar-brand">📅 Manage Appointments</a>
    <div class="ms-auto">
      <a href="dashboard.php" class="btn btn-light btn-sm me-2">Dashboard</a>
      <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <h3 class="text-primary text-center mb-3">All Appointments</h3>
  <?php echo $message; ?>

  <div class="table-responsive">
    <table class="table table-bordered text-center">
      <thead>
        <tr>
          <th>No</th>
          <th>Patient</th>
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
                $status = ucfirst($row['status']);
                $badge = $row['status'] == 'approved' ? 'success' :
                         ($row['status'] == 'pending' ? 'warning' :
                         ($row['status'] == 'completed' ? 'secondary' : 'danger'));

                echo "
                <tr>
                  <td>{$no}</td>
                  <td>{$row['patient_name']}</td>
                  <td>{$row['doctor_name']}</td>
                  <td>{$row['date']}</td>
                  <td>{$row['time']}</td>
                  <td><span class='badge bg-{$badge}'>{$status}</span></td>
                  <td>
                    <a href='?delete_id={$row['id']}' 
                       class='btn btn-danger btn-sm' 
                       onclick=\"return confirm('Are you sure you want to delete this appointment?');\">
                       Delete
                    </a>
                  </td>
                </tr>";
                $no++;
            }
        } else {
            echo "<tr><td colspan='7'>No appointments found.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
