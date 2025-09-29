<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit;
}

// DB Connection
$conn = new mysqli("localhost", "root", "", "skillbee");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get user details
$user_id = $_SESSION['user_id'];
$sql = "SELECT name, email FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Handle form submit
$success = "";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $message = trim($_POST['message']);

    if (!empty($message)) {
        $name = $user['name'];
        $email = $user['email'];
        $stmt = $conn->prepare("INSERT INTO support_messages (user_id, name, email, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $user_id, $name, $email, $message);
        if ($stmt->execute()) {
            $success = "Your message has been sent to support. We'll get back to you soon.";
        } else {
            $error = "Failed to send message. Try again later.";
        }
    } else {
        $error = "Please enter a message.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SkillBee - Support</title>
  <link rel="icon" type="image/png" href="assets/images/fav.png">
  <link rel="stylesheet" href="css/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <style>
    body {
        background-color: #f4f6f8;
        font-family: 'Segoe UI', sans-serif;
    }
    .support-container {
        max-width: 700px;
        margin: 60px auto;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.05);
        padding: 30px;
    }
    .support-container h3 {
        margin-bottom: 20px;
        font-weight: 600;
    }
    .form-control {
        border-radius: 8px;
    }
    .btn-primary {
        border-radius: 8px;
        padding: 10px 20px;
    }
    .alert {
        border-radius: 8px;
    }
  </style>
</head>
<body>

<?php include("navbar.php"); ?>

<div class="container support-container">
    <h3>Need Help? Contact Support</h3>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <div class="mb-3">
            <label class="form-label">Your Name</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" readonly>
        </div>
        <div class="mb-3">
            <label class="form-label">Your Email</label>
            <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" readonly>
        </div>
        <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea class="form-control" name="message" rows="5" placeholder="Describe your issue or question..." required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Send Message</button>
    </form>
</div>

<?php include("footer.php"); ?>
</body>
</html>
