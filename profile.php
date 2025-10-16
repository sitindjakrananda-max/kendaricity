<?php
session_start();
include '../database.php';

// Redirect jika belum login
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
    header("Location: login.php");
    exit;
}

// Get user data
$user_sql = "SELECT * FROM users WHERE id = ?";
$user_stmt = executeQuery($user_sql, [$_SESSION['user_id']]);
$user = $user_stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit;
}

// Get user favorites
$favorites_sql = "SELECT t.* FROM tours t 
                  JOIN user_favorites uf ON t.id = uf.tour_id 
                  WHERE uf.user_id = ?";
$favorites_stmt = executeQuery($favorites_sql, [$_SESSION['user_id']]);
$favorites = $favorites_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Kendari City Tour</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .profile-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .profile-header {
            background: linear-gradient(135deg, #1e5799 0%, #2989d8 100%);
            color: white;
            padding: 40px;
            border-radius: 15px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .profile-avatar {
            width: 100px;
            height: 100px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 15px;
        }
        
        .profile-content {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 30px;
        }
        
        .profile-sidebar, .profile-main {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }
        
        .info-label {
            font-weight: 600;
            color: #555;
        }
        
        .info-value {
            color: #333;
        }
        
        .favorites-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .favorite-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #1e5799;
        }
        
        .no-favorites {
            text-align: center;
            color: #666;
            padding: 40px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .profile-actions {
            margin-top: 20px;
            text-align: center;
        }
        
        .btn-logout {
            display: inline-block;
            padding: 10px 20px;
            background: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        
        .btn-logout:hover {
            background: #c82333;
            color: white;
        }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>
    
    <div class="container">
        <div class="profile-container">
            <div class="profile-header">
                <div class="profile-avatar">
                    <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                </div>
                <h1><?php echo htmlspecialchars($user['full_name'] ?: $user['username']); ?></h1>
                <p>Member since <?php echo date('F Y', strtotime($user['created_at'])); ?></p>
            </div>
            
            <div class="profile-content">
                <div class="profile-sidebar">
                    <h3>Account Information</h3>
                    <div class="info-item">
                        <span class="info-label">Username:</span>
                        <span class="info-value"><?php echo htmlspecialchars($user['username']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Email:</span>
                        <span class="info-value"><?php echo htmlspecialchars($user['email']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Phone:</span>
                        <span class="info-value"><?php echo htmlspecialchars($user['phone'] ?: 'Not set'); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Role:</span>
                        <span class="info-value"><?php echo ucfirst(str_replace('_', ' ', $user['role'])); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Status:</span>
                        <span class="info-value" style="color: <?php echo $user['status'] === 'active' ? '#28a745' : '#dc3545'; ?>">
                            <?php echo ucfirst($user['status']); ?>
                        </span>
                    </div>
                    
                    <div class="profile-actions">
                        <a href="logout.php" class="btn-logout">Logout</a>
                    </div>
                </div>
                
                <div class="profile-main">
                    <h3>My Favorite Tours</h3>
                    <?php if($favorites): ?>
                        <div class="favorites-grid">
                            <?php foreach($favorites as $favorite): ?>
                                <div class="favorite-card">
                                    <h4><?php echo htmlspecialchars($favorite['name']); ?></h4>
                                    <p><?php echo htmlspecialchars($favorite['location']); ?></p>
                                    <a href="../tour-detail.php?id=<?php echo $favorite['id']; ?>" class="tour-card-link">
                                        View Details
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="no-favorites">
                            <p>You haven't added any tours to favorites yet.</p>
                            <a href="../all-tours.php" class="see-more">Explore Tours</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <?php include '../footer.php'; ?>
</body>
</html>