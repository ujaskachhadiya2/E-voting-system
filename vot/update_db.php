<?php
// Database update script - Run once to add voter_id field to users table

// Database configuration
require_once 'config.php';

try {
    global $conn;
    
    // Check if the voter_id column exists
    $checkColumn = $conn->query("SHOW COLUMNS FROM `users` LIKE 'voter_id'");
    
    if ($checkColumn->rowCount() == 0) {
        // Add voter_id column if it doesn't exist
        $sql = "ALTER TABLE users ADD COLUMN voter_id VARCHAR(10) DEFAULT NULL";
        $conn->exec($sql);
        echo "Added voter_id column to users table<br>";
        
        // Make it unique
        $sql = "ALTER TABLE users ADD UNIQUE (voter_id)";
        $conn->exec($sql);
        echo "Made voter_id column unique<br>";
        
        // Generate random voter IDs for existing users
        $sql = "SELECT id FROM users";
        $stmt = $conn->query($sql);
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Update existing users with random voter IDs
        foreach($users as $user) {
            // Generate a random 10-character voter ID
            $voter_id = substr(str_shuffle("0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 10);
            
            $sql = "UPDATE users SET voter_id = :voter_id WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':voter_id', $voter_id, PDO::PARAM_STR);
            $stmt->bindParam(':id', $user['id'], PDO::PARAM_INT);
            $stmt->execute();
            
            echo "Updated user ID {$user['id']} with voter ID: {$voter_id}<br>";
        }
        
        echo "<p>Database update completed successfully! You can now <a href='index.php'>go to the homepage</a>.</p>";
    } else {
        echo "voter_id column already exists in the users table.<br>";
    }
    
} catch(PDOException $e) {
    die("ERROR: " . $e->getMessage());
}
?> 