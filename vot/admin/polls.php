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

// Process poll actions
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['action']) && isset($_POST['poll_id']) && is_numeric($_POST['poll_id'])) {
        $poll_id = $_POST['poll_id'];
        
        switch($_POST['action']) {
            case 'delete':
                if(deletePoll($poll_id)) {
                    $success = 'Poll has been deleted successfully.';
                } else {
                    $error = 'Failed to delete poll.';
                }
                break;
            
            default:
                $error = 'Invalid action.';
        }
    }
}

// Get all polls
$polls = getAllPollsAdmin();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Polls - E Voting System</title>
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
        
        .action-buttons button, .action-buttons a {
            padding: 5px 10px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
        }
        
        .view-btn {
            background-color: #2196F3;
            color: white;
        }
        
        .results-btn {
            background-color: #9C27B0;
            color: white;
        }
        
        .manage-btn {
            background-color: #FF9800;
            color: white;
        }
        
        .delete-btn {
            background-color: #f44336;
            color: white;
           
        }
        
        .active-poll {
            color: #4CAF50;
            font-weight: bold;
        }
        
        .inactive-poll {
            color: #f44336;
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
            cursor: pointer;

            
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
            <h2>Manage Polls</h2>
            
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
            
            <p>Total Polls: <?php echo count($polls); ?></p>
            
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Creator</th>
                        <th>Status</th>
                        <th>End Date</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($polls as $poll): ?>
                        <?php 
                        $is_active = strtotime($poll['end_date']) >= time();
                        ?>
                        <tr>
                            <td><?php echo $poll['id']; ?></td>
                            <td><?php echo htmlspecialchars($poll['title']); ?></td>
                            <td><?php echo htmlspecialchars($poll['username']); ?></td>
                            <td class="<?php echo $is_active ? 'active-poll' : 'inactive-poll'; ?>">
                                <?php echo $is_active ? 'Active' : 'Ended'; ?>
                            </td>
                            <td><?php echo date('M j, Y', strtotime($poll['end_date'])); ?></td>
                            <td><?php echo date('M j, Y', strtotime($poll['created_at'])); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="../vote.php?id=<?php echo $poll['id']; ?>" class="view-btn" target="_blank">
                                        View
                                    </a>
                                    
                                    <a href="../results.php?id=<?php echo $poll['id']; ?>" class="results-btn" target="_blank">
                                        Results
                                    </a>
                                    
                                    <a href="voters.php?id=<?php echo $poll['id']; ?>" class="manage-btn">
                                        Voters
                                    </a>
                                    
                                    <a href="non_voters.php?id=<?php echo $poll['id']; ?>" class="manage-btn">
                                        Non-Voters
                                    </a>
                                    
                                    <button class="delete-btn" onclick="confirmDelete(<?php echo $poll['id']; ?>, '<?php echo htmlspecialchars($poll['title']); ?>')">
                                        Delete
                                    </button>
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
            <p id="confirmationMessage">Are you sure you want to delete this poll?</p>
            <p>This will delete all votes associated with this poll.</p>
            <div class="confirmation-buttons">
                <button  onclick="hideConfirmation()">Cancel</button>
                <form id="deleteForm" method="post" action="">
                    <input type="hidden" name="poll_id" id="deletePollId">
                    <input type="hidden" name="action" value="delete">
                    <button type="submit" class="delete-btn">Delete</button>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        function confirmDelete(pollId, pollTitle) {
            document.getElementById('confirmationMessage').textContent = `Are you sure you want to delete "${pollTitle}"?`;
            document.getElementById('deletePollId').value = pollId;
            document.getElementById('confirmationDialog').style.display = 'flex';
        }
        
        function hideConfirmation() {
            document.getElementById('confirmationDialog').style.display = 'none';
        }
    </script>
</body>
</html> 