<?php
session_start();
include('../config/db_connect.php');

// Ensure only patients access this page
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'patient') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$search = "";

// Search filter
if (isset($_GET['search']) && $_GET['search'] !== "") {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $sql = "SELECT * FROM users 
            WHERE role='doctor' 
            AND (name LIKE '%$search%' OR email LIKE '%$search%')";
} else {
    $sql = "SELECT * FROM users WHERE role='doctor'";
}

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Search Doctors | Smart Healthcare</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: #f8f9fa;
      font-family: 'Poppins', sans-serif;
    }
    .navbar {
      background: #007bff;
    }
    .navbar-brand, .navbar a {
      color: #fff !important;
    }
    .container {
      margin-top: 40px;
    }
    .doctor-card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: transform 0.25s;
    }
    .doctor-card:hover {
      transform: scale(1.03);
    }
    .doctor-img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-radius: 12px 12px 0 0;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg px-4">
  <a class="navbar-brand fw-bold">👨‍⚕️ Search Doctors</a>
  <div class="ms-auto">

      <!-- 🔵 Changed to BLUE -->
      <a href="dashboard.php" 
         class="btn btn-primary btn-sm me-2" 
         style="border-radius:8px; font-weight:600; color:white;">
         Dashboard
      </a>

      <a href="logout.php" 
         class="btn btn-primary btn-sm" 
         style="border-radius:8px; font-weight:600; color:white;">
         Logout
      </a>

  </div>
</nav>

<div class="container">
  <h3 class="text-center mb-4 mt-3 text-primary fw-bold">Find a Doctor</h3>

  <form method="GET" class="d-flex justify-content-center mb-4">
    <input type="text" name="search" class="form-control w-50 me-2" 
           placeholder="Search doctor by name or email" 
           value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit" class="btn btn-primary">Search</button>
  </form>

  <div class="row g-4">

    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($doctor = mysqli_fetch_assoc($result)) {

            // If doctor has no photo, show the placeholder
            $photo = (!empty($doctor['photo'])) 
                     ? $doctor['photo'] 
                     : 'doctorplaceholder.png';

            echo "
            <div class='col-md-4'>
              <div class='doctor-card'>
                <img src='../assets/images/doctors/$photo' class='doctor-img' alt='Doctor Image'>
                <div class='p-3'>
                  <h5 class='fw-bold text-primary'>{$doctor['name']}</h5>
                  <p class='mb-1'><strong>Email:</strong> {$doctor['email']}</p>
                  <p class='text-muted'>Available for appointments & consultations.</p>

                  <a href='appointment.php?doctor_id={$doctor['id']}' 
                     class='btn btn-primary w-100'>Book Appointment</a>
                </div>
              </div>
            </div>";
        }
    } else {
        echo "<p class='text-center mt-4'>No doctors found matching your search.</p>";
    }
    ?>

  </div>
</div>

</body>
</html>
