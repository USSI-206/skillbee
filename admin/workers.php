<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['admin_email'])) {
    header("Location: login");
    exit;
}

// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "skillbee";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch admin name
$admin_email = $_SESSION['admin_email'];
$query = "SELECT name FROM admins WHERE email = '$admin_email'";
$result = mysqli_query($conn, $query);

$admin_name = "Admin";
if ($row = mysqli_fetch_assoc($result)) {
    $admin_name = $row['name'];
}

// Handle deletion
if (isset($_GET['delete_worker'])) {
    $worker_id = intval($_GET['delete_worker']);
    $delete_query = "DELETE FROM workers WHERE id = $worker_id";
    mysqli_query($conn, $delete_query);
    header("Location: workers");
    exit;
}

// Fetch all workers
$worker_query = "SELECT * FROM workers ORDER BY approved_at DESC";
$worker_result = mysqli_query($conn, $worker_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Workers - Admin Panel</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <!-- GSAP -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: #121212;
      color: #fff;
      overflow-x: hidden;
    }
    .sidebar {
      height: 100vh;
      width: 250px;
      position: fixed;
      left: 0;
      top: 0;
      background: #1e1e1e;
      padding-top: 30px;
      transition: all 0.3s;
      box-shadow: 2px 0 10px rgba(0, 0, 0, 0.5);
    }
    .sidebar h2 {
      color: #00ffcc;
      text-align: center;
      font-weight: bold;
      margin-bottom: 40px;
    }
    .sidebar a {
      padding: 15px 25px;
      display: block;
      color: #ccc;
      text-decoration: none;
      transition: 0.3s;
      font-size: 16px;
    }
    .sidebar a i {
      margin-right: 10px;
    }
    .sidebar a:hover,
    .sidebar a.active {
      background: #00ffcc;
      color: #000;
    }
    .main-content {
      margin-left: 250px;
      padding: 30px;
      min-height: 100vh;
      background: #181818;
    }
    .card {
      background: #222;
      border: none;
      border-radius: 10px;
      padding: 20px;
      color: #fff;
      box-shadow: 0 0 10px rgba(0, 255, 204, 0.1);
    }
    .card-title {
      color: #00ffcc;
      font-weight: 600;
    }
    .btn-danger {
      margin-top: 10px;
    }
    @media (max-width: 768px) {
      .sidebar {
        width: 200px;
      }
      .main-content {
        margin-left: 200px;
        padding: 20px;
      }
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <h2>Admin Panel</h2>
    <a href="dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
     <a href="services"><i class="fas fa-star"></i> Services</a>
    <a href="pendingworkers"><i class="fas fa-users"></i> Pending Workers</a>
        <a href="pendingbookings"><i class="fas fa-users"></i> Pending Bookings</a>
        <a href="orders"><i class="fas fa-users"></i> Orders</a>
    <a href="workers" class="active"><i class="fas fa-box"></i> Workers</a>
        <a href="announce"><i class="fas fa-box"></i> Announcements</a>
    <a href="settings"><i class="fas fa-cogs"></i> Settings</a>
    <a href="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>

  <!-- Main Content -->
  <div class="main-content" id="mainContent">
    <h1 class="mb-4">All Workers</h1>
    <div class="row g-4">
      <?php while ($worker = mysqli_fetch_assoc($worker_result)) { ?>
        <div class="col-md-6">
          <div class="card shadow p-3">
            <h5 class="card-title"><?php echo htmlspecialchars($worker['name']); ?></h5>
            <p><strong>Email:</strong> <?php echo $worker['email']; ?></p>
            <p><strong>Phone:</strong> <?php echo $worker['phone']; ?></p>
            <p><strong>WhatsApp:</strong> <?php echo $worker['whatsapp']; ?></p>
            <p><strong>Service:</strong> <?php echo $worker['service']; ?></p>
            <p><strong>City:</strong> <?php echo $worker['city']; ?></p>
            <p><strong>CNIC:</strong> <?php echo $worker['cnic']; ?></p>
            <p><strong>Home Address:</strong> <?php echo $worker['home_address']; ?></p>
            <p><strong>Shop Address:</strong> <?php echo $worker['shop_address']; ?></p>
            <p><strong>House Phone:</strong> <?php echo $worker['house_phone']; ?></p>
            <p><strong>Charges:</strong> Rs. <?php echo $worker['charges']; ?></p>

            <!-- Profile Picture -->
            <p><strong>Profile Picture:</strong></p>
            <?php if (!empty($worker['profile_picture'])): ?>
              <img src="../uploads/<?php echo $worker['profile_picture']; ?>" alt="Profile" style="max-width: 150px;" class="img-thumbnail mb-2">
            <?php endif; ?>

            <!-- CNIC Front -->
            <p><strong>CNIC Front:</strong></p>
            <?php if (!empty($worker['cnic_front'])): ?>
              <img src="../uploads/<?php echo $worker['cnic_front']; ?>" alt="CNIC Front" style="max-width: 150px;" class="img-thumbnail mb-2">
            <?php endif; ?>

            <!-- CNIC Back -->
            <p><strong>CNIC Back:</strong></p>
            <?php if (!empty($worker['cnic_back'])): ?>
              <img src="../uploads/<?php echo $worker['cnic_back']; ?>" alt="CNIC Back" style="max-width: 150px;" class="img-thumbnail mb-2">
            <?php endif; ?>

            <!-- Delete Button -->
            <a href="workers.php?delete_worker=<?php echo $worker['id']; ?>" 
               onclick="return confirm('Are you sure you want to delete this worker?');"
               class="btn btn-danger">
              <i class="fas fa-trash-alt"></i> Remove Worker
            </a>
          </div>
        </div>
      <?php } ?>
    </div>
  </div>

  <!-- GSAP Animations -->
  <script>
    gsap.from("#sidebar", {
      x: -300,
      opacity: 0,
      duration: 1,
      ease: "power3.out"
    });

    gsap.from("#mainContent", {
      x: 100,
      opacity: 0,
      duration: 1.2,
      delay: 0.3,
      ease: "power2.out"
    });
  </script>

</body>
</html>
