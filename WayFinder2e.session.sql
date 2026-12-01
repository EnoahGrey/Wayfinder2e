CREATE DATABASE IF NOT EXISTS Trivium;
USE Trivium;
SELECT * FROM users;

DROP TABLE IF EXISTS site_content;
DROP TABLE IF EXISTS users;

-- Create the users table with role-based access
CREATE TABLE users (
    userID INT AUTO_INCREMENT PRIMARY KEY,
    userName VARCHAR(50) NOT NULL UNIQUE,
    userEmail VARCHAR(100) NOT NULL UNIQUE,
    userPassword VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    userKey VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (userName, userEmail, userPassword, role)
VALUES ('Enoah', 'enoahgrey@gmail.com', '2Tailc@t', 'admin');

SELECT * FROM users;

ALTER TABLE users
MODIFY COLUMN userKey VARCHAR(255) NULL;

-- Optional: Create a table for the data admins will edit
CREATE TABLE site_content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    body TEXT NOT NULL,
    updated_by INT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE role (
    roleID INT AUTO_INCREMENT PRIMARY KEY,
    roleName VARCHAR(150) NOT NULL
);

INSERT INTO role (roleName)
VALUES ('admin');

SELECT * FROM role;

UPDATE users
SET userPassword = 'CF9993796D8C40F786664B57DBF58F30', userKey = '1042a68e0570d549334be228e8685425'
WHERE userName = 'Enoah';


drop DATABASE IF EXISTS site_auth;

