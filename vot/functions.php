<?php
// Get all active polls
function getAllPolls() {
    global $conn;
    $query = "SELECT p.*, u.username 
              FROM polls p 
              JOIN users u ON p.user_id = u.id 
              WHERE p.end_date >= CURDATE() 
              ORDER BY p.created_at DESC";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get a specific poll by ID
function getPoll($poll_id) {
    global $conn;
    $query = "SELECT p.*, u.username 
              FROM polls p 
              JOIN users u ON p.user_id = u.id 
              WHERE p.id = :poll_id";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':poll_id', $poll_id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get options for a specific poll
function getPollOptions($poll_id) {
    global $conn;
    $query = "SELECT * FROM poll_options WHERE poll_id = :poll_id";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':poll_id', $poll_id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Create a new poll
function createPoll($user_id, $title, $description, $end_date, $options) {
    global $conn;
    try {
        $conn->beginTransaction();
        
        // Insert poll
        $query = "INSERT INTO polls (user_id, title, description, end_date, created_at) 
                  VALUES (:user_id, :title, :description, :end_date, NOW())";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindParam(':title', $title, PDO::PARAM_STR);
        $stmt->bindParam(':description', $description, PDO::PARAM_STR);
        $stmt->bindParam(':end_date', $end_date, PDO::PARAM_STR);
        $stmt->execute();
        
        $poll_id = $conn->lastInsertId();
        
        // Insert options
        foreach($options as $option) {
            if(!empty($option)) {
                $query = "INSERT INTO poll_options (poll_id, option_text) 
                          VALUES (:poll_id, :option_text)";
                $stmt = $conn->prepare($query);
                $stmt->bindParam(':poll_id', $poll_id, PDO::PARAM_INT);
                $stmt->bindParam(':option_text', $option, PDO::PARAM_STR);
                $stmt->execute();
            }
        }
        
        $conn->commit();
        return $poll_id;
    } catch(Exception $e) {
        $conn->rollBack();
        return false;
    }
}

// Submit a vote
function submitVote($user_id, $poll_id, $option_id) {
    global $conn;
    try {
        // Check if user has already voted
        $query = "SELECT * FROM votes WHERE user_id = :user_id AND poll_id = :poll_id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindParam(':poll_id', $poll_id, PDO::PARAM_INT);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            return false; // User has already voted
        }
        
        // Insert vote
        $query = "INSERT INTO votes (user_id, poll_id, option_id, voted_at) 
                  VALUES (:user_id, :poll_id, :option_id, NOW())";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindParam(':poll_id', $poll_id, PDO::PARAM_INT);
        $stmt->bindParam(':option_id', $option_id, PDO::PARAM_INT);
        $stmt->execute();
        
        return true;
    } catch(Exception $e) {
        return false;
    }
}

// Get poll results
function getPollResults($poll_id) {
    global $conn;
    $query = "SELECT po.id, po.option_text, COUNT(v.id) as vote_count 
              FROM poll_options po 
              LEFT JOIN votes v ON po.id = v.option_id AND v.poll_id = po.poll_id 
              WHERE po.poll_id = :poll_id 
              GROUP BY po.id 
              ORDER BY vote_count DESC";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':poll_id', $poll_id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get polls created by a user
function getUserPolls($user_id) {
    global $conn;
    $query = "SELECT * FROM polls WHERE user_id = :user_id ORDER BY created_at DESC";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// User registration
function registerUser($username, $email, $password, $voter_id) {
    global $conn;
    try {
        // Check if username, email or voter_id already exists
        $query = "SELECT * FROM users WHERE username = :username OR email = :email OR voter_id = :voter_id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':voter_id', $voter_id, PDO::PARAM_STR);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            return false; // Username, email or voter_id already exists
        }
        
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert user
        $query = "INSERT INTO users (username, email, voter_id, password, created_at) 
                  VALUES (:username, :email, :voter_id, :password, NOW())";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':voter_id', $voter_id, PDO::PARAM_STR);
        $stmt->bindParam(':password', $hashed_password, PDO::PARAM_STR);
        $stmt->execute();
        
        return $conn->lastInsertId();
    } catch(Exception $e) {
        return false;
    }
}

// User login
function loginUser($login_credential, $password) {
    global $conn;
    try {
        $query = "SELECT * FROM users WHERE username = :credential OR email = :credential OR voter_id = :credential";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':credential', $login_credential, PDO::PARAM_STR);
        $stmt->execute();
        
        if($stmt->rowCount() == 0) {
            return false; // User not found
        }
        
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if(password_verify($password, $user['password'])) {
            // Password is correct, create session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['is_admin'] = $user['is_admin'] ?? 0;
            $_SESSION['role'] = $user['is_admin'] ? 'admin' : 'voter';
            return true;
        } else {
            return false; // Incorrect password
        }
    } catch(Exception $e) {
        return false;
    }
}

// Check if user has already voted on a poll
function hasUserVoted($user_id, $poll_id) {
    global $conn;
    $query = "SELECT * FROM votes WHERE user_id = :user_id AND poll_id = :poll_id";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->bindParam(':poll_id', $poll_id, PDO::PARAM_INT);
    $stmt->execute();
    return ($stmt->rowCount() > 0);
}

// ADMIN FUNCTIONS

// Check if user is admin
function isAdmin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
}

// Get all polls for admin (including inactive)
function getAllPollsAdmin() {
    global $conn;
    $query = "SELECT p.*, u.username 
              FROM polls p 
              JOIN users u ON p.user_id = u.id 
              ORDER BY p.created_at DESC";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get all users for admin
function getAllUsers() {
    global $conn;
    $query = "SELECT id, username, email, voter_id, is_admin, created_at, 
              (SELECT COUNT(*) FROM polls WHERE user_id = users.id) as polls_count,
              (SELECT COUNT(*) FROM votes WHERE user_id = users.id) as votes_count 
              FROM users 
              ORDER BY created_at DESC";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Delete a poll
function deletePoll($poll_id) {
    global $conn;
    try {
        $conn->beginTransaction();
        
        // Delete votes associated with the poll
        $query = "DELETE FROM votes WHERE poll_id = :poll_id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':poll_id', $poll_id, PDO::PARAM_INT);
        $stmt->execute();
        
        // Delete poll options
        $query = "DELETE FROM poll_options WHERE poll_id = :poll_id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':poll_id', $poll_id, PDO::PARAM_INT);
        $stmt->execute();
        
        // Delete the poll
        $query = "DELETE FROM polls WHERE id = :poll_id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':poll_id', $poll_id, PDO::PARAM_INT);
        $stmt->execute();
        
        $conn->commit();
        return true;
    } catch(Exception $e) {
        $conn->rollBack();
        return false;
    }
}

// Toggle user admin status
function toggleUserAdmin($user_id) {
    global $conn;
    try {
        // First check current status
        $query = "SELECT is_admin FROM users WHERE id = :user_id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if(!$user) {
            return false;
        }
        
        // Toggle status
        $new_status = $user['is_admin'] ? 0 : 1;
        
        $query = "UPDATE users SET is_admin = :is_admin WHERE id = :user_id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':is_admin', $new_status, PDO::PARAM_INT);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        
        return true;
    } catch(Exception $e) {
        return false;
    }
}

// Delete a user and all their polls
function deleteUser($user_id) {
    global $conn;
    try {
        $conn->beginTransaction();
        
        // Get all polls by this user
        $query = "SELECT id FROM polls WHERE user_id = :user_id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        $polls = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Delete each poll
        foreach($polls as $poll) {
            // Delete votes for this poll
            $query = "DELETE FROM votes WHERE poll_id = :poll_id";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':poll_id', $poll['id'], PDO::PARAM_INT);
            $stmt->execute();
            
            // Delete options for this poll
            $query = "DELETE FROM poll_options WHERE poll_id = :poll_id";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':poll_id', $poll['id'], PDO::PARAM_INT);
            $stmt->execute();
        }
        
        // Delete all polls by this user
        $query = "DELETE FROM polls WHERE user_id = :user_id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        
        // Delete all votes by this user
        $query = "DELETE FROM votes WHERE user_id = :user_id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        
        // Delete the user
        $query = "DELETE FROM users WHERE id = :user_id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        
        $conn->commit();
        return true;
    } catch(Exception $e) {
        $conn->rollBack();
        return false;
    }
}

