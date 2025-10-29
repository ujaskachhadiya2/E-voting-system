<?php
session_start();
require_once 'config.php';
require_once 'functions.php';

// Check if user is already logged in
if(isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$redirect = '';

// Store redirect URL if provided
if(isset($_GET['redirect'])) {
    $redirect = $_GET['redirect'];
}

// Check if this is a vote page and store the poll ID
$poll_id = null;
if(isset($_GET['poll_id'])) {
    $poll_id = $_GET['poll_id'];
}

// Process login form
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login_credential = $_POST['login_credential'] ?? '';
    $password = $_POST['password'] ?? '';
    $redirect = $_POST['redirect'] ?? '';
    $poll_id = $_POST['poll_id'] ?? null;
    $captcha_input = $_POST['captcha'] ?? '';
    
    if(empty($login_credential) || empty($password) || empty($captcha_input)) {
        $error = 'Please fill in all fields';
    } elseif(!validateCaptcha($captcha_input)) {
        $error = 'Invalid captcha code';
    } else {
        if(loginUser($login_credential, $password)) {
            // Check if user has already voted on this poll
            if($poll_id && hasUserVoted($_SESSION['user_id'], $poll_id)) {
                // Redirect to results page instead
                header('Location: results.php?id=' . $poll_id);
                exit;
            }
            
            // Redirect to the original page if set, otherwise to index
            if(!empty($redirect)) {
                header('Location: ' . $redirect);
            } else {
                header('Location: index.php');
            }
            exit;
        } else {
            $error = 'Invalid username/email or password';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E Voting System</title>
    <link rel="stylesheet" href="style.css">
    <style>
      .submit-btn {
            background-color:rgb(8, 8, 8);
            color: white;
            border: none;
            padding: 12px 200px;
            border-radius: 4px;
            cursor: pointer;
            
            font-size: 16px;
            font-weight: bold;
            width:auto;
            transition: background-color 0.3s;
            display: block;
             margin: auto;
        }
        
        .submit-btn:hover {
            background-color: #45a049;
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
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                </ul>
            </nav>
        </header>
        
        <main>
            <h2>Login</h2>
            
            <?php if(!empty($error)): ?>
            <div class="alert alert-danger">
                <?php echo $error; ?>
            </div>
            <?php endif; ?>
            
            <form method="post" action="">
                <div class="form-group">
                    <label for="login_credential">Username, Email or Voter ID</label>
                    <input type="text" id="login_credential" name="login_credential" required>
                    <small></small>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="form-group">
                    <label for="captcha">CAPTCHA</label>
                    <div class="captcha-container">
                        <iframe src="captcha.php" id="captcha-frame" title="CAPTCHA" style="width: 150px; height: 50px; border: none;"></iframe>
                        <button type="button" class="refresh-captcha" onclick="document.getElementById('captcha-frame').src='captcha.php?'+Math.random();">↻</button>
                    </div>
                    <input type="text" id="captcha" name="captcha" required placeholder="Enter the code shown above">
                    
                </div>
                
                <?php if(!empty($redirect)): ?>
                <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirect); ?>">
                <?php endif; ?>
                
                <?php if($poll_id): ?>
                <input type="hidden" name="poll_id" value="<?php echo htmlspecialchars($poll_id); ?>">
                <?php endif; ?>
                </br>
                <button type="submit" class="submit-btn" >Login</button>
            </form>
            
            <p>Don't have an account? <a href="register.php<?php echo !empty($redirect) ? '?redirect=' . urlencode($redirect) : ''; ?><?php echo $poll_id ? (!empty($redirect) ? '&' : '?') . 'poll_id=' . $poll_id : ''; ?>">Register here</a></p>
        </main>
        
        <footer>
            <p>&copy; <?php echo date('Y'); ?> E Voting System</p>
        </footer>
    </div>
</body>
</html> 