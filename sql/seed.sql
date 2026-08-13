USE assur_cima;

INSERT INTO users (username, full_name, email, password_hash, role, is_active) VALUES
('admin', 'Administrateur CIMA', 'admin@assurcima.sn', '$2y$10$aU.C2/5R15x42eq7I3fvmObc0GKN8/dgcI0jfwFE8lHRf2Z3zfDLi', 'admin', 1),
('manager', 'Gestionnaire Sinistres', 'manager@assurcima.sn', '$2y$10$khgLADhBnkeiS587H.1f.OTPd.YUx1u1.W1DupnDFuPJV.eS2ZODi', 'manager', 1),
('clientdemo', 'Client Demo', 'client@assurcima.sn', '$2y$10$HwWpwLuFu4mmEFvttJoWL.XB5JAOtXP.CvBk2intQwTI.e1daJzEm', 'client', 1)
ON DUPLICATE KEY UPDATE username = VALUES(username), full_name = VALUES(full_name), password_hash = VALUES(password_hash), role = VALUES(role), is_active = VALUES(is_active);

INSERT INTO products (code, name, description, base_rate, min_premium) VALUES
('AUTO', 'Assurance Auto', 'Couverture RC, dommage collision, vol et assistance.', 3.5000, 10000),
('HAB', 'Assurance Habitation', 'Multirisque habitation avec incendie, degat des eaux, vol.', 2.1000, 20000),
('SANTE', 'Assurance Sante', 'Prise en charge soins, hospitalisation, maternite.', 2.8000, 15000),
('VIE', 'Assurance Vie', 'Capital deces, epargne et protection famille.', 1.9000, 18000),
('PRO', 'Assurance Professionnel', 'Responsabilite civile et protection activite.', 3.9000, 30000)
ON DUPLICATE KEY UPDATE name = VALUES(name), description = VALUES(description), base_rate = VALUES(base_rate), min_premium = VALUES(min_premium);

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
