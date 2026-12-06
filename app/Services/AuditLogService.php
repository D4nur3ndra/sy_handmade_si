<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Request;

class AuditLogService
{
    /**
     * Sensitive fields that must NEVER be recorded in audit logs.
     */
    protected static array $sensitiveKeys = [
        'password',
        'password_confirmation',
        'remember_token',
        'profile_photo',
        'token',
        'cvv',
        'card_number',
        'secret',
        'app_key',
    ];

    public static function log(
        ?int $userId,
        string $action,
        string $entityType,
        ?int $entityId = null,
        ?array $oldValues = null,
        ?array $newValues = null
    ): AuditLog {
        $cleanOld = $oldValues ? static::sanitize($oldValues) : null;
        $cleanNew = $newValues ? static::sanitize($newValues) : null;

        return AuditLog::create([
            'user_id' => $userId,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'old_values' => $cleanOld,
            'new_values' => $cleanNew,
            'ip_address' => Request::ip(),
            'user_agent' => substr((string) Request::userAgent(), 0, 255),
        ]);
    }

    protected static function sanitize(array $data): array
    {
        $sanitized = [];
        foreach ($data as $key => $value) {
            if (in_array(strtolower($key), static::$sensitiveKeys, true)) {
                $sanitized[$key] = '[REDACTED]';
            } elseif (is_array($value)) {
                $sanitized[$key] = static::sanitize($value);
            } else {
                $sanitized[$key] = $value;
            }
        }
        return $sanitized;
    }
}

