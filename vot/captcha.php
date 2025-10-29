<?php
session_start();
require_once 'functions.php';

// Generate a new captcha code
$captcha = generateCaptcha();

// Store the captcha in the session
$_SESSION['captcha'] = $captcha;

// Create a simple HTML-based captcha display
header('Content-Type: text/html');
?>
<!DOCTYPE html>
<html>
<head>
    <title>CAPTCHA</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            background-color: #f0f0f0;
            font-family: monospace;
        }
        .captcha-text {
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 5px;
            padding: 10px;
            background-color: #fff;
            border: 1px solid #ddd;
            color: #333;
            text-shadow: 2px 2px 3px rgba(0,0,0,0.1);
            user-select: none;
        }
    </style>
</head>
<body>
    <div class="captcha-text"><?php echo $captcha; ?></div>
</body>
</html> 