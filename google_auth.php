<?php
include 'includes/auth_functions.php';
redirectIfLoggedIn();

// Simulate Google OAuth callback
if (isset($_GET['code'])) {
    // Mock Google user data
    $google_user = [
        'id' => 'google_' . uniqid(),
        'email' => 'user@gmail.com',
        'name' => 'Google User',
        'given_name' => 'Google',
        'family_name' => 'User'
    ];

    include 'config/database.php';
    $database = new Database();
    $db = $database->getConnection();

    // Check if user exists with this Google ID
    $query = "SELECT id, username FROM users WHERE google_id = :google_id OR email = :email";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':google_id', $google_user['id']);
    $stmt->bindParam(':email', $google_user['email']);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['full_name'] = $google_user['name'];
    } else {
        // Create new user with Google data
        $username = strtolower($google_user['given_name']) . '_' . uniqid();
        $query = "INSERT INTO users (username, email, full_name, google_id) 
                 VALUES (:username, :email, :full_name, :google_id)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $google_user['email']);
        $stmt->bindParam(':full_name', $google_user['name']);
        $stmt->bindParam(':google_id', $google_user['id']);

        if ($stmt->execute()) {
            $_SESSION['user_id'] = $db->lastInsertId();
            $_SESSION['username'] = $username;
            $_SESSION['full_name'] = $google_user['name'];
        }
    }

    header("Location: dashboard.php");
    exit();
} else {
    // Redirect to mock Google OAuth
    header("Location: google_auth.php?code=" . uniqid());
    exit();
}
?>