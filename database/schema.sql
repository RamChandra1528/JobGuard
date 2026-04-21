-- Smart Job Scam Detection System
-- Step 1: Initial MySQL schema (compatible with MySQL 8+)

CREATE DATABASE IF NOT EXISTS jobguard CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jobguard;

-- -----------------------------
-- users
-- -----------------------------
CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_users_email (email),
    KEY idx_users_role (role),
    KEY idx_users_created_at (created_at)
) ENGINE=InnoDB;

-- -----------------------------
-- scam_keywords
-- -----------------------------
CREATE TABLE IF NOT EXISTS scam_keywords (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    keyword VARCHAR(191) NOT NULL,
    category ENUM('financial', 'urgency', 'identity', 'communication', 'other') NOT NULL DEFAULT 'other',
    weight TINYINT UNSIGNED NOT NULL,
    is_regex TINYINT(1) NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_by BIGINT UNSIGNED NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT chk_keyword_weight CHECK (weight BETWEEN 1 AND 20),
    UNIQUE KEY uq_scam_keyword (keyword),
    KEY idx_keyword_active (is_active),
    KEY idx_keyword_category (category),
    CONSTRAINT fk_keyword_creator FOREIGN KEY (created_by) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

-- -----------------------------
-- job_reports
-- -----------------------------
CREATE TABLE IF NOT EXISTS job_reports (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    source_type ENUM('text', 'file') NOT NULL DEFAULT 'text',
    original_text LONGTEXT NULL,
    uploaded_file VARCHAR(255) NULL,
    sender_email VARCHAR(190) NULL,
    sender_domain VARCHAR(190) NULL,
    risk_score TINYINT UNSIGNED NOT NULL,
    risk_level ENUM('safe', 'suspicious', 'scam') NOT NULL,
    matched_keywords JSON NULL,
    matched_patterns JSON NULL,
    reasons JSON NULL,
    is_confirmed_scam TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT chk_risk_score CHECK (risk_score BETWEEN 0 AND 100),
    KEY idx_report_user (user_id),
    KEY idx_report_risk_level (risk_level),
    KEY idx_report_confirmed (is_confirmed_scam),
    KEY idx_report_created_at (created_at),
    CONSTRAINT fk_job_reports_user FOREIGN KEY (user_id) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- -----------------------------
-- reports: user confirmation queue for admins
-- -----------------------------
CREATE TABLE IF NOT EXISTS report_feedback (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    job_report_id BIGINT UNSIGNED NOT NULL,
    user_id BIGINT UNSIGNED NOT NULL,
    feedback_type ENUM('confirm_scam', 'mark_safe', 'needs_review') NOT NULL DEFAULT 'confirm_scam',
    note VARCHAR(1000) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_feedback_report (job_report_id),
    KEY idx_feedback_user (user_id),
    KEY idx_feedback_created_at (created_at),
    CONSTRAINT fk_feedback_report FOREIGN KEY (job_report_id) REFERENCES job_reports(id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_feedback_user FOREIGN KEY (user_id) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- -----------------------------
-- api_keys: future API integration
-- -----------------------------
CREATE TABLE IF NOT EXISTS api_keys (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    owner_user_id BIGINT UNSIGNED NOT NULL,
    api_key_hash VARCHAR(255) NOT NULL,
    label VARCHAR(100) NOT NULL,
    last_used_at DATETIME NULL,
    expires_at DATETIME NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_api_key_hash (api_key_hash),
    KEY idx_api_owner (owner_user_id),
    CONSTRAINT fk_api_owner FOREIGN KEY (owner_user_id) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- Seed initial admin user
-- Password: Admin@123 (change immediately after first login)
INSERT INTO users (full_name, email, password_hash, role)
VALUES (
    'System Admin',
    'admin@jobguard.local',
    '$2y$10$kzeN2jjwGX7YeliYg5OtleZ2x0r9LQ6E9RHE2g0Rhfze4IyyRpvwO',
    'admin'
)
ON DUPLICATE KEY UPDATE email = VALUES(email);

-- Seed starter keyword rules
INSERT INTO scam_keywords (keyword, category, weight, is_regex, created_by)
VALUES
('pay a registration fee', 'financial', 15, 0, 1),
('urgent hiring immediately', 'urgency', 10, 0, 1),
('send your bank details', 'identity', 18, 0, 1),
('work from home and earn \$\d{4,}', 'financial', 12, 1, 1),
('whatsapp only', 'communication', 8, 0, 1)
ON DUPLICATE KEY UPDATE keyword = VALUES(keyword);
