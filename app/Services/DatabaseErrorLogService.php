<?php

namespace App\Services;

use App\Models\DbErrorLog;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Request;

class DatabaseErrorLogService
{
    /**
     * Error koneksi MySQL yang tidak memungkinkan pencatatan ke tabel database.
     */
    protected static array $connectionErrorCodes = [
        1044, // Access denied for user to database
        1045, // Access denied for user
        1049, // Unknown database
        2002, // Connection refused / socket forbidden
        2006, // MySQL server has gone away
    ];

    /**
     * Daftar kata kunci parameter sensitif yang wajib disamarkan pada snapshot binding SQL.
     */
    protected static array $sensitivePatterns = [
        'password',
        'remember_token',
        'token',
        'secret',
        'google_id',
    ];

    /**
     * Catat QueryException ke log aplikasi dan sinkronkan dengan tabel `db_error_logs`.
     *
     * - Jika error berasal dari MySQL Trigger (`SQLSTATE 45000` dengan prefix `DB_TRIGGER_ERROR`),
     *   baris utama sudah tercatat secara otonom oleh trigger MySQL pada tabel `db_error_logs`
     *   (ENGINE=MyISAM), sehingga service ini hanya melengkapi `ip_address` request terakhir
     *   dan meneruskan ringkasan konteks ke `storage/logs/laravel.log`.
     * - Jika error berasal dari constraint mesin database di luar trigger (mis. Duplicate Entry 1062,
     *   Foreign Key Violation 1451/1452, Data Truncated 1265, Deadlock 1213), service ini mencatat
     *   detail error ke tabel `db_error_logs` dengan `source = 'QUERY_EXCEPTION'`.
     */
    public static function logQueryException(QueryException $exception): void
    {
        $errorInfo = $exception->errorInfo ?? [];
        $sqlState = (string) ($errorInfo[0] ?? $exception->getCode() ?: 'HY000');
        $driverErrno = isset($errorInfo[1]) ? (int) $errorInfo[1] : null;
        $driverMessage = (string) ($errorInfo[2] ?? $exception->getMessage());

        $ipAddress = Request::ip();
        $appUser = static::resolveActorLabel();
        $tableName = static::extractTableName($exception->getSql());
        $operation = static::extractSqlOperation($exception->getSql());

        Log::error('[DatabaseErrorLogService] Database error detected', [
            'sqlstate' => $sqlState,
            'errno' => $driverErrno,
            'table' => $tableName,
            'operation' => $operation,
            'actor' => $appUser,
            'ip' => $ipAddress,
            'message' => $driverMessage,
        ]);

        if ($driverErrno !== null && in_array($driverErrno, static::$connectionErrorCodes, true)) {
            return;
        }

        try {
            if ($sqlState === '45000' && str_contains($driverMessage, 'DB_TRIGGER_ERROR')) {
                $latestTriggerLog = DbErrorLog::where('source', 'DB_TRIGGER')
                    ->whereNull('ip_address')
                    ->orderByDesc('id')
                    ->first();

                if ($latestTriggerLog) {
                    $latestTriggerLog->update([
                        'ip_address' => $ipAddress,
                    ]);
                }

                return;
            }

            // Hindari rekursi apabila error terjadi pada tabel `db_error_logs` sendiri
            if ($tableName === 'db_error_logs') {
                return;
            }

            DbErrorLog::create([
                'source' => 'QUERY_EXCEPTION',
                'trigger_name' => null,
                'table_name' => $tableName,
                'operation' => $operation,
                'sqlstate_code' => substr($sqlState, 0, 10),
                'mysql_errno' => $driverErrno,
                'severity' => static::resolveSeverity($sqlState, $driverErrno),
                'error_message' => $driverMessage,
                'record_identifier' => null,
                'payload_snapshot' => [
                    'sql' => $exception->getSql(),
                    'bindings_count' => count($exception->getBindings()),
                    'bindings_preview' => static::sanitizeBindings($exception->getBindings(), $exception->getSql()),
                ],
                'db_user' => $appUser,
                'ip_address' => $ipAddress,
                'created_at' => now(),
            ]);
        } catch (\Throwable $loggingFailure) {
            Log::warning('[DatabaseErrorLogService] Fallback ke file log karena gagal menulis ke db_error_logs', [
                'reason' => $loggingFailure->getMessage(),
            ]);
        }
    }

    /**
     * Ambil pesan error ramah pengguna dari pesan `DB_TRIGGER_ERROR` jika ada.
     */
    public static function formatUserMessage(QueryException $exception, string $fallback = 'Terjadi kesalahan validasi integritas pada database.'): string
    {
        $driverMessage = (string) ($exception->errorInfo[2] ?? $exception->getMessage());

        if (preg_match('/DB_TRIGGER_ERROR\s*\[[^\]]+\]:\s*(.+)$/u', $driverMessage, $matches)) {
            return trim($matches[1]);
        }

        return $fallback;
    }

    protected static function extractTableName(string $sql): string
    {
        if (preg_match('/\b(?:into|update|from|table)\s+[`"]?([a-zA-Z0-9_]+)[`"]?/i', $sql, $matches)) {
            return strtolower($matches[1]);
        }

        return 'unknown';
    }

    protected static function extractSqlOperation(string $sql): string
    {
        $trimmed = ltrim($sql);
        if (preg_match('/^([a-zA-Z]+)/', $trimmed, $matches)) {
            return 'SQL_' . strtoupper($matches[1]);
        }

        return 'SQL_QUERY';
    }

    protected static function resolveSeverity(string $sqlState, ?int $errno): string
    {
        if ($errno === 1213 || str_starts_with($sqlState, '40') || str_starts_with($sqlState, '08')) {
            return 'CRITICAL';
        }

        if ($sqlState === '23000') {
            return 'ERROR';
        }

        return 'ERROR';
    }

    protected static function resolveActorLabel(): string
    {
        try {
            if (Auth::check()) {
                $user = Auth::user();
                return "app_user:{$user->id} ({$user->role})";
            }
        } catch (\Throwable $ignored) {
            // Abaikan jika Auth belum terinisialisasi
        }

        return 'app_guest_or_cli';
    }

    protected static function sanitizeBindings(array $bindings, string $sql): array
    {
        $lowerSql = strtolower($sql);
        $hasSensitiveColumn = false;

        foreach (static::$sensitivePatterns as $pattern) {
            if (str_contains($lowerSql, $pattern)) {
                $hasSensitiveColumn = true;
                break;
            }
        }

        if ($hasSensitiveColumn) {
            return ['[REDACTED_SENSITIVE_SQL_BINDINGS]'];
        }

        $preview = [];
        foreach (array_slice($bindings, 0, 10) as $index => $value) {
            if (is_string($value) && strlen($value) > 120) {
                $preview[$index] = substr($value, 0, 120) . '...';
            } elseif (is_scalar($value) || $value === null) {
                $preview[$index] = $value;
            } else {
                $preview[$index] = gettype($value);
            }
        }

        return $preview;
    }
}
