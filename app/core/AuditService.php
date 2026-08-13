<?php

declare(strict_types=1);

final class AuditService
{
    public static function log(string $eventType, ?string $entityType, ?int $entityId, array $metadata): void
    {
        try {
            Database::query(
                'INSERT INTO audit_logs (user_id, user_role, event_type, entity_type, entity_id, metadata, ip_address, user_agent)
                 VALUES (:user_id, :user_role, :event_type, :entity_type, :entity_id, :metadata, :ip_address, :user_agent)',
                [
                    'user_id' => AuthService::id(),
                    'user_role' => AuthService::role(),
                    'event_type' => $eventType,
                    'entity_type' => $entityType,
                    'entity_id' => $entityId,
                    'metadata' => json_encode($metadata, JSON_THROW_ON_ERROR),
                    'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
                    'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
                ]
            );
        } catch (Throwable) {
            // Never block business flow when audit insert fails.
        }
    }

    public static function listLatest(int $limit = 200): array
    {
        return Database::query(
            'SELECT al.*, u.full_name
             FROM audit_logs al
             LEFT JOIN users u ON u.id = al.user_id
             ORDER BY al.created_at DESC
             LIMIT ' . (int) $limit
        )->fetchAll();
    }
}
