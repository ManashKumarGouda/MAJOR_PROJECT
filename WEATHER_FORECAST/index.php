<?php 
// Start session if you need access to session variables later in the page load
// session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SKYCAST - Register & Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="sty.css">
</head>
<body>
    <div class="main-wrapper">
        <div class="carousel-panel">
            <header class="carousel-header">
                <h1 class="logo">SKYCAST</h1>
                <a href="#" class="back-to-website">Back to website →</a>
            </header>

            <div class="slideshow-container">
                <div class="mySlides fade">
                    <img src="img1.jpg" alt="Carousel Image 1">
                </div>
                <div class="mySlides fade">
                    <img src="img2.webp" alt="Carousel Image 2">
                </div>
                <div class="mySlides fade">
                    <img src="img3.jpg" alt="Carousel Image 3">
                </div>
            </div>
            
            <p class="carousel-caption">Capturing Moments, Creating Memories</p>
            
            <div class="dots-container">
                <span class="dot"></span> 
                <span class="dot"></span> 
                <span class="dot"></span> 
            </div>
        </div>

        <div class="form-panel">
            <div class="container" id="signup" style="display:none;">
                <h2 class="form-title">Create an account</h2>
                <div class="existing-account">
                    Already have an account? <button id="signInButton" class="text-link">Log in</button>
                </div>
                <form method="post" action="register.php">
                    <div class="input-row">
                        <div class="input-group half-width">
                            <input type="text" name="fName" id="fName" placeholder="First Name" required>
                        </div>
                        <div class="input-group half-width">
                            <input type="text" name="lName" id="lName" placeholder="Last Name" required>
                        </div>
                    </div>
                    
                    <div class="input-group">
                        <input type="email" name="email" id="email-up" placeholder="Email" required>
                    </div>
                    
                    <div class="input-group password-group">
                        <input type="password" name="password" id="password-up" placeholder="Enter your password" required>
                        <i class="fas fa-eye toggle-password" data-target="password-up"></i>
                    </div>
                    
                    <div class="terms-group">
                         <input type="checkbox" id="terms" required>
                         <label for="terms" class="terms-label">I agree to the Terms & Conditions</label>
                    </div>
                    <input type="submit" class="btn" value="Create account" name="signUp">
                </form>
                
                </div>

            <div class="container" id="signIn" style="display:block;"> <h2 class="form-title">Welcome Back!</h2>
                 <div class="existing-account">
                    Don't have an account? <button id="signUpButton" class="text-link">Sign up</button>
                </div>
                <form method="post" action="register.php">
                    <div class="input-group">
                        <input type="email" name="email" id="email-in" placeholder="Email" required>
                    </div>
                    
                    <div class="input-group password-group">
                        <input type="password" name="password" id="password-in" placeholder="Enter your password" required>
                        <i class="fas fa-eye toggle-password" data-target="password-in"></i>
                    </div>
                    
                    <p class="recover">
                        <a href="#" id="recoverPasswordLink">Recover Password</a>
                    </p>
                    <input type="submit" class="btn" value="Sign In" name="signIn">
                </form>
                </div>
            
            <div class="container-modal" id="forgotPasswordModal" style="display:none;">
                <div class="form-modal-content">
                    <button class="close-btn" id="closeForgotModal">&times;</button>
                    <h2 class="form-title">Password Recovery</h2>
                    <p class="form-instruction">Enter your email address and we'll send you a link to reset your password.</p>
                    <form action="forgot_password.php" method="POST">
                        <div class="input-group">
                            <input type="email" name="email" placeholder="Enter your email" required>
                        </div>
                        <input type="submit" class="btn" value="Send Reset Link" name="forgotPassword">
                    </form>
                </div>
            </div>
            </div>
    </div>
    <script src="scri.js"></script>
</body>
</html>