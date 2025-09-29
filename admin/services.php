<?php
session_start();

if (!isset($_SESSION['admin_email'])) {
    header("Location: login");
    exit;
}

$host = "localhost";
$user = "root";
$pass = "";
$db = "skillbee";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Admin name fetch
$admin_email = $_SESSION['admin_email'];
$query = "SELECT name FROM admins WHERE email = '$admin_email'";
$result = mysqli_query($conn, $query);
$admin_name = ($row = mysqli_fetch_assoc($result)) ? $row['name'] : "Admin";

// Handle service deletion
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    // Get image name
    $getImageQuery = mysqli_query($conn, "SELECT image FROM services WHERE id = $id");
    if ($imgRow = mysqli_fetch_assoc($getImageQuery)) {
        $imgPath = '../assets/images/' . $imgRow['image'];
        if (file_exists($imgPath)) unlink($imgPath); // Delete image
    }

    mysqli_query($conn, "DELETE FROM services WHERE id = $id");
    header("Location: services.php");
    exit;
}

// Handle service insertion
if (isset($_POST['add_service'])) {
    $name = mysqli_real_escape_string($conn, $_POST['service_name']);

    $image = $_FILES['service_image']['name'];
    $tmp_name = $_FILES['service_image']['tmp_name'];
    $target_folder = "../assets/images/" . basename($image);

    if (move_uploaded_file($tmp_name, $target_folder)) {
        $insert = "INSERT INTO services (name, image) VALUES ('$name', '$image')";
        if (mysqli_query($conn, $insert)) {
            echo "<script>alert('Service added successfully!'); window.location.href='services.php';</script>";
        } else {
            echo "<script>alert('Database error while adding service');</script>";
        }
    } else {
        echo "<script>alert('Image upload failed.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard - Services</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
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
    .sidebar h2 { color: #00ffcc; text-align: center; margin-bottom: 40px; }
    .sidebar a {
      padding: 15px 25px;
      display: block;
      color: #ccc;
      text-decoration: none;
      transition: 0.3s;
    }
    .sidebar a:hover, .sidebar a.active {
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
    .card-title { color: #00ffcc; font-weight: 600; }
    table img {
      height: 60px;
      border-radius: 8px;
    }
    .modal { --bs-modal-bg: #000 !important; }
    .modal-backdrop {
      --bs-backdrop-opacity: 1 !important;
      background-color: #000 !important;
      position: relative !important;
    }
  </style>
</head>
<body>

<div class="sidebar" id="sidebar">
  <h2>Admin Panel</h2>
  <a href="dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
  <a href="services" class="active"><i class="fas fa-star"></i> Services</a>
  <a href="pendingworkers"><i class="fas fa-users"></i> Pending Workers</a>
      <a href="pendingbookings"><i class="fas fa-users"></i> Pending Bookings</a>
      <a href="orders"><i class="fas fa-users"></i> Orders</a>
  <a href="workers"><i class="fas fa-box"></i> Workers</a>
      <a href="announce"><i class="fas fa-box"></i> Announcements</a>
  <a href="settings"><i class="fas fa-cogs"></i> Settings</a>
  <a href="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<div class="main-content" id="mainContent">
  <h1 class="mb-4">Welcome, <?php echo htmlspecialchars($admin_name); ?></h1>

  <button class="btn btn-success mb-4" data-bs-toggle="modal" data-bs-target="#addServiceModal">
    <i class="fas fa-plus-circle"></i> Add New Service
  </button>

  <h2 class="mt-5 mb-3">All Services</h2>
  <table class="table table-bordered table-dark table-striped">
    <thead>
      <tr>
        <th>Image</th>
        <th>Name</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $services = mysqli_query($conn, "SELECT * FROM services ORDER BY id DESC");
      if (mysqli_num_rows($services) > 0) {
          while ($service = mysqli_fetch_assoc($services)) {
              echo "<tr>";
              echo "<td><img src='../assets/images/{$service['image']}' alt='service'></td>";
              echo "<td>" . htmlspecialchars($service['name']) . "</td>";
              echo "<td><a href='services.php?delete={$service['id']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Delete this service?')\">Delete</a></td>";
              echo "</tr>";
          }
      } else {
          echo "<tr><td colspan='3' class='text-center'>No services found.</td></tr>";
      }
      ?>
    </tbody>
  </table>
</div>

<!-- Add Service Modal -->
<div class="modal fade" id="addServiceModal" aria-labelledby="addServiceModalLabel">
  <div class="modal-dialog">
    <form method="post" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addServiceModalLabel">Add New Service</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Service Name</label>
          <input type="text" name="service_name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Service Image</label>
          <input type="file" name="service_image" class="form-control" accept="image/*" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" name="add_service" class="btn btn-success">Add Service</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  gsap.from("#sidebar", { x: -300, opacity: 0, duration: 1 });
  gsap.from("#mainContent", { x: 100, opacity: 0, duration: 1.2, delay: 0.3 });
</script>
</body>
</html>
