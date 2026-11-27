CREATE DATABASE IF NOT EXISTS customer_loyalty CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE customer_loyalty;
CREATE TABLE users (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE, mobile VARCHAR(20) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL, status ENUM('active','inactive') NOT NULL DEFAULT 'active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE admins (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL,
 username VARCHAR(80) NOT NULL UNIQUE, email VARCHAR(190) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL,
 status ENUM('active','inactive') NOT NULL DEFAULT 'active', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE products (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(160) NOT NULL,
 sku VARCHAR(80) NOT NULL UNIQUE, description TEXT NULL, points INT UNSIGNED NOT NULL DEFAULT 10,
 status ENUM('active','inactive') NOT NULL DEFAULT 'active', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE product_batches (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, product_id BIGINT UNSIGNED NOT NULL,
 batch_code VARCHAR(80) NOT NULL UNIQUE, manufactured_at DATE NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(product_id) REFERENCES products(id)
) ENGINE=InnoDB;
CREATE TABLE qr_codes (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, product_id BIGINT UNSIGNED NOT NULL,
 token_hash CHAR(64) NOT NULL UNIQUE, status ENUM('unused','redeemed','disabled','expired') NOT NULL DEFAULT 'unused',
 expires_at DATETIME NULL, redeemed_by BIGINT UNSIGNED NULL, redeemed_at DATETIME NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(product_id) REFERENCES products(id), FOREIGN KEY(redeemed_by) REFERENCES users(id),
 INDEX(status), INDEX(redeemed_by)
) ENGINE=InnoDB;
CREATE TABLE points_transactions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id BIGINT UNSIGNED NOT NULL,
 product_id BIGINT UNSIGNED NULL, qr_code_id BIGINT UNSIGNED NULL, points INT NOT NULL,
 transaction_type ENUM('earned','redeemed','adjustment') NOT NULL,
 reference_code VARCHAR(100) NOT NULL UNIQUE, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id), FOREIGN KEY(product_id) REFERENCES products(id),
 FOREIGN KEY(qr_code_id) REFERENCES qr_codes(id), INDEX(user_id,created_at)
) ENGINE=InnoDB;
CREATE TABLE rewards (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(160) NOT NULL,
 description TEXT NULL, required_points INT UNSIGNED NOT NULL, quantity INT UNSIGNED NOT NULL DEFAULT 0,
 status ENUM('active','inactive') NOT NULL DEFAULT 'active', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE reward_redemptions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id BIGINT UNSIGNED NOT NULL,
 reward_id BIGINT UNSIGNED NOT NULL, points_spent INT UNSIGNED NOT NULL,
 redemption_code VARCHAR(80) NOT NULL UNIQUE, status ENUM('approved','cancelled') NOT NULL DEFAULT 'approved',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(user_id) REFERENCES users(id),
 FOREIGN KEY(reward_id) REFERENCES rewards(id)
) ENGINE=InnoDB;
CREATE TABLE fraud_logs (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id BIGINT UNSIGNED NULL,
 token_hash CHAR(64) NOT NULL, reason VARCHAR(255) NOT NULL, ip_address VARCHAR(45) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(user_id) REFERENCES users(id), INDEX(created_at)
) ENGINE=InnoDB;
CREATE TABLE audit_logs (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, admin_id BIGINT UNSIGNED NULL,
 action VARCHAR(100) NOT NULL, detail TEXT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(admin_id) REFERENCES admins(id)
) ENGINE=InnoDB;
CREATE TABLE system_settings (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, setting_key VARCHAR(100) NOT NULL UNIQUE,
 setting_value TEXT NULL, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;
INSERT INTO rewards(name,description,required_points,quantity) VALUES
('₹50 Shopping Voucher','Demo reward. Factory can replace this with a real reward.',100,20),
('Branded Gift','Demo reward item.',250,10);
-- Create the first admin securely using the one-time setup script described in README.
