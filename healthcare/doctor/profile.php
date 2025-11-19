<?php
session_start();
include('../config/db_connect.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'doctor') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = "";

// update info
if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // handle image upload
    $photo = $_FILES['photo']['name'];

    if ($photo != "") {
        $target = "../assets/images/doctors/" . basename($photo);
        move_uploaded_file($_FILES['photo']['tmp_name'], $target);

        $sql = "UPDATE users SET name='$name', email='$email', photo='$photo' WHERE id='$user_id'";
        $_SESSION['photo'] = $photo;
    } else {
        $sql = "UPDATE users SET name='$name', email='$email' WHERE id='$user_id'";
    }

    mysqli_query($conn, $sql);
    $_SESSION['name'] = $name;

    $message = "<div class='alert alert-success text-center'>Profile updated successfully!</div>";
}

// fetch user data
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'"));
?>

<!DOCTYPE html>
<html>
<head>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

<div class="container mt-4">
  <div class="card p-4 shadow">

    <!-- Back button -->
    <a href="dashboard.php" class="btn btn-primary mb-3">← Back to Dashboard</a>

    <h3 class="text-primary mb-3">My Profile (Doctor)</h3>
    <?= $message ?>

    <div class="text-center mb-3">

      <?php 
      // fallback if no photo
      $photo = (!empty($user['photo'])) ? $user['photo'] : 'doctorplaceholder.png';
      ?>

      <img src="../assets/images/doctors/<?= $photo ?>" 
           style="width:140px; height:140px; border-radius:50%; object-fit:cover;">
    </div>

    <form method="POST" enctype="multipart/form-data">

      <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="<?= $user['name'] ?>" required>
      </div>

      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="<?= $user['email'] ?>" required>
      </div>

      <div class="mb-3">
        <label>Upload Profile Picture</label>
        <input type="file" name="photo" class="form-control">
      </div>

      <button name="update" class="btn btn-primary w-100">Save Changes</button>
    </form>
