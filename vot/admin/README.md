# Admin Panel Setup

This directory contains the admin panel for the PHP Voting System. The admin panel allows administrators to:

- View system statistics
- Manage users (make/remove admins, delete users)
- Manage polls (view and delete)

## Database Setup

To enable the admin functionality, you need to add an `is_admin` column to the `users` table:

```sql
ALTER TABLE users ADD COLUMN IF NOT EXISTS is_admin TINYINT(1) NOT NULL DEFAULT 0;
```

Then, assign admin privileges to a user (replace USER_ID with the ID of the user you want to make an admin):

```sql
UPDATE users SET is_admin = 1 WHERE id = USER_ID;
```

You can run these SQL queries through phpMyAdmin or any other MySQL client.

## Security Notes

1. The admin panel is protected by a security check that verifies:
   - User is logged in
   - User has admin privileges

2. Administrative actions have confirmation dialogs to prevent accidental actions.

3. Admins cannot:
   - Modify their own admin status
   - Delete their own accounts

## Adding More Admin Features

If you want to add more admin features, you can create additional PHP files in this directory and add functions to the `functions.php` file in the parent directory. 