<?php
session_start();
require_once '../config.php';
require_once '../functions.php';

// Check if user is logged in and is admin
if(!isset($_SESSION['user_id']) || !isAdmin()) {
    header('Location: ../login.php');
    exit;
}

// Get poll ID from URL
$poll_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($poll_id <= 0) {
    header("Location: polls.php");
    exit();
}

// Get poll details
$poll = getPoll($poll_id);
if (!$poll) {
    header("Location: polls.php");
    exit();
}

// Get non-voters
$non_voters = getUsersNotVoted($poll_id);

// Handle form submission
$sent_count = 0;
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Custom message if provided
    $custom_message = isset($_POST['custom_message']) ? trim($_POST['custom_message']) : '';
    
    // Send notifications
    $sent_count = sendNotificationToNonVoters($poll_id, $custom_message);
    
    if ($sent_count !== false) {
        $success = "Successfully sent email notifications to $sent_count non-voters.";
    } else {
        $error = "Failed to send notifications. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Notifications - E Voting System</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .notification-form {
            max-width: 800px;
            margin: 0 auto;
            background-color: rgba(0, 0, 0, 0.75);
            padding: 20px;
            border-radius: 10px;
            color: white;
        }
        
        .message-template {
            background-color: rgba(255, 255, 255, 0.1);
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 15px;
            background-color: rgba(0, 0, 0, 0.75);
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
        }
        
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 3px;
            min-height: 150px;
            font-family: inherit;
        }
        
        .submit-btn {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 3px;
            cursor: pointer;
            margin-top: 10px;
        }
        
        .submit-btn:hover {
            background-color: #45a049;
        }
        
        .user-list {
            max-height: 300px;
            overflow-y: auto;
            margin-bottom: 20px;
        }
        
        .user-item {
            padding: 8px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
         
        .stats-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 20px;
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
            <h2>Send Notifications - <?php echo htmlspecialchars($poll['title']); ?></h2>

            <div class="stats-container">
          <p> <a href="non_voters.php?id=<?php echo $poll_id; ?>">← Back to Non-Voters List</a></p>
            </div>

            

            <?php if(!empty($error)): ?>
            <div class="alert alert-danger">
                <?php echo $error; ?>
            </div>
            <?php endif; ?>
            
            <?php if(!empty($success)): ?>
            <div class="alert alert-success">
                <?php echo $success; ?>
            </div>
            <?php endif; ?>
            
            <?php if(count($non_voters) > 0): ?>
                <div class="notification-form">
                    <h3>Send Email Notifications to Non-Voters</h3>
                    
                    <div class="user-list">
                        <h4>Users who haven't voted (<?php echo count($non_voters); ?>):</h4>
                        <?php foreach($non_voters as $user): ?>
                            <div class="user-item">
                                <?php echo htmlspecialchars($user['username']); ?> (<?php echo htmlspecialchars($user['email']); ?>)
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <form method="post" action="">
                        
                        
                        <div class="form-group">
                            <label for="custom_message">Custom Message (Optional):</label>
                            <textarea id="custom_message" name="custom_message" placeholder="Leave blank to use the default template or enter your custom message."></textarea>
                        </div>
                        
                        <button type="submit" class="submit-btn">Send Notifications to All Non-Voters</button>
                    </form>
                </div>
            <?php else: ?>
                <div class="notification-form">
                    <p>All users have already voted in this poll. There are no non-voters to notify.</p>
                </div>
            <?php endif; ?>
        </main>
        
        <footer>
            <p>&copy; <?php echo date('Y'); ?> E Voting System - Admin Panel</p>
        </footer>
    </div>
</body>
</html> 