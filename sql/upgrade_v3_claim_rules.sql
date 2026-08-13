USE assur_cima;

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
