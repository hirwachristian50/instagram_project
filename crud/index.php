<?php
include '../includes/auth_functions.php';
redirectIfNotLoggedIn();

include '../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Fetch user's posts
$query = "SELECT * FROM posts WHERE user_id = :user_id ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $_SESSION['user_id']);
$stmt->execute();
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Posts - Instagram</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="dashboard-page">
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <h2>Instagram</h2>
            </div>
            <div class="nav-links">
                <a href="../dashboard.php" class="nav-link">Home</a>
                <a href="index.php" class="nav-link">My Posts</a>
                <a href="create.php" class="btn btn-primary">Create Post</a>
                <a href="../logout.php" class="btn btn-outline">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <h1>My Posts</h1>
        
        <?php if (empty($posts)): ?>
            <div class="alert">
                <p>No posts yet. <a href="create.php">Create your first post!</a></p>
            </div>
        <?php else: ?>
            <div class="posts-grid">
                <?php foreach ($posts as $post): ?>
                    <div class="post-card">
                        <?php if ($post['image_path']): ?>
                            <img src="<?php echo $post['image_path']; ?>" alt="Post image" class="post-image">
                        <?php endif; ?>
                        <div class="post-content">
                            <p class="post-caption"><?php echo htmlspecialchars($post['caption']); ?></p>
                            <p class="post-date"><?php echo date('M j, Y g:i A', strtotime($post['created_at'])); ?></p>
                            <div class="post-actions">
                                <a href="edit.php?id=<?php echo $post['id']; ?>" class="btn btn-secondary">Edit</a>
                                <a href="delete.php?id=<?php echo $post['id']; ?>" class="btn btn-outline" 
                                   onclick="return confirm('Are you sure you want to delete this post?')">Delete</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>