<?php
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_email'])) {
    header("Location: signin.php");
    exit;
}

// Database Connection
$conn = new mysqli("localhost", "root", "", "skillbee");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Variables
$user_id = $_SESSION['user_id'];

// Handle Status Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['new_status'])) {
    $order_id = (int)$_POST['order_id'];
    $new_status = $conn->real_escape_string($_POST['new_status']);

    // Update order status
    $updateSql = "UPDATE orders SET order_status = '$new_status'";

    // If Delivered, also update payment_status to 'Paid'
    if ($new_status === 'Delivered') {
        $updateSql .= ", payment_status = 'Paid'";
    }

    $updateSql .= " WHERE id = $order_id AND user_id = '$user_id'";
    $conn->query($updateSql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Bookings</title>
  <link rel="icon" href="assets/images/fav.png" type="image/png">
  <link rel="stylesheet" href="css/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
</head>
<body>

<?php include("navbar.php"); ?>

<div class="container mt-5">
  <h3 class="mb-4">My Bookings</h3>
  <div class="row">

<style>
    body {
        background-color: #f8f9fa;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    h3 {
        font-weight: 600;
        color: #2c3e50;
    }

    .card {
        border: none;
        background: #fff;
        transition: all 0.3s ease-in-out;
        position: relative;
        overflow: hidden;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
    }

    .card h5 {
        font-weight: 600;
        color: #007bff;
    }

    .card p {
        margin: 5px 0;
        color: #343a40;
        font-size: 15px;
    }

    .card hr {
        border-color: #dee2e6;
    }

    .badge {
        padding: 0.5em 0.8em;
        font-size: 0.85em;
        border-radius: 0.4rem;
        text-transform: capitalize;
    }

    .btn {
        font-weight: 500;
        border-radius: 0.4rem;
        transition: all 0.2s ease-in-out;
    }

    .btn:hover {
        transform: scale(1.03);
        opacity: 0.95;
    }

    .btn-danger {
        background-color: #e74c3c;
        border: none;
    }

    .btn-success {
        background-color: #2ecc71;
        border: none;
    }

    .text-muted {
        text-align: center;
        font-style: italic;
        color: #888;
        font-size: 1.1rem;
    }

    @media (max-width: 767px) {
        .card {
            padding: 1.2rem;
        }

        .btn {
            width: 100% !important;
        }
    }
</style>

<?php
$sql = "SELECT * FROM orders WHERE user_id = '$user_id' ORDER BY id DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
?>
    <div class="col-md-6 mb-4">
      <div class="card p-3 shadow rounded">
        <h5 class="text-primary">Worker: <?= htmlspecialchars($row['worker_name']) ?></h5>
        <p><strong>Service:</strong> <?= htmlspecialchars($row['worker_service']) ?></p>
        <p><strong>Charges:</strong> <?= htmlspecialchars($row['worker_charges']) ?> PKR</p>
        <hr>
        <p><strong>Your Name:</strong> <?= htmlspecialchars($row['user_name']) ?></p>
        <p><strong>Phone:</strong> <?= htmlspecialchars($row['user_phone']) ?></p>
        <p><strong>City:</strong> <?= htmlspecialchars($row['user_city']) ?></p>
        <p><strong>Nearby:</strong> <?= htmlspecialchars($row['user_nearby']) ?></p>
        <p><strong>Payment:</strong> <?= htmlspecialchars($row['payment_method']) ?> (<?= htmlspecialchars($row['payment_status']) ?>)</p>
        <p><strong>Ordered At:</strong> <?= htmlspecialchars($row['created_at']) ?></p>
        <p><strong>Status:</strong> 
          <span class="badge 
            <?= $row['order_status'] == 'Delivered' ? 'bg-success' : 
                 ($row['order_status'] == 'Canceled' ? 'bg-danger' : 'bg-warning text-dark') ?>">
            <?= htmlspecialchars($row['order_status']) ?>
          </span>
        </p>

        <?php if ($row['order_status'] == 'In Progress') { ?>
        <form method="post" class="mt-3 d-flex gap-2">
          <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
          <input type="hidden" name="new_status" value="Canceled">
          <button type="submit" class="btn btn-danger w-50">Cancel</button>
        </form>
<form method="post" action="review.php" class="mt-2 d-flex gap-2">
  <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
  <input type="hidden" name="new_status" value="Delivered">
  <input type="hidden" name="worker_id" value="<?= $row['worker_id'] ?>">
  <button type="submit" class="btn btn-success w-50">Complete</button>
</form>

        <?php } ?>
      </div>
    </div>
<?php
    }
} else {
    echo "<p class='text-muted'>No bookings found.</p>";
}
$conn->close();
?>

  </div>
</div>

<?php include("footer.php"); ?>
</body>
</html>
