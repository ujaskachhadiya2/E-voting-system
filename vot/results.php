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

// Get poll results
$results = getPollResults($poll_id);

// Calculate total votes and percentage
$total_votes = 0;
foreach($results as $result) {
    $total_votes += $result['vote_count'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Results: <?php echo htmlspecialchars($poll['title']); ?> - E Voting System</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .vote-status {
            margin: 20px 0;
        }
        
        .vote-confirmation {
            background-color: #dff0d8;
            border: 1px solid #d6e9c6;
            color: #3c763d;
            border-radius: 5px;
            padding: 15px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            width: fit-content;
            display: block;
            margin: auto;

        }
        
        .vote-confirmation h3 {
            margin-top: 0;
            color: #3c763d;
            font-size: 1.2em;
        }
        
        .vote-confirmation p {
            margin-bottom: 0;
        }
        
        .vote-icon {
            width: 30px;
            height: 30px;
            margin-bottom: 5px;
            vertical-align: middle;
        }

        .stats-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 20px;
        }
        
    .results-chart {
   
    background-color: rgba(0, 0, 0, 0.75);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    color: white;
    width: 65% ;
    display: block;
    margin: auto;
    padding: 20px;
    border-radius: 8px;
}

.result-bar {
    margin-bottom: 15px;
}

.result-label {
    display: flex;
    justify-content: space-between;
    margin-bottom: 5px;
    font-weight: bold;
}

.result-progress {
    height: 25px;
    background-color: #e9ecef;
    border-radius: 4px;
    overflow: hidden;
    box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.2);
}

.result-progress-bar {
    height: 100%;
    background: linear-gradient(to right, #3498db, #2980b9);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    transition: width 0.6s ease;
    text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
}

    </style>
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
            <h2>Results: <?php echo htmlspecialchars($poll['title']); ?></h2>
            
            <div class="poll-details">
                <p><?php echo htmlspecialchars($poll['description']); ?></p>
               
                <p>End date: <?php echo htmlspecialchars($poll['end_date']); ?></p>
                
                <?php if($poll_ended): ?>
                    <p class="alert alert-danger">This poll has ended.</p>
                <?php else: ?>
                    <p class="alert alert-success">This poll is active.</p>
                <?php endif; ?>
                
                <p>Total votes: <?php echo $total_votes; ?></p>
            </div>
            
            <?php 
            // Check if user is logged in and has voted
            $userVoted = false;
            if(isset($_SESSION['user_id'])) {
                $userVoted = hasUserVoted($_SESSION['user_id'], $poll_id);
            }
            ?>
            
            <?php if($userVoted): ?>
                <div class="vote-status">
                    <div class="vote-confirmation">
                        <img src="checkmark.svg" alt="Checkmark" class="vote-icon">
                        <span>You have voted on this poll. Thank you for your participation!</span>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if(!$poll_ended && !isset($_SESSION['user_id'])): ?>
                <p>Please <a href="login.php?redirect=<?php echo urlencode('results.php?id=' . $poll_id); ?>&poll_id=<?php echo $poll_id; ?>">login</a> to vote on this poll.</p>
            <?php elseif(!$poll_ended && isset($_SESSION['user_id']) && !hasUserVoted($_SESSION['user_id'], $poll_id)): ?>
                <p>You haven't voted on this poll yet. <a href="vote.php?id=<?php echo $poll_id; ?>">Cast your vote</a>.</p>
            <?php endif; ?>
            
            <div class="results-chart">
                <?php foreach($results as $result): ?>
                    <?php 
                    $percentage = ($total_votes > 0) ? round(($result['vote_count'] / $total_votes) * 100) : 0;
                    ?>
                    <div class="result-bar">
                        <div class="result-label">
                            <span><?php echo htmlspecialchars($result['option_text']); ?></span>
                            <span><?php echo $result['vote_count']; ?> votes (<?php echo $percentage; ?>%)</span>
                        </div>
                        <div class="result-progress">
                            <div class="result-progress-bar" style="width: <?php echo $percentage; ?>%">
                                <?php echo $percentage; ?>%
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="stats-container">
            <p1>
                <a href="index.php">Back to Polls</a>
                <?php if(!$poll_ended && isset($_SESSION['user_id']) && !hasUserVoted($_SESSION['user_id'], $poll_id)): ?>
                    | <a href="vote.php?id=<?php echo $poll_id; ?>">Cast Your Vote</a>
                <?php endif; ?>
            </p1>
            </div>
        </main>
        
        <footer>
            <p>&copy; <?php echo date('Y'); ?> PHP Voting System</p>
        </footer>
    </div>
</body>
</html> 