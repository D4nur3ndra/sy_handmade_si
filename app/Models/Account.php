<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'type',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function journalLines()
    {
        return $this->hasMany(JournalEntryLine::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'asset' => 'Aset / Aktiva',
            'liability' => 'Kewajiban / Utang',
            'equity' => 'Ekuitas / Modal',
            'revenue' => 'Pendapatan',
            'expense' => 'Beban / Biaya',
            default => ucfirst($this->type),
        };
    }

    /**
     * Compute current balance based on normal balance principle:
     * Assets & Expenses: Debit - Credit
     * Liabilities, Equity & Revenues: Credit - Debit
     */
    public function getBalanceAttribute(): float
    {
        $debits = (float) $this->journalLines()->where('type', 'debit')->sum('amount');
        $credits = (float) $this->journalLines()->where('type', 'credit')->sum('amount');

        if (in_array($this->type, ['asset', 'expense'])) {
            return $debits - $credits;
        }

        return $credits - $debits;
    }

    public function getFormattedBalanceAttribute(): string
    {
        return 'Rp ' . number_format($this->balance, 0, ',', '.');
    }
}

