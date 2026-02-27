<?php
session_start();
include("connect.php");

// Check if the user is logged in
if (!isset($_SESSION['email'])) {
    // Redirect to the login page if not logged in
    header("Location: index.php");
    exit();
}

$email = $_SESSION['email'];

// Fetch user data from the database
$sql = "SELECT firstName, lastName, email FROM users WHERE email='$email'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $firstName = $row['firstName'];
    $lastName = $row['lastName'];
    $userEmail = $row['email'];
} else {
    echo "User not found.";
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="stylee.css">
</head>
<body>
    <div class="header">
    <div class="navbar">
      <div class="logo">SKYCAST</div>
      <nav>
        <ul>
          <li><a href="homepage.php">Home</a></li>
          <li><a href="aboutt.php">About Us</a></li>
          <li><a href="profile.php">Profile</a></li>
        </ul>
      </nav>
    </div>
    </div>
    <div class="info-container">
        <h1 class="form-title">User Profile</h1>
        <div class="profile-info">
            <p><span>First Name:</span> <?php echo htmlspecialchars($firstName); ?></p>
            <p><span>Last Name:</span> <?php echo htmlspecialchars($lastName); ?></p>
            <p><span>Email:</span> <?php echo htmlspecialchars($userEmail); ?></p>
        </div>
        <a href="homepage.php" class="logout-btn">Back to Homepage</a>
    </div>
</body>
</html>