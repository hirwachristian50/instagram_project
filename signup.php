<?php
include 'includes/auth_functions.php';
include 'includes/validation.php';
redirectIfLoggedIn();

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitizeInput($_POST['username']);
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $full_name = sanitizeInput($_POST['full_name']);

    // Validation
    if (!validateUsername($username)) {
        $errors[] = "Username must be at least 3 characters and contain only letters, numbers, and underscores";
    }
    
    if (!validateEmail($email)) {
        $errors[] = "Please enter a valid email address";
    }
    
    if (!validatePassword($password)) {
        $errors[] = "Password must be at least 6 characters long";
    }
    
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }
    
    if (!validateFullName($full_name)) {
        $errors[] = "Please enter your full name";
    }

    if (empty($errors)) {
        include 'config/database.php';
        $database = new Database();
        $db = $database->getConnection();

        // Check if user exists
        $query = "SELECT id FROM users WHERE username = :username OR email = :email";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $errors[] = "Username or email already exists";
        } else {
            // Insert new user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO users (username, email, password, full_name) 
                     VALUES (:username, :email, :password, :full_name)";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $hashed_password);
            $stmt->bindParam(':full_name', $full_name);

            if ($stmt->execute()) {
                $success = "Account created successfully! Please login.";
                header("refresh:2;url=login.php");
            } else {
                $errors[] = "Something went wrong. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Instagram</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <h1 style="color:black; font-style:italic;font-family: Instagram Sans">Instagram</h1>
            <p class="auth-subtitle">Sign up to see photos and videos from your friends.</p>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <?php foreach ($errors as $error): ?>
                        <p><?php echo $error; ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <input type="text" name="email" placeholder="Email" value="<?php echo $_POST['email'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <input type="text" name="full_name" placeholder="Full Name" value="<?php echo $_POST['full_name'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <input type="text" name="username" placeholder="Username" value="<?php echo $_POST['username'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <div class="form-group">
                    <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Sign Up</button>
            </form>

            <div class="auth-divider">
                <span>OR</span>
            </div>

            <a href="google_auth.php" class="btn btn-google">
                <span class="google-icon">G</span>
                Continue with Google
            </a>

            <div class="auth-links">
                <p>Have an account? <a href="login.php">Log in</a></p>
            </div>
        </div>
    </div>
</body>
</html>