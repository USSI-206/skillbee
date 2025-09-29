<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['admin_email'])) {
    header("Location: login");
    exit;
}

// Database connection
$host = "localhost";
$user = "root";          // replace if different
$pass = "";              // replace if you have password
$db   = "skillbee";  // change this to your database name

$conn = mysqli_connect($host, $user, $pass, $db);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch admin name from database
$admin_email = $_SESSION['admin_email'];
$query = "SELECT name FROM admins WHERE email = '$admin_email'";
$result = mysqli_query($conn, $query);

$admin_name = "Admin"; // Default
if ($row = mysqli_fetch_assoc($result)) {
    $admin_name = $row['name'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Icons (Font Awesome) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

  <!-- GSAP -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

  <!-- Custom CSS -->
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
    <a href="workers"><i class="fas fa-box"></i> Workers</a>
        <a href="announce"><i class="fas fa-box"></i> Announcements</a>
    <a href="settings" class="active"><i class="fas fa-cogs"></i> Settings</a>
    <a href="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>

  <!-- Main Content -->
  <div class="main-content" id="mainContent">
    <!-- <h1 class="mb-4">Welcome, Admin</h1> -->
<!-- Heading -->
<h1 class="mb-4">Welcome, <?php echo htmlspecialchars($admin_name); ?></h1>

<!-- Add Admin Button -->
<button class="btn btn-success mb-4" data-bs-toggle="modal" data-bs-target="#addAdminModal">
  <i class="fas fa-user-plus"></i> Add New Admin
</button>

<!-- Update Admin Form -->
<?php
// Get current admin details
$current_admin_query = "SELECT * FROM admins WHERE email = '$admin_email'";
$current_admin_result = mysqli_query($conn, $current_admin_query);
$current_admin = mysqli_fetch_assoc($current_admin_result);
?>

<form method="post">
  <div class="mb-3">
    <label for="adminName" class="form-label">Name</label>
    <input type="text" name="admin_name" id="adminName" class="form-control" value="<?php echo htmlspecialchars($current_admin['name']); ?>" required>
  </div>
  <div class="mb-3">
    <label for="adminEmail" class="form-label">Email</label>
    <input type="email" name="admin_email" id="adminEmail" class="form-control" value="<?php echo htmlspecialchars($current_admin['email']); ?>" required>
  </div>
  <div class="mb-3">
    <label for="adminPassword" class="form-label">Password</label>
    <input type="password" name="admin_password" id="adminPassword" class="form-control" value="<?php echo htmlspecialchars($current_admin['password']); ?>" required>
  </div>
  <button type="submit" name="update_admin" class="btn btn-primary">Update Admin Info</button>
</form>

<?php
// Update logic
if (isset($_POST['update_admin'])) {
    $updated_name = mysqli_real_escape_string($conn, $_POST['admin_name']);
    $updated_email = mysqli_real_escape_string($conn, $_POST['admin_email']);
    $updated_password = mysqli_real_escape_string($conn, $_POST['admin_password']);

    $update_query = "UPDATE admins SET name = '$updated_name', email = '$updated_email', password = '$updated_password' WHERE email = '$admin_email'";
    if (mysqli_query($conn, $update_query)) {
        $_SESSION['admin_email'] = $updated_email; // update session if email changes
        echo "<script>alert('Admin info updated successfully!'); window.location.href='workers';</script>";
    } else {
        echo "<div class='alert alert-danger mt-3'>Failed to update admin info.</div>";
    }
}
?>
<h2 class="mt-5 mb-3">All Admins</h2>

<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>Name</th>
      <th>Email</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $admins_result = mysqli_query($conn, "SELECT name, email FROM admins ORDER BY id DESC");
    if (mysqli_num_rows($admins_result) > 0) {
        while ($admin = mysqli_fetch_assoc($admins_result)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($admin['name']) . "</td>";
            echo "<td>" . htmlspecialchars($admin['email']) . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='2' class='text-center'>No admins found.</td></tr>";
    }
    ?>
  </tbody>
</table>


<style>
  table th, table td {
    vertical-align: middle;
  }
    .modal{
        --bs-modal-bg: #000 !important;
    }
.modal-backdrop {
    --bs-backdrop-zindex: 1050;
    --bs-backdrop-bg: #000;
    --bs-backdrop-opacity: 1 !important;
    position:relative !important;
    top: 0;
    left: 0;
    z-index: var(--bs-backdrop-zindex);
    width: 100vw;
    height: 100vh;
    background-color: var(--bs-backdrop-bg);
}
</style>
<!-- Add Admin Modal -->
<div class="modal fade" id="addAdminModal" aria-labelledby="addAdminModalLabel">
  <div class="modal-dialog">
    <form method="post" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addAdminModalLabel">Add New Admin</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="newAdminName" class="form-label">Name</label>
          <input type="text" name="new_admin_name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="newAdminEmail" class="form-label">Email</label>
          <input type="email" name="new_admin_email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="newAdminPassword" class="form-label">Password</label>
          <input type="password" name="new_admin_password" class="form-control" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" name="add_admin" class="btn btn-success">Add Admin</button>
      </div>
    </form>
  </div>
</div>

<?php
// Insert logic
if (isset($_POST['add_admin'])) {
    $name = mysqli_real_escape_string($conn, $_POST['new_admin_name']);
    $email = mysqli_real_escape_string($conn, $_POST['new_admin_email']);
    $password = mysqli_real_escape_string($conn, $_POST['new_admin_password']);

    // Check if email already exists
    $check_query = "SELECT * FROM admins WHERE email = '$email'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        echo "<script>alert('Email already exists. Try another.');</script>";
    } else {
        $insert_query = "INSERT INTO admins (name, email, password) VALUES ('$name', '$email', '$password')";
        if (mysqli_query($conn, $insert_query)) {
            echo "<script>alert('New admin added successfully!'); window.location.href='workers';</script>";
        } else {
            echo "<script>alert('Failed to add admin.');</script>";
        }
    }
}
?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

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
