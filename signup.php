<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>User+ - SkillBee</title>
<link rel="icon" type="image/png" href="assets/images/fav.png">

  <!-- Bootstrap & Font Awesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

  <!-- GSAP -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      /* background: linear-gradient(to right, #eef2f3, #8e9eab); */
      overflow-x: hidden;
    }

    .hero {
      height: 100vh;
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
    }

    .bg-video {
      position: absolute;
      top: 0;
      left: 0;
      min-width: 100%;
      min-height: 100%;
      object-fit: cover;
      z-index: 0;
    }

    .hero::after {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.6);
      z-index: 1;
    }

    .hero-content {
      position: relative;
      z-index: 2;
      color: #fff;
      text-align: center;
    }

    .hero-content h1 {
      font-size: 3.5rem;
      font-weight: bold;
    }

    .hero-content p {
      font-size: 1.25rem;
    }

    .btn-primary {
      background: #00a8ff;
      border: none;
    }

    .navbar {
      background-color: #00000078 !important;
      /* position: fixed; */
      width: 100%;
      /* z-index: 1000; */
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

    .close-btn {
      position: absolute;
      top: 20px;
      right: 20px;
      font-size: 30px;
      background: none;
      border: none;
      color: #fff;
      cursor: pointer;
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

    .btn-banner {
      background: yellow;
      color: black;
      font-weight: bold;
    }

    .btn-banner:hover {
      background: none;
      color: white;
      border: 2px solid white;
      transition: 0.3s ease;
      font-weight: bold;
    }
        .services-show {
      padding: 80px 0;
    }

    .services-show h4 {
      font-weight: 700;
      color: #222;
      margin-bottom: 50px;
    }

    .service-card {
      text-align: center;
    }

    .service-card .card {
      border: none;
      border-radius: 16px;
      padding: 30px 15px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
      background: #fff;
      transition: 0.3s ease-in-out;
      height: 100%;
    }

    .service-card .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    }

    .service-card img {
      width: 100%;
      height: 60px;
      object-fit: contain;
      margin-bottom: 15px;
    }

    .service-card h5 {
      font-size: 17px;
      font-weight: 600;
      margin-top: 10px;
      color: #333;
    }

    @media (max-width: 992px) {
      .col-lg-2 {
        flex: 0 0 auto;
        width: 33.333%;
      }
    }

    @media (max-width: 576px) {
      .col-lg-2 {
        flex: 0 0 auto;
        width: 50%;
      }
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar px-4 py-3">
    <a class="navbar-brand" href="index"><img src="assets/images/skillbee.png" alt="SkillBee Logo"></a>
    <div class="ms-auto d-none d-md-block">
      <a href="signin" class="nav-link d-inline-block"><i class="fa fa-user-plus"></i> SignIn</a>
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
  <?php
// Database connection
$conn = new mysqli("localhost", "root", "", "skillbee");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Form submission check
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form values
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    $errors = [];

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    // Validate phone (11 digits only)
    if (!preg_match('/^\d{11}$/', $phone)) {
        $errors[] = "Phone number must be 11 digits.";
    }

    // Check if passwords match
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    // Password minimum length
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    // If no errors, insert into database
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $phone, $hashed_password);

        if ($stmt->execute()) {
            echo "<script>window.location.href='signup.php?registered=true';</script>";
            exit;
        } else {
            echo "<p class='text-danger'>Error: " . $stmt->error . "</p>";
        }

        $stmt->close();
    } else {
        // Show errors
        foreach ($errors as $error) {
            echo "<p class='text-danger text-center mt-2'>$error</p>";
        }
    }
}

$conn->close();
?>
<section class="signup-form py-5">
  <div class="container">
    <div class="row justify-content-center align-items-center">
      <div class="col-md-6">
        <div class="form-box p-4 border rounded shadow">
          <h2 class="text-center mb-4">Sign Up</h2>
          <form action="signup.php" method="POST">
            <label for="name">Full Name</label>
            <input type="text" name="name" class="form-control mb-3" placeholder="Enter your full name" required>

            <label for="email">Email</label>
            <input type="email" name="email" class="form-control mb-3" placeholder="Enter your email" required>

            <label for="phone">Phone Number</label>
            <input type="text" name="phone" class="form-control mb-3" placeholder="Enter your phone number" required>

            <label for="password">Password</label>
            <input type="password" name="password" class="form-control mb-3" placeholder="Create a password" required>

            <label for="confirm_password">Confirm Password</label>
            <input type="password" name="confirm_password" class="form-control mb-3" placeholder="Confirm your password" required>

            <button type="submit" class="btn btn-primary w-100">Create Account</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center">
      <div class="modal-header">
        <h5 class="modal-title w-100" id="successModalLabel">Success</h5>
      </div>
      <div class="modal-body">
        Registration successful!
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-success" id="goToSignin">OK</button>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS and Modal Trigger -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Show success modal if registered=true
  window.onload = function () {
    const params = new URLSearchParams(window.location.search);
    if (params.get("registered") === "true") {
      const successModal = new bootstrap.Modal(document.getElementById('successModal'));
      successModal.show();

      document.getElementById('goToSignin').addEventListener('click', function () {
        window.location.href = "signin.php";
      });
    }
  };
