<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jurnal Umum - SY Handmade</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #1e293b;
            margin: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #0284c7;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            color: #0c4a6e;
            text-transform: uppercase;
        }
        .header h2 {
            margin: 4px 0;
            font-size: 14px;
            color: #0369a1;
        }
        .header p {
            margin: 0;
            font-size: 10px;
            color: #64748b;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            text-align: left;
        }
        th {
            background-color: #f1f5f9;
            color: #334155;
            font-size: 10px;
            text-transform: uppercase;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .font-bold {
            font-weight: bold;
        }
        .credit-indent {
            padding-left: 20px;
        }
        .entry-header {
            background-color: #e0f2fe;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            font-size: 9px;
            color: #94a3b8;
            text-align: right;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>SY Handmade & Snack Catering</h1>
        <h2>Jurnal Umum (General Journal)</h2>
        <p>Periode: {{ $dateLabel }} &bull; Bu Endang - Semarang</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 70px;">Tanggal</th>
                <th style="width: 90px;">No. Jurnal</th>
                <th style="width: 70px;">Kode Akun</th>
                <th>Nama Akun & Keterangan</th>
                <th class="text-right" style="width: 90px;">Debit (Rp)</th>
                <th class="text-right" style="width: 90px;">Kredit (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @php $grandDebit = 0; $grandCredit = 0; @endphp
            @foreach($entries as $entry)
                <tr class="entry-header">
                    <td>{{ $entry->date->format('d/m/Y') }}</td>
                    <td class="font-bold">{{ $entry->entry_number }}</td>
                    <td colspan="4">{{ $entry->description }}</td>
                </tr>
                @foreach($entry->lines as $line)
                    @php
                        if($line->type === 'debit') $grandDebit += $line->amount;
                        else $grandCredit += $line->amount;
                    @endphp
                    <tr>
                        <td></td>
                        <td></td>
                        <td class="font-bold text-center">{{ $line->account->code ?? '-' }}</td>
                        <td class="{{ $line->type === 'credit' ? 'credit-indent' : '' }}">
                            {{ $line->account->name ?? '-' }}
                            @if($line->notes)
                                <span style="color: #64748b; font-size: 9px; font-style: italic;">({{ $line->notes }})</span>
                            @endif
                        </td>
                        <td class="text-right">
                            {{ $line->type === 'debit' ? number_format($line->amount, 0, ',', '.') : '-' }}
                        </td>
                        <td class="text-right">
                            {{ $line->type === 'credit' ? number_format($line->amount, 0, ',', '.') : '-' }}
                        </td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #f8fafc; font-weight: bold; border-top: 2px solid #0369a1;">
                <td colspan="4" class="text-right">TOTAL KESELURUHAN (BALANCE):</td>
                <td class="text-right">{{ number_format($grandDebit, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($grandCredit, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        Dicetak otomatis oleh Sistem SY Handmade pada: {{ date('d F Y, H:i') }} WIB
    </div>
</body>
</html>

