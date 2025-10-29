<?php
session_start();
require_once 'config.php';
require_once 'functions.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E Voting System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>E Voting System</h1>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <?php if(isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                            <li><a href="admin/index.php">Admin Panel</a></li>
                        <?php endif; ?>
                        <li><a href="change_password.php">Change Password</a></li>
                        <li><a href="logout.php">Logout (<?php echo $_SESSION['username']; ?>)</a></li>
                         
                    <?php else: ?>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </header>
        
        <main>
            <h2>Available Polls</h2>
            <?php
            // Get all active polls
            $polls = getAllPolls();
            
            if(!$polls) {
                echo "<p>No polls available at the moment.</p>";
            } else {
                echo "<div class='polls-container'>";
                foreach($polls as $poll) {
                    echo "<div class='poll-card'>";
                    echo "<h3>" . htmlspecialchars($poll['title']) . "</h3>";
                    echo "<p1>" . htmlspecialchars($poll['description']) . "</p1>";
                    echo "<br>";
                    echo "<br>";
                    
                    echo "<br>";
                    echo "<p1>End date: " . htmlspecialchars($poll['end_date']) . "</p1>";
                    echo "<br>";
                    echo "<br>";
                    echo "<a href='vote.php?id=" . $poll['id'] . "' class='btn1'>Vote</a>";
                    echo "<a href='results.php?id=" . $poll['id'] . "' class='btn1'>Results</a>";
                    echo "</div>";
                }
                echo "</div>";
            }
            ?>
        </main>
        
        <footer>
            <p>&copy; <?php echo date('Y'); ?> E Voting System</p>
        </footer>
    </div>
</body>
</html> 