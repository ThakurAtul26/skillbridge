CREATE DATABASE IF NOT EXISTS skillbridge CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE skillbridge;

CREATE TABLE users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 location VARCHAR(100) DEFAULT NULL,
 bio VARCHAR(500) DEFAULT NULL,
 role ENUM('user','admin') NOT NULL DEFAULT 'user',
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE skills (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NOT NULL,
 title VARCHAR(120) NOT NULL,
 description TEXT NOT NULL,
 category VARCHAR(60) NOT NULL,
 level ENUM('Beginner','Intermediate','Advanced') NOT NULL DEFAULT 'Beginner',
 type ENUM('offer','learn') NOT NULL DEFAULT 'offer',
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_skills_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 INDEX idx_skills_category(category),
 INDEX idx_skills_type(type),
 FULLTEXT INDEX ft_skills_search(title,description,category)
) ENGINE=InnoDB;

CREATE TABLE exchange_requests (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 skill_id INT UNSIGNED NOT NULL,
 sender_id INT UNSIGNED NOT NULL,
 receiver_id INT UNSIGNED NOT NULL,
 message TEXT NOT NULL,
 status ENUM('pending','accepted','declined','cancelled') NOT NULL DEFAULT 'pending',
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_request_skill FOREIGN KEY(skill_id) REFERENCES skills(id) ON DELETE CASCADE,
 CONSTRAINT fk_request_sender FOREIGN KEY(sender_id) REFERENCES users(id) ON DELETE CASCADE,
 CONSTRAINT fk_request_receiver FOREIGN KEY(receiver_id) REFERENCES users(id) ON DELETE CASCADE,
 INDEX idx_request_sender(sender_id),
 INDEX idx_request_receiver(receiver_id),
 INDEX idx_request_status(status)
) ENGINE=InnoDB;

-- After registering your own account, promote it to administrator:
-- UPDATE users SET role='admin' WHERE email='your-email@example.com';
