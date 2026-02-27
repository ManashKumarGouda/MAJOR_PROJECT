<?php
include 'connect.php';

// 0. Check for token in URL
if (!isset($_GET['token'])) {
    die("<div style='text-align: center; padding: 50px; font-family: sans-serif; background: #282531; color: #f0f0f0;'><h2>Error!</h2><p>Password reset token is missing.</p><p><a href='index.php' style='color: #6C4F9E;'>Go to Sign In</a></p></div>");
}

$token = $_GET['token'];
$currentTime = date("Y-m-d H:i:s");

// --- FIXED: Use Prepared Statement for Token Validation (Secure and Reliable) ---
$stmt = $conn->prepare("SELECT id FROM users WHERE reset_token = ? AND token_expiry > ?");
$stmt->bind_param("ss", $token, $currentTime);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("
        <div style='text-align: center; padding: 50px; font-family: sans-serif; background: #282531; color: #f0f0f0;'>
            <h2>Error!</h2>
            <p>This password reset link is either **invalid** or has **expired**.</p>
            <p>Please return to the sign-in page and request a new link.</p>
            <p><a href='index.php' style='color: #6C4F9E;'>Go to Sign In</a></p>
        </div>
    ");
}

// Token is valid, fetch user ID
$user = $result->fetch_assoc();
$userId = $user['id'];
$message = "";
$stmt->close();

// 2. Handle New Password Submission
if (isset($_POST['setNewPassword'])) {
    $newPassword = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    if ($newPassword !== $confirmPassword) {
        $message = "<div style='color: red; margin-bottom: 15px;'>Passwords do not match.</div>";
    } else {
        // Hashing the new password using MD5 (consistent with your existing register.php)
        $hashedPassword = md5($newPassword);
        
        // --- FIXED: Use Prepared Statement for Password Update (Ensures update works) ---
        $updateStmt = $conn->prepare("UPDATE users SET password = ?, reset_token = NULL, token_expiry = NULL WHERE id = ?");
        $updateStmt->bind_param("si", $hashedPassword, $userId); // s for string (password), i for integer (id)
        
        if ($updateStmt->execute()) {
            // Check if any rows were actually updated
            if ($updateStmt->affected_rows > 0) {
                // Success
                echo "<script>alert('Your password has been successfully reset. You can now sign in with your new password.'); window.location.href='index.php';</script>";
                exit();
            } else {
                 // This handles the case where the query executes but changes 0 rows (e.g., token already cleared by previous attempt)
                 $message = "<div style='color: orange;'>Password change failed: User already updated or token cleared. Please try logging in.</div>";
            }
        } else {
            $message = "<div style='color: red;'>Error updating password: " . $updateStmt->error . "</div>";
        }
        $updateStmt->close();
    }
}

// 4. Display the New Password Form
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set New Password</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="sty.css">
</head>
<body style="display: flex; justify-content: center; align-items: center; min-height: 100vh; background-color: var(--body-bg);">
    <div class="reset-container">
        <h2>Set New Password</h2>
        <?php echo $message; ?>
        <form method="post" action="reset_password.php?token=<?php echo htmlspecialchars($token); ?>">
            <div class="input-group password-group">
                <input type="password" name="password" id="new-password" placeholder="New Password" required>
                <i class="fas fa-eye toggle-password" data-target="new-password"></i>
            </div>
            <div class="input-group password-group">
                <input type="password" name="confirm_password" id="confirm-password" placeholder="Confirm New Password" required>
                <i class="fas fa-eye toggle-password" data-target="confirm-password"></i>
            </div>
            <input type="submit" class="btn" value="Change Password" name="setNewPassword">
        </form>
        <p style="margin-top: 15px;"><a href="index.php" class="text-link">Back to Sign In</a></p>
    </div>
    <script src="scrip.js"></script>
</body>
</html>
<?php $conn->close(); ?>