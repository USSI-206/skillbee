<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: signin");
    exit;
}

$user_id = $_SESSION['user_id'];

// Worker data from URL
if (!isset($_GET['worker_id'])) {
    echo "Worker not selected.";
    exit;
}

$worker_id = intval($_GET['worker_id']);
$worker_query = mysqli_query($conn, "SELECT * FROM workers WHERE id = $worker_id");
if (!$worker_query || mysqli_num_rows($worker_query) == 0) {
    echo "Worker not found.";
    exit;
}
$worker = mysqli_fetch_assoc($worker_query);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $nearby = mysqli_real_escape_string($conn, $_POST['nearby_location']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    $payment_status = 'Not Paid'; // Default value

    $insert = mysqli_query($conn, "INSERT INTO booking 
        (user_id, worker_id, user_name, user_phone, user_email, user_address, user_city, user_nearby, payment_method, payment_status, created_at) 
        VALUES (
            $user_id, 
            $worker_id, 
            '$name', 
            '$phone', 
            '$email', 
            '$address', 
            '$city', 
            '$nearby', 
            '$payment_method', 
            '$payment_status', 
            NOW()
        )");

    if ($insert) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function () {
                var myModal = new bootstrap.Modal(document.getElementById('bookingSuccessModal'));
                myModal.show();
                setTimeout(function () {
                    window.location.href = 'home';
                }, 3000);
            });
        </script>";
    } else {
        echo "<p class='text-danger text-center mt-3'>Booking failed. Please try again.</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SkillBee - Booking Page</title>
<link rel="icon" type="image/png" href="assets/images/fav.png">
<link rel="stylesheet" href="css/style.css">
  <!-- Bootstrap & Font Awesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

  <!-- GSAP -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

</head>
<body>
<?php include("navbar.php"); ?>
<style>
    body {
        background-color: #121212;
        color: #f0f0f0;
        font-family: 'Segoe UI', sans-serif;
    }

    .booking-box {
        max-width: 750px;
        margin: 60px auto;
        padding: 35px;
        background: #1e1e1e;
        border-radius: 16px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
        border: 1px solid #333;
        opacity: 0;
        transform: translateY(30px);
    }

    .booking-box h2 {
        text-align: center;
        margin-bottom: 25px;
        font-weight: 600;
        font-size: 26px;
        color: #ffffff;
    }

    .booking-box .form-label {
        font-weight: 500;
        color: #bbbbbb;
    }

    .booking-box .form-control,
    .booking-box .form-select {
        background-color: #2a2a2a;
        color: #f0f0f0;
        border: 1px solid #444;
        border-radius: 10px;
        padding: 12px;
    }

    .booking-box .form-control:focus,
    .booking-box .form-select:focus {
        outline: none;
        box-shadow: 0 0 0 2px #00c896;
        border-color: #00c896;
        background-color: #2f2f2f;
    }

    .booking-box .btn-primary {
        width: 100%;
        padding: 12px;
        font-weight: 600;
        font-size: 16px;
        border-radius: 10px;
        background-color: #00c896;
        border: none;
        transition: background-color 0.3s ease;
    }

    .booking-box .btn-primary:hover {
        background-color: #00a982;
    }

    select[disabled],
    input[disabled] {
        color: #999;
        background-color: #2a2a2a;
    }
</style>

<div class="container">
    <div class="booking-box">
        <h2>Book <?php echo htmlspecialchars($worker['name']); ?></h2>
        <form method="POST">
            <div class="row">
                <div class="col-md-4">
                                <div class="mb-3">
                <label class="form-label">Worker Name</label>
                <input type="text" class="form-control" value="<?php echo htmlspecialchars($worker['name']); ?>" disabled>
            </div>

                </div>
                <div class="col-md-4">            <div class="mb-3">
                <label class="form-label">Service</label>
                <input type="text" class="form-control" value="<?php echo htmlspecialchars($worker['service']); ?>" disabled>
            </div></div>
            <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Charges</label>
                <input type="text" class="form-control" value="Rs. <?php echo htmlspecialchars($worker['charges']); ?> per hour" disabled>
            </div>

            </div>

               <div class="col-md-6">
                            <div class="mb-3">
                <label class="form-label">Your Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

               </div>
               <div class="col-md-6">
                            <div class="mb-3">
                <label class="form-label">Your Phone</label>
                <input type="text" name="phone" class="form-control" required>
            </div>

               </div>


        </div>
            <div class="mb-3">
                <label class="form-label">Your Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-control" required>
            </div>

<div class="row">
    <div class="col-md-6">
        
            <div class="mb-3">
                <label class="form-label">City</label>
                <input type="text" name="city" class="form-control" required>
            </div>
    </div>
    <div class="col-md-6">
                    <div class="mb-3">
                <label class="form-label">Nearby Location</label>
                <input type="text" name="nearby_location" class="form-control" required>
            </div>

    </div>
</div>

            <div class="mb-3">
                <label class="form-label">Select Payment Method</label>
                <select name="payment_method" class="form-select" required>
                    <option value="CAS">Cash After Service (CAS)</option>
                    <option value="easypaisa" disabled>Easypaisa (Coming Soon)</option>
                    <option value="jazzcash" disabled>Jazzcash (Coming Soon)</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Hire Request</button>
        </form>
    </div>
</div>
<style>
    /* Modal backdrop override */
    .modal-backdrop.show {
        background-color: rgba(0, 0, 0, 0.7);
    }

    /* Modal content */
    .modal-content {
        background-color: #1e1e1e;
        border: 1px solid #333;
        border-radius: 16px;
        padding: 20px;
        color: #f0f0f0;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.6);
        animation: fadeInUp 0.6s ease;
    }

    .modal-header {
        border-bottom: 1px solid #333;
        justify-content: center;
    }

    .modal-title {
        font-size: 22px;
        font-weight: 600;
        color: #00c896;
    }

    .modal-body {
        font-size: 16px;
        color: #cccccc;
        padding: 15px 20px;
    }

    @keyframes fadeInUp {
        0% {
            transform: translateY(30px);
            opacity: 0;
        }
        100% {
            transform: translateY(0);
            opacity: 1;
        }
    }
</style>

<!-- Modal -->
<div class="modal fade" id="bookingSuccessModal" tabindex="-1" aria-labelledby="bookingSuccessModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center">
      <div class="modal-header">
        <h5 class="modal-title w-100" id="bookingSuccessModalLabel">Request Sent</h5>
      </div>
      <div class="modal-body">
        Please wait, the worker will approve this request soon.
      </div>
    </div>
  </div>
</div>
<!-- GSAP CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script>
    window.addEventListener("DOMContentLoaded", () => {
        gsap.to(".booking-box", {
            duration: 1,
            y: 0,
            opacity: 1,
            ease: "power3.out"
        });

        gsap.from(".booking-box .form-control, .booking-box .form-select, .booking-box .btn-primary", {
            duration: 0.8,
            y: 20,
            opacity: 0,
            stagger: 0.1,
            delay: 0.5,
            ease: "power2.out"
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php include("footer.php"); ?>
</body>
</html>
