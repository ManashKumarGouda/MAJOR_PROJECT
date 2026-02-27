<?php
session_start();
include 'connect.php'; // Make sure this path is correct relative to forgot_password.php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    // 1. Check if the email exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // User found
        $user = $result->fetch_assoc();

        // 2. Generate a unique token
        $token = bin2hex(random_bytes(32)); // Generates a 64-character hex string

        // 3. Set token expiry (e.g., 1 hour from now)
        $expiry = date("Y-m-d H:i:s", time() + 3600); // Current time + 1 hour

        // 4. Store the token and expiry in the database
        $updateStmt = $conn->prepare("UPDATE users SET reset_token = ?, token_expiry = ? WHERE email = ?");
        $updateStmt->bind_param("sss", $token, $expiry, $email);
        $updateStmt->execute();

        if ($updateStmt->affected_rows > 0) {
            // 5. Construct the reset link
            // --- THIS IS THE CORRECTED LINE ---
            $resetLink = "http://localhost/sky/reset_password.php?token=" . $token;
            // ---------------------------------

            // 6. Send the email (using PHPMailer as per your files)
            require 'PHPMailer/src/PHPMailer.php';
            require 'PHPMailer/src/SMTP.php';
            require 'PHPMailer/src/Exception.php';

            $mail = new PHPMailer\PHPMailer\PHPMailer();
            try {
                //Server settings
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com'; // Specify main and backup SMTP servers
                $mail->SMTPAuth   = true;
                $mail->Username   = 'skycast1000@gmail.com';   // SMTP username
                $mail->Password   = 'xack xivl qose rjez';      // SMTP app password
                $mail->SMTPSecure = 'tls'; // Enable TLS encryption, `ssl` also accepted
                $mail->Port       = 587;   // TCP port to connect to

                //Recipients
                $mail->setFrom('skycast1000@gmail.com', 'SKYCAST Support');
                $mail->addAddress($email);     // Add a recipient

                //Content
                $mail->isHTML(true);                                  // Set email format to HTML
                $mail->Subject = 'Password Reset Request';
                $mail->Body    = 'Hello,<br><br>You have requested a password reset. Please click on the following link to reset your password: <a href="' . $resetLink . '">' . $resetLink . '</a><br><br>This link will expire in 1 hour.<br><br>If you did not request a password reset, please ignore this email.';
                $mail->AltBody = 'Hello, You have requested a password reset. Please copy and paste the following link into your browser: ' . $resetLink . ' This link will expire in 1 hour. If you did not request a password reset, please ignore this email.';

                $mail->send();
                $_SESSION['message'] = "A password reset link has been sent to your email address.";
                header("Location: index.php"); // Redirect back to login or a success page
                exit();
            } catch (Exception $e) {
                $_SESSION['error'] = "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                header("Location: forgot_password.php"); // Redirect back to forgot password page
                exit();
            }
        } else {
            $_SESSION['error'] = "Failed to update reset token. Please try again.";
            header("Location: forgot_password.php");
            exit();
        }
    } else {
        $_SESSION['error'] = "No user found with that email address.";
        header("Location: forgot_password.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="style.css"> <script src="script.js"></script> </head>
<body>
    <div class="container">
        <h2>Forgot Password</h2>
        <?php
        if (isset($_SESSION['message'])) {
            echo '<div class="alert success">' . $_SESSION['message'] . '</div>';
            unset($_SESSION['message']);
        }
        if (isset($_SESSION['error'])) {
            echo '<div class="alert error">' . $_SESSION['error'] . '</div>';
            unset($_SESSION['error']);
        }
        ?>
        <form action="forgot_password.php" method="POST">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <button type="submit">Reset Password</button>
        </form>
        <p>Remember your password? <a href="index.php">Log In</a></p>
    </div>
</body>
</html>