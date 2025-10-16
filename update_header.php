<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $site_title; ?> - <?php echo $site_subtitle; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <h1><?php echo $site_title; ?></h1>
                <p class="subtitle"><?php echo $site_subtitle; ?></p>
                
                <!-- User Menu -->
                <div class="user-menu">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <div class="user-info">
                            <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                            <div class="user-dropdown">
                                <a href="auth/profile.php">My Profile</a>
                                <a href="auth/logout.php">Logout</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="auth-links">
                            <a href="auth/login.php">Login</a>
                            <a href="auth/register.php">Register</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>