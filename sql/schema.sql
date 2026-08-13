CREATE DATABASE IF NOT EXISTS assur_cima CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE assur_cima;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(80) NOT NULL UNIQUE,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(120) NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('client', 'manager', 'admin') NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(30) NOT NULL UNIQUE,
    name VARCHAR(80) NOT NULL,
    description TEXT NOT NULL,
    base_rate DECIMAL(8,4) NOT NULL,
    min_premium DECIMAL(14,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS claim_rules (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id INT UNSIGNED NOT NULL UNIQUE,
    franchise DECIMAL(14,2) NOT NULL,
    plafond DECIMAL(14,2) NOT NULL,
    vetuste_percent DECIMAL(6,2) NOT NULL,
    expertise_required TINYINT(1) NOT NULL DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_claim_rules_product FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS quotes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(120) NOT NULL,
    customer_email VARCHAR(120) NOT NULL,
    customer_phone VARCHAR(40) NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    profile_data JSON NOT NULL,
    coverage_amount DECIMAL(14,2) NOT NULL,
    frequency ENUM('monthly', 'quarterly', 'semiannual', 'annual') NOT NULL,
    premium_estimate DECIMAL(14,2) NOT NULL,
    status ENUM('draft', 'submitted', 'approved', 'expired') NOT NULL DEFAULT 'draft',
    created_by_user_id INT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_quotes_product FOREIGN KEY (product_id) REFERENCES products(id),
    CONSTRAINT fk_quotes_user FOREIGN KEY (created_by_user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS contracts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    quote_id INT UNSIGNED NOT NULL,
    policy_number VARCHAR(40) NOT NULL UNIQUE,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    periodicity ENUM('monthly', 'quarterly', 'semiannual', 'annual') NOT NULL,
    premium_amount DECIMAL(14,2) NOT NULL,
    auto_renew TINYINT(1) NOT NULL DEFAULT 1,
    revaluation_rate DECIMAL(6,2) NOT NULL DEFAULT 0,
    kyc_status ENUM('pending', 'validated', 'rejected') NOT NULL DEFAULT 'pending',
    e_signature_hash VARCHAR(120) NOT NULL,
    status ENUM('active', 'suspended', 'cancelled', 'expired') NOT NULL DEFAULT 'active',
    created_by_user_id INT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_contract_quote FOREIGN KEY (quote_id) REFERENCES quotes(id),
    CONSTRAINT fk_contract_user FOREIGN KEY (created_by_user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS contributions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    contract_id INT UNSIGNED NOT NULL,
    due_date DATE NOT NULL,
    amount DECIMAL(14,2) NOT NULL,
    status ENUM('scheduled', 'paid', 'failed', 'cancelled') NOT NULL DEFAULT 'scheduled',
    auto_debit TINYINT(1) NOT NULL DEFAULT 1,
    updated_by_user_id INT UNSIGNED NULL,
    paid_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_contrib_contract FOREIGN KEY (contract_id) REFERENCES contracts(id),
    CONSTRAINT fk_contrib_user FOREIGN KEY (updated_by_user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS claims (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    contract_id INT UNSIGNED NOT NULL,
    manager_name VARCHAR(120) NOT NULL,
    incident_date DATE NOT NULL,
    declaration_date DATE NOT NULL,
    description TEXT NOT NULL,
    attachment_path VARCHAR(255) NULL,
    expertise_required TINYINT(1) NOT NULL DEFAULT 0,
    expertise_order VARCHAR(255) NULL,
    claimed_amount DECIMAL(14,2) NOT NULL,
    coverage_data JSON NOT NULL,
    approved_amount DECIMAL(14,2) NOT NULL DEFAULT 0,
    decision ENUM('accepted', 'refused', 'partial') NOT NULL DEFAULT 'partial',
    decision_message VARCHAR(500) NULL,
    claim_case_status ENUM('open', 'closed') NOT NULL DEFAULT 'open',
    closed_at DATETIME NULL,
    settlement_order_status ENUM('pending', 'issued', 'paid') NOT NULL DEFAULT 'pending',
    created_by_user_id INT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_claim_contract FOREIGN KEY (contract_id) REFERENCES contracts(id),
    CONSTRAINT fk_claim_user FOREIGN KEY (created_by_user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS audit_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    user_role ENUM('client', 'manager', 'admin') NULL,
    event_type VARCHAR(120) NOT NULL,
    entity_type VARCHAR(80) NULL,
    entity_id BIGINT NULL,
    metadata JSON NULL,
    ip_address VARCHAR(45) NULL,
    user_agent VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_audit_event_type (event_type),
    INDEX idx_audit_created_at (created_at),
    CONSTRAINT fk_audit_user FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;
