<?php

declare(strict_types=1);

final class AuthService
{
    public static function login(string $identifier, string $password): string
    {
        $cleanIdentifier = trim($identifier);
        $user = Database::query('SELECT * FROM users WHERE username = :username OR email = :email LIMIT 1', [
            'username' => strtolower($cleanIdentifier),
            'email' => strtolower($cleanIdentifier),
        ])->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            AuditService::log('auth.login.failed', null, null, ['identifier' => $cleanIdentifier]);
            return 'invalid';
        }

        if ((int) $user['is_active'] !== 1) {
            AuditService::log('auth.login.pending', 'user', (int) $user['id'], ['identifier' => $cleanIdentifier]);
            return 'pending';
        }

        session_regenerate_id(true);
        $_SESSION['auth_user'] = [
            'id' => (int) $user['id'],
            'full_name' => $user['full_name'] ?: $user['username'],
            'email' => $user['email'],
            'username' => $user['username'],
            'role' => $user['role'],
        ];

        AuditService::log('auth.login.success', 'user', (int) $user['id'], ['role' => $user['role']]);

        return 'success';
    }

    public static function logout(): void
    {
        $userId = self::id();
        if ($userId !== null) {
            AuditService::log('auth.logout', 'user', $userId, []);
        }

        unset($_SESSION['auth_user']);
        session_regenerate_id(true);
    }

    public static function user(): ?array
    {
        return $_SESSION['auth_user'] ?? null;
    }

    public static function id(): ?int
    {
        $user = self::user();
        return $user ? (int) $user['id'] : null;
    }

    public static function role(): ?string
    {
        $user = self::user();
        return $user['role'] ?? null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function hasRole(array $roles): bool
    {
        $role = self::role();
        if ($role === null) {
            return false;
        }

        return in_array($role, $roles, true);
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            flash('error', 'Veuillez vous connecter.');
            redirect('index.php?page=login');
        }
    }

    public static function requireRole(array $roles): void
    {
        self::requireLogin();

        if (!self::hasRole($roles)) {
            flash('error', 'Vous n\'avez pas les droits pour cette action.');
            redirect('index.php?page=dashboard');
        }
    }
}
