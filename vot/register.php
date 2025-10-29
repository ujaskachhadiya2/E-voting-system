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
$success = '';
$redirect = '';
$poll_id = null;

// Store redirect URL if provided
if(isset($_GET['redirect'])) {
    $redirect = $_GET['redirect'];
}

// Store poll ID if provided
if(isset($_GET['poll_id'])) {
    $poll_id = $_GET['poll_id'];
}

// Process registration form
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $redirect = $_POST['redirect'] ?? '';
    $poll_id = $_POST['poll_id'] ?? null;
    $voter_id = $_POST['voter_id'] ?? '';
    $captcha_input = $_POST['captcha'] ?? '';
    
    // Validate input
    if(empty($username) || empty($email) || empty($password) || empty($confirm_password) || empty($voter_id) || empty($captcha_input)) {
        $error = 'Please fill in all fields';
    } elseif($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif(strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long';
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format';
    } elseif(strlen($voter_id) !== 10) {
        $error = 'Voter ID card number must be 10 characters';
    } elseif(!validateCaptcha($captcha_input)) {
        $error = 'Invalid captcha code';
    } else {
        $user_id = registerUser($username, $email, $password, $voter_id);
        
        if($user_id) {
            // Build login URL with any needed parameters
            $login_url = 'login.php';
            $params = [];
            
            if(!empty($redirect)) {
                $params[] = 'redirect=' . urlencode($redirect);
            }
            
            if($poll_id) {
                $params[] = 'poll_id=' . $poll_id;
            }
            
            if(!empty($params)) {
                $login_url .= '?' . implode('&', $params);
            }
            
            $success = 'Registration successful! You can now <a href="' . $login_url . '">login</a>.';
        } else {
            $error = 'Username or email already exists';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - E Voting System</title>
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
            <h2>Register</h2>
            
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
            
            <form method="post" action="">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="voter_id">Voter ID Card Number</label>
                    <input type="text" id="voter_id" name="voter_id" maxlength="10" minlength="10" required>
                    <small>Please enter your 10-character Voter ID card number</small>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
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
                <button type="submit" class="submit-btn">Register</button>
            </form>
            
            <?php
            // Build login URL with parameters
            $login_url = 'login.php';
            $params = [];
            
            if(!empty($redirect)) {
                $params[] = 'redirect=' . urlencode($redirect);
            }
            
            if($poll_id) {
                $params[] = 'poll_id=' . $poll_id;
            }
            
            if(!empty($params)) {
                $login_url .= '?' . implode('&', $params);
            }
            ?>
            
            <p>Already have an account? <a href="<?php echo $login_url; ?>">Login here</a></p>
        </main>
        
        <footer>
            <p>&copy; <?php echo date('Y'); ?> E Voting System</p>
        </footer>
    </div>
</body>
</html> 