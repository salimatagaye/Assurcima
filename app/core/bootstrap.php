<?php

declare(strict_types=1);

session_start();

date_default_timezone_set('Africa/Dakar');

require __DIR__ . '/../config/config.php';

if (file_exists(BASE_PATH . 'vendor/autoload.php')) {
	require BASE_PATH . 'vendor/autoload.php';
}

require __DIR__ . '/Database.php';
require __DIR__ . '/helpers.php';
require __DIR__ . '/ValidationException.php';
require __DIR__ . '/Validator.php';
require __DIR__ . '/AuthService.php';
require __DIR__ . '/AuditService.php';
require __DIR__ . '/PdfService.php';
require __DIR__ . '/InsuranceService.php';
