<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['admin_email'])) {
    header("Location: login");
    exit;
}

// DB connection
$conn = new mysqli("localhost", "root", "", "skillbee");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get admin name
$admin_email = $_SESSION['admin_email'];
$admin_name = "Admin";
$admin_result = $conn->query("SELECT name FROM admins WHERE email = '$admin_email'");
if ($admin_row = $admin_result->fetch_assoc()) {
    $admin_name = $admin_row['name'];
}

// Fetch worker orders
$query = "SELECT * FROM orders ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Panel - Announcements & Bookings</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: #121212;
      color: #fff;
    }
    .sidebar {
      height: 100vh;
      width: 250px;
      position: fixed;
      left: 0;
      top: 0;
      background: #1e1e1e;
      padding-top: 30px;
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
    .sidebar a:hover,
    .sidebar a.active {
      background: #00ffcc;
      color: #000;
    }
    .main-content {
      margin-left: 250px;
      padding: 30px;
      background: #181818;
      min-height: 100vh;
    }
    .card {
      background: #222;
      border: none;
      border-radius: 10px;
      padding: 20px;
      color: #fff;
      box-shadow: 0 0 10px rgba(0, 255, 204, 0.1);
    }
    .table thead {
      background: #00ffcc;
      color: #000;
    }
    .table tbody tr {
      background: #1f1f1f;
      color: #fff;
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
  <a href="orders" class="active"><i class="fas fa-users"></i> Orders</a>
    <a href="workers"><i class="fas fa-box"></i> Workers</a>
  <a href="announce"><i class="fas fa-bullhorn"></i> Announcements</a>
  <a href="settings"><i class="fas fa-cogs"></i> Settings</a>
  <a href="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="main-content" id="mainContent">
        <h3 class="mb-4">📦 My Orders</h3>

    <?php if (isset($success)): ?>
      <div class="alert alert-success text-dark">
        <?= $success ?>
      </div>
    <?php endif; ?>

    <div class="row">
      <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
          <div class="col-md-6 mb-4">
            <div class="card p-3">
              <h5>Name: <?= htmlspecialchars($row['user_name']) ?></h5>
              <p>
                📞 Phone: <?= htmlspecialchars($row['user_phone']) ?><br>
                📧 Email: <?= htmlspecialchars($row['user_email']) ?><br>
                🏠 Address: <?= htmlspecialchars($row['user_address']) ?><br>
                🏙️ City: <?= htmlspecialchars($row['user_city']) ?><br>
                📍 Nearby: <?= htmlspecialchars($row['user_nearby']) ?><br>
                💳 Payment: <?= htmlspecialchars($row['payment_method']) ?> - <?= htmlspecialchars($row['payment_status']) ?><br>
                📦 Status: 
                <?php
                  $status = $row['order_status'];
                  $badge = 'secondary';
                  if ($status == 'Delivered') $badge = 'success';
                  elseif ($status == 'Canceled') $badge = 'danger';
                  elseif ($status == 'In Progress') $badge = 'warning';
                ?>
                <span class="badge bg-<?= $badge ?>"><?= $status ?></span>
              </p>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <div class="col-12">
          <div class="alert alert-info text-dark">You have no orders yet.</div>
        </div>
      <?php endif; ?>
    </div>

</div>

<script>
  gsap.from("#sidebar", { x: -300, opacity: 0, duration: 1, ease: "power3.out" });
  gsap.from("#mainContent", { x: 100, opacity: 0, duration: 1.2, delay: 0.3, ease: "power2.out" });
</script>
</body>
</html>
