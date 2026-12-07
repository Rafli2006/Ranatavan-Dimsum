<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan Ranatavan Dimsum</title>

    <style>
        @page {
            margin: 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #3f3027;
            font-size: 10px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #ed7628;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #ed7628;
            font-size: 21px;
            margin: 0 0 6px;
        }

        .header p {
            color: #77675d;
            margin: 3px 0;
            font-size: 10px;
        }

        .period {
            text-align: center;
            margin-bottom: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .summary {
            width: 100%;
            margin-bottom: 22px;
            border-collapse: separate;
            border-spacing: 6px;
        }

        .summary td {
            width: 25%;
            padding: 12px;
            background: #fff3e9;
            border: 1px solid #f4d9c5;
        }

        .summary-label {
            color: #806b5d;
            font-size: 9px;
        }

        .summary-value {
            color: #d96620;
            font-size: 15px;
            font-weight: bold;
            margin-top: 5px;
        }

        h3 {
            color: #493326;
            font-size: 13px;
            margin-bottom: 10px;
        }

        table.transactions {
            width: 100%;
            border-collapse: collapse;
        }

        .transactions th {
            background: #ed7628;
            color: white;
            padding: 10px 7px;
            font-size: 9px;
            text-align: left;
        }

        .transactions td {
            border: 1px solid #eadfd6;
            padding: 9px 7px;
            font-size: 9px;
        }

        .transactions tr:nth-child(even) {
            background: #fffaf6;
        }

        .section-cash td {
            background: #e8f7ed;
            color: #269653;
            font-weight: bold;
            padding: 10px;
        }

        .section-qris td {
            background: #eaf2ff;
            color: #4779c9;
            font-weight: bold;
            padding: 10px;
        }

        .subtotal td {
            background: #fff5eb;
            font-weight: bold;
        }

        .total-row td {
            background: #fff0e3;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 20px !important;
            color: #927d70;
        }

        .footer {
            margin-top: 25px;
            padding-top: 10px;
            border-top: 1px solid #eadfd6;
            text-align: right;
            font-size: 9px;
            color: #927d70;
        }
    </style>
</head>

<body>

    @php
        $isCashMethod = function ($order) {
            $rawMethod = strtolower(trim(
                $order->payment->payment_method
                ?? $order->payment->method
                ?? $order->payment_method
                ?? ''
            ));

            return in_array($rawMethod, ['cash', 'tunai'], true);
        };

        $isQrisMethod = function ($order) {
            $rawMethod = strtolower(trim(
                $order->payment->payment_method
                ?? $order->payment->method
                ?? $order->payment_method
                ?? ''
            ));

            return in_array($rawMethod, ['qris', 'qr_code', 'gopay', 'shopeepay', 'dana', 'ovo', 'midtrans'], true)
                || str_contains($rawMethod, 'qris');
        };

        $transaksiCash = $orders->filter(fn ($order) => $isCashMethod($order));
        $transaksiQris = $orders->filter(fn ($order) => $isQrisMethod($order));

        $pendapatanCashPdf = (float) ($totalCash ?? $transaksiCash->sum('total_price'));
        $pendapatanQrisPdf = (float) ($totalQris ?? ($totalTransfer ?? $transaksiQris->sum('total_price')));
        $totalPendapatanPdf = (float) ($totalPendapatan ?? $orders->sum('total_price'));
    @endphp

    <div class="header">
        <h1>RANATAVAN DIMSUM</h1>
        <p>LAPORAN PENJUALAN</p>
        <p>Laporan resmi transaksi penjualan Ranatavan Dimsum</p>
    </div>

    <div class="period">
        Periode:
        {{ $tanggalMulai
            ? \Carbon\Carbon::parse($tanggalMulai)->format('d/m/Y')
            : 'Semua tanggal' }}
        s/d
        {{ $tanggalAkhir
            ? \Carbon\Carbon::parse($tanggalAkhir)->format('d/m/Y')
            : 'Sekarang' }}
    </div>

    {{-- RINGKASAN --}}
    <table class="summary">
        <tr>
            <td>
                <div class="summary-label">TOTAL PENDAPATAN</div>
                <div class="summary-value">
                    Rp {{ number_format($totalPendapatanPdf, 0, ',', '.') }}
                </div>
            </td>

            <td>
                <div class="summary-label">TRANSAKSI BERHASIL</div>
                <div class="summary-value">
                    {{ number_format($jumlahTransaksi ?? $orders->count(), 0, ',', '.') }}
                </div>
            </td>

            <td>
                <div class="summary-label">PENDAPATAN CASH</div>
                <div class="summary-value">
                    Rp {{ number_format($pendapatanCashPdf, 0, ',', '.') }}
                </div>
            </td>

            <td>
                <div class="summary-label">PENDAPATAN QRIS</div>
                <div class="summary-value">
                    Rp {{ number_format($pendapatanQrisPdf, 0, ',', '.') }}
                </div>
            </td>
        </tr>
    </table>

    <h3>Riwayat Transaksi Penjualan</h3>

    {{-- SATU TABEL DENGAN DUA BAGIAN --}}
    <table class="transactions">
        <thead>
            <tr>
                <th>No</th>
                <th>Invoice</th>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th>Metode Pembayaran</th>
                <th>Total Pembayaran</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>

            {{-- BAGIAN CASH --}}
            <tr class="section-cash">
                <td colspan="7">PEMBAYARAN TUNAI (CASH)</td>
            </tr>

            @forelse($transaksiCash as $index => $order)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $order->invoice_number ?? 'INV-' . $order->id }}</td>
                    <td>
                        {{ $order->order_date
                            ? \Carbon\Carbon::parse($order->order_date)->format('d/m/Y H:i')
                            : '-' }}
                    </td>
                    <td>{{ $order->user->name ?? '-' }}</td>
                    <td>Cash</td>
                    <td>
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </td>
                    <td>Berhasil</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty">
                        Belum ada transaksi pembayaran tunai.
                    </td>
                </tr>
            @endforelse

            <tr class="subtotal">
                <td colspan="5" style="text-align:right;">
                    SUBTOTAL CASH
                </td>
                <td colspan="2">
                    Rp {{ number_format($pendapatanCashPdf, 0, ',', '.') }}
                </td>
            </tr>

            {{-- BAGIAN QRIS --}}
            <tr class="section-qris">
                <td colspan="7">PEMBAYARAN QRIS</td>
            </tr>

            @forelse($transaksiQris as $index => $order)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $order->invoice_number ?? 'INV-' . $order->id }}</td>
                    <td>
                        {{ $order->order_date
                            ? \Carbon\Carbon::parse($order->order_date)->format('d/m/Y H:i')
                            : '-' }}
                    </td>
                    <td>{{ $order->user->name ?? '-' }}</td>
                    <td>QRIS</td>
                    <td>
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </td>
                    <td>Berhasil</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty">
                        Belum ada transaksi pembayaran QRIS.
                    </td>
                </tr>
            @endforelse

            <tr class="subtotal">
                <td colspan="5" style="text-align:right;">
                    SUBTOTAL QRIS
                </td>
                <td colspan="2">
                    Rp {{ number_format($pendapatanQrisPdf, 0, ',', '.') }}
                </td>
            </tr>

            {{-- TOTAL KESELURUHAN --}}
            <tr class="total-row">
                <td colspan="5" style="text-align:right;">
                    TOTAL PENDAPATAN KESELURUHAN
                </td>
                <td colspan="2">
                    Rp {{ number_format($totalPendapatanPdf, 0, ',', '.') }}
                </td>
            </tr>

        </tbody>
    </table>

    <div class="footer">
        Dicetak pada:
        {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}
        <br>
        Ranatavan Dimsum · Laporan Penjualan
    </div>

</body>
</html>