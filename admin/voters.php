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

// Get users who have voted
$voters = getUsersVoted($poll_id);

// Get poll options for statistics
$options = getPollOptions($poll_id);
$option_votes = [];

// Initialize votes count for each option
foreach($options as $option) {
    $option_votes[$option['id']] = [
        'text' => $option['option_text'],
        'count' => 0
    ];
}

// Count votes for each option
foreach($voters as $voter) {
    foreach($options as $option) {
        if($option['option_text'] == $voter['option_text']) {
            $option_votes[$option['id']]['count']++;
            break;
        }
    }
}

// Calculate total votes
$total_votes = count($voters);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voters for <?php echo htmlspecialchars($poll['title']); ?> - Admin Dashboard</title>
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
            background-color:rgba(4, 4, 4, 0.75);
        }
        
       
        
        .stats-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .stat-card {
            flex: 1;
            min-width: 200px;
            background-color: #f5f5f5;
            border-radius: 5px;
            padding: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .stat-card h3 {
            margin-top: 0;
            color: #333;
            font-size: 16px;
        }
        
        .option-stats {
            margin-top: 20px;
        }
        
        .option-bar {
            margin-bottom: 10px;
        }
        
        .option-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        
        .progress-bar {
            height: 20px;
            background-color: #f0f0f0;
            border-radius: 10px;
            overflow: hidden;
        }
        
        .progress-fill {
            height: 100%;
            background-color: #4CAF50;
            border-radius: 10px;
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
            color:white;
        }
        
        .tab.active {
            background-color: green;
            border-bottom: 1px solid white;
            margin-bottom: -1px;
            font-weight: bold;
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
            <h2>Voters for Poll: <?php echo htmlspecialchars($poll['title']); ?></h2>
            <div class="stats-container">
            <p><a href="polls.php">← Back to Polls</a></p>
            </div>
            <div class="tabs">
                <a href="voters.php?id=<?php echo $poll_id; ?>" class="tab active">Voters</a>
                <a href="non_voters.php?id=<?php echo $poll_id; ?>" class="tab">Non-Voters</a>
            </div>

            <div class="stats-container">
            <button class="pdf-button" onclick="generatePDF()">
            <i class="fas fa-file-pdf"></i> 
            <h>Download Voters List</h8>
            </button>
            </div>
            
            <div class="poll-info">
            <div class="stats-container">
                <p>Poll: <strong><?php echo htmlspecialchars($poll['title']); ?></strong></p>
                <p>Created On: <strong><?php echo date('M d, Y', strtotime($poll['created_at'])); ?></strong></p>
                <p>Total Voters: <strong><?php echo count($voters); ?></strong></p>
            </div>
            </div>
            
            <div class="option-stats">
                <h3>Voting Statistics</h3>
                
                <?php foreach($option_votes as $option): ?>
                    <?php 
                    $percentage = ($total_votes > 0) ? round(($option['count'] / $total_votes) * 100) : 0;
                    ?>
                    <div class="option-bar">
                        <div class="option-info">
                            <span><?php echo htmlspecialchars($option['text']); ?></span>
                            <span><?php echo $option['count']; ?> votes (<?php echo $percentage; ?>%)</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?php echo $percentage; ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <?php if(empty($voters)): ?>
                <p style="text-align: center;">No users have voted on this poll yet.</p>
            <?php else: ?>
                <h3>Users Who Have Voted (<?php echo count($voters); ?>)</h3>
                
                <table class="admin-table" id="voters-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Vote</th>
                            <th>Voted At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($voters as $voter): ?>
                            <tr>
                                <td><?php echo $voter['id']; ?></td>
                                <td><?php echo htmlspecialchars($voter['username']); ?></td>
                                <td><?php echo htmlspecialchars($voter['email']); ?></td>
                                <td><?php echo htmlspecialchars($voter['option_text']); ?></td>
                                <td><?php echo date('M j, Y g:i a', strtotime($voter['voted_at'])); ?></td>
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
                title: 'Voters List - <?php echo htmlspecialchars($poll['title']); ?>',
                subject: 'Voters List Report',
                author: 'E Voting System',
                creator: 'E Voting System'
            });
            
            // Add title
            doc.setFontSize(18);
            doc.text('Voters List - <?php echo htmlspecialchars($poll['title']); ?>', 14, 20);
            
            // Add poll information
            doc.setFontSize(12);
            doc.text('Poll: <?php echo htmlspecialchars($poll['title']); ?>', 14, 30);
            doc.text('Created On: <?php echo date('M d, Y', strtotime($poll['created_at'])); ?>', 14, 37);
            doc.text('Total Voters: <?php echo count($voters); ?>', 14, 44);
            
            // Add voting statistics
            doc.setFontSize(14);
            doc.text('Voting Statistics', 14, 55);
            
            let yPos = 62;
            <?php foreach($option_votes as $option): ?>
                <?php 
                $percentage = ($total_votes > 0) ? round(($option['count'] / $total_votes) * 100) : 0;
                ?>
                doc.setFontSize(10);
                doc.text('<?php echo htmlspecialchars($option['text']); ?> - <?php echo $option['count']; ?> votes (<?php echo $percentage; ?>%)', 14, yPos);
                yPos += 7;
            <?php endforeach; ?>
            
            yPos += 10;
            
            // Add voters table
            <?php if(!empty($voters)): ?>
                doc.setFontSize(14);
                doc.text('Users Who Have Voted', 14, yPos);
                yPos += 10;
                
                // Create voters table
                const votersData = [
                    <?php foreach($voters as $voter): ?>
                        ['<?php echo $voter['id']; ?>', 
                         '<?php echo addslashes(htmlspecialchars($voter['username'])); ?>', 
                         '<?php echo addslashes(htmlspecialchars($voter['email'])); ?>', 
                         '<?php echo addslashes(htmlspecialchars($voter['option_text'])); ?>', 
                         '<?php echo date('M j, Y g:i a', strtotime($voter['voted_at'])); ?>'],
                    <?php endforeach; ?>
                ];
                
                doc.autoTable({
                    startY: yPos,
                    head: [['ID', 'Username', 'Email', 'Vote', 'Voted At']],
                    body: votersData,
                    theme: 'grid',
                    headStyles: { fillColor: [41, 128, 185], textColor: 255 },
                    styles: { overflow: 'linebreak' },
                    columnStyles: { 
                        0: { cellWidth: 15 },
                        4: { cellWidth: 40 }
                    }
                });
            <?php endif; ?>
            
            // Add footer
            const pageCount = doc.internal.getNumberOfPages();
            for (let i = 1; i <= pageCount; i++) {
                doc.setPage(i);
                doc.setFontSize(10);
                doc.text('E Voting System - Voters List Report - Page ' + i + ' of ' + pageCount, 14, doc.internal.pageSize.height - 10);
                doc.text('Generated on: <?php echo date('M d, Y'); ?>', doc.internal.pageSize.width - 65, doc.internal.pageSize.height - 10);
            }
            
            // Save PDF
            doc.save('voters-list-<?php echo $poll_id; ?>.pdf');
        }
    </script>
</body>
</html> 