<?php
session_start();

// User not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "skillbee");

// DB connection check
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];

// Agar review form submit hua hai
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['order_id'], $_POST['worker_id'], $_POST['review_text'])) {
        // Review submit block
        $order_id = (int)$_POST['order_id'];
        $worker_id = (int)$_POST['worker_id'];
        $review_text = $conn->real_escape_string($_POST['review_text']);

        // Save review in database
        $insertReview = "INSERT INTO reviews (user_id, worker_id, order_id, review_text, created_at) 
                         VALUES ('$user_id', '$worker_id', '$order_id', '$review_text', NOW())";
        $conn->query($insertReview);

        // Redirect after review submit
        header("Location: mybookings.php");
        exit;

    } elseif (isset($_POST['order_id'], $_POST['new_status'], $_POST['worker_id'])) {
        // Step 1: Status update + show review form
        $order_id = (int)$_POST['order_id'];
        $new_status = $conn->real_escape_string($_POST['new_status']);
        $worker_id = (int)$_POST['worker_id'];

        // Update order status
        $updateOrder = "UPDATE orders 
                        SET order_status = '$new_status', payment_status = 'Paid' 
                        WHERE id = $order_id AND user_id = '$user_id'";
        $conn->query($updateOrder);

        // Now show review form:
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Leave a Review</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        </head>

        <body class="bg-light">
 <style>
        body {
            background: linear-gradient(135deg, #dfe9f3, #ffffff);
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .review-card {
            background-color: #ffffff;
            border-radius: 20px;
            padding: 40px 30px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 100%;
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .review-card h4 {
            font-weight: bold;
            color: #333;
            margin-bottom: 25px;
        }

        textarea {
            resize: none;
            border-radius: 12px;
            padding: 15px;
            font-size: 16px;
            border: 1px solid #ccc;
            transition: border 0.3s ease;
        }

        textarea:focus {
            border-color: #0d6efd;
            outline: none;
            box-shadow: 0 0 5px rgba(13, 110, 253, 0.2);
        }

        .btn-primary {
            background-color: #0d6efd;
            border: none;
            padding: 10px 30px;
            font-size: 16px;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #084298;
        }

        @media (max-width: 576px) {
            .review-card {
                padding: 30px 20px;
            }

            .btn-primary {
                width: 100%;
            }
        }
    </style>
        <div class="container mt-5">
            <div class="review-card">
        <h4>Leave a Review</h4>
        <form method="post" action="review.php">
            <input type="hidden" name="order_id" value="<?= $order_id ?>">
            <input type="hidden" name="worker_id" value="<?= $worker_id ?>">
            <div class="mb-3">
                <textarea name="review_text" class="form-control" rows="5" placeholder="Write your honest review here..." required></textarea>
            </div>
            <div class="text-end">
                <button type="submit" class="btn btn-primary">Submit Review</button>
            </div>
        </form>
    </div>
        </div>
        </body>
        </html>
        <?php
        exit;
    }
}
?>
