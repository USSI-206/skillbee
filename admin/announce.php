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
    <a href="workers"><i class="fas fa-box"></i> Workers</a>
        <a href="announce" class="active"><i class="fas fa-box"></i> Announcements</a>
    <a href="settings"><i class="fas fa-cogs"></i> Settings</a>
    <a href="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>

  <!-- Main Content -->
<?php
$conn = new mysqli("localhost", "root", "", "skillbee");

// Add Announcement
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['create_announcement'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $message = $conn->real_escape_string($_POST['message']);

    if (!empty($name) && !empty($message)) {
        $conn->query("INSERT INTO announcements (name, message) VALUES ('$name', '$message')");
    }
}

// Delete Announcement
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM announcements WHERE id = $id");
}

// Fetch All Announcements
$announcements = $conn->query("SELECT * FROM announcements ORDER BY created_at DESC");
?>

<div class="main-content" id="mainContent">
    <h2>Announcements (For Workers)</h2>

    <!-- Display All Announcements -->
    <?php if ($announcements->num_rows > 0): ?>
        <ul class="list-group mb-4">
            <?php while ($row = $announcements->fetch_assoc()): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong><?= htmlspecialchars($row['name']) ?></strong><br>
                        <?= nl2br(htmlspecialchars($row['message'])) ?>
                    </div>
                    <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this announcement?')">Delete</a>
                </li>
            <?php endwhile; ?>
        </ul>
    <?php else: ?>
        <p>No announcements found.</p>
    <?php endif; ?>

    <!-- Create Announcement Form -->
    <div class="card p-3">
        <h4>Create New Announcement</h4>
        <form method="POST">
            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Message</label>
                <textarea name="message" class="form-control" rows="4" required></textarea>
            </div>
            <button type="submit" name="create_announcement" class="btn btn-primary">Create Announcement</button>
        </form>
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
