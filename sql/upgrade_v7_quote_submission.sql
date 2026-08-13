USE assur_cima;

ALTER TABLE quotes
    MODIFY COLUMN status ENUM('draft', 'submitted', 'approved', 'expired') NOT NULL DEFAULT 'draft';
