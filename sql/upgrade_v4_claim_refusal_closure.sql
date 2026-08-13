USE assur_cima;

ALTER TABLE claims
    ADD COLUMN decision_message VARCHAR(500) NULL,
    ADD COLUMN claim_case_status ENUM('open', 'closed') NOT NULL DEFAULT 'open',
    ADD COLUMN closed_at DATETIME NULL;

UPDATE claims
SET claim_case_status = CASE WHEN decision = 'refused' THEN 'closed' ELSE 'open' END,
    closed_at = CASE WHEN decision = 'refused' THEN COALESCE(closed_at, NOW()) ELSE NULL END
WHERE claim_case_status IS NULL OR claim_case_status = 'open' OR decision = 'refused';
