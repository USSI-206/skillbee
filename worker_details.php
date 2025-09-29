<?php

include 'db.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: signin");
    exit;
}

if (isset($_GET['id'])) {
    $worker_id = intval($_GET['id']);
    $result = mysqli_query($conn, "SELECT * FROM workers WHERE id = $worker_id");

    if ($result && mysqli_num_rows($result) > 0) {
        $worker = mysqli_fetch_assoc($result);
    } else {
        echo "<p class='text-center text-danger mt-5'>Worker not found.</p>";
        exit;
    }
} else {
    echo "<p class='text-center text-danger mt-5'>No worker selected.</p>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo htmlspecialchars($worker['name']); ?> - Worker Profile</title>
  <link rel="stylesheet" href="css/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .profile-box {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        padding: 30px;
        margin-top: 50px;
    }
    .profile-img {
        max-width: 100%;
        border-radius: 15px;
    }
    .label {
        font-weight: bold;
        color: #555;
    }
    .value {
        color: #222;
    }
  </style>
</head>
<body>
<style>
    .worker-profile {
  background: linear-gradient(135deg, #f8f9fa, #ffffff);
  border-radius: 20px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
  transition: 0.3s ease;
}

.worker-profile:hover {
  box-shadow: 0 15px 30px rgba(0, 0, 0, 0.12);
}

.worker-img {
  width: 100%;
  max-width: 250px;
  border-radius: 15px;
  border: 3px solid #eaeaea;
  object-fit: cover;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
}

.worker-name {
  font-weight: 700;
  color: #343a40;
  font-size: 1.75rem;
  display: flex;
  align-items: center;
  gap: 10px;
}

.verified-icon {
  width: 24px;
}

.worker-details li {
  margin-bottom: 8px;
  color: #555;
  font-size: 1rem;
}

.worker-details strong {
  color: #000;
  width: 130px;
  display: inline-block;
}

</style>
<?php include("navbar.php") ?>
<div class="container">
  <div class="worker-profile card p-4 mt-5">
    <div class="row g-4 align-items-center">
      <div class="col-md-4 text-center">
        <img src="uploads/<?php echo htmlspecialchars($worker['profile_picture']); ?>" alt="<?php echo htmlspecialchars($worker['name']); ?>" class="worker-img">
      </div>
      <div class="col-md-8">
        <h3 class="worker-name mb-3">
          <?php echo htmlspecialchars($worker['name']); ?>
          <img src="assets/images/verified.png" alt="Verified" class="verified-icon">
        </h3>
        <ul class="list-unstyled worker-details">
          <li><strong>Email:</strong> <?php echo htmlspecialchars($worker['email']); ?></li>
          <li><strong>Phone:</strong> <a href="tel:<?php echo htmlspecialchars($worker['phone']); ?>"><?php echo htmlspecialchars($worker['phone']); ?></a></li>
          <li><strong>WhatsApp:</strong> <a href="https://wa.me/<?php echo htmlspecialchars($worker['whatsapp']); ?>" target="_blank"><?php echo htmlspecialchars($worker['whatsapp']); ?></a></li>
          <li><strong>Service:</strong> <?php echo htmlspecialchars($worker['service']); ?></li>
          <li><strong>City:</strong> <?php echo htmlspecialchars($worker['city']); ?></li>
          <li><strong>Shop Address:</strong> <?php echo htmlspecialchars($worker['shop_address']); ?></li>
          <li><strong>Charges:</strong> Rs. <?php echo htmlspecialchars($worker['charges']); ?> per hour</li>
          <li><strong>Approved At:</strong> <?php echo htmlspecialchars($worker['approved_at']); ?></li>
        </ul>
<a href="bookingpage.php?worker_id=<?php echo $worker['id']; ?>" class="btn btn-dark rounded-pill mt-3 px-4">Hire Request</a>
      </div>
    </div>
  </div>
<style>
  .reviewsec {
  margin-top: 60px;
  padding: 40px 30px;
  background: linear-gradient(135deg, #fdfdfd, #f1f1f1);
  border-radius: 20px;
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.05);
}

.reviewsec h4 {
  font-size: 1.8rem;
  font-weight: 700;
  margin-bottom: 30px;
  text-align: center;
  color: #343a40;
  position: relative;
}

.reviewsec h4::after {
  content: '';
  display: block;
  width: 80px;
  height: 3px;
  background-color: #343a40;
  margin: 10px auto 0;
  border-radius: 5px;
}

.review-card {
  background: #ffffff;
  border-radius: 15px;
  padding: 20px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
  transition: 0.3s ease;
}

.review-card:hover {
  box-shadow: 0 12px 25px rgba(0, 0, 0, 0.08);
  transform: translateY(-4px);
}

.review-card .review-header {
  display: flex;
  justify-content: space-between;
  margin-bottom: 10px;
  font-weight: 600;
  color: #495057;
}

.review-card .review-date {
  font-size: 0.875rem;
  color: #888;
}

.review-card .review-text {
  font-size: 1rem;
  color: #212529;
  line-height: 1.5;
}

</style>
<section class="reviewsec">
<?php
    $reviewQuery = "SELECT r.review_text, r.created_at, u.name AS user_name
                    FROM reviews r
                    JOIN users u ON r.user_id = u.id
                    WHERE r.worker_id = $worker_id
                    ORDER BY r.created_at DESC";
    $reviewResult = $conn->query($reviewQuery);

    if ($reviewResult->num_rows > 0) {
        echo "<h4>Customer Reviews</h4>";
        echo "<div class='row g-4'>";
        while ($review = $reviewResult->fetch_assoc()) {
            ?>
            <div class="col-md-6">
                <div class="review-card">
                    <div class="review-header">
                        <span><?= htmlspecialchars($review['user_name']) ?></span>
                        <span class="review-date"><?= date('d M Y', strtotime($review['created_at'])) ?></span>
                    </div>
                    <div class="review-text">
                        <?= nl2br(htmlspecialchars($review['review_text'])) ?>
                    </div>
                </div>
            </div>
            <?php
        }
        echo "</div>";
    } else {
        echo "<p class='text-muted text-center'>No reviews for this worker yet.</p>";
    }
?>
</section>


  
</div>

<?php include("footer.php") ?>
</body>
</html>
