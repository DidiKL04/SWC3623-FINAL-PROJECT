<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Smart Healthcare System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #6c63ff, #007bff);
      font-family: 'Poppins', sans-serif;
      color: #fff;
      min-height: 100vh;
      overflow-x: hidden;
    }

    /* Navbar */
    .navbar {
      background: rgba(255,255,255,0.1);
      padding: 15px 50px;
      backdrop-filter: blur(10px);
    }
    .navbar a {
      color: #fff;
      font-weight: 600;
    }
    .navbar-brand img {
      width: 55px;
      height: 55px;
      margin-right: 10px;
      border-radius: 50%;
    }

    /* Hero Section */
    .hero {
      display: flex;
      align-items: center;
      justify-content: center;
      flex-wrap: wrap;
      text-align: left;
      padding: 80px 10%;
    }
    .hero-text {
      flex: 1;
      min-width: 300px;
      padding-right: 40px;
    }
    .hero-text h1 {
      font-size: 58px;
      font-weight: 700;
      color: #fff;
      line-height: 1.2;
    }
    .hero-text p {
      font-size: 18px;
      color: #f8f8f8;
      margin-bottom: 25px;
    }
    .hero-text .btn {
      border-radius: 8px;
      font-weight: 600;
      padding: 10px 25px;
    }

    .hero-img {
      flex: 1;
      min-width: 400px;
      text-align: center;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .hero-img img {
      width: 110%;
      max-width: 750px;
      height: auto;
      border-radius: 20px;
      box-shadow: 0 8px 30px rgba(0,0,0,0.4);
      transform: scale(1.05);
      transition: transform 0.4s ease, box-shadow 0.4s ease;
    }

    .hero-img img:hover {
      transform: scale(1.1);
      box-shadow: 0 10px 40px rgba(0,0,0,0.5);
    }

    /* Services Section */
    .services {
      text-align: center;
      padding: 70px 10%;
      background: rgba(255,255,255,0.05);
    }
    .services h2 {
      font-weight: 700;
      margin-bottom: 40px;
      color: #fff;
    }
    .service-box {
      background: rgba(255,255,255,0.1);
      border-radius: 15px;
      padding: 25px;
      margin: 15px;
      transition: 0.3s;
      cursor: pointer;
    }
    .service-box:hover {
      background: rgba(255,255,255,0.2);
      transform: translateY(-5px);
    }
    .service-box img {
      width: 140px;
      height: 140px;
      margin-bottom: 15px;
      border-radius: 15px;
      box-shadow: 0 5px 10px rgba(0,0,0,0.3);
    }
    .service-box h4 {
      font-weight: 600;
      color: #fff;
    }
    .service-box p {
      color: #eee;
      font-size: 14px;
    }

    /* Footer */
    footer {
      background: rgba(255,255,255,0.1);
      text-align: center;
      padding: 15px;
      font-size: 14px;
      color: #eee;
    }

    @media (max-width: 992px) {
      .hero {
        flex-direction: column;
        text-align: center;
        padding: 60px 5%;
      }
      .hero-text {
        padding-right: 0;
      }
      .hero-text h1 {
        font-size: 42px;
      }
      .hero-img img {
        width: 100%;
        max-width: 500px;
        margin-top: 25px;
      }
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
      <img src="assets/images/logo.png" alt="SmartHealth Logo">
      SmartHealth   
    </a>
    <div class="ms-auto">
      <a href="login.php" class="btn btn-outline-light me-2" style="border-radius:8px; font-weight:600;">Login</a>
      <a href="register.php" class="btn btn-primary" style="border-radius:8px; font-weight:600;">Register</a>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<div class="hero">
  <div class="hero-text">
    <h1>Smart Healthcare System</h1>
    <p>Book appointments, access medical records, and connect with certified doctors online — all from one modern platform built for your health.</p>
    <a href="login.php" class="btn btn-light text-primary me-2">Get Started</a>
    <a href="register.php" class="btn btn-outline-light">Join Now</a>
  </div>

  <div class="hero-img">
    <img src="assets/images/hero.png" alt="Healthcare Illustration">
  </div>
</div>

<!-- Services Section (CLICKABLE NOW) -->
<section class="services">
  <h2>Our Healthcare Services</h2>
  <div class="row justify-content-center">

    <a href="login.php" class="col-md-3 service-box text-decoration-none">
      <img src="assets/images/1.png" alt="Appointment Booking">
      <h4>Easy Appointment Booking</h4>
      <p>Schedule visits with certified doctors anytime, anywhere.</p>
    </a>

    <a href="login.php" class="col-md-3 service-box text-decoration-none">
      <img src="assets/images/2.png" alt="Online Consultation">
      <h4>Online Consultation</h4>
      <p>Consult with doctors via chat or video call from home.</p>
    </a>

    <a href="login.php" class="col-md-3 service-box text-decoration-none">
      <img src="assets/images/3.png" alt="Health Records">
      <h4>Digital Health Records</h4>
      <p>Store, access, and manage your medical history securely.</p>
    </a>

  </div>
</section>

<!-- Footer -->
<footer>
  &copy; 2025 SmartHealth — All Rights Reserved
</footer>

</body>
</html>