// Get system statistics
function getSystemStats() {
    global $conn;
    $stats = [];
    
    // Total users
    $query = "SELECT COUNT(*) as count FROM users";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $stats['total_users'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    // Total polls
    $query = "SELECT COUNT(*) as count FROM polls";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $stats['total_polls'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    // Active polls
    $query = "SELECT COUNT(*) as count FROM polls WHERE end_date >= CURDATE()";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $stats['active_polls'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    // Total votes
    $query = "SELECT COUNT(*) as count FROM votes";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $stats['total_votes'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    // Recent activity - last 5 votes
    $query = "SELECT v.*, u.username, p.title 
              FROM votes v 
              JOIN users u ON v.user_id = u.id 
              JOIN polls p ON v.poll_id = p.id 
              ORDER BY v.voted_at DESC LIMIT 5";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $stats['recent_votes'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return $stats;
}

// Get users who haven't voted on a specific poll
function getUsersNotVoted($poll_id) {
    global $conn;
    $query = "SELECT u.id, u.username, u.email 
              FROM users u 
              WHERE u.id NOT IN (
                SELECT v.user_id 
                FROM votes v 
                WHERE v.poll_id = :poll_id
              )
              ORDER BY u.username";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':poll_id', $poll_id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get users who have voted on a specific poll
function getUsersVoted($poll_id) {
    global $conn;
    $query = "SELECT u.id, u.username, u.email, v.voted_at, po.option_text
              FROM users u 
              JOIN votes v ON u.id = v.user_id
              JOIN poll_options po ON v.option_id = po.id
              WHERE v.poll_id = :poll_id
              ORDER BY v.voted_at DESC";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':poll_id', $poll_id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Send email notifications to non-voters
function sendNotificationToNonVoters($poll_id, $message = null) {
    global $conn;
    
    // Get poll details
    $poll = getPoll($poll_id);
    if(!$poll) {
        return false;
    }
    
    // Get non-voters
    $non_voters = getUsersNotVoted($poll_id);
    if(empty($non_voters)) {
        return true; // Everyone has voted already
    }
    
    // Default message if none provided
    if(empty($message)) {
        $message = "Hello {username},\n\n";
        $message .= "You are invited to participate in the poll: \"{poll_title}\".\n\n";
        $message .= "Your vote is important! Please take a moment to vote by visiting:\n";
        $message .= "{vote_link}\n\n";
        $message .= "The poll will end on {end_date}.\n\n";
        $message .= "Thank you,\nPHP Voting System";
    }
    
    $base_url = getBaseUrl();
    $sent_count = 0;
    
    foreach($non_voters as $user) {
        // Personalize message
        $personalized_message = str_replace(
            ['{username}', '{poll_title}', '{vote_link}', '{end_date}'],
            [
                $user['username'],
                $poll['title'],
                $base_url . 'vote.php?id=' . $poll_id,
                date('F j, Y', strtotime($poll['end_date']))
            ],
            $message
        );
        
        // Send email
        $subject = "Reminder: Your vote is needed for \"{$poll['title']}\"";
        if(sendEmail($user['email'], $subject, $personalized_message)) {
            $sent_count++;
        }
    }
    
    return $sent_count;
}

// Send email using PHP mail function
function sendEmail($to, $subject, $message) {
    $headers = "From: noreply@votingsystem.com\r\n";
    $headers .= "Reply-To: noreply@votingsystem.com\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();
    
    return mail($to, $subject, $message, $headers);
}

// Verify current password for a user
function verifyCurrentPassword($user_id, $current_password) {
    global $conn;
    
    $query = "SELECT password FROM users WHERE id = :user_id";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$user) {
        return false;
    }
    
    return password_verify($current_password, $user['password']);
}

// Update user password
function updateUserPassword($user_id, $new_password) {
    global $conn;
    
    try {
        // Hash the new password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        // Update the password in the database
        $query = "UPDATE users SET password = :password WHERE id = :user_id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':password', $hashed_password, PDO::PARAM_STR);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        
        return true;
    } catch(Exception $e) {
        return false;
    }
}

// Get user by ID
function getUserById($user_id) {
    global $conn;
    $query = "SELECT * FROM users WHERE id = :user_id";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get base URL of the application
function getBaseUrl() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'];
    $dir = dirname($_SERVER['PHP_SELF']);
    $dir = $dir === '\\' || $dir === '/' ? '' : $dir;
    
    return $protocol . $host . $dir . '/';
}

// Generate a simple captcha
function generateCaptcha() {
    // Generate a random string of 6 alphanumeric characters
    $chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $captcha = '';
    for ($i = 0; $i < 6; $i++) {
        $captcha .= $chars[rand(0, strlen($chars) - 1)];
    }
    
    // Store captcha in session
    $_SESSION['captcha'] = $captcha;
    
    return $captcha;
}

// Validate captcha
function validateCaptcha($input) {
    if(!isset($_SESSION['captcha'])) {
        return false;
    }
    
    // Case insensitive comparison
    return strtolower($input) === strtolower($_SESSION['captcha']);
}
?> 