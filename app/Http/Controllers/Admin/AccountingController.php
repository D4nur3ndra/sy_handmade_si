<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use App\Models\Order;
use App\Models\Payment;
use App\Services\AccountingService;
use App\Services\AuditLogService;
use App\Services\DatabaseErrorLogService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AccountingController extends Controller
{
    /**
     * Chart of Accounts (COA)
     */
    public function accounts()
    {
        $accounts = Account::orderBy('code', 'asc')->get()->groupBy('type');
        return view('admin.accounting.accounts', compact('accounts'));
    }

    public function storeAccount(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:accounts,code',
            'name' => 'required|string|max:100',
            'type' => 'required|in:asset,liability,equity,revenue,expense',
            'description' => 'nullable|string|max:500',
        ]);

        $account = Account::create([
            'code' => trim($validated['code']),
            'name' => trim($validated['name']),
            'type' => $validated['type'],
            'description' => $validated['description'] ?? null,
            'is_active' => true,
        ]);

        AuditLogService::log(Auth::id(), 'create_account', 'Account', $account->id, null, ['code' => $account->code, 'name' => $account->name]);

        return back()->with('success', "Akun COA '{$account->code} - {$account->name}' berhasil ditambahkan.");
    }

    /**
     * General Journal (Jurnal Umum)
     */
    public function journal(Request $request)
    {
        $query = JournalEntry::with(['lines.account', 'creator']);

        if ($request->filled('month')) {
            $date = Carbon::parse($request->month . '-01');
            $query->whereYear('date', $date->year)->whereMonth('date', $date->month);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('entry_number', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $entries = $query->orderBy('date', 'desc')->orderBy('id', 'desc')->paginate(15)->withQueryString();

        $accounts = Account::where('is_active', true)->orderBy('code', 'asc')->get();

        return view('admin.accounting.journal', compact('entries', 'accounts'));
    }

    public function createJournal()
    {
        $accounts = Account::where('is_active', true)->orderBy('code', 'asc')->get();
        return view('admin.accounting.create-journal', compact('accounts'));
    }

    public function storeJournal(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'description' => 'required|string|max:500',
            'lines' => 'required|array|min:2',
            'lines.*.account_id' => 'required|exists:accounts,id',
            'lines.*.type' => 'required|in:debit,credit',
            'lines.*.amount' => 'required|numeric|min:0.01',
            'lines.*.notes' => 'nullable|string|max:255',
        ]);

        try {
            $entry = AccountingService::createJournalEntry(
                $validated['date'],
                $validated['description'],
                $validated['lines'],
                Auth::id(),
                'Manual',
                null
            );

            return redirect()->route('admin.accounting.journal')->with('success', "Jurnal umum {$entry->entry_number} berhasil disimpan dengan prinsip double-entry seimbang.");
        } catch (QueryException $e) {
            DatabaseErrorLogService::logQueryException($e);
            return back()->withInput()->with('error', DatabaseErrorLogService::formatUserMessage($e));
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * General Ledger (Buku Besar)
     */
    public function ledger(Request $request)
    {
        $accounts = Account::where('is_active', true)->orderBy('code', 'asc')->get();
        $selectedAccount = null;
        $ledgerData = null;

        $accountId = $request->query('account_id') ?: ($accounts->first() ? $accounts->first()->id : null);
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        if ($accountId) {
            $selectedAccount = Account::findOrFail($accountId);
            $ledgerData = AccountingService::getGeneralLedger($selectedAccount, $startDate, $endDate);
        }

        return view('admin.accounting.ledger', compact('accounts', 'selectedAccount', 'ledgerData', 'startDate', 'endDate'));
    }

    /**
     * Financial Reports (Laporan Keuangan)
     */
    public function reports(Request $request)
    {
        $startDate = $request->query('start_date') ?: now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->query('end_date') ?: now()->endOfMonth()->format('Y-m-d');

        $pnl = AccountingService::getProfitAndLoss($startDate, $endDate);

        // Cash & Bank balances
        $cashAccounts = Account::where('type', 'asset')->whereIn('code', ['1001', '1002'])->get();

        return view('admin.accounting.reports', compact('pnl', 'cashAccounts', 'startDate', 'endDate'));
    }

    /**
     * Export General Journal to PDF
     */
    public function exportPdf(Request $request)
    {
        $query = JournalEntry::with(['lines.account', 'creator']);

        if ($request->filled('month')) {
            $date = Carbon::parse($request->month . '-01');
            $query->whereYear('date', $date->year)->whereMonth('date', $date->month);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }

        $entries = $query->orderBy('date', 'asc')->get();
        $dateLabel = $request->month ?: ($request->start_date ? "{$request->start_date} s/d {$request->end_date}" : 'Semua Periode');

        $pdf = Pdf::loadView('admin.accounting.pdf-journal', compact('entries', 'dateLabel'));
        return $pdf->download("Jurnal_Umum_SY_Handmade_{$dateLabel}.pdf");
    }

    /**
     * Export General Journal to CSV/Excel
     */
    public function exportExcel(Request $request)
    {
        $query = JournalEntry::with(['lines.account', 'creator']);

        if ($request->filled('month')) {
            $date = Carbon::parse($request->month . '-01');
            $query->whereYear('date', $date->year)->whereMonth('date', $date->month);
        }

        $entries = $query->orderBy('date', 'asc')->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="Jurnal_Umum_SY_Handmade_' . date('Ymd_His') . '.csv"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($entries) {
            $output = fopen('php://output', 'w');
            // Add UTF-8 BOM for Excel compatibility
            fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($output, ['No. Jurnal', 'Tanggal', 'Keterangan', 'Kode Akun', 'Nama Akun', 'Posisi', 'Nominal (Rp)', 'Catatan']);

            foreach ($entries as $entry) {
                foreach ($entry->lines as $line) {
                    fputcsv($output, [
                        $entry->entry_number,
                        $entry->date->format('Y-m-d'),
                        $entry->description,
                        $line->account->code,
                        $line->account->name,
                        strtoupper($line->type),
                        $line->amount,
                        $line->notes,
                    ]);
                }
            }

            fclose($output);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Laporan Penjualan Harian (Daily Sales Report)
     */
    public function dailySales(Request $request)
    {
        $selectedDate = $request->query('date') ?: date('Y-m-d');

        // Pesanan yang masuk pada tanggal tersebut
        $orders = Order::with(['items', 'customer', 'payments'])
            ->whereDate('created_at', $selectedDate)
            ->latest()
            ->get();

        // Pembayaran riil (kas/bank) yang diterima pada tanggal tersebut
        $payments = Payment::with(['order', 'receiver'])
            ->whereDate('payment_date', $selectedDate)
            ->latest()
            ->get();

        $totalDailyRevenue = (float) $payments->sum('amount');
        $totalDailyOrders = $orders->count();
        $totalDailyOrderValue = (float) $orders->sum(function ($ord) {
            return $ord->final_total ?? $ord->estimated_total;
        });

        // Komposisi item terjual
        $handmadeItemsCount = 0;
        $handmadeRevenue = 0;
        $snackItemsCount = 0;
        $snackRevenue = 0;

        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                if ($item->item_type === 'handmade') {
                    $handmadeItemsCount += $item->quantity;
                    $handmadeRevenue += (float) $item->subtotal;
                } elseif ($item->item_type === 'snack') {
                    $snackItemsCount += $item->quantity;
                    $snackRevenue += (float) $item->subtotal;
                }
            }
        }

        return view('admin.accounting.daily-sales', compact(
            'selectedDate',
            'orders',
            'payments',
            'totalDailyRevenue',
            'totalDailyOrders',
            'totalDailyOrderValue',
            'handmadeItemsCount',
            'handmadeRevenue',
            'snackItemsCount',
            'snackRevenue'
        ));
    }

    /**
     * Export Laporan Penjualan Harian ke Excel / CSV
     */
    public function exportDailySalesExcel(Request $request)
    {
        $selectedDate = $request->query('date') ?: date('Y-m-d');

        $orders = Order::with(['items', 'customer', 'payments'])
            ->whereDate('created_at', $selectedDate)
            ->latest()
            ->get();

        $payments = Payment::with(['order', 'receiver'])
            ->whereDate('payment_date', $selectedDate)
            ->latest()
            ->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="Laporan_Penjualan_Harian_SY_Handmade_' . $selectedDate . '.csv"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($orders, $payments, $selectedDate) {
            $output = fopen('php://output', 'w');
            fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($output, ['LAPORAN PENJUALAN HARIAN - SY HANDMADE']);
            fputcsv($output, ['Tanggal:', $selectedDate]);
            fputcsv($output, ['Dicetak pada:', date('Y-m-d H:i:s')]);
            fputcsv($output, []);

            fputcsv($output, ['--- DAFTAR PESANAN MASUK HARIAN ---']);
            fputcsv($output, ['No. Pesanan', 'Jam', 'Pelanggan', 'No. Kontak', 'Status', 'Rincian Produk', 'Total Nilai (Rp)']);

            foreach ($orders as $ord) {
                $itemDetails = $ord->items->map(function ($it) {
                    return $it->item_name . ' (' . $it->quantity . 'x)';
                })->implode('; ');

                fputcsv($output, [
                    $ord->order_number,
                    $ord->created_at->format('H:i'),
                    $ord->customer_name,
                    $ord->customer_phone,
                    $ord->status_label,
                    $itemDetails,
                    $ord->final_total ?? $ord->estimated_total,
                ]);
            }

            fputcsv($output, []);
            fputcsv($output, ['--- DAFTAR PENERIMAAN PEMBAYARAN KAS HARIAN ---']);
            fputcsv($output, ['No. Kwitansi', 'Terkait Pesanan', 'Pelanggan', 'Metode Bayar', 'Referensi', 'Nominal (Rp)']);

            foreach ($payments as $pay) {
                fputcsv($output, [
                    $pay->payment_number,
                    $pay->order->order_number ?? '-',
                    $pay->order->customer_name ?? '-',
                    strtoupper($pay->payment_method),
                    $pay->reference_number ?? '-',
                    $pay->amount,
                ]);
            }

            fputcsv($output, []);
            fputcsv($output, ['TOTAL NILAI PESANAN HARI INI:', $orders->sum(fn($o) => $o->final_total ?? $o->estimated_total)]);
            fputcsv($output, ['TOTAL KAS DITERIMA HARI INI:', $payments->sum('amount')]);

            fclose($output);
        };

        return response()->stream($callback, 200, $headers);
    }
}

