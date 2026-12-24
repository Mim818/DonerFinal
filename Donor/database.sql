CREATE DATABASE IF NOT EXISTS blood_donor_finder;
USE blood_donor_finder;
SET time_zone = '+06:00';

CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('donor','recipient','staff','admin') NOT NULL,
    blood_group VARCHAR(3),
    area VARCHAR(50),
    is_available TINYINT(1) NOT NULL DEFAULT 1,
    last_donated DATE NULL,
    status ENUM('active','pending','blocked') NOT NULL DEFAULT 'active'
);

CREATE TABLE IF NOT EXISTS blood_requests (
    request_id INT AUTO_INCREMENT PRIMARY KEY,
    recipient_id INT NOT NULL,
    target_donor_id INT NULL,
    accepted_by INT NULL,
    blood_group VARCHAR(3) NOT NULL,
    area VARCHAR(50) NOT NULL,
    hospital_name VARCHAR(100) NOT NULL,
    units INT NOT NULL,
    urgency ENUM('high','medium','low') NOT NULL,
    needed_by DATETIME NOT NULL,
    status ENUM('open','accepted','fulfilled','cancelled','expired') NOT NULL DEFAULT 'open',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS declined_requests (
    request_id INT NOT NULL,
    donor_id INT NOT NULL,
    PRIMARY KEY (request_id, donor_id)
);

CREATE TABLE IF NOT EXISTS donations (
    donation_id INT AUTO_INCREMENT PRIMARY KEY,
    donor_id INT NOT NULL,
    verified_by INT NULL,
    donation_date DATE NOT NULL,
    hospital_name VARCHAR(100) NOT NULL,
    status ENUM('pending','verified','rejected') NOT NULL DEFAULT 'pending'
);

CREATE TABLE IF NOT EXISTS notifications (
    notification_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    request_id INT NULL,
    message VARCHAR(255) NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Demo data (password: 12345678)
INSERT IGNORE INTO users (user_id,name,email,phone,password_hash,role,blood_group,area) VALUES
(1,'Karim Rahman','karim@example.com','01700001001','$2y$10$sPKbVLjr4.ZFP5ZSXDn3bOSvX/iRfIrJ5eL6mTuOXK37MPjJbhVQS','donor','B+','Mirpur'),
(2,'Rahim Uddin','rahim@example.com','01800001002','$2y$10$sPKbVLjr4.ZFP5ZSXDn3bOSvX/iRfIrJ5eL6mTuOXK37MPjJbhVQS','recipient','B+','Mirpur'),
(3,'Rafiq Hasan','rafiq@citycare.org','01700001003','$2y$10$sPKbVLjr4.ZFP5ZSXDn3bOSvX/iRfIrJ5eL6mTuOXK37MPjJbhVQS','staff',NULL,'Mirpur');

INSERT IGNORE INTO blood_requests (request_id,recipient_id,target_donor_id,blood_group,area,hospital_name,units,urgency,needed_by) VALUES
(1,2,1,'B+','Mirpur','City Care Hospital',2,'high',NOW() + INTERVAL 6 HOUR),
(2,2,NULL,'B+','Mirpur','Green Life Clinic',1,'medium',NOW() + INTERVAL 24 HOUR),
(3,2,NULL,'B+','Mirpur','Popular Diagnostic',1,'low',NOW() + INTERVAL 3 DAY);

INSERT IGNORE INTO donations (donation_id,donor_id,verified_by,donation_date,hospital_name,status) VALUES
(1,1,3,CURDATE() - INTERVAL 150 DAY,'City Care Hospital','verified'),
(2,1,3,CURDATE() - INTERVAL 280 DAY,'Green Life Clinic','verified');
