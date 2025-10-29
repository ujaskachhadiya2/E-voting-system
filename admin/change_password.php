<?php
session_start();
require_once '../config.php';
require_once '../functions.php';

// Check if user is logged in and is admin
if(!isset($_SESSION['user_id']) || !isAdmin()) {
    header('Location: ../login.php');
    exit;
}

$error = '';
$success = '';

// Process password change
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validate input
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = "Please fill in all password fields";
    } elseif ($new_password !== $confirm_password) {
        $error = "New password and confirmation do not match";
    } elseif (strlen($new_password) < 8) {
        $error = "Password must be at least 8 characters long";
    } elseif (!preg_match('/[A-Z]/', $new_password)) {
        $error = "Password must contain at least one uppercase letter";
    } elseif (!preg_match('/[0-9]/', $new_password)) {
        $error = "Password must contain at least one number";
    } elseif (!preg_match('/[^A-Za-z0-9]/', $new_password)) {
        $error = "Password must contain at least one special character";
    } else {
        // Verify current password
        if (verifyCurrentPassword($_SESSION['user_id'], $current_password)) {
            // Update password
            if (updateUserPassword($_SESSION['user_id'], $new_password)) {
                $success = "Password updated successfully!";
            } else {
                $error = "Failed to update password. Please try again.";
            }
        } else {
            $error = "Current password is incorrect";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - E Voting System</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .password-form {
            max-width: 500px;
            margin: 0 auto;
            background-color: transparent;
            padding: 25px;
            border-radius: 8px;
            color: #333;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        @media (max-width: 600px) {
            .password-form {
                max-width: 100%;
                padding: 15px;
                margin: 0 10px;
            }
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #444;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus {
            border-color: #4CAF50;
            outline: none;
            box-shadow: 0 0 5px rgba(76, 175, 80, 0.3);
        }
        
        .form-group input.focused {
            border-color: #2196F3;
            box-shadow: 0 0 5px rgba(33, 150, 243, 0.3);
        }
        
        .password-requirements {
            margin-top: 15px;
            font-size: 0.9em;
            color: black;
            background-color: rgba(0, 0, 0, 0.05);
            padding: 10px;
            border-radius: 4px;
        }
        
        .password-requirements p {
            margin-top: 0;
            margin-bottom: 8px;
            color: black;
        }
        
        .password-requirements ul {
            padding-left: 25px;
            margin: 0;
        }
        
        .password-requirements li {
            margin-bottom: 5px;
            transition: color 0.3s;
        }
        
        .password-requirements li.valid {
            color: #4CAF50;
            font-weight: bold;
        }
        
        .password-requirements li.valid::before {
            content: "✓ ";
        }
        
        .password-strength {
            height: 6px;
            margin-top: 8px;
            background-color: #e0e0e0;
            border-radius: 3px;
            overflow: hidden;
        }
        
        .password-strength-bar {
            height: 100%;
            width: 0;
            transition: all 0.3s ease;
        }
        
        .weak { background-color: #f44336; width: 25%; }
        .medium { background-color: #ff9800; width: 50%; }
        .strong { background-color: #4CAF50; width: 100%; }
        
        .submit-btn {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 15px;
            font-size: 16px;
            font-weight: bold;
            width: 100%;
            transition: background-color 0.3s;
        }
        
        .submit-btn:hover {
            background-color: #45a049;
        }
        
        /* Alert styling */
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            text-align: center;
        }
        
        .alert-danger {
            background-color: #ffebee;
            color: #c62828;
            border: 1px solid #ef9a9a;
        }
        
        .alert-success {
            background-color: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #a5d6a7;
        }
        
        /* Make header responsive */
        @media (max-width: 768px) {
            header h1 {
                font-size: 24px;
            }
            
            nav ul {
                flex-direction: column;
                text-align: center;
            }
            
            nav ul li {
                margin-bottom: 5px;
            }
            
            h2 {
                font-size: 20px;
            }
        }
        
        .page-content {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px 0;
        }
        
        .instruction-text {
            color: black;
            margin-bottom: 20px;
            font-size: 15px;
            line-height: 1.5;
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
            <h2><i class="fas fa-key"></i> Change Password</h2>
            
            <div class="page-content">
                <?php if(!empty($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
                <?php endif; ?>
                
                <?php if(!empty($success)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                </div>
                <?php endif; ?>
                
                <div class="password-form">
                  
                    <p class="instruction-text">To change your password, enter your current password and then the new password twice for confirmation.</p>
                    
                    <form method="post" action="" id="change-password-form">
                        <div class="form-group">
                            <label for="current_password">Current Password</label>
                            <input type="password" id="current_password" name="current_password" placeholder="Enter your current password" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="new_password">New Password</label>
                            <input type="password" id="new_password" name="new_password" placeholder="Enter your new password" required>
                            <div class="password-strength">
                                <div class="password-strength-bar" id="strengthBar"></div>
                            </div>
                        </div>
                        
                        <div class="password-requirements">
                            <p>Password must meet the following requirements:</p>
                            <ul>
                                <li id="length-req">At least 8 characters in length</li>
                                <li id="uppercase-req">Contains at least one uppercase letter</li>
                                <li id="number-req">Contains at least one number</li>
                                <li id="special-req">Contains at least one special character</li>
                            </ul>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm_password">Confirm New Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm your new password" required>
                        </div>
                        
                        <button type="submit" class="submit-btn"><i class="fas fa-save"></i> Update Password</button>
                    </form>
                </div>
            </div>
        </main>
        
        <footer>
            <p>&copy; <?php echo date('Y'); ?> E Voting System - Admin Panel</p>
        </footer>
    </div>
    
    <script>
        // Password strength meter
        const newPassword = document.getElementById('new_password');
        const strengthBar = document.getElementById('strengthBar');
        const lengthReq = document.getElementById('length-req');
        const uppercaseReq = document.getElementById('uppercase-req');
        const numberReq = document.getElementById('number-req');
        const specialReq = document.getElementById('special-req');
        const confirmPassword = document.getElementById('confirm_password');
        const form = document.getElementById('change-password-form');
        
        // Add password strength indicator
        newPassword.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            
            // Check requirements and update visual feedback
            const hasLength = password.length >= 8;
            const hasUppercase = /[A-Z]/.test(password);
            const hasNumber = /[0-9]/.test(password);
            const hasSpecial = /[^A-Za-z0-9]/.test(password);
            
            // Toggle classes for requirement items
            lengthReq.classList.toggle('valid', hasLength);
            uppercaseReq.classList.toggle('valid', hasUppercase);
            numberReq.classList.toggle('valid', hasNumber);
            specialReq.classList.toggle('valid', hasSpecial);
            
            // Calculate strength
            if (hasLength) strength++;
            if (hasUppercase) strength++;
            if (hasNumber) strength++;
            if (hasSpecial) strength++;
            
            // Update strength bar
            strengthBar.className = 'password-strength-bar';
            if (strength === 0) {
                strengthBar.style.width = '0';
            } else if (strength < 2) {
                strengthBar.classList.add('weak');
            } else if (strength < 4) {
                strengthBar.classList.add('medium');
            } else {
                strengthBar.classList.add('strong');
            }
        });
        
        // Real-time password match validation
        confirmPassword.addEventListener('input', function() {
            const match = this.value === newPassword.value;
            if (this.value) {
                this.style.borderColor = match ? '#4CAF50' : '#f44336';
                this.style.backgroundColor = match ? 'rgba(76, 175, 80, 0.05)' : 'rgba(244, 67, 54, 0.05)';
            } else {
                this.style.borderColor = '';
                this.style.backgroundColor = '';
            }
        });
        
        // Add visual feedback for current password field
        document.getElementById('current_password').addEventListener('focus', function() {
            this.classList.add('focused');
        });
        
        document.getElementById('current_password').addEventListener('blur', function() {
            this.classList.remove('focused');
        });
        
        // Form submission validation
        form.addEventListener('submit', function(e) {
            if (newPassword.value !== confirmPassword.value) {
                e.preventDefault();
                
                // Create alert if not exists
                if (!document.querySelector('.password-match-alert')) {
                    const matchAlert = document.createElement('div');
                    matchAlert.className = 'alert alert-danger password-match-alert';
                    matchAlert.innerHTML = '<i class="fas fa-exclamation-circle"></i> New password and confirmation do not match';
                    form.insertBefore(matchAlert, form.firstChild);
                    
                    // Auto-remove after 5 seconds
                    setTimeout(() => {
                        if (matchAlert.parentNode) {
                            matchAlert.parentNode.removeChild(matchAlert);
                        }
                    }, 5000);
                }
                
                // Highlight the fields
                confirmPassword.style.borderColor = '#f44336';
                confirmPassword.focus();
            }
        });
        
        // Auto-disappear success message
        const successAlert = document.querySelector('.alert-success');
        if (successAlert) {
            setTimeout(() => {
                successAlert.style.opacity = '0';
                successAlert.style.transition = 'opacity 1s';
                
                setTimeout(() => {
                    if (successAlert.parentNode) {
                        successAlert.parentNode.removeChild(successAlert);
                    }
                }, 1000);
            }, 5000);
        }
    </script>
</body>
</html> 