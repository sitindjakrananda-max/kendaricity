<?php
session_start();
include '../config.php';

// Check if user is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Get stats
$tours_count = executeQuery("SELECT COUNT(*) as count FROM tours")->fetch()['count'];
$active_tours = executeQuery("SELECT COUNT(*) as count FROM tours WHERE status = 'active'")->fetch()['count'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Kendari Tour</title>
    <link rel="stylesheet" href="../cityy.css">
    <style>
        .admin-header {
            background: #2c3e50;
            color: white;
            padding: 20px 0;
        }
        
        .admin-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .admin-nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        
        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #1e5799;
            display: block;
        }
        
        .admin-menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        
        .menu-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
            text-decoration: none;
            color: #333;
            transition: transform 0.3s;
        }
        
        .menu-card:hover {
            transform: translateY(-5px);
            color: #1e5799;
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <div class="container">
            <div class="admin-nav">
                <h1>Admin Dashboard</h1>
                <div>
                    <span>Welcome, <?php echo $_SESSION['admin_username']; ?></span>
                    <a href="logout.php">Logout</a>
                </div>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="stats-container">
            <div class="stat-card">
                <span class="stat-number"><?php echo $tours_count; ?></span>
                Total Tours
            </div>
            <div class="stat-card">
                <span class="stat-number"><?php echo $active_tours; ?></span>
                Active Tours
            </div>
        </div>

        <div class="admin-menu">
            <a href="manage_tours.php" class="menu-card">
                <h3>Manage Tours</h3>
                <p>Add, edit, or delete tour destinations</p>
            </a>
            <a href="manage_islands.php" class="menu-card">
                <h3>Manage Island Info</h3>
                <p>Update island information</p>
            </a>
            <a href="../index.php" class="menu-card">
                <h3>View Website</h3>
                <p>Go to main website</p>
            </a>
        </div>
    </div>
</body>
</html>