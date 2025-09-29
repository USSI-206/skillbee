<?php
session_start();
if (!isset($_SESSION['worker_id'])) {
    header("Location: workerLogin");
    exit();
}
include '../db.php';

$worker_id = $_SESSION['worker_id'];

// Handle cancellation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cancel_order_id'])) {
    $order_id = mysqli_real_escape_string($conn, $_POST['cancel_order_id']);
    mysqli_query($conn, "UPDATE orders SET order_status = 'Canceled' WHERE id = '$order_id' AND worker_id = '$worker_id'");
    $success = "Order canceled successfully!";
}

// Fetch worker orders
$query = "SELECT * FROM orders WHERE worker_id = '$worker_id' ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Orders</title>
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

    .btn-danger {
      border: none;
      padding: 8px 18px;
      font-weight: bold;
      background-color: #dc3545;
    }

    .badge {
      font-size: 0.9rem;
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

              <?php if ($row['order_status'] != 'Canceled' && $row['order_status'] != 'Delivered'): ?>
                <form method="post" class="mt-2">
                  <input type="hidden" name="cancel_order_id" value="<?= $row['id'] ?>">
                  <button type="submit" class="btn btn-danger btn-sm">Cancel Order</button>
                </form>
              <?php endif; ?>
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

</body>
</html>
