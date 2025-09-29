<?php
session_start();
if (!isset($_SESSION['worker_id'])) {
    header("Location: workerLogin");
    exit();
}

require '../db.php'; // DB connection

$worker_id = $_SESSION['worker_id'];
$success = $error = '';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $whatsapp = $_POST['whatsapp'];
    $city = $_POST['city'];
    $home_address = $_POST['home_address'];
    $shop_address = $_POST['shop_address'];
    $house_phone = $_POST['house_phone'];
    $charges = $_POST['charges'];
    $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;

    // Handle image upload
    $image = $_FILES['profile_picture']['name'];
    $image_tmp = $_FILES['profile_picture']['tmp_name'];
    $image_name = '';

    if (!empty($image)) {
        $image_name = time() . '_' . basename($image);
        $upload_path = '../uploads/' . $image_name;
        move_uploaded_file($image_tmp, $upload_path);
    }

    // Prepare update query
    $query = "UPDATE workers SET name=?, email=?, phone=?, whatsapp=?, city=?, home_address=?, shop_address=?, house_phone=?, charges=?";
    $params = [$name, $email, $phone, $whatsapp, $city, $home_address, $shop_address, $house_phone, $charges];
    $types = "ssssssssd";

    if (!empty($image_name)) {
        $query .= ", profile_picture=?";
        $params[] = $image_name;
        $types .= "s";
    }

    if (!empty($password)) {
        $query .= ", password=?";
        $params[] = $password;
        $types .= "s";
    }

    $query .= " WHERE id=?";
    $params[] = $worker_id;
    $types .= "i";

    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$params);

    if ($stmt->execute()) {
        $success = "Profile updated successfully!";
        $_SESSION['worker_name'] = $name;
    } else {
        $error = "Update failed. Please try again.";
    }
}

// Fetch existing data
$stmt = $conn->prepare("SELECT * FROM workers WHERE id=?");
$stmt->bind_param("i", $worker_id);
$stmt->execute();
$result = $stmt->get_result();
$worker = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Worker Profile</title>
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
    <style>
    .content {
        background: #ffffff;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08);
        max-width: 900px;
        margin: 40px auto;
    }

    .content h2 {
        font-size: 28px;
        font-weight: 600;
        margin-bottom: 30px;
        color: #343a40;
        border-bottom: 2px solid #007bff;
        padding-bottom: 10px;
    }

    .form-label,
    label {
        font-weight: 500;
        margin-bottom: 5px;
        color: #495057;
    }

    .form-control {
        border-radius: 8px;
        padding: 10px 14px;
        font-size: 15px;
        border: 1px solid #ced4da;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    textarea.form-control {
        min-height: 100px;
    }

    button.btn-primary {
        padding: 10px 30px;
        font-size: 16px;
        border-radius: 8px;
        transition: 0.3s;
    }

    button.btn-primary:hover {
        background-color: #0056b3;
        box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
    }

    .alert {
        padding: 12px 20px;
        border-radius: 8px;
        margin-bottom: 25px;
        font-size: 14px;
    }

    .alert-success {
        background-color: #d4edda;
        border-left: 5px solid #28a745;
        color: #155724;
    }

    .alert-danger {
        background-color: #f8d7da;
        border-left: 5px solid #dc3545;
        color: #721c24;
    }

    img {
        border-radius: 8px;
        margin-top: 10px;
        border: 1px solid #ddd;
    }

    @media (max-width: 768px) {
        .content {
            padding: 20px;
        }

        button.btn-primary {
            width: 100%;
        }
    }
</style>

</style>
<div class="content">
    <h2>Edit Profile</h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="row">
            <!-- Basic Info -->
            <div class="col-md-6 mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($worker['name']) ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($worker['email']) ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($worker['phone']) ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>WhatsApp</label>
                <input type="text" name="whatsapp" class="form-control" value="<?= htmlspecialchars($worker['whatsapp']) ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label>City</label>
                <input type="text" name="city" class="form-control" value="<?= htmlspecialchars($worker['city']) ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label>House Phone</label>
                <input type="text" name="house_phone" class="form-control" value="<?= htmlspecialchars($worker['house_phone']) ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label>Charges</label>
                <input type="number" step="0.01" name="charges" class="form-control" value="<?= htmlspecialchars($worker['charges']) ?>">
            </div>

            <!-- Addresses -->
            <div class="col-md-12 mb-3">
                <label>Home Address</label>
                <textarea name="home_address" class="form-control"><?= htmlspecialchars($worker['home_address']) ?></textarea>
            </div>
            <div class="col-md-12 mb-3">
                <label>Shop Address</label>
                <textarea name="shop_address" class="form-control"><?= htmlspecialchars($worker['shop_address']) ?></textarea>
            </div>

            <!-- Profile Picture -->
            <div class="col-md-6 mb-3">
                <label>Profile Picture</label>
                <input type="file" name="profile_picture" class="form-control">
                <?php if (!empty($worker['profile_picture'])): ?>
                    <img src="../uploads/<?= htmlspecialchars($worker['profile_picture']) ?>" width="100" class="mt-2">
                <?php endif; ?>
            </div>

            <!-- Password -->
            <div class="col-md-6 mb-3">
                <label>New Password (Leave empty to keep current)</label>
                <input type="password" name="password" class="form-control">
            </div>
        </div>

        <button class="btn btn-primary mt-3">Update Profile</button>
    </form>
</div>
</body>
</html>
