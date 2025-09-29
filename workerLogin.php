<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM workers WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {
            $_SESSION['worker_id'] = $row['id'];
            $_SESSION['worker_name'] = $row['name'];
            header("Location: Worker/WorkerDashboard.php");
            exit();
        } else {
            echo "<script>alert('Incorrect password');</script>";
        }
    } else {
        echo "<script>alert('Worker not found');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Worker* - SkillBee</title>
  <link rel="icon" type="image/png" href="assets/images/fav.png">

  <!-- Bootstrap & Font Awesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

  <!-- GSAP -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      overflow-x: hidden;
    }

    .navbar {
      background-color: #00000078 !important;
      width: 100%;
    }

    .navbar-brand img {
      width:120px;
      height:40px;
    }

    .menu-btn {
      border: none;
      background: transparent;
      cursor: pointer;
      z-index: 1001;
    }

    .menu-btn span {
      display: block;
      width: 25px;
      height: 3px;
      margin: 5px;
      background: #fff;
      transition: 0.4s;
    }

    .menu-btn.active span:nth-child(1) {
      transform: rotate(45deg) translate(5px, 5px);
    }

    .menu-btn.active span:nth-child(2) {
      opacity: 0;
    }

    .menu-btn.active span:nth-child(3) {
      transform: rotate(-45deg) translate(6px, -6px);
    }

    .side-menu {
      position: fixed;
      top: 0;
      right: -300px;
      height: 100vh;
      width: 300px;
      background-color: rgba(0, 0, 0, 0.9);
      backdrop-filter: blur(10px);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      z-index: 1000;
      transition: right 0.5s ease;
    }

    .side-menu.open {
      right: 0;
    }

    .side-menu a {
      color: #fff;
      font-size: 22px;
      margin: 15px 0;
      text-decoration: none;
      transition: color 0.3s;
    }

    .side-menu a:hover {
      color: #00ffff;
      letter-spacing: 1px;
    }

    .nav-link {
      color: #fff;
      font-weight: 500;
      margin-left: 20px;
      font-size: 18px;
    }

    .nav-link:hover {
      color: #00ffff;
    }

    .signin-form {
      padding: 60px 0;
      background-color: #f1f3f5;
    }

    .form-box {
      background: #fff;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    }

    .signin-form h2 {
      font-weight: 700;
      margin-bottom: 30px;
      color: #333;
      text-align: center;
    }

    .signin-form label {
      font-weight: 500;
      margin-top: 12px;
      color: #444;
    }

    .signin-form .form-control {
      border-radius: 8px;
      padding: 12px;
      margin-bottom: 12px;
      border: 1px solid #ccc;
    }

    .signin-form .btn-primary {
      padding: 12px;
      font-weight: 600;
      font-size: 16px;
      border-radius: 10px;
    }

    .forgot-pass {
      font-size: 14px;
      color: #0d6efd;
      text-decoration: none;
    }

    .forgot-pass:hover {
      text-decoration: underline;
    }

    footer {
      background-color: #222;
      color: #fff;
    }

    footer h5 {
      font-weight: 700;
      color: #ffc107;
    }

    footer p, footer a {
      color: #bbb;
    }

    footer a:hover {
      color: #fff;
      text-decoration: underline;
    }

    @media (max-width: 768px) {
      .form-box {
        padding: 30px 20px;
      }
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar px-4 py-3">
    <a class="navbar-brand" href="index"><img src="assets/images/skillbee.png" alt="SkillBee Logo"></a>
    <div class="ms-auto d-none d-md-block">
      <a href="workerRegister" class="nav-link d-inline-block"><i class="fa fa-user-plus"></i> Worker SignUp</a>
      <a href="index" class="nav-link d-inline-block"><i class="fa fa-arrow-left"></i> Go Back</a>
    </div>
    <button class="menu-btn ms-3" id="menuToggle">
      <span></span>
      <span></span>
      <span></span>
    </button>
  </nav>

  <!-- Side Menu -->
  <div class="side-menu" id="sideMenu">
    <a href="index">Home</a>
    <a href="signin">My Bookings</a>
    <a href="signin">Services (Explore)</a>
    <a href="signin">Support</a>
    <a href="signup">Sign Up</a>
    <a href="signin">Sign In</a>
  </div>

  <!-- Sign In Form -->
  <section class="signin-form">
    <div class="container">
      <div class="row justify-content-center align-items-center">
        <div class="col-md-6">
          <div class="form-box">
            <h2>Sign In (Worker Dashboard)</h2>
           <form action="workerLogin.php" method="POST">
  <label for="email">Email</label>
  <input type="email" name="email" class="form-control" placeholder="Enter your email" required>

  <label for="password">Password</label>
  <input type="password" name="password" class="form-control" placeholder="Enter your password" required>

  <button type="submit" name="login" class="btn btn-primary w-100 mt-3">Sign In</button>
</form>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="pt-5 pb-4">
    <div class="container text-md-left">
      <div class="row">

        <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-3">
          <h5><img src="assets/images/skillbee.png" alt="SkillBee Logo" style="width: 120px;"></h5>
          <p>SkillBee connects you with trusted local workers for all your service needs. Book easily and get the job done reliably.</p>
        </div>

        <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mt-3">
          <h5>Links</h5>
          <p><a href="index" class="text-decoration-none">Home</a></p>
          <p><a href="signin" class="text-decoration-none">Services</a></p>
          <p><a href="workerregister" class="text-decoration-none">Become a Worker</a></p>
          <p><a href="signin" class="text-decoration-none">Contact Us</a></p>
        </div>

        <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mt-3">
          <h5>Contact</h5>
          <p><i class="fas fa-home me-3"></i> Karachi, Pakistan</p>
          <p><i class="fas fa-envelope me-3"></i> support@skillbee.com</p>
          <p><i class="fas fa-phone me-3"></i> +92 300 1234567</p>
        </div>
      </div>

      <hr class="my-3">

      <div class="row align-items-center">
        <div class="col-md-7 col-lg-8">
          <p>© 2025 SkillBee. All rights reserved.</p>
        </div>
        <div class="col-md-5 col-lg-4">
          <div class="text-end">
            <a href="#"><i class="fab fa-facebook-f me-3"></i></a>
            <a href="#"><i class="fab fa-twitter me-3"></i></a>
            <a href="#"><i class="fab fa-instagram me-3"></i></a>
            <a href="#"><i class="fab fa-linkedin me-3"></i></a>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <!-- JavaScript for menu toggle -->
  <script>
    const menuToggle = document.getElementById('menuToggle');
    const sideMenu = document.getElementById('sideMenu');

    menuToggle.addEventListener('click', () => {
      menuToggle.classList.toggle('active');
      sideMenu.classList.toggle('open');
    });
  </script>

</body>
</html>
