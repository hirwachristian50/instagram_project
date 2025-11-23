<?php
include 'includes/auth_functions.php';
redirectIfLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instagram Clone</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="landing-page">
    <div class="container">
        <div class="landing-content">
            <div class="brand-section">
                <h1>Instagram</h1>
                <p>Connect with friends and share your moments</p>
            </div>
            <div class="auth-buttons">
                <a href="signup.php" class="btn btn-primary">Sign Up</a>
                <a href="login.php" class="btn btn-secondary">Log In</a>
            </div>
        </div>
    </div>
</body>
</html>