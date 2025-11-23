<?php
include 'includes/auth_functions.php';
redirectIfNotLoggedIn();

// Get user data for profile
include 'config/database.php';
$database = new Database();
$db = $database->getConnection();

$query = "SELECT profile_picture, created_at FROM users WHERE id = :user_id";
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $_SESSION['user_id']);
$stmt->execute();
$user_data = $stmt->fetch(PDO::FETCH_ASSOC);

// Get user's posts count
$query = "SELECT COUNT(*) as post_count FROM posts WHERE user_id = :user_id";
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $_SESSION['user_id']);
$stmt->execute();
$post_count = $stmt->fetch(PDO::FETCH_ASSOC)['post_count'];

// Get sample posts (in real app, these would be from followed users)
$query = "SELECT p.*, u.username, u.profile_picture 
          FROM posts p 
          JOIN users u ON p.user_id = u.id 
          ORDER BY p.created_at DESC 
          LIMIT 6";
$stmt = $db->prepare($query);
$stmt->execute();
$sample_posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instagram</title>
    <link rel="stylesheet" href="assets/css/instagram-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="instagram-dashboard">
    
    <!-- Navigation Header -->
    <nav class="instagram-nav">
        <div class="nav-container">
            <div class="nav-brand">
                <h1>
                    <i class="fab fa-instagram"></i>
                    Instagram
                </h1>
            </div>
            
            <div class="nav-search">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search">
                </div>
            </div>
            
            <div class="nav-icons">
                <a href="dashboard.php" class="nav-icon">
                    <i class="fas fa-home"></i>
                </a>
                <a href="#" class="nav-icon">
                    <i class="fas fa-paper-plane"></i>
                </a>
                <a href="crud/create.php" class="nav-icon">
                    <i class="fas fa-plus-square"></i>
                </a>
                <a href="#" class="nav-icon">
                    <i class="fas fa-compass"></i>
                </a>
                <a href="#" class="nav-icon">
                    <i class="fas fa-heart"></i>
                </a>
                <div class="user-avatar nav-icon">
                    <img src="assets/images/<?php echo $user_data['profile_picture'] ?? 'image2.jpg'; ?>" 
                         alt="Profile" 
                         onerror="this.src='thumbnail.png'">
                    <div class="dropdown-menu">
                        <a href="crud/index.php">
                            <i class="fas fa-user"></i>
                            Profile
                        </a>
                        <a href="#">
                            <i class="fas fa-bookmark"></i>
                            Saved
                        </a>
                        <a href="#">
                            <i class="fas fa-cog"></i>
                            Settings
                        </a>
                        <a href="logout.php">
                            <i class="fas fa-sign-out-alt"></i>
                            Log Out
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <div class="content-container">
            <!-- Feed Section -->
            <div class="feed-section">
                <!-- Stories -->
                <div class="stories-container">
                    <div class="stories">
                        <div class="story your-story">
                            <div class="story-avatar">
                                <img src="assets/images/<?php echo $user_data['profile_picture'] ?? 'default-avatar.jpg'; ?>" 
                                     alt="Your story"
                                     onerror="this.src='image2.jpg'">
                                <div class="add-story">+</div>
                            </div>
                            <span>Your story</span>
                        </div>
                        
                        <!-- Sample Stories -->
                        <div class="story">
                            <div class="story-avatar">
                                <img src="thumbnail.png" alt="Story 1">
                            </div>
                            <span>jessica_22</span>
                        </div>
                        <div class="story">
                            <div class="story-avatar">
                                <img src="thumbnail.png" alt="Story 2">
                            </div>
                            <span>mike_tyson</span>
                        </div>
                        <div class="story">
                            <div class="story-avatar">
                                <img src="thumbnail.png" alt="Story 3">
                            </div>
                            <span>sarah_j</span>
                        </div>
                        <div class="story">
                            <div class="story-avatar">
                                <img src="thumbnail.png" alt="Story 4">
                            </div>
                            <span>david_m</span>
                        </div>
                    </div>
                </div>

                <!-- Posts Feed -->
                <div class="posts-feed">
                    <?php if (!empty($sample_posts)): ?>
                        <?php foreach ($sample_posts as $post): ?>
                            <div class="post-card">
                                <div class="post-header">
                                    <div class="post-user">
                                        <img src="assets/images/<?php echo $post['profile_picture'] ?? 'thumbnail.png'; ?>" 
                                             alt="<?php echo htmlspecialchars($post['username']); ?>"
                                             onerror="this.src='thumbnail.png'">
                                        <span><?php echo htmlspecialchars($post['username']); ?></span>
                                    </div>
                                    <button class="post-options">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                </div>
                                
                                <div class="post-image">
                                    <?php if ($post['image_path']): ?>
                                        <img src="<?php echo $post['image_path']; ?>" alt="Post image">
                                    <?php else: ?>
                                        <div class="no-image-placeholder">
                                            <i class="fas fa-image"></i>
                                            <p>No image available</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="post-actions">
                                    <button class="action-btn">
                                        <i class="far fa-heart"></i>
                                    </button>
                                    <button class="action-btn">
                                        <i class="far fa-comment"></i>
                                    </button>
                                    <button class="action-btn">
                                        <i class="far fa-paper-plane"></i>
                                    </button>
                                    <button class="action-btn save-btn">
                                        <i class="far fa-bookmark"></i>
                                    </button>
                                </div>
                                
                                <div class="post-likes">
                                    <strong>1,234 likes</strong>
                                </div>
                                
                                <div class="post-caption">
                                    <strong><?php echo htmlspecialchars($post['username']); ?></strong>
                                    <?php echo htmlspecialchars($post['caption'] ?? 'Beautiful day!'); ?>
                                </div>
                                
                                <div class="post-comments">
                                    <span class="view-comments">View all 42 comments</span>
                                    <div class="comment">
                                        <strong>user123</strong> Amazing shot! 👏
                                    </div>
                                    <div class="add-comment">
                                        <input type="text" placeholder="Add a comment...">
                                        <button class="post-comment-btn">Post</button>
                                    </div>
                                </div>
                                
                                <div class="post-time">
                                    <?php 
                                    $post_time = strtotime($post['created_at']);
                                    $time_ago = time() - $post_time;
                                    if ($time_ago < 3600) {
                                        echo floor($time_ago / 60) . ' MINUTES AGO';
                                    } elseif ($time_ago < 86400) {
                                        echo floor($time_ago / 3600) . ' HOURS AGO';
                                    } else {
                                        echo floor($time_ago / 86400) . ' DAYS AGO';
                                    }
                                    ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="no-posts">
                            <i class="fas fa-images"></i>
                            <h3>No Posts Yet</h3>
                            <p>When people you follow share photos and videos, they'll appear here.</p>
                            <a href="crud/create.php" class="btn btn-primary">Share Your First Post</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Profile Card -->
                <div class="profile-card">
                    <div class="profile-header">
                        <img src="assets/images/<?php echo $user_data['profile_picture'] ?? 'thumbnail.png'; ?>" 
                             alt="<?php echo $_SESSION['full_name']; ?>"
                             onerror="this.src='thumbnail.png'">
                        <div class="profile-info">
                            <strong><?php echo $_SESSION['username']; ?></strong>
                            <span><?php echo $_SESSION['full_name']; ?></span>
                        </div>
                    </div>
                    <a href="crud/index.php" class="switch-btn">Switch</a>
                </div>

                <!-- Suggestions -->
                <div class="suggestions-section">
                    <div class="suggestions-header">
                        <span>Suggestions For You</span>
                        <a href="#" class="see-all">See All</a>
                    </div>
                    
                    <div class="suggestion">
                        <div class="suggestion-user">
                            <img src="thumbnail.png" alt="Suggested user">
                            <div class="suggestion-info">
                                <strong>emma_watson</strong>
                                <span>Suggested for you</span>
                            </div>
                        </div>
                        <button class="follow-btn">Follow</button>
                    </div>
                    
                    <div class="suggestion">
                        <div class="suggestion-user">
                            <img src="thumbnail.png" alt="Suggested user">
                            <div class="suggestion-info">
                                <strong>john_doe</strong>
                                <span>Followed by user123</span>
                            </div>
                        </div>
                        <button class="follow-btn">Follow</button>
                    </div>
                    
                    <div class="suggestion">
                        <div class="suggestion-user">
                            <img src="thumbnail.png" alt="Suggested user">
                            <div class="suggestion-info">
                                <strong>lisa_ray</strong>
                                <span>New to Instagram</span>
                            </div>
                        </div>
                        <button class="follow-btn">Follow</button>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="quick-stats-card">
                    <h4>Your Activity</h4>
                    <div class="stats">
                        <div class="stat-item">
                            <strong><?php echo $post_count; ?></strong>
                            <span>Posts</span>
                        </div>
                        <div class="stat-item">
                            <strong>245</strong>
                            <span>Followers</span>
                        </div>
                        <div class="stat-item">
                            <strong>156</strong>
                            <span>Following</span>
                        </div>
                    </div>
                </div>

                <!-- Footer Links -->
                <div class="sidebar-footer">
                    <div class="footer-links">
                        <a href="#">About</a> • 
                        <a href="#">Help</a> • 
                        <a href="#">Press</a> • 
                        <a href="#">API</a> • 
                        <a href="#">Jobs</a> • 
                        <a href="#">Privacy</a> • 
                        <a href="#">Terms</a>
                    </div>
                    <div class="copyright">
                        © 2024 INSTAGRAM FROM META
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Mobile Navigation -->
    <nav class="mobile-nav">
        <a href="dashboard.php" class="mobile-nav-item active">
            <i class="fas fa-home"></i>
        </a>
        <a href="#" class="mobile-nav-item">
            <i class="fas fa-search"></i>
        </a>
        <a href="crud/create.php" class="mobile-nav-item">
            <i class="fas fa-plus-square"></i>
        </a>
        <a href="#" class="mobile-nav-item">
            <i class="far fa-heart"></i>
        </a>
        <a href="crud/index.php" class="mobile-nav-item">
            <img src="assets/images/<?php echo $user_data['profile_picture'] ?? 'thumbnail.png'; ?>" 
                 alt="Profile"
                 onerror="this.src='thumbnail.png'">
        </a>
    </nav>

    <script>
        // Dropdown menu functionality
        document.querySelector('.user-avatar').addEventListener('click', function(e) {
            e.stopPropagation();
            this.querySelector('.dropdown-menu').classList.toggle('show');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function() {
            document.querySelectorAll('.dropdown-menu').forEach(menu => {
                menu.classList.remove('show');
            });
        });

        // Like button functionality
        document.querySelectorAll('.action-btn .fa-heart').forEach(heart => {
            heart.addEventListener('click', function() {
                this.classList.toggle('far');
                this.classList.toggle('fas');
                this.classList.toggle('liked');
            });
        });
    </script>
</body>
</html>

<!-- <style>
    body{
    background-color: black;
}
</style> -->