<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit;
} ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SkillBee - terms</title>
  <link rel="icon" type="image/png" href="assets/images/fav.png">
  <link rel="stylesheet" href="css/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <style>
    body {
        background-color: #f8f9fa;
        font-family: 'Segoe UI', sans-serif;
    }
    .terms-container {
        max-width: 900px;
        margin: 60px auto;
        background: #fff;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.05);
    }
    .terms-container h2 {
        font-weight: 600;
        margin-bottom: 30px;
    }
    .terms-container h5 {
        font-weight: 600;
        margin-top: 25px;
    }
    .terms-container p {
        line-height: 1.8;
        color: #333;
    }
  </style>
</head>
<body>

<?php include("navbar.php"); ?>

<div class="container terms-container">
    <h2>Terms & Conditions</h2>
    
    <p>Welcome to SkillBee! By accessing or using our website, you agree to be bound by the following terms and conditions. Please read them carefully.</p>

    <h5>1. Use of Website</h5>
    <p>You agree to use the website for lawful purposes only. You must not use the site in any way that causes harm, interruption, or limits the availability or accessibility of the website.</p>

    <h5>2. User Accounts</h5>
    <p>To access certain features, you may need to create an account. You are responsible for maintaining the confidentiality of your login credentials and all activities that occur under your account.</p>

    <h5>3. Booking & Services</h5>
    <p>All service bookings are subject to availability and acceptance. SkillBee reserves the right to cancel or reschedule bookings based on circumstances.</p>

    <h5>4. Payment</h5>
    <p>All payments made through the platform must be legitimate. Fraudulent transactions are strictly prohibited and may lead to legal action.</p>

    <h5>5. Intellectual Property</h5>
    <p>All content, including text, logos, images, and software on the website, is the property of SkillBee and is protected under applicable copyright laws.</p>

    <h5>6. Termination</h5>
    <p>We reserve the right to suspend or terminate user accounts at our discretion if we find any violation of our terms or misuse of the platform.</p>

    <h5>7. Changes to Terms</h5>
    <p>We may update our Terms & Conditions from time to time. Any changes will be posted on this page, and your continued use of the site constitutes your agreement to the new terms.</p>

    <h5>8. Contact Us</h5>
    <p>If you have any questions or concerns about these terms, please contact our support team at <a href="support.php">Support Page</a>.</p>
</div>

<?php include("footer.php"); ?>
</body>
</html>
