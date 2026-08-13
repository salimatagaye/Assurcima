USE assur_cima;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('client', 'manager', 'admin') NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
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

ALTER TABLE quotes
    ADD COLUMN created_by_user_id INT UNSIGNED NULL,
    ADD CONSTRAINT fk_quotes_user FOREIGN KEY (created_by_user_id) REFERENCES users(id);

ALTER TABLE contracts
    ADD COLUMN created_by_user_id INT UNSIGNED NULL,
    ADD CONSTRAINT fk_contract_user FOREIGN KEY (created_by_user_id) REFERENCES users(id);

ALTER TABLE contributions
    ADD COLUMN updated_by_user_id INT UNSIGNED NULL,
    ADD CONSTRAINT fk_contrib_user FOREIGN KEY (updated_by_user_id) REFERENCES users(id);

ALTER TABLE claims
    ADD COLUMN created_by_user_id INT UNSIGNED NULL,
    ADD CONSTRAINT fk_claim_user FOREIGN KEY (created_by_user_id) REFERENCES users(id);

INSERT INTO users (full_name, email, password_hash, role, is_active) VALUES
('Administrateur CIMA', 'admin@assurcima.sn', '$2y$10$aU.C2/5R15x42eq7I3fvmObc0GKN8/dgcI0jfwFE8lHRf2Z3zfDLi', 'admin', 1),
('Gestionnaire Sinistres', 'manager@assurcima.sn', '$2y$10$khgLADhBnkeiS587H.1f.OTPd.YUx1u1.W1DupnDFuPJV.eS2ZODi', 'manager', 1),
('Client Demo', 'client@assurcima.sn', '$2y$10$HwWpwLuFu4mmEFvttJoWL.XB5JAOtXP.CvBk2intQwTI.e1daJzEm', 'client', 1)
ON DUPLICATE KEY UPDATE full_name = VALUES(full_name), password_hash = VALUES(password_hash), role = VALUES(role), is_active = VALUES(is_active);

INSERT INTO claim_rules (product_id, franchise, plafond, vetuste_percent, expertise_required)
SELECT p.id,
       CASE p.code
           WHEN 'AUTO' THEN 50000
           WHEN 'HAB' THEN 30000
           WHEN 'SANTE' THEN 5000
           WHEN 'VIE' THEN 0
           WHEN 'PRO' THEN 80000
           ELSE 10000
       END AS franchise,
       CASE p.code
           WHEN 'AUTO' THEN 2000000
           WHEN 'HAB' THEN 1500000
           WHEN 'SANTE' THEN 800000
           WHEN 'VIE' THEN 3000000
           WHEN 'PRO' THEN 5000000
           ELSE 500000
       END AS plafond,
       CASE p.code
           WHEN 'AUTO' THEN 12
           WHEN 'HAB' THEN 10
           WHEN 'SANTE' THEN 0
           WHEN 'VIE' THEN 0
           WHEN 'PRO' THEN 15
           ELSE 5
       END AS vetuste_percent,
       CASE p.code
           WHEN 'AUTO' THEN 1
           WHEN 'HAB' THEN 1
           WHEN 'PRO' THEN 1
           ELSE 0
       END AS expertise_required
FROM products p
ON DUPLICATE KEY UPDATE
    franchise = VALUES(franchise),
    plafond = VALUES(plafond),
    vetuste_percent = VALUES(vetuste_percent),
    expertise_required = VALUES(expertise_required);
