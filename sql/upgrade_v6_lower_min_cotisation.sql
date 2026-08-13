USE assur_cima;

UPDATE products SET min_premium = 10000 WHERE code = 'AUTO';
UPDATE products SET min_premium = 20000 WHERE code = 'HAB';
UPDATE products SET min_premium = 15000 WHERE code = 'SANTE';
UPDATE products SET min_premium = 18000 WHERE code = 'VIE';
UPDATE products SET min_premium = 30000 WHERE code = 'PRO';
