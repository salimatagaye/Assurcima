<?php

declare(strict_types=1);

require __DIR__ . '/../app/core/bootstrap.php';

$rows = Database::query(
    'SELECT c.id
     FROM contracts c
     LEFT JOIN contributions co ON co.contract_id = c.id
     GROUP BY c.id
     HAVING COUNT(co.id) = 0'
)->fetchAll();

$count = 0;
foreach ($rows as $row) {
    InsuranceService::scheduleContributions((int) $row['id']);
    $count++;
}

echo 'BACKFILLED=' . $count . PHP_EOL;
