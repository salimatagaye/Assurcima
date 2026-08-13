USE assur_cima;

ALTER TABLE users
    ADD COLUMN IF NOT EXISTS username VARCHAR(80) NULL AFTER id;

UPDATE users
SET username = 'admin'
WHERE email = 'admin@assurcima.sn' AND (username IS NULL OR username = '');

UPDATE users
SET username = 'manager'
WHERE email = 'manager@assurcima.sn' AND (username IS NULL OR username = '');

UPDATE users
SET username = 'clientdemo'
WHERE email = 'client@assurcima.sn' AND (username IS NULL OR username = '');

UPDATE users
SET username = SUBSTRING_INDEX(email, '@', 1)
WHERE (username IS NULL OR username = '') AND email IS NOT NULL;

ALTER TABLE users
    MODIFY COLUMN username VARCHAR(80) NOT NULL,
    MODIFY COLUMN email VARCHAR(120) NULL;

ALTER TABLE users
    ADD UNIQUE INDEX uq_users_username (username);

ALTER TABLE quotes
    MODIFY COLUMN status ENUM('draft', 'submitted', 'approved', 'expired') NOT NULL DEFAULT 'draft';
