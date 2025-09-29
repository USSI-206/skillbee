<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit;
}

include 'db.php';

if (isset($_GET['id'])) {
    $service_id = intval($_GET['id']);

    $service_query = mysqli_query($conn, "SELECT name FROM services WHERE id = $service_id");
    if ($service_query && mysqli_num_rows($service_query) > 0) {
        $service = mysqli_fetch_assoc($service_query);
        $service_name = mysqli_real_escape_string($conn, $service['name']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SkillBee - <?php echo htmlspecialchars($service_name); ?></title>
  <link rel="icon" type="image/png" href="assets/images/fav.png">
  <link rel="stylesheet" href="css/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <style>
    .range-value {
        font-weight: bold;
        color: #222;
    }
    .form-label {
        color: #222;
    }
    .filter-box {
        background-color:rgb(255, 255, 255);
        border-radius: 10px;
        padding: 20px;
    }
    select, input[type=range] {
        background-color:rgb(255, 255, 255);
        color: #222;
        border: none;
    }
  </style>
</head>
<body>

<?php include("navbar.php") ?>

<header class="hero">
  <video autoplay muted loop playsinline preload="auto" class="bg-video">
    <source src="assets/videos/searchbanner.mp4" type="video/mp4">
  </video>
  <div class="hero-content container">
    <h1 class='heroText'>Workers for <span style='color:yellow;'><?php echo htmlspecialchars($service_name); ?></span></h1>
  </div>
</header>

<!-- 🔍 FILTER FORM -->
<div class="container mt-5">
  <form method="GET" class="filter-box">
    <input type="hidden" name="id" value="<?php echo $service_id; ?>">
    <div class="row align-items-center">
      <div class="col-md-5 mb-3">
        <label class="form-label">Select City</label>
        <select name="city" class="form-select">
          <option value="">All Cities</option>
          <?php
          $cities = ['Karachi', 'Lahore', 'Islamabad', 'Rawalpindi', 'Faisalabad', 'Peshawar', 'Multan', 'Quetta', 'Sialkot', 'Hyderabad', 'Bahawalpur', 'Gujranwala', 'Sargodha', 'Abbottabad', 'Sukkur'];
          foreach ($cities as $c) {
              $selected = (isset($_GET['city']) && $_GET['city'] == $c) ? 'selected' : '';
              echo "<option value=\"$c\" $selected>$c</option>";
          }
          ?>
        </select>
      </div>
      <div class="col-md-5 mb-3">
        <label class="form-label">Max Price: <span class="range-value" id="priceValue"><?php echo isset($_GET['max_charges']) ? $_GET['max_charges'] : '5000'; ?></span> Rs</label>
        <input type="range" name="max_charges" class="form-range" min="100" max="5000" step="100" value="<?php echo isset($_GET['max_charges']) ? $_GET['max_charges'] : '5000'; ?>" oninput="document.getElementById('priceValue').innerText = this.value">
      </div>
      <div class="col-md-2 mt-4">
        <button type="submit" class="btn btn-warning w-100">Apply</button>
      </div>
    </div>
  </form>
</div>

<?php
    $city = isset($_GET['city']) ? mysqli_real_escape_string($conn, $_GET['city']) : '';
    $max_charges = isset($_GET['max_charges']) ? floatval($_GET['max_charges']) : 0;

    $query = "SELECT w.*, 
                (SELECT COUNT(*) FROM orders o WHERE o.worker_id = w.id AND o.order_status = 'delivered') AS total_bookings 
              FROM workers w 
              WHERE w.service = '$service_name'";

    if (!empty($city)) {
        $query .= " AND w.city = '$city'";
    }
    if ($max_charges > 0) {
        $query .= " AND w.charges <= $max_charges";
    }

    $query .= " ORDER BY total_bookings DESC";

    $worker_query = mysqli_query($conn, $query);

    if ($worker_query && mysqli_num_rows($worker_query) > 0) {
        echo "<div class='container my-5'><div class='row g-4'>";
        while ($worker = mysqli_fetch_assoc($worker_query)) {
            $total_bookings = $worker['total_bookings'];
            $worker_id = $worker['id'];

            // Determine level
            $level = 'Level 1';
            if ($total_bookings > 100) {
                $level = 'Level Max';
            } elseif ($total_bookings > 50) {
                $level = 'Level 4';
            } elseif ($total_bookings > 10) {
                $level = 'Level 3';
            } elseif ($total_bookings > 0) {
                $level = 'Level 2';
            }
    ?>
    <div class="col-md-6">
      <div class="worker-card p-4">
        <div class="row g-4 align-items-center">
          <div class="col-md-4">
            <img src="uploads/<?php echo htmlspecialchars($worker['profile_picture']); ?>" class="worker-image" alt="<?php echo htmlspecialchars($worker['name']); ?>">
          </div>
          <div class="col-md-8 worker-details">
            <h4><?php echo htmlspecialchars($worker['name']); ?>
              <sup>
                <img src="assets/images/verified.png" style="width:20px;height:20px;">
                <?php echo $level; ?>
              </sup>
            </h4>
            <p><strong>City:</strong> <?php echo htmlspecialchars($worker['city']); ?></p>
            <p><strong>Charges (Per Hour):</strong> Rs. <?php echo htmlspecialchars($worker['charges']); ?></p>
            <p><strong>Approved At:</strong> <?php echo htmlspecialchars($worker['approved_at']); ?></p>
            <p><strong>Total Bookings:</strong> <?php echo $total_bookings; ?></p>
            <a href="worker_details?id=<?php echo $worker['id']; ?>" class="call-btn mt-3 d-inline-block">Hire</a>
          </div>
        </div>
      </div>
    </div>
    <?php
        }
        echo "</div></div>";
    } else {
        echo "<p class='text-center text-muted my-5'>No workers match your filters at the moment.</p>";
    }
} else {
    echo "<p class='text-center text-danger'>Invalid service selected.</p>";
}
} else {
    echo "<p class='text-center text-danger'>No service selected.</p>";
}
?>

<!-- ✅ CSS STYLING -->
<style>
.worker-card {
  background: #222;
  border: 1px solid #dee2e6;
  border-radius: 20px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
  transition: all 0.3s ease-in-out;
  overflow: hidden;
}

.worker-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12);
}

.worker-image {
  max-height: 280px;
  object-fit: cover;
  border-radius: 15px;
  width: 100%;
}

.worker-details h4 {
  font-weight: 700;
  color: #fff;
}

.worker-details p {
  margin: 4px 0;
  font-size: 15px;
  color: #fff;
}

.call-btn {
  background-color: rgb(30, 54, 80);
  color: white;
  border: none;
  padding: 10px 18px;
  border-radius: 8px;
  text-align: center;
  width: 100%;
  font-weight: 600;
  transition: 0.2s ease-in-out;
  text-decoration: none !important;
  display: inline-block;
}

.call-btn:hover {
  background-color: #0056b3;
  color: white;
}

/* Responsive */
@media (max-width: 768px) {
  .worker-card { padding: 15px; }
  .worker-image { max-height: 220px; }
  .worker-details { text-align: center; }
  .call-btn { width: 100%; padding: 12px; margin-top: 10px; }
}
@media (max-width: 576px) {
  .worker-card { padding: 12px; }
  .worker-image { max-height: 200px; margin-bottom: 10px; }
  .worker-details p { font-size: 13px; }
  .call-btn { padding: 10px; font-size: 14px; width: 100% !important; }
}
</style>

<?php include("extrasections.php") ?>
<?php include("footer.php") ?>
</body>
</html>
