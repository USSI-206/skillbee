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

// Add announcement
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['create_announcement'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $message = $conn->real_escape_string($_POST['message']);
    if (!empty($name) && !empty($message)) {
        $conn->query("INSERT INTO announcements (name, message) VALUES ('$name', '$message')");
    }
}

// Delete announcement
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM announcements WHERE id = $id");
}

// Fetch announcements
$announcements = $conn->query("SELECT * FROM announcements ORDER BY created_at DESC");

// Fetch pending bookings
$pendingBookings = $conn->query("SELECT * FROM booking");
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
    <a href="pendingbookings" class="active"><i class="fas fa-users"></i> Pending Bookings</a>
    <a href="orders"><i class="fas fa-users"></i> Orders</a>
  <a href="workers"><i class="fas fa-box"></i> Workers</a>
  <a href="announce"><i class="fas fa-bullhorn"></i> Announcements</a>
  <a href="settings"><i class="fas fa-cogs"></i> Settings</a>
  <a href="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="main-content" id="mainContent">
  <!-- Pending Bookings -->
  <div class="card">
    <h4>Pending Bookings</h4>
    <?php if ($pendingBookings->num_rows > 0): ?>
      <div class="table-responsive mt-3">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>ID</th>
              <th>User Name</th>
              <th>User Phone</th>
              <th>Email</th>
              <th>Address</th>
              <th>City</th>
              <th>Nearby</th>
              <th>Worker ID</th>
              <th>Payment</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($booking = $pendingBookings->fetch_assoc()): ?>
              <tr>
                <td><?= $booking['id'] ?></td>
                <td><?= htmlspecialchars($booking['user_name']) ?></td>
                <td><?= $booking['user_phone'] ?></td>
                <td><?= $booking['user_email'] ?></td>
                <td><?= htmlspecialchars($booking['user_address']) ?></td>
                <td><?= $booking['user_city'] ?></td>
                <td><?= $booking['user_nearby'] ?></td>
                <td><?= $booking['worker_id'] ?></td>
                <td><?= $booking['payment_method'] ?> (<?= $booking['payment_status'] ?>)</td>
                <td><?= $booking['created_at'] ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p>No pending bookings found.</p>
    <?php endif; ?>
  </div>
</div>

<script>
  gsap.from("#sidebar", { x: -300, opacity: 0, duration: 1, ease: "power3.out" });
  gsap.from("#mainContent", { x: 100, opacity: 0, duration: 1.2, delay: 0.3, ease: "power2.out" });
</script>
</body>
</html>
