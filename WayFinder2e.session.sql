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

USE Trivium;

CREATE TABLE paizo_rpg_classes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    system_version ENUM('sf2e', 'pf2e') NOT NULL,
    class_name VARCHAR(100) NOT NULL,
    url_path VARCHAR(100) NOT NULL,
    description TEXT,
    source_book VARCHAR(100) NOT NULL,
    
    -- Core Chassis Stats
    hp_per_level TINYINT UNSIGNED NOT NULL,
    key_attribute_options LONGTEXT NOT NULL CHECK (JSON_VALID(key_attribute_options)), -- e.g. '["wis"]' or '["str", "dex"]'
    additional_trained_skills TINYINT UNSIGNED NOT NULL DEFAULT 0,
    
    -- Initial Proficiencies
    perception ENUM('untrained', 'trained', 'expert', 'master', 'legendary') NOT NULL,
    fortitude ENUM('untrained', 'trained', 'expert', 'master', 'legendary') NOT NULL,
    reflex ENUM('untrained', 'trained', 'expert', 'master', 'legendary') NOT NULL,
    will ENUM('untrained', 'trained', 'expert', 'master', 'legendary') NOT NULL,
    
    -- Initial Combat & Magic Proficiencies
    simple_weapons ENUM('untrained', 'trained', 'expert', 'master', 'legendary') NOT NULL,
    martial_weapons ENUM('untrained', 'trained', 'expert', 'master', 'legendary') NOT NULL,
    advanced_weapons ENUM('untrained', 'trained', 'expert', 'master', 'legendary') NOT NULL,
    unarmed_attacks ENUM('untrained', 'trained', 'expert', 'master', 'legendary') NOT NULL,
    
    unarmored_defense ENUM('untrained', 'trained', 'expert', 'master', 'legendary') NOT NULL,
    light_armor ENUM('untrained', 'trained', 'expert', 'master', 'legendary') NOT NULL,
    medium_armor ENUM('untrained', 'trained', 'expert', 'master', 'legendary') NOT NULL,
    heavy_armor ENUM('untrained', 'trained', 'expert', 'master', 'legendary') NOT NULL,
    
    class_dc ENUM('untrained', 'trained', 'expert', 'master', 'legendary') NOT NULL,
    spell_attack_dc ENUM('untrained', 'trained', 'expert', 'master', 'legendary') NOT NULL,
    
    -- Metadata
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY uq_system_url_path (system_version, url_path)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

