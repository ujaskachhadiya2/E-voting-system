<?php
session_start();
require_once 'config.php';
require_once 'functions.php';

// Check if user is logged in and is admin
if(!isset($_SESSION['user_id']) || !isAdmin()) {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';

// Process poll creation form
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $end_date = $_POST['end_date'] ?? '';
    $options = $_POST['options'] ?? [];
    
    // Validate input
    if(empty($title) || empty($description) || empty($end_date) || count(array_filter($options)) < 2) {
        $error = 'Please fill in all fields and provide at least 2 options';
    } else {
        $poll_id = createPoll($_SESSION['user_id'], $title, $description, $end_date, $options);
        
        if($poll_id) {
            $success = 'Poll created successfully! <a href="vote.php?id=' . $poll_id . '">View Poll</a>';
        } else {
            $error = 'Error creating poll. Please try again.';
        }
    }
}


$min_date = date('Y-m-d', strtotime('+1 day'));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Poll - PHP Voting System</title>
    <link rel="stylesheet" href="style.css">
<style>
      .submit-btn {
            background-color: #45a049;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 15px;
            font-size: 16px;
            font-weight: bold;
            width: 40%;
            transition: background-color 0.3s;
            display: block;
             margin:auto;
        }
        
        .submit-btn:hover {
            background-color:rgb(0, 0, 0);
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
            <h2>Create a New Poll</h2>
            
            
            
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
            
            <form method="post" action="" id="createPollForm">
                <div class="form-group">
                    <label for="title">Poll Title</label>
                    <input type="text" id="title" name="title" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="3" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="end_date">End Date</label>
                    <input type="date" id="end_date" name="end_date" min="<?php echo $min_date; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Options</label>
                    <div id="options-container">
                        <div class="option-input">
                            <input type="text" name="options[]" required>
                        </div>
                        <div class="option-input">
                            <input type="text" name="options[]" required>
                        </div>
                    </div>
                    <button type="button" id="add-option" >Add Option</button>

                     </br>
                <button type="submit"  class="submit-btn">Create Poll</button>
                </div>
            
           

            </form>
        </main>
        
        <footer>
            <p>&copy; <?php echo date('Y'); ?> PHP Voting System</p>
        </footer>
    </div>
    
    <script>
        document.getElementById('add-option').addEventListener('click', function() {
            const container = document.getElementById('options-container');
            const newOption = document.createElement('div');
            newOption.className = 'option-input';
            newOption.innerHTML = '<input type="text" name="options[]" required>';
            container.appendChild(newOption);
        });
    </script>
</body>
</html> 