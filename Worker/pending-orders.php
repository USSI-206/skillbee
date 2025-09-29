<?php
session_start();
if (!isset($_SESSION['worker_id'])) {
    header("Location: workerLogin");
    exit();
}
include '../db.php';

$worker_id = $_SESSION['worker_id'];

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $booking_id = mysqli_real_escape_string($conn, $_POST['booking_id']);
    $action = $_POST['action'];

    if ($action == 'accept') {
        $getBooking = mysqli_query($conn, "SELECT * FROM booking WHERE id = '$booking_id' AND worker_id = '$worker_id'");
        if ($getBooking && mysqli_num_rows($getBooking) > 0) {
            $booking = mysqli_fetch_assoc($getBooking);

            // Get worker details
            $getWorker = mysqli_query($conn, "SELECT * FROM workers WHERE id = '$worker_id'");
            $worker = mysqli_fetch_assoc($getWorker);

            // Insert into orders with both worker & user data
            $insert = mysqli_query($conn, "INSERT INTO orders (
                worker_id,
                worker_name,
                worker_email,
                worker_phone,
                worker_charges,
                worker_service,
                worker_city,
                user_name,
                user_id,
                user_phone,
                user_email,
                user_address,
                user_city,
                user_nearby,
                payment_status,
                payment_method
            ) VALUES (
                '{$booking['worker_id']}',
                '{$worker['name']}',
                '{$worker['email']}',
                '{$worker['phone']}',
                '{$worker['charges']}',
                '{$worker['service']}',
                '{$worker['city']}',
                '{$booking['user_name']}',
                '{$booking['user_id']}',
                '{$booking['user_phone']}',
                '{$booking['user_email']}',
                '{$booking['user_address']}',
                '{$booking['user_city']}',
                '{$booking['user_nearby']}',
                '{$booking['payment_status']}',
                '{$booking['payment_method']}'
            )");

            if ($insert) {
                mysqli_query($conn, "DELETE FROM booking WHERE id = '$booking_id'");
                $success = "Order accepted and moved to orders!";
            }
        }
    } elseif ($action == 'reject') {
        mysqli_query($conn, "DELETE FROM booking WHERE id = '$booking_id' AND worker_id = '$worker_id'");
        $success = "Booking rejected and deleted!";
    }
}

// Fetch bookings
$query = "SELECT * FROM booking WHERE worker_id = '$worker_id'";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Worker Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      display: flex;
      min-height: 100vh;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
      color: white;
    }
    .sidebar {
      width: 250px;
      background-color: #111;
      flex-shrink: 0;
    }
    .sidebar a {
      color: #fff;
      text-decoration: none;
      display: block;
      padding: 15px 20px;
      border-bottom: 1px solid #222;
    }
    .sidebar a:hover {
      background-color: #333;
    }
    .sidebar h4 {
      padding: 20px;
      margin: 0;
      background-color: #000;
      text-align: center;
    }
    .content {
      flex-grow: 1;
      padding: 30px;
    }
    .card {
      background-color: #1e1e2f;
      color: white;
      border: 1px solid #333;
      border-radius: 16px;
      box-shadow: 0 0 10px rgba(0,0,0,0.6);
      transition: transform 0.3s;
    }
    .card:hover {
      transform: scale(1.02);
    }
    .btn-success, .btn-danger {
      border: none;
      padding: 8px 18px;
      font-weight: bold;
    }
    .btn-success {
      background-color: #28a745;
    }
    .btn-danger {
      background-color: #dc3545;
    }
    .alert {
      max-width: 800px;
      margin: 0 auto 20px auto;
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h4>Worker Panel</h4>
    <a href="workerdashboard">🏠 Dashboard</a>
    <a href="worker-orders">📦 My Orders</a>
    <a href="pending-orders">⏳ Pending Bookings</a>
    <a href="worker-profile">👤 My Profile</a>
    <a href="worker-announcements">📢 Announcements</a>
    <a href="logout">🚪 Logout</a>
  </div>

  <!-- Main Content -->
  <div class="content container">
    <h3 class="mb-4">📋 My Bookings</h3>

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
              <h5> Name: <?= htmlspecialchars($row['user_name']) ?></h5>
              <p>
                🧧 User Id: <?= htmlspecialchars($row['user_id']) ?><br>
                📞 Phone: <?= htmlspecialchars($row['user_phone']) ?><br>
                📧 Email: <?= htmlspecialchars($row['user_email']) ?><br>
                🏠 Address: <?= htmlspecialchars($row['user_address']) ?><br>
                🏙️ City <?= htmlspecialchars($row['user_city']) ?><br>
                📍 Nearby: <?= htmlspecialchars($row['user_nearby']) ?><br>
                💳 Payment <?= htmlspecialchars($row['payment_method']) ?> - <?= htmlspecialchars($row['payment_status']) ?>
              </p>
              <form method="post" class="d-inline">
                <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                <input type="hidden" name="action" value="accept">
                <button type="submit" class="btn btn-success btn-sm">Accept Order</button>
              </form>
              <form method="post" class="d-inline">
                <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                <input type="hidden" name="action" value="reject">
                <button type="submit" class="btn btn-danger btn-sm">Reject Order</button>
              </form>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <div class="col-12">
          <div class="alert alert-info text-dark">No bookings found for you at the moment.</div>
        </div>
      <?php endif; ?>
    </div>
  </div>

</body>
</html>
