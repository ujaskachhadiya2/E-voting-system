<?php
session_start();
require_once 'config.php';
require_once 'functions.php';

// Check if user is logged in and is admin
if(!isset($_SESSION['user_id']) || !isAdmin()) {
    header('Location: login.php');
    exit;
}

// Get all polls created by the admin
$polls = getUserPolls($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Created Polls - Admin - PHP Voting System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>PHP Voting System</h1>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <?php if(isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                            <li><a href="admin/index.php">Admin Panel</a></li>
                        <?php endif; ?>
                        <li><a href="logout.php">Logout (<?php echo $_SESSION['username']; ?>)</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </header>
        
        <main>
            <h2>My Created Polls</h2>
            
            <div class="admin-notice">
                <p><strong>Admin Feature:</strong> As an administrator, you can view and manage all polls you've created.</p>
            </div>
            
            <?php if(empty($polls)): ?>
                <p>You haven't created any polls yet.</p>
                <p><a href="create_poll.php" class="btn">Create a Poll</a></p>
            <?php else: ?>
                <p><a href="create_poll.php" class="btn">Create a New Poll</a></p>
                
                <div class="polls-container">
                    <?php foreach($polls as $poll): ?>
                        <div class="poll-card">
                            <h3><?php echo htmlspecialchars($poll['title']); ?></h3>
                            
                            <?php if(!empty($poll['description'])): ?>
                                <p><?php echo htmlspecialchars($poll['description']); ?></p>
                            <?php endif; ?>
                            
                            <p>End date: <?php echo htmlspecialchars($poll['end_date']); ?></p>
                            
                            <?php $poll_ended = (strtotime($poll['end_date']) < time()); ?>
                            
                            <?php if($poll_ended): ?>
                                <p class="alert alert-danger">This poll has ended.</p>
                            <?php else: ?>
                                <p class="alert alert-success">This poll is active.</p>
                            <?php endif; ?>
                            
                            <div class="poll-actions">
                                <a href="vote.php?id=<?php echo $poll['id']; ?>" class="btn">View Poll</a>
                                <a href="results.php?id=<?php echo $poll['id']; ?>" class="btn">View Results</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>
        
        <footer>
            <p>&copy; <?php echo date('Y'); ?> PHP Voting System</p>
        </footer>
    </div>
</body>
</html> 