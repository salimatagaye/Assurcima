<?php

declare(strict_types=1);

$successMessage = flash('success');
$errorMessage = flash('error');
$user = current_user();
$pages = [
    'dashboard' => 'Tableau de bord',
    'products' => 'Produits',
    'quotes' => 'Devis',
    'subscriptions' => 'Souscription',
    'payments' => 'Cotisations',
    'claims' => 'Sinistres',
    'reports' => 'Statistiques',
    'users' => 'Utilisateurs',
    'claim_rules' => 'Regles Sinistres',
    'audit_logs' => 'Audit CIMA',
];

$publicPages = [
    'about' => 'A propos',
    'register' => 'Inscription',
    'login' => 'Connexion',
];

$pageRoles = [
    'dashboard' => ['admin', 'manager', 'client'],
    'products' => ['admin', 'manager', 'client'],
    'quotes' => ['admin', 'manager', 'client'],
    'subscriptions' => ['admin', 'manager'],
    'payments' => ['admin', 'manager'],
    'claims' => ['admin', 'manager', 'client'],
    'reports' => ['admin', 'manager'],
    'users' => ['admin'],
    'claim_rules' => ['admin'],
    'audit_logs' => ['admin'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="assets/css/app.css">
</head>
<body>
    <div class="bg-shape"></div>
    <header class="site-header">
        <div class="brand">
            <h1><?= e(APP_NAME) ?></h1>
            <p>Gestion complete du cycle assurance CIMA</p>
        </div>
        <?php if ($user): ?>
            <div class="user-chip">
                <strong><?= e($user['full_name']) ?></strong>
                <span><?= e($user['role']) ?></span>
                <form method="post" class="inline-form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="logout">
                    <button type="submit" class="logout-btn">Se deconnecter</button>
                </form>
            </div>
        <?php endif; ?>
        <nav>
            <?php if ($user): ?>
                <?php foreach ($pages as $key => $label): ?>
                    <?php if (isset($pageRoles[$key]) && in_array($user['role'], $pageRoles[$key], true)): ?>
                        <a href="index.php?page=<?= e($key) ?>" class="<?= $activePage === $key ? 'active' : '' ?>"><?= e($label) ?></a>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <?php foreach ($publicPages as $key => $label): ?>
                    <a href="index.php?page=<?= e($key) ?>" class="<?= $activePage === $key ? 'active' : '' ?>"><?= e($label) ?></a>
                <?php endforeach; ?>
            <?php endif; ?>
        </nav>
    </header>

    <main class="container">
        <?php if ($successMessage): ?>
            <div class="flash success"><?= e($successMessage) ?></div>
        <?php endif; ?>
        <?php if ($errorMessage): ?>
            <div class="flash error"><?= e($errorMessage) ?></div>
        <?php endif; ?>
