<?php
session_start();
if (!isset($_SESSION['worker_id'])) {
    header("Location: workerLogin");
    exit();
}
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
    }

    .sidebar {
      width: 250px;
      background-color: #343a40;
      color: #fff;
      flex-shrink: 0;
    }

    .sidebar a {
      color: #fff;
      text-decoration: none;
      display: block;
      padding: 15px 20px;
      border-bottom: 1px solid #495057;
    }

    .sidebar a:hover {
      background-color: #495057;
    }

    .content {
      flex-grow: 1;
      padding: 20px;
      background-color: #f8f9fa;
    }

    .sidebar h4 {
      padding: 20px;
      margin: 0;
      background-color: #212529;
      text-align: center;
    }

    @media (max-width: 768px) {
      body {
        flex-direction: column;
      }

      .sidebar {
        width: 100%;
      }

      .content {
        padding: 10px;
      }
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h4>Worker Panel</h4>
    <a href="workerdashboard">🏠 Dashboard</a>
    <a href="worker-orders">📦 My Orders</a>
        <a href="pending-orders">📦 Pending Bookings</a>
    <a href="worker-profile">👤 My Profile</a>
    <a href="worker-announcements">📢 Announcements</a>
    <a href="logout">🚪 Logout</a>
  </div>
<style>
  /* Base Layout */
body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(to right, #e0eafc, #cfdef3);
  margin: 0;
  padding: 0;
}

/* Content Styling */
.content {
  padding: 50px 20px;
  max-width: 1100px;
  margin: auto;
}

/* Heading */
.content h2 {
  font-weight: 700;
  color: #2c3e50;
  margin-bottom: 30px;
}

/* Card Container */
.card {
  background: rgba(255, 255, 255, 0.7);
  border: 1px solid rgba(255, 255, 255, 0.3);
  border-radius: 20px;
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
  backdrop-filter: blur(12px);
  transition: all 0.3s ease-in-out;
}

.card:hover {
  transform: scale(1.03);
  box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
}

/* Card Body */
.card-body {
  padding: 30px;
}

/* Titles and Text */
.card-title {
  font-size: 22px;
  font-weight: 600;
  color: #1f2937;
  margin-bottom: 10px;
}

.card-text {
  font-size: 15px;
  color: #4b5563;
  margin-bottom: 20px;
}

/* Button Styling */
.btn-primary {
  background: linear-gradient(to right, #4f46e5, #3b82f6);
  border: none;
  border-radius: 10px;
  padding: 10px 25px;
  font-weight: 500;
  color: white;
  transition: all 0.3s ease;
  box-shadow: 0 4px 14px rgba(59, 130, 246, 0.3);
}

.btn-primary:hover {
  background: linear-gradient(to right, #4338ca, #2563eb);
  box-shadow: 0 6px 18px rgba(59, 130, 246, 0.4);
}

/* Responsive */
@media (max-width: 767px) {
  .col-md-6 {
    margin-bottom: 30px;
  }

  .card-body {
    text-align: center;
  }
}

</style>
  <!-- Main Content -->
  <div class="content">
    <h2>Welcome, <?php echo $_SESSION['worker_name']; ?>!</h2>
    <p>This is your dashboard where you can view and manage your tasks, profile, and more.</p>

    <div class="row">
      <div class="col-md-6">
        <div class="card mb-3 shadow-sm">
          <div class="card-body">
            <h5 class="card-title">My Orders</h5>
            <p class="card-text">Check your assigned bookings.</p>
            <a href="worker-orders.php" class="btn btn-primary">View Orders</a>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card mb-3 shadow-sm">
          <div class="card-body">
            <h5 class="card-title">My Profile</h5>
            <p class="card-text">View or update your details.</p>
            <a href="worker-profile.php" class="btn btn-primary">Edit Profile</a>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card mb-3 shadow-sm">
          <div class="card-body">
            <h5 class="card-title">Announcements</h5>
            <p class="card-text">Latest updates from admin.</p>
            <a href="worker-announcements.php" class="btn btn-primary">View</a>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card mb-3 shadow-sm">
          <div class="card-body">
            <h5 class="card-title">Contact Admin</h5>
            <p class="card-text">Need help? Message admin directly.</p>
<a href="https://wa.me/923256064099?text=Hello%20Admin%2C%20I%20need%20your%20assistance" class="btn btn-primary" target="_blank">Contact Now</a>
          </div>
        </div>
      </div>

    </div>
  </div>

</body>
</html>
