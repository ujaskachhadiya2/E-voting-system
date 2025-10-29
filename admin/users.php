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

// Process user actions
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['action']) && isset($_POST['user_id']) && is_numeric($_POST['user_id'])) {
        $user_id = $_POST['user_id'];
        
        // Don't allow actions on own account
        if($user_id == $_SESSION['user_id']) {
            $error = 'You cannot modify your own account through this interface.';
        } else {
            switch($_POST['action']) {
                case 'toggle_admin':
                    if(toggleUserAdmin($user_id)) {
                        $success = 'User admin status has been updated.';
                    } else {
                        $error = 'Failed to update user admin status.';
                    }
                    break;
                
                case 'delete':
                    if(deleteUser($user_id)) {
                        $success = 'User has been deleted along with all their polls and votes.';
                    } else {
                        $error = 'Failed to delete user.';
                    }
                    break;
                
                default:
                    $error = 'Invalid action.';
            }
        }
    }
}

// Get all users
$users = getAllUsers();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - E Voting System</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            color:white;
            
        }
        
        .admin-table th, .admin-table td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        .admin-table th,tr {
            background-color:rgba(0, 0, 0, 0.75);
            
            
        }
        
       
        
        .action-buttons {
            display: flex;
            gap: 5px;
        }
        
        .action-buttons button {
            padding: 5px 10px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }
        
        .admin-toggle {
            background-color: #4CAF50;
            color: white;
        }
        
        .admin-toggle.remove {
            background-color: #ff9800;
        }
        
        .delete-btn {
            background-color: #f44336;
            color: white;
        }
        
        .confirmation-dialog {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0,0,0,0.5);
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }
        
        .confirmation-box {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            max-width: 400px;
            width: 100%;
        }
        
        .confirmation-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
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
            <h2>Manage Users</h2>
            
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
            
            <p>Total Users: <?php echo count($users); ?></p>
            
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Voter ID</th>
                        <th>Admin</th>
                        <th>Polls</th>
                        <th>Votes</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($users as $user): ?>
                        <tr c>
                            <td><?php echo $user['id']; ?></td>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['voter_id'] ?? 'Not Set'); ?></td>
                            <td><?php echo $user['is_admin'] ? 'Yes' : 'No'; ?></td>
                            <td><?php echo $user['polls_count']; ?></td>
                            <td><?php echo $user['votes_count']; ?></td>
                            <td><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <?php if($user['id'] != $_SESSION['user_id']): ?>
                                        <form method="post" action="">
                                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                            <input type="hidden" name="action" value="toggle_admin">
                                            <button type="submit" class="admin-toggle <?php echo $user['is_admin'] ? 'remove' : ''; ?>">
                                                <?php echo $user['is_admin'] ? 'Remove Admin' : 'Make Admin'; ?>
                                            </button>
                                        </form>
                                        
                                        <button class="delete-btn" onclick="confirmDelete(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['username']); ?>')">
                                            Delete
                                        </button>
                                    <?php else: ?>
                                        <em>Current User</em>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
        
        <footer>
            <p>&copy; <?php echo date('Y'); ?> E Voting System - Admin Panel</p>
        </footer>
    </div>
    
    <!-- Confirmation Dialog -->
    <div id="confirmationDialog" class="confirmation-dialog">
        <div class="confirmation-box">
            <h3>Confirm Deletion</h3>
            <p id="confirmationMessage">Are you sure you want to delete this user?</p>
            <p>This will also delete all their polls and votes.</p>
            <div class="confirmation-buttons">
                <button onclick="hideConfirmation()">Cancel</button>
                <form id="deleteForm" method="post" action="">
                    <input type="hidden" name="user_id" id="deleteUserId">
                    <input type="hidden" name="action" value="delete">
                    <button type="submit" class="delete-btn">Delete</button>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        function confirmDelete(userId, username) {
            document.getElementById('confirmationMessage').textContent = `Are you sure you want to delete ${username}?`;
            document.getElementById('deleteUserId').value = userId;
            document.getElementById('confirmationDialog').style.display = 'flex';
        }
        
        function hideConfirmation() {
            document.getElementById('confirmationDialog').style.display = 'none';
        }
    </script>
</body>
</html> 