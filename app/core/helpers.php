<?php

declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function money(float $value): string
{
    return number_format($value, 0, ',', ' ') . ' ' . CURRENCY;
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }

    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);

    return $value;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(?string $token): void
{
    $sessionToken = $_SESSION['csrf_token'] ?? '';
    if (!$token || !$sessionToken || !hash_equals($sessionToken, $token)) {
        throw new RuntimeException('Session invalide (CSRF). Rechargez la page et recommencez.');
    }
}

function current_user(): ?array
{
    return AuthService::user();
}

function can(array $roles): bool
{
    return AuthService::hasRole($roles);
}

function render(string $view, array $data = []): void
{
    extract($data, EXTR_SKIP);

    $viewPath = BASE_PATH . 'app/views/pages/' . $view . '.php';
    if (!file_exists($viewPath)) {
        throw new RuntimeException('Vue introuvable: ' . $view);
    }

    require BASE_PATH . 'app/views/partials/header.php';
    require $viewPath;
    require BASE_PATH . 'app/views/partials/footer.php';
}
