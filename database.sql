CREATE DATABASE IF NOT EXISTS public_grievances
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE public_grievances;

CREATE TABLE IF NOT EXISTS grievances (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    mobile VARCHAR(10) NOT NULL,
    city VARCHAR(100) NOT NULL,
    subject VARCHAR(120) NOT NULL,
    issue_location VARCHAR(200) NOT NULL,
    issue_types JSON NOT NULL,
    priority ENUM('Low', 'Medium', 'High') NOT NULL,
    description VARCHAR(1500) NOT NULL,
    attachment_filename VARCHAR(255) NULL,
    submitted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
