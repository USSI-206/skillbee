<?php
require '../db.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// PHPMailer Files Include
require './phpmailer/src/Exception.php';
require './phpmailer/src/PHPMailer.php';
require './phpmailer/src/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['worker_id']);
    $action = $_POST['action'];

    // Fetch data from pending_workers
    $query = mysqli_query($conn, "SELECT * FROM pending_workers WHERE id = $id");
    $worker = mysqli_fetch_assoc($query);

    if (!$worker) {
        header("Location: dashboard.php");
        exit;
    }

    if ($action === 'approve') {
        // Generate a random password
        function generateRandomPassword($length = 8) {
            $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%&*';
            return substr(str_shuffle($chars), 0, $length);
        }

        $plainPassword = generateRandomPassword(10);
        $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);

        // Insert into workers table with password
        $insert = mysqli_query($conn, "
            INSERT INTO workers (
              name, email, phone, whatsapp, service, city, cnic, home_address,
              shop_address, house_phone, charges, password, profile_picture,
              cnic_front, cnic_back, submitted_at
            ) VALUES (
              '{$worker['name']}', '{$worker['email']}', '{$worker['phone']}',
              '{$worker['whatsapp']}', '{$worker['service']}', '{$worker['city']}',
              '{$worker['cnic']}', '{$worker['home_address']}', '{$worker['shop_address']}',
              '{$worker['house_phone']}', '{$worker['charges']}', '$hashedPassword',
              '{$worker['profile_picture']}', '{$worker['cnic_front']}',
              '{$worker['cnic_back']}', '{$worker['submitted_at']}'
            )
        ");

        if ($insert) {
            // Delete from pending_workers
            mysqli_query($conn, "DELETE FROM pending_workers WHERE id = $id");

            // Send approval email with password
            $mail = new PHPMailer(true);

            try {
                // Server settings
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'kairotechdigitalagency@gmail.com';
                $mail->Password   = 'utes ylin luyr bhuj'; // App password
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                // Recipients
                $mail->setFrom('kairotechdigitalagency@gmail.com', 'Skillbee Team');
                $mail->addAddress($worker['email'], $worker['name']);

                // Email content
                $mail->isHTML(true);
                $mail->Subject = 'Congratulations! You are approved as a Worker';
                $mail->Body    = "
                    <h3>Hello {$worker['name']},</h3>
                    <p>Congratulations! Your request has been approved, and you are now added as a worker in <strong>Skillbee</strong>.</p>
                    <p>You can now login and start receiving service requests from users.</p>
                    <p><strong>Your Login Details:</strong></p>
                    <ul>
                        <li><strong>Email:</strong> {$worker['email']}</li>
                        <li><strong>Password:</strong> {$plainPassword}</li>
                    </ul>
                    <p>We recommend changing your password after your first login.</p>
                    <br>
                    <p><strong>Best regards,</strong><br>Skillbee Team</p>
                ";

                $mail->send();
            } catch (Exception $e) {
                error_log("Mailer Error: {$mail->ErrorInfo}");
            }
        }

    } elseif ($action === 'reject') {
        mysqli_query($conn, "DELETE FROM pending_workers WHERE id = $id");
    }

    header("Location: dashboard.php");
    exit;
}
