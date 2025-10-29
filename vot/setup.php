<?php
// Database setup script - Run once to create database and tables

// Database configuration
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';

try {
    // Connect to MySQL without selecting a database
    $conn = new PDO("mysql:host=$db_host", $db_user, $db_pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database
    $sql = "CREATE DATABASE IF NOT EXISTS voting_system";
    $conn->exec($sql);
    echo "Database created successfully<br>";
    
    // Select the database
    $conn->exec("USE voting_system");
    
    // Create users table
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        email VARCHAR(100) NOT NULL UNIQUE,
        voter_id VARCHAR(10) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at DATETIME NOT NULL
    )";
    $conn->exec($sql);
    echo "Users table created successfully<br>";
    
    // Create polls table
    $sql = "CREATE TABLE IF NOT EXISTS polls (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        end_date DATE NOT NULL,
        created_at DATETIME NOT NULL,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    $conn->exec($sql);
    echo "Polls table created successfully<br>";
    
    // Create poll options table
    $sql = "CREATE TABLE IF NOT EXISTS poll_options (
        id INT AUTO_INCREMENT PRIMARY KEY,
        poll_id INT NOT NULL,
        option_text VARCHAR(255) NOT NULL,
        FOREIGN KEY (poll_id) REFERENCES polls(id) ON DELETE CASCADE
    )";
    $conn->exec($sql);
    echo "Poll options table created successfully<br>";
    
    // Create votes table
    $sql = "CREATE TABLE IF NOT EXISTS votes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        poll_id INT NOT NULL,
        option_id INT NOT NULL,
        voted_at DATETIME NOT NULL,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (poll_id) REFERENCES polls(id) ON DELETE CASCADE,
        FOREIGN KEY (option_id) REFERENCES poll_options(id) ON DELETE CASCADE,
        UNIQUE KEY (user_id, poll_id)
    )";
    $conn->exec($sql);
    echo "Votes table created successfully<br>";
    
    echo "<p>Database setup completed successfully! You can now <a href='index.php'>go to the homepage</a>.</p>";
    
} catch(PDOException $e) {
    die("ERROR: " . $e->getMessage());
}
?> 