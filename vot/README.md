# PHP Voting System

A simple PHP voting system that allows users to create polls, vote, and view results.

## Features

- User registration and authentication
- Create polls with multiple options
- Vote on polls
- View poll results with visual charts
- Responsive design

## Requirements

- PHP 7.2 or higher
- MySQL database
- Web server (Apache, Nginx, etc.)

## Installation

1. Clone or download this repository to your web server's document root.
2. Create a MySQL database for the application.
3. Update the database configuration in `config.php`:
   ```php
   define('DB_HOST', 'localhost'); // Your database host
   define('DB_USER', 'root');      // Your database username
   define('DB_PASS', '');          // Your database password
   define('DB_NAME', 'voting_system'); // Your database name
   ```
4. Run the setup script by visiting `http://your-domain.com/setup.php` in your browser.
5. Delete the `setup.php` file after successful installation for security.
6. Access the system at `http://your-domain.com/`.

## Usage

### User Registration and Login

1. Click on the "Register" link in the navigation menu.
2. Fill in the registration form with your username, email, and password.
3. After registration, log in with your credentials.

### Creating a Poll

1. After logging in, click on "Create Poll" in the navigation menu.
2. Fill in the poll details:
   - Title: The main question of your poll
   - Description: Additional information about the poll (optional)
   - End Date: When the poll will close
   - Options: At least 2 options for users to vote on
3. Click "Create Poll" to publish your poll.

### Voting on a Poll

1. Browse available polls on the homepage.
2. Click "Vote" on a poll you want to participate in.
3. Select your preferred option and click "Vote".
4. You can view the results after voting.

### Viewing Results

1. Click "Results" on any poll to see the current voting results.
2. Results are displayed with a visual chart showing the percentage of votes for each option.

## Security Features

- Password hashing
- Input validation and sanitization
- Protection against multiple votes
- CSRF protection

## License

This project is open-source and free to use for personal and commercial purposes.

## Credits

Created as a simple demonstration of a PHP-based voting system. 