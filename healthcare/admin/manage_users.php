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

// -----------------------------
// DELETE USER FIX (Option C)
// -----------------------------
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    // Check role first — prevent deleting admins
    $check_role = mysqli_fetch_assoc(mysqli_query($conn, "SELECT role FROM users WHERE id='$delete_id'"));
    
    if (!$check_role) {
        $message = "<div class='alert alert-danger text-center'>User not found.</div>";
    } 
    elseif ($check_role['role'] == 'admin') {
        $message = "<div class='alert alert-danger text-center'>You cannot delete an admin account.</div>";
    } else {

        // Step 1: delete appointments where user is a patient
        mysqli_query($conn, "DELETE FROM appointments WHERE patient_id='$delete_id'");

        // Step 2: delete appointments where user is a doctor
        mysqli_query($conn, "DELETE FROM appointments WHERE doctor_id='$delete_id'");

        // Step 3: delete the user
        if (mysqli_query($conn, "DELETE FROM users WHERE id='$delete_id'")) {
            $message = "<div class='alert alert-success text-center'>User deleted successfully.</div>";
        } else {
            $message = "<div class='alert alert-danger text-center'>Error deleting user: " . mysqli_error($conn) . "</div>";
        }
    }
}

// Filter by role (optional)
$filter = "";
if (isset($_GET['type']) && in_array($_GET['type'], ['doctor', 'patient', 'admin'])) {
    $role = $_GET['type'];
    $filter = "WHERE role='$role'";
}

$query = "SELECT * FROM users $filter ORDER BY role ASC, name ASC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Users | Smart Healthcare</title>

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
    .filter-btns {
      text-align: center;
      margin: 20px 0;
    }
    .filter-btns a {
      margin: 0 5px;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand">👤 Manage Users</a>
    <div class="ms-auto">
      <a href="dashboard.php" class="btn btn-light btn-sm me-2">Dashboard</a>
      <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <h3 class="text-primary text-center mb-3">User Accounts</h3>
  <?php echo $message; ?>

  <div class="filter-btns">
    <a href="manage_users.php" class="btn btn-outline-primary btn-sm">All</a>
    <a href="manage_users.php?type=doctor" class="btn btn-outline-primary btn-sm">Doctors</a>
    <a href="manage_users.php?type=patient" class="btn btn-outline-primary btn-sm">Patients</a>
    <a href="manage_users.php?type=admin" class="btn btn-outline-primary btn-sm">Admins</a>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered text-center">
      <thead>
        <tr>
          <th>No</th>
          <th>Name</th>
          <th>Email</th>
          <th>Role</th>
          <th>Created At</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {

                $badge = $row['role'] == 'admin' ? 'dark' :
                         ($row['role'] == 'doctor' ? 'info' : 'success');

                echo "
                <tr>
                  <td>{$no}</td>
                  <td>{$row['name']}</td>
                  <td>{$row['email']}</td>
                  <td><span class='badge bg-{$badge}'>{$row['role']}</span></td>
                  <td>{$row['created_at']}</td>
                  <td>";

                // Hide delete button for admins
                if ($row['role'] != 'admin') {
                    echo "
                    <a href='?delete_id={$row['id']}' 
                       class='btn btn-danger btn-sm'
                       onclick=\"return confirm('Are you sure you want to delete this user?');\">
                       Delete
                    </a>";
                } else {
                    echo "<span class='text-muted'>Protected</span>";
                }

                echo "</td></tr>";
                $no++;
            }
        } else {
            echo "<tr><td colspan='6'>No users found.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
