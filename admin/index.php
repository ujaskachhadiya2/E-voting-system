<?php
session_start();
require_once '../config.php';
require_once '../functions.php';

// Check if user is logged in and is admin
if(!isset($_SESSION['user_id']) || !isAdmin()) {
    header('Location: ../login.php');
    exit;
}

// Get system statistics
$stats = getSystemStats();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - E Voting System</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .admin-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .admin-card {
            flex: 1;
            min-width: 200px;
            text-align: center;
            background-color:transparent;
            border-radius: 5px;
            padding: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .admin-card h3 {
            margin-top: 0;
            color: #333;
        }
        
        .admin-card .number {
            font-size: 2em;
            font-weight: bold;
            color:rgb(0, 0, 0);
            
        }
        
        .admin-menu {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .admin-menu a {
            padding: 10px 15px;
            background-color:rgba(0, 0, 0, 0.75);
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        
        .admin-menu a:hover {
            background-color: #45a049;
        }
        
        .recent-activity {
            margin-top: 20px;
        }
        
        .activity-item {
            
            color: white;
            padding: 10px;
            border-bottom: 2px solid #ddd;
            background-color:rgba(0, 0, 0, 0.75);
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>E Voting System - Admin</h1>
            <nav>
                <ul>
                    <li><a href="../index.php">Main Site</a></li>
                    <li><a href="index.php">Dashboard</a></li>
                    <li><a href="users.php">Manage Users</a></li>
                    <li><a href="polls.php">Manage Polls</a></li>
                    <li><a href="change_password.php">Change Password</a></li>
                    <li><a href="../logout.php">Logout (<?php echo $_SESSION['username']; ?>)</a></li>
                </ul>
            </nav>
        </header>
        
        <main>
            <h2>Admin Dashboard</h2>
            
            <div class="admin-container">
                <div class="admin-card">
                    <h3>Total Users</h3>
                    <div class="number"><?php echo $stats['total_users']; ?></div>
                </div>
                
                <div class="admin-card">
                    <h3>Total Polls</h3>
                    <div class="number"><?php echo $stats['total_polls']; ?></div>
                </div>
                
                <div class="admin-card">
                    <h3>Active Polls</h3>
                    <div class="number"><?php echo $stats['active_polls']; ?></div>
                </div>
                
                <div class="admin-card">
                    <h3>Total Votes</h3>
                    <div class="number"><?php echo $stats['total_votes']; ?></div>
                </div>
            </div>
            
           
            
            <div class="admin-menu">
                
                <a href="../create_poll.php">Create New Poll</a>
                
            </div>
            
            <div class="recent-activity">
                <h3>Recent Voting Activity</h3>
                
                <?php if(empty($stats['recent_votes'])): ?>
                    <p>No recent voting activity.</p>
                <?php else: ?>
                    <?php foreach($stats['recent_votes'] as $vote): ?>
                        <div class="activity-item">
                            <div>
                                <strong><?php echo htmlspecialchars($vote['username']); ?></strong> 
                                voted on 
                                <strong><?php echo htmlspecialchars($vote['title']); ?></strong>
                                on <?php echo date('M j, Y g:i a', strtotime($vote['voted_at'])); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </main>
        
        <footer>
            <p>&copy; <?php echo date('Y'); ?> E Voting System - Admin Panel</p>
        </footer>
    </div>
</body>
</html> 