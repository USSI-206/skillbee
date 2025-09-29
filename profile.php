<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit;
}

// DB connection
$host = "localhost";
$username = "root"; // change if needed
$password = "";     // change if needed
$database = "skillbee"; // CHANGE THIS

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch user data
$user_id = $_SESSION['user_id'];
$sql = "SELECT name, email, phone, created_at FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SkillBee - Profile</title>
  <link rel="icon" type="image/png" href="assets/images/fav.png">
  <link rel="stylesheet" href="css/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
</head>
<body>

<?php include("navbar.php") ?>
<style>
    /* style.css */

body {
    background-color: #f8f9fa;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Profile Section */
.myprofile .card {
    border: none;
    border-radius: 15px;
    background: #fff;
    transition: 0.3s ease-in-out;
}

.myprofile .card:hover {
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}

.myprofile h4 {
    color: #343a40;
    font-weight: 600;
    border-bottom: 2px solid #dee2e6;
    padding-bottom: 10px;
    margin-bottom: 20px;
}

.myprofile p {
    font-size: 16px;
    margin-bottom: 12px;
    color: #495057;
}

.myprofile p strong {
    display: inline-block;
    width: 130px;
    color: #212529;
}

.myprofile .btn {
    width: 100%;
    margin-bottom: 10px;
    font-size: 15px;
    font-weight: 500;
    padding: 10px 15px;
    border-radius: 10px;
    transition: 0.2s ease-in-out;
}

.myprofile .btn:hover {
    background-color: #0d6efd;
    color: #fff;
    box-shadow: 0 5px 12px rgba(13, 110, 253, 0.2);
}

@media (max-width: 768px) {
    .myprofile .btn {
        font-size: 14px;
    }
    .myprofile p strong {
        width: 100px;
    }
}

</style>
<section class="myprofile py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="card shadow-sm p-3">
                                        <a href="mybookings.php" class="btn btn-primary btn-sm">My Bookings</a>
                   <br> <a href="settings.php" class="btn btn-primary btn-sm">Settings</a>
                   <br> <a href="settings.php" class="btn btn-primary btn-sm">Edit Profile</a>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card shadow-sm p-4">
                    <h4 class="mb-3">Your Information</h4>
                    <?php if ($user): ?>
                        <p><strong>Name:</strong> <?= htmlspecialchars($user['name']) ?></p>
                        <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
                        <p><strong>Phone:</strong> <?= htmlspecialchars($user['phone']) ?></p>
                        <p><strong>Member Since:</strong> <?= date("F j, Y", strtotime($user['created_at'])) ?></p>
                    <?php else: ?>
                        <p>User data not found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include("footer.php") ?>
</body>
</html>
