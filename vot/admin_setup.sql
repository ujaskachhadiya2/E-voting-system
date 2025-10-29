-- Add is_admin column to users table if it doesn't exist
ALTER TABLE users ADD COLUMN IF NOT EXISTS is_admin TINYINT(1) NOT NULL DEFAULT 0;

-- Make the first user an admin (assuming ID 1 is the first user)
UPDATE users SET is_admin = 1 WHERE id = 1; 