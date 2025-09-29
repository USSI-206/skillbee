<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SkillBee - Home</title>
<link rel="icon" type="image/png" href="assets/images/fav.png">
<link rel="stylesheet" href="css/style.css">
  <!-- Bootstrap & Font Awesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

  <!-- GSAP -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

</head>
<body>

  <!-- Navbar -->
<?php include("navbar.php") ?>
  <!-- Hero Section with Video Background -->
 <?php include("searchbar.php") ?>
<?php include("services.php") ?>
<!-- How It Works Section -->
<!-- How It Works Section -->
<?php include("extrasections.php") ?>

 <?php include("footer.php") ?>
</body>
</html>
