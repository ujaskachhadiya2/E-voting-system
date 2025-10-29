<?php
session_start();
require_once '../config.php';
require_once '../functions.php';

// Check if user is logged in and is admin
if(!isset($_SESSION['user_id']) || !isAdmin()) {
    header('Location: ../login.php');
    exit;
}

// Check if poll ID is provided
if(!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: polls.php');
    exit;
}

$poll_id = $_GET['id'];

// Get poll details
$poll = getPoll($poll_id);

// Check if poll exists
if(!$poll) {
    header('Location: polls.php');
    exit;
}

// Get users who haven't voted
$non_voters = getUsersNotVoted($poll_id);

// Get total users count
$query = "SELECT COUNT(*) as count FROM users";
$stmt = $conn->prepare($query);
$stmt->execute();
$total_users = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Get voters count
$query = "SELECT COUNT(DISTINCT user_id) as count FROM votes WHERE poll_id = :poll_id";
$stmt = $conn->prepare($query);
$stmt->bindParam(':poll_id', $poll_id, PDO::PARAM_INT);
$stmt->execute();
$voters_count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Calculate participation rate
$participation_rate = ($total_users > 0) ? round(($voters_count / $total_users) * 100) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Non-Voters for <?php echo htmlspecialchars($poll['title']); ?> - Admin Dashboard</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>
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
            background-color:rgba(4, 4, 4, 0.74);
        }
        
        
        .stats-container {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .stat-card {
            flex: 1;
            background-color:rgb(0,0, 0, 0.90);
            border-radius: 5px;
            padding: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-card h3 {
            margin-top: 0;
            color: #333;
            font-size: 16px;
        }
        
        .stat-card .number {
            font-size: 1.8em;
            font-weight: bold;
            color: #4CAF50;
        }
        
        .stat-card .percentage {
            font-size: 1.8em;
            font-weight: bold;
        }
        
        .high-participation {
            color: #4CAF50;
        }
        
        .medium-participation {
            color: #FF9800;
        }
        
        .low-participation {
            color: #F44336;
        }
        
        .tabs {
            display: flex;
            margin-bottom: 20px;
            border-bottom: 1px solid #ddd;
        }
        
        .tab {
            padding: 10px 15px;
            cursor: pointer;
            margin-right: 5px;
            border: 1px solid #ddd;
            border-bottom: none;
            border-radius: 5px 5px 0 0;
            background-color:rgba(0, 0, 0, 0.75);
            text-decoration: none;
            color:white;
        }
        
        .tab.active {
            background-color:green;
            border-bottom: 1px solid white;
            margin-bottom: -1px;
            font-weight: bold;
        }
        d{
            padding: 10px 15px;
                    cursor: pointer;
                    margin-right: 5px;
                    border: 1px solid #ddd;
                    border-bottom: none;
                    border-radius: 5px 5px 0 0;
                    background-color:rgba(0, 0, 0, 0.75);
                    text-decoration: none;
                    color:white;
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
            <h2><?php echo $poll['title']; ?> - Non-Voters</h2>
            <div class="stats-container">
            <p><a href="polls.php">← Back to Polls</a></p>
            </div>
            <div class="tabs">
                <a href="voters.php?id=<?php echo $poll_id; ?>" class="tab">Voters</a>
                <a href="non_voters.php?id=<?php echo $poll_id; ?>" class="tab active">Non-Voters</a>
            </div>
            
         
            <div class="stats-container">
            <button class="pdf-button" onclick="generatePDF()">
            <i class="fas fa-file-pdf"></i> 
            <h>Download non-Voters List</h>
            </button>
            </div>
            
            

            
            <div class="stats-container">
                <p>Poll: <strong><?php echo htmlspecialchars($poll['title']); ?></strong></p>
                <p>Created On: <strong><?php echo date('M d, Y', strtotime($poll['created_at'])); ?></strong></p>
                <p>Total Non-Voters: <strong><?php echo count($non_voters); ?></strong></p>
                
            </div>
            
            <div class="stats-container">
                <div class="stat-card">
                    <h2>Total Users</h2>
                    
                    <div class="number"><?php echo $total_users; ?></div>
                </div>
                
                <div class="stat-card">
                    <h2>Users Who Voted</h2>
                    <div class="number"><?php echo $voters_count; ?></div>
                </div>
                
                <div class="stat-card">
                    <h4>Users Who Haven't Voted</h4>
                    <div class="number"><?php echo count($non_voters); ?></div>
                </div>
                
                <div class="stat-card">
                    <h2>Participation Rate</h2>
                    <div class="percentage <?php 
                        if($participation_rate >= 70) echo 'high-participation';
                        elseif($participation_rate >= 30) echo 'medium-participation';
                        else echo 'low-participation';
                    ?>"><?php echo $participation_rate; ?>%</div>
                </div>
            </div>
            

            
            <?php if(!empty($non_voters)): ?>
             
            <?php endif; ?>
            
            <?php if(empty($non_voters)): ?>
                
                <h1>All users have voted on this poll!</h1>
            <?php else: ?>
                <h1>The following users have not yet voted on this poll</h1>
                
                <div class="stats-container">
                <div class="tabs">
                <a href="send_notifications.php?id=<?php echo $poll_id; ?>" class="tab active">
                Send Email to Non-Voters</a>
            </div>
            </div>


                <table class="admin-table" id="non-voters-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($non_voters as $user): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo htmlspecialchars($user['username']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </main>
        
        <footer>
            <p>&copy; <?php echo date('Y'); ?> E Voting System - Admin Panel</p>
        </footer>
    </div>

    <script>
        function generatePDF() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();
            
            // Set document properties
            doc.setProperties({
                title: 'Non-Voters List - <?php echo htmlspecialchars($poll['title']); ?>',
                subject: 'Non-Voters List Report',
                author: 'E Voting System',
                creator: 'E Voting System'
            });
            
            // Add title
            doc.setFontSize(18);
            doc.text('Non-Voters List - <?php echo htmlspecialchars($poll['title']); ?>', 14, 20);
            
            // Add poll information
            doc.setFontSize(12);
            doc.text('Poll: <?php echo htmlspecialchars($poll['title']); ?>', 14, 30);
            doc.text('Created On: <?php echo date('M d, Y', strtotime($poll['created_at'])); ?>', 14, 37);
            doc.text('Total Non-Voters: <?php echo count($non_voters); ?>', 14, 44);
            
            // Add statistics
            doc.setFontSize(14);
            doc.text('Voting Statistics', 14, 55);
            
            let yPos = 62;
            doc.setFontSize(10);
            doc.text('Total Users: <?php echo $total_users; ?>', 14, yPos); yPos += 7;
            doc.text('Users Who Voted: <?php echo $voters_count; ?>', 14, yPos); yPos += 7;
            doc.text('Users Who Haven\'t Voted: <?php echo count($non_voters); ?>', 14, yPos); yPos += 7;
            doc.text('Participation Rate: <?php echo $participation_rate; ?>%', 14, yPos); yPos += 15;
            
            // Add non-voters table
            <?php if(!empty($non_voters)): ?>
                doc.setFontSize(14);
                doc.text('Users Who Haven\'t Voted', 14, yPos);
                yPos += 10;
                
                // Create non-voters table
                const nonVotersData = [
                    <?php foreach($non_voters as $user): ?>
                        ['<?php echo $user['id']; ?>', 
                         '<?php echo addslashes(htmlspecialchars($user['username'])); ?>', 
                         '<?php echo addslashes(htmlspecialchars($user['email'])); ?>'],
                    <?php endforeach; ?>
                ];
                
                doc.autoTable({
                    startY: yPos,
                    head: [['ID', 'Username', 'Email']],
                    body: nonVotersData,
                    theme: 'grid',
                    headStyles: { fillColor: [231, 76, 60], textColor: 255 },
                    styles: { overflow: 'linebreak' },
                    columnStyles: { 
                        0: { cellWidth: 15 }
                    }
                });
            <?php endif; ?>
            
            // Add footer
            const pageCount = doc.internal.getNumberOfPages();
            for (let i = 1; i <= pageCount; i++) {
                doc.setPage(i);
                doc.setFontSize(10);
                doc.text('E Voting System - Non-Voters List Report - Page ' + i + ' of ' + pageCount, 14, doc.internal.pageSize.height - 10);
                doc.text('Generated on: <?php echo date('M d, Y'); ?>', doc.internal.pageSize.width - 65, doc.internal.pageSize.height - 10);
            }
            
            // Save PDF
            doc.save('non-voters-list-<?php echo $poll_id; ?>.pdf');
        }
    </script>
</body>
</html> 