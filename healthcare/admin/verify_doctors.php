<?php
session_start();
include('../config/db_connect.php');

// Only allow admin access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$name = $_SESSION['name'];
$message = "";

// Approve / Reject doctor
if (isset($_GET['doctor_id']) && isset($_GET['action'])) {
    $doctor_id = $_GET['doctor_id'];
    $action = $_GET['action'];

    if (in_array($action, ['approved', 'rejected'])) {
        $check = mysqli_query($conn, "SELECT * FROM doctor_verification WHERE doctor_id='$doctor_id'");
        if (mysqli_num_rows($check) > 0) {
            $update = "UPDATE doctor_verification SET status='$action' WHERE doctor_id='$doctor_id'";
        } else {
            $update = "INSERT INTO doctor_verification (doctor_id, status) VALUES ('$doctor_id', '$action')";
        }

        if (mysqli_query($conn, $update)) {
            $message = "<div class='alert alert-success text-center'>Doctor verification status updated successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger text-center'>Database error: " . mysqli_error($conn) . "</div>";
        }
    }
}

// Fetch all doctors and their verification status
$query = "
  SELECT u.id, u.name, u.email, IFNULL(v.status, 'pending') AS verify_status
  FROM users u
  LEFT JOIN doctor_verification v ON u.id = v.doctor_id
  WHERE u.role='doctor'
  ORDER BY u.name ASC
";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Verify Doctors | Smart Healthcare</title>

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
    <a class="navbar-brand">🩺 Verify Doctors</a>
    <div class="ms-auto">
      <a href="dashboard.php" class="btn btn-light btn-sm me-2">Dashboard</a>
      <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <h3 class="text-primary text-center mb-3">Doctor Verification Panel</h3>
  <?php echo $message; ?>

  <div class="table-responsive">
    <table class="table table-bordered text-center">
      <thead>
        <tr>
          <th>No</th>
          <th>Name</th>
          <th>Email</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $status = ucfirst($row['verify_status']);
                $badge = $row['verify_status'] == 'approved' ? 'success' :
                         ($row['verify_status'] == 'rejected' ? 'danger' : 'warning');

                echo "
                <tr>
                  <td>{$no}</td>
                  <td>{$row['name']}</td>
                  <td>{$row['email']}</td>
                  <td><span class='badge bg-{$badge}'>{$status}</span></td>
                  <td>
                    <a href='?doctor_id={$row['id']}&action=approved' class='btn btn-success btn-sm me-1'>Approve</a>
                    <a href='?doctor_id={$row['id']}&action=rejected' class='btn btn-danger btn-sm'>Reject</a>
                  </td>
                </tr>";
                $no++;
            }
        } else {
            echo "<tr><td colspan='5'>No doctors found.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
