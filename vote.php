<?php
session_start();
require_once 'config.php';
require_once 'functions.php';

// Check if poll ID is provided
if(!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$poll_id = $_GET['id'];

// Get poll details
$poll = getPoll($poll_id);

// Check if poll exists
if(!$poll) {
    header('Location: index.php');
    exit;
}

// Check if poll has ended
$poll_ended = (strtotime($poll['end_date']) < time());

// Get poll options
$options = getPollOptions($poll_id);

$error = '';
$success = '';
$user_has_voted = false;

// Check if user is logged in and has already voted
if(isset($_SESSION['user_id'])) {
    $user_has_voted = hasUserVoted($_SESSION['user_id'], $poll_id);
}

// Process vote submission
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    if($poll_ended) {
        $error = 'This poll has ended.';
    } elseif($user_has_voted) {
        $error = 'You have already voted on this poll.';
    } elseif(!isset($_POST['option_id']) || !is_numeric($_POST['option_id'])) {
        $error = 'Please select an option.';
    } else {
        $option_id = $_POST['option_id'];
        
        // Check if option belongs to the poll
        $valid_option = false;
        foreach($options as $option) {
            if($option['id'] == $option_id) {
                $valid_option = true;
                break;
            }
        }
        
        if(!$valid_option) {
            $error = 'Invalid option selected.';
        } else {
            // Submit vote
            if(submitVote($_SESSION['user_id'], $poll_id, $option_id)) {
                $success = 'Your vote has been submitted successfully!';
                $user_has_voted = true;
                
                // We're keeping the user on the same page to show "You have voted" status
                // instead of redirecting to the results page
            } else {
                $error = 'Error submitting your vote. Please try again.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($poll['title']); ?> - E Voting System</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .vote-status {
            margin: 20px 0;
        }
        
        .vote-confirmation {
            background-color:transparent;
            border: transparent;
            color:rgb(252, 252, 252);
            border-radius: 5px;
            padding: 20px;
            text-align: center;
            
        }
        
        .vote-confirmation h3 {
            margin-top: 0;
            color:rgb(255, 255, 255);
            font-size: 1.4em;
        }
        
        .vote-confirmation p {
            margin-bottom: 0;
        }
        
        .vote-icon {
            width: 50px;
            height: 50px;
            margin-bottom: 10px;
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
            <h1>E Voting System</h1>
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
            <h2><?php echo htmlspecialchars($poll['title']); ?></h2>
            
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
            
            <div class="poll-details" style="text-align: center; font-weight:bold;">
                <p2><?php echo htmlspecialchars($poll['description']); ?></p2>
                <p2>Created by: <?php echo htmlspecialchars($poll['username']); ?></p2>
                <p2>End date: <?php echo htmlspecialchars($poll['end_date']); ?></p2>
                
                <?php if($poll_ended): ?>
                    <p class="alert alert-danger">This poll has ended.</p>
                <?php endif; ?>
            </div>
            
            <?php if(!isset($_SESSION['user_id'])): ?>
                <p>Please <a href="login.php?redirect=<?php echo urlencode('vote.php?id=' . $poll_id); ?>&poll_id=<?php echo $poll_id; ?>">login</a> to vote on this poll.</p>
            <?php elseif($user_has_voted || $poll_ended): ?>
                <?php if($user_has_voted): ?>
                    <div class="vote-status">
                        <div class="vote-confirmation">
                            <img src="checkmark.svg" alt="Checkmark" class="vote-icon">
                            <h3>Thank You for Voting!</h3>
                            <p>Your vote has been successfully recorded.</p>
                        </div>
                    </div>
                <?php endif; ?>
                <p2>
                    <a href="results.php?id=<?php echo $poll_id; ?>" class="btn">View Results</a>
                </p2>
            <?php else: ?>
                <form method="post" action="" >
                    <h3 >Cast Your Vote</h3>
                    
                    <?php foreach($options as $option): ?>
                        <div class="form-group">
                        
                                <input type="radio" name="option_id" value="<?php echo $option['id']; ?>">
                                <?php echo htmlspecialchars($option['option_text']); ?>
                            </label>
                           
                        </div>
                    <?php endforeach; ?>
                    
                    <button type="submit" class="btn">Vote</button>
                </form>
            <?php endif; ?>
            
            <div class="stats-container">
                <p1>
                <a href="index.php">Back to Polls</a>
                <?php if(!$poll_ended): ?>
                    <?php if($user_has_voted): ?>
                        | <a href="results.php?id=<?php echo $poll_id; ?>">View Detailed Results</a>
                    <?php elseif(!isset($_SESSION['user_id'])): ?>
                        | <a href="login.php?redirect=<?php echo urlencode('vote.php?id=' . $poll_id); ?>&poll_id=<?php echo $poll_id; ?>">Login to Vote</a>
                    <?php else: ?>
                        | <a href="results.php?id=<?php echo $poll_id; ?>">View Results</a>
                    <?php endif; ?>
                <?php else: ?>
                    | <a href="results.php?id=<?php echo $poll_id; ?>">View Results</a>
                <?php endif; ?>
                </div>
                </p1>
           </div>
        </main>
        
        <footer>
            <p>&copy; <?php echo date('Y'); ?> E Voting System</p>
        </footer>
    </div>
</body>
</html> 