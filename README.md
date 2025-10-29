# PHP Voting System

A simple PHP voting system that allows users to create polls, vote, and view results.


## Features

- User registration and authentication
- Create polls with multiple options
- Vote on polls
- View poll results with visual charts
- Responsive design
- Project report with ER diagrams & flowcharts
- PPT presentation



# technology are used

- PHP (backend)
- MySQL (database)
- HTML/CSS/JavaScript (frontend)
- Bootstrap (for quick, responsive UI)

## Requirements

- PHP 7.2 or higher
- MySQL database
- Web server (Apache , etc.)

## Installation

1. first Run the setup script by visiting `http://localhost/foldername/setup.php` in your browser.
2. After the new register for admin. 
3. After registration, open the php myAdmin panals.
4. After the admin panal in show Database e-voting system on click.
5. After the import the database File and selected the Admin_setup.sql file and import.
6. After Run the`http://localhost/Yourfoldername` in your browser.
7. After the Login And useing the full site.

### User Registration and Login

1. Click on the "Register" link in the navigation menu.
2. Fill in the registration form with your username, email, and password.
3. After registration, log in with your credentials.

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


# Admin Panel Setup

This directory contains the admin panel for the PHP Voting System. The admin panel allows administrators to:

- View system statistics
- Manage users (make/remove admins, delete users)
- Manage polls (creating,view and delete)

### Creating a Poll

1. After logging in, click on "Create Poll" in the navigation menu.
2. Fill in the poll details:
   - Title: The main question of your poll
   - Description: Additional information about the poll (optional)
   - End Date: When the poll will close
   - Options: At least 2 options for users to vote on
3. Click "Create Poll" to publish your poll.
4. publish your poll after the cannot edit this poll.

# Voter

- shoe the user you have voting on poll or not
- downlod voter voting and non-voting list 
- non-voter send email notificatioln for voting


# Admins cannot:
   - Modify their own admin status
   - Delete their own accounts