</script>


<style>
  .signup-form {
    padding: 60px 0;
    background-color: #f1f3f5;
  }

  .form-box {
    background: #fff;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
  }

  .signup-form h2 {
    font-weight: 700;
    margin-bottom: 30px;
    color: #333;
    text-align: center;
  }

  .signup-form label {
    font-weight: 500;
    margin-top: 12px;
    color: #444;
  }

  .signup-form .form-control {
    border-radius: 8px;
    padding: 12px;
    margin-bottom: 12px;
    border: 1px solid #ccc;
  }

  .signup-form .btn-primary {
    padding: 12px;
    font-weight: 600;
    font-size: 16px;
    border-radius: 10px;
  }

  @media (max-width: 768px) {
    .form-box {
      padding: 30px 20px;
    }
  }
</style>

  <!-- Footer -->
  <footer class="text-white pt-5 pb-4" style="background-color: #222;">
    <div class="container text-md-left">
      <div class="row">

        <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-3">
          <h5 class="text-uppercase mb-4 font-weight-bold text-warning"><img src="assets/images/skillbee.png" alt=""></h5>
          <p>SkillBee connects you with trusted local workers for all your service needs. Book easily and get the job done reliably.</p>
        </div>

        <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mt-3">
          <h5 class="text-uppercase mb-4 font-weight-bold text-warning">Links</h5>
          <p><a href="index" class="text-white text-decoration-none">Home</a></p>
          <p><a href="signin" class="text-white text-decoration-none">Services</a></p>
          <p><a href="workerregister" class="text-white text-decoration-none">Become a Worker</a></p>
          <p><a href="signin" class="text-white text-decoration-none">Contact Us</a></p>
        </div>

        <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mt-3">
          <h5 class="text-uppercase mb-4 font-weight-bold text-warning">Help</h5>
          <p><a href="signin" class="text-white text-decoration-none">Your Account</a></p>
          <p><a href="signup" class="text-white text-decoration-none">Register</a></p>
          <p><a href="signin" class="text-white text-decoration-none">Login</a></p>
          <p><a href="signin" class="text-white text-decoration-none">Terms & Conditions</a></p>
        </div>

        <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mt-3">
          <h5 class="text-uppercase mb-4 font-weight-bold text-warning">Contact</h5>
          <p><i class="fas fa-home me-2"></i> Karachi, Pakistan</p>
          <p><i class="fas fa-envelope me-2"></i> info@skillbee.pk</p>
          <p><i class="fas fa-phone me-2"></i> +92 325 6064099</p>
          <div class="mt-3">
            <a href="#" class="text-white me-3"><i class="fab fa-facebook-f fa-lg"></i></a>
            <a href="#" class="text-white me-3"><i class="fab fa-instagram fa-lg"></i></a>
            <a href="#" class="text-white me-3"><i class="fab fa-twitter fa-lg"></i></a>
            <a href="#" class="text-white"><i class="fab fa-linkedin fa-lg"></i></a>
          </div>
        </div>
      </div>

      <hr class="mb-4" style="border-color: rgba(255,255,255,0.1);">

      <div class="row align-items-center">
        <div class="col-md-7 col-lg-8">
          <p class="text-white mb-0">© 2025 SkillBee. All rights reserved.</p>
        </div>
        <div class="col-md-5 col-lg-4 text-end">
          <p class="text-white mb-0">Developed by <a href="https://www.crevola.solutions" class="text-warning text-decoration-none">Crevola Solutions</a></p>
        </div>
      </div>
    </div>
  </footer>

  <!-- Bootstrap Bundle JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- JS for Menu Toggle -->
  <script>
    const menuBtn = document.getElementById('menuToggle');
    const sideMenu = document.getElementById('sideMenu');
    const closeBtn = document.getElementById('closeMenu');

    menuBtn.addEventListener('click', () => {
      sideMenu.classList.toggle('open');
      menuBtn.classList.toggle('active');
    });

    closeBtn.addEventListener('click', () => {
      sideMenu.classList.remove('open');
      menuBtn.classList.remove('active');
    });

    // Close side menu when a link is clicked (optional)
    document.querySelectorAll('.side-menu a').forEach(link => {
      link.addEventListener('click', () => {
        sideMenu.classList.remove('open');
        menuBtn.classList.remove('active');
      });
    });
  </script>

  <!-- GSAP Animation -->
  <script>
    gsap.from("#heroText", {
      opacity: 0,
      y: -50,
      duration: 1.5,
      delay: 0.5,
      ease: "power3.out"
    });
  </script>
</body>
</html>
