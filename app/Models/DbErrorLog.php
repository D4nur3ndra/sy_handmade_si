<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DbErrorLog extends Model
{
    use HasFactory;

    protected $table = 'db_error_logs';

    public $timestamps = false;

    protected $fillable = [
        'source',
        'trigger_name',
        'table_name',
        'operation',
        'sqlstate_code',
        'mysql_errno',
        'severity',
        'error_message',
        'record_identifier',
        'payload_snapshot',
        'db_user',
        'ip_address',
        'created_at',
    ];

    protected $casts = [
        'mysql_errno' => 'integer',
        'payload_snapshot' => 'array',
        'created_at' => 'datetime',
    ];

    public function scopeFromTrigger($query)
    {
        return $query->where('source', 'DB_TRIGGER');
    }

    public function scopeFromQueryException($query)
    {
        return $query->where('source', 'QUERY_EXCEPTION');
    }

    public function scopeCritical($query)
    {
        return $query->where('severity', 'CRITICAL');
    }

    public function getSeverityBadgeClassAttribute(): string
    {
        return match ($this->severity) {
            'CRITICAL' => 'bg-rose-100 text-rose-800 border-rose-300',
            'ERROR' => 'bg-amber-100 text-amber-800 border-amber-300',
            'WARNING' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
            default => 'bg-slate-100 text-slate-800 border-slate-300',
        };
    }
}
