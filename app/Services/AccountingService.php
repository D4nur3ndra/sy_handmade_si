<?php

namespace App\Services;

use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use App\Models\Payment;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AccountingService
{
    /**
     * Validate and create a manual or system journal entry with double-entry integrity.
     */
    public static function createJournalEntry(
        string $date,
        string $description,
        array $lines,
        int $createdByUserId,
        ?string $refType = null,
        ?int $refId = null
    ): JournalEntry {
        if (count($lines) < 2) {
            throw new \InvalidArgumentException('Jurnal umum harus memiliki minimal 2 baris (Debit & Kredit).');
        }

        $totalDebit = 0;
        $totalCredit = 0;

        foreach ($lines as $index => $line) {
            $type = $line['type'] ?? null;
            $amount = (float) ($line['amount'] ?? 0);
            $accountId = (int) ($line['account_id'] ?? 0);

            if (!in_array($type, ['debit', 'credit'], true)) {
                throw new \InvalidArgumentException("Baris #" . ($index + 1) . ": Tipe harus 'debit' atau 'credit'.");
            }

            if ($amount <= 0) {
                throw new \InvalidArgumentException("Baris #" . ($index + 1) . ": Nilai nominal harus lebih besar dari 0.");
            }

            if (!Account::where('id', $accountId)->where('is_active', true)->exists()) {
                throw new \InvalidArgumentException("Baris #" . ($index + 1) . ": Akun tidak ditemukan atau tidak aktif.");
            }

            if ($type === 'debit') {
                $totalDebit += $amount;
            } else {
                $totalCredit += $amount;
            }
        }

        // Float comparison with epsilon to avoid precision discrepancies
        if (abs($totalDebit - $totalCredit) > 0.01) {
            throw new \InvalidArgumentException("Total Debit (Rp " . number_format($totalDebit, 0, ',', '.') . ") tidak seimbang dengan Total Kredit (Rp " . number_format($totalCredit, 0, ',', '.') . ").");
        }

        // Generate unique entry number: JE-YYYYMM-XXXX
        $period = date('Ym', strtotime($date));
        $rand = strtoupper(Str::random(4));
        $entryNumber = "JE-{$period}-{$rand}";

        while (JournalEntry::where('entry_number', $entryNumber)->exists()) {
            $rand = strtoupper(Str::random(4));
            $entryNumber = "JE-{$period}-{$rand}";
        }

        return DB::transaction(function () use (
            $entryNumber,
            $date,
            $refType,
            $refId,
            $description,
            $totalDebit,
            $createdByUserId,
            $lines
        ) {
            $entry = JournalEntry::create([
                'entry_number' => $entryNumber,
                'date' => $date,
                'reference_type' => $refType,
                'reference_id' => $refId,
                'description' => $description,
                'total_amount' => $totalDebit,
                'created_by' => $createdByUserId,
            ]);

            foreach ($lines as $line) {
                JournalEntryLine::create([
                    'journal_entry_id' => $entry->id,
                    'account_id' => $line['account_id'],
                    'type' => $line['type'],
                    'amount' => $line['amount'],
                    'notes' => $line['notes'] ?? null,
                ]);
            }

            AuditLogService::log(
                $createdByUserId,
                'create_journal_entry',
                'JournalEntry',
                $entry->id,
                null,
                [
                    'entry_number' => $entryNumber,
                    'total_amount' => $totalDebit,
                    'date' => $date,
                ]
            );

            return $entry;
        });
    }

    /**
     * Record payment and automatically generate double-entry journal entry.
     */
    public static function recordPayment(
        Order $order,
        float $amount,
        string $paymentDate,
        string $paymentMethod,
        ?string $referenceNumber,
        ?string $notes,
        int $receivedByUserId
    ): Payment {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Nominal pembayaran harus lebih besar dari 0.');
        }

        // Check unique reference if provided
        if (!empty($referenceNumber) && Payment::where('reference_number', $referenceNumber)->exists()) {
            throw new \InvalidArgumentException('Nomor referensi pembayaran sudah pernah dicatat sebelumnya.');
        }

        $paymentNumber = 'PAY-' . date('Ymd') . '-' . strtoupper(Str::random(4));
        while (Payment::where('payment_number', $paymentNumber)->exists()) {
            $paymentNumber = 'PAY-' . date('Ymd') . '-' . strtoupper(Str::random(4));
        }

        return DB::transaction(function () use (
            $order,
            $amount,
            $paymentDate,
            $paymentMethod,
            $referenceNumber,
            $notes,
            $receivedByUserId,
            $paymentNumber
        ) {
            // Find appropriate cash or bank account
            $assetAccount = Account::where('code', $paymentMethod === 'cash' ? '1001' : '1002')->first();
            if (!$assetAccount) {
                $assetAccount = Account::where('type', 'asset')->firstOrFail();
            }

            // Determine primary revenue account based on order items
            $hasHandmade = $order->items()->where('item_type', 'handmade')->exists();
            $hasSnack = $order->items()->where('item_type', 'snack')->exists();

            $revenueAccount = null;
            if ($hasHandmade && !$hasSnack) {
                $revenueAccount = Account::where('code', '4001')->first(); // Pendapatan Handmade
            } elseif ($hasSnack && !$hasHandmade) {
                $revenueAccount = Account::where('code', '4002')->first(); // Pendapatan Catering
            }

            if (!$revenueAccount) {
                $revenueAccount = Account::where('type', 'revenue')->firstOrFail();
            }

            // Create double-entry journal lines:
            // Debit: Kas/Bank (Asset increases)
            // Credit: Pendapatan (Revenue increases)
            $lines = [
                [
                    'account_id' => $assetAccount->id,
                    'type' => 'debit',
                    'amount' => $amount,
                    'notes' => "Penerimaan pembayaran pesanan {$order->order_number} ({$paymentMethod})",
                ],
                [
                    'account_id' => $revenueAccount->id,
                    'type' => 'credit',
                    'amount' => $amount,
                    'notes' => "Pendapatan dari pesanan {$order->order_number} ({$order->customer_name})",
                ],
            ];

            $journalEntry = static::createJournalEntry(
                $paymentDate,
                "Penerimaan pembayaran pesanan {$order->order_number} dari {$order->customer_name}",
                $lines,
                $receivedByUserId,
                'Payment',
                null
            );

            $payment = Payment::create([
                'payment_number' => $paymentNumber,
                'order_id' => $order->id,
                'amount' => $amount,
                'payment_date' => $paymentDate,
                'payment_method' => $paymentMethod,
                'reference_number' => $referenceNumber,
                'notes' => $notes,
                'received_by' => $receivedByUserId,
                'journal_entry_id' => $journalEntry->id,
            ]);

            // Update journal entry reference
            $journalEntry->update(['reference_id' => $payment->id]);

            // Check if order is fully paid and advance status if confirmed
            if ($order->isFullyPaid() && $order->status === 'PENDING_CONFIRMATION') {
                $order->update(['status' => 'CONFIRMED']);
            }

            AuditLogService::log(
                $receivedByUserId,
                'record_payment',
                'Payment',
                $payment->id,
                null,
                [
                    'payment_number' => $paymentNumber,
                    'order_number' => $order->order_number,
                    'amount' => $amount,
                ]
            );

            return $payment;
        });
    }

    /**
     * Compute General Ledger (Buku Besar) for an account within an optional date range.
     */
    public static function getGeneralLedger(Account $account, ?string $startDate = null, ?string $endDate = null): array
    {
        $query = JournalEntryLine::with('journalEntry')
            ->where('account_id', $account->id)
            ->whereHas('journalEntry', function ($q) use ($startDate, $endDate) {
                if ($startDate) {
                    $q->where('date', '>=', $startDate);
                }
                if ($endDate) {
                    $q->where('date', '<=', $endDate);
                }
            })
            ->join('journal_entries', 'journal_entry_lines.journal_entry_id', '=', 'journal_entries.id')
            ->orderBy('journal_entries.date', 'asc')
            ->orderBy('journal_entries.id', 'asc')
            ->select('journal_entry_lines.*');

        $lines = $query->get();

        $runningBalance = 0;
        $ledgerEntries = [];

        foreach ($lines as $line) {
            $isDebit = $line->type === 'debit';
            $debit = $isDebit ? (float) $line->amount : 0;
            $credit = !$isDebit ? (float) $line->amount : 0;

            if (in_array($account->type, ['asset', 'expense'])) {
                $runningBalance += ($debit - $credit);
            } else {
                $runningBalance += ($credit - $debit);
            }

            $ledgerEntries[] = [
                'date' => $line->journalEntry->date->format('Y-m-d'),
                'entry_number' => $line->journalEntry->entry_number,
                'description' => $line->journalEntry->description . ($line->notes ? " ({$line->notes})" : ""),
                'debit' => $debit,
                'credit' => $credit,
                'balance' => $runningBalance,
            ];
        }

        return [
            'account' => $account,
            'entries' => $ledgerEntries,
            'final_balance' => $runningBalance,
        ];
    }

    /**
     * Compute Profit and Loss (Laporan Laba Rugi).
     */
    public static function getProfitAndLoss(?string $startDate = null, ?string $endDate = null): array
    {
        $revenueAccounts = Account::where('type', 'revenue')->where('is_active', true)->get();
        $expenseAccounts = Account::where('type', 'expense')->where('is_active', true)->get();

        $revenues = [];
        $totalRevenue = 0;

        foreach ($revenueAccounts as $acc) {
            $credits = (float) JournalEntryLine::where('account_id', $acc->id)
                ->where('type', 'credit')
                ->whereHas('journalEntry', function ($q) use ($startDate, $endDate) {
                    if ($startDate) $q->where('date', '>=', $startDate);
                    if ($endDate) $q->where('date', '<=', $endDate);
                })->sum('amount');

            $debits = (float) JournalEntryLine::where('account_id', $acc->id)
                ->where('type', 'debit')
                ->whereHas('journalEntry', function ($q) use ($startDate, $endDate) {
                    if ($startDate) $q->where('date', '>=', $startDate);
                    if ($endDate) $q->where('date', '<=', $endDate);
                })->sum('amount');

            $balance = $credits - $debits;
            $revenues[] = [
                'account' => $acc,
                'balance' => $balance,
            ];
            $totalRevenue += $balance;
        }

        $expenses = [];
        $totalExpense = 0;

        foreach ($expenseAccounts as $acc) {
            $debits = (float) JournalEntryLine::where('account_id', $acc->id)
                ->where('type', 'debit')
                ->whereHas('journalEntry', function ($q) use ($startDate, $endDate) {
                    if ($startDate) $q->where('date', '>=', $startDate);
                    if ($endDate) $q->where('date', '<=', $endDate);
                })->sum('amount');

            $credits = (float) JournalEntryLine::where('account_id', $acc->id)
                ->where('type', 'credit')
                ->whereHas('journalEntry', function ($q) use ($startDate, $endDate) {
                    if ($startDate) $q->where('date', '>=', $startDate);
                    if ($endDate) $q->where('date', '<=', $endDate);
                })->sum('amount');

            $balance = $debits - $credits;
            $expenses[] = [
                'account' => $acc,
                'balance' => $balance,
            ];
            $totalExpense += $balance;
        }

        $netProfit = $totalRevenue - $totalExpense;

        return [
            'revenues' => $revenues,
            'total_revenue' => $totalRevenue,
            'expenses' => $expenses,
            'total_expense' => $totalExpense,
            'net_profit' => $netProfit,
        ];
    }
}

