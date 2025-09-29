<?php
include 'db.php'; // DB connection file

// Fetch services from database
$services = [];
$result = $conn->query("SELECT id, name FROM services");
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $services[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Worker+ - SkillBee</title>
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
      <a href="workerLogin" class="nav-link d-inline-block"><i class="fa fa-user"></i> Worker Sign In</a>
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
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include 'db.php'; // DB connection file

    function uploadImage($fileInputName, $folder) {
        $fileName = time() . '_' . $_FILES[$fileInputName]['name'];
        $target = $folder . $fileName;
        move_uploaded_file($_FILES[$fileInputName]['tmp_name'], $target);
        return $fileName;
    }

    // Form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $whatsapp = $_POST['whatsapp'];
    $service = $_POST['service'];
    $city = $_POST['city'];
    $cnic = $_POST['cnic'];
    $home_address = $_POST['home_address'];
    $shop_address = $_POST['shop_address'];
    $house_phone = $_POST['house_phone'];
    $charges = $_POST['charges'];

// Validate CNIC (only)
if (!preg_match('/^\d{13}$/', $cnic)) {
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Invalid CNIC',
            text: 'CNIC must be exactly 13 digits.'
        });
    </script>";
    exit;
}

    // 1. Validate 11-digit fields
    if (!(preg_match('/^\d{11}$/', $phone) && preg_match('/^\d{11}$/', $whatsapp) && preg_match('/^\d{11}$/', $house_phone))) {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Invalid Input',
                text: 'Phone, WhatsApp, and House Phone must be exactly 11 digits.'
            });
        </script>";
        exit;
    }

    // 2. Check duplicates in "workers" table
    $checkStmt = $conn->prepare("SELECT * FROM workers WHERE email = ? OR phone = ? OR cnic = ?");
    $checkStmt->bind_param("sss", $email, $phone, $cnic);
    $checkStmt->execute();
    $result = $checkStmt->get_result();

    if ($result->num_rows > 0) {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Already Registered',
                text: 'This worker already exists in our database.'
            });
        </script>";
        exit;
    }

    // 3. Proceed with upload and insert
    $profile_picture = uploadImage('profile_picture', 'uploads/');
    $cnic_front = uploadImage('cnic_front', 'uploads/');
    $cnic_back = uploadImage('cnic_back', 'uploads/');

    $stmt = $conn->prepare("INSERT INTO Pending_workers (name, email, phone, whatsapp, service, city, cnic, home_address, shop_address, house_phone, charges, profile_picture, cnic_front, cnic_back) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssssisss", $name, $email, $phone, $whatsapp, $service, $city, $cnic, $home_address, $shop_address, $house_phone, $charges, $profile_picture, $cnic_front, $cnic_back);
    $stmt->execute();

    echo "<script>
      setTimeout(() => {
        Swal.fire({
          icon: 'success',
          title: 'Registration Submitted!',
          text: 'Please wait, our team will approve your account under 24 hours if your data is valid.',
          confirmButtonText: 'OK'
        }).then(() => {
          window.location.href = 'index.php';
        });
      }, 300);
    </script>";
}
?>

<!-- HTML + Bootstrap + SweetAlert CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<section class="worker-register py-5">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h2>Worker Registration</h2>
        <form action="" method="POST" enctype="multipart/form-data">
          <div class="row">
            <!-- First Column -->
            <div class="col-md-6">
              <!-- All inputs... -->
              <label>Full Name</label>
              <input type="text" name="name" class="form-control" required>

              <label>Email</label>
              <input type="email" name="email" class="form-control" required>

          <label>Phone Number</label>
<input type="text" name="phone" class="form-control" pattern="\d{11}" maxlength="11" required>

           <label>WhatsApp Number</label>
<input type="text" name="whatsapp" class="form-control" pattern="\d{11}" maxlength="11" required>

             <label for="service" class="form-label">Select Service</label>
  <select class="form-select" id="service" name="service" required>
    <option value="">-- Select Service --</option>
    <?php foreach ($services as $service): ?>
      <option value="<?= htmlspecialchars($service['name']) ?>">
        <?= htmlspecialchars($service['name']) ?>
      </option>
    <?php endforeach; ?>
  </select>

              <label>Select City</label>
              <select name="city" class="form-select" required>
                <option value="">Select</option>
                <option>Karachi</option>
                <option>Lahore</option>
                <option>Islamabad</option>
                <option>Rawalpindi</option>
                <option>Faisalabad</option>
                <option>Multan</option>
              </select>

             <label>CNIC Number ( without - )</label>
<input type="text" name="cnic" class="form-control" pattern="\d{13}" maxlength="13" required>

            </div>

            <!-- Second Column -->
            <div class="col-md-6">
              <label>Home Address</label>
              <input type="text" name="home_address" class="form-control" required>

              <label>Shop Address (If any)</label>
              <input type="text" name="shop_address" class="form-control">

             <label>House Phone Number</label>
<input type="text" name="house_phone" class="form-control" pattern="\d{11}" maxlength="11" required>

              <label>Per Hour Charges (PKR)</label>
              <input type="number" name="charges" class="form-control" required>

              <label>Profile Picture</label>
              <input type="file" name="profile_picture" class="form-control" accept="image/*" required>

              <label>CNIC Picture (Front)</label>
              <input type="file" name="cnic_front" class="form-control" accept="image/*" required>

              <label>CNIC Picture (Back)</label>
              <input type="file" name="cnic_back" class="form-control" accept="image/*" required>
            </div>
          </div>
          <div class="text-end">
            <button type="submit" class="btn btn-primary mt-3">Submit Registration</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>
  <style>
    .worker-register {
      padding: 60px 0;
      background: #f8f9fa;
    }

    .worker-register h2 {
      font-weight: 700;
      margin-bottom: 30px;
      color: #333;
    }

    .worker-register .form-control,
    .worker-register .form-select {
      border-radius: 8px;
      padding: 12px;
      margin-bottom: 16px;
      border: 1px solid #ccc;
    }

    .worker-register label {
      font-weight: 500;
      margin-bottom: 6px;
      color: #444;
    }

    .worker-register .btn-primary {
      padding: 12px 30px;
      font-weight: bold;
      border-radius: 10px;
    }

    .worker-register img {
      width: 100%;
      border-radius: 12px;
      height:100%;
      /* box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); */
    }

    @media (max-width: 768px) {
      .worker-register .row {
        flex-direction: column-reverse;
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
