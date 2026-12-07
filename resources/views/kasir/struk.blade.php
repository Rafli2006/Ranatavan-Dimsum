<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk {{ $order->invoice_number }} - Ranatavan Dimsum</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            background: #f3f4f6;
            font-family: Arial, sans-serif;
            color: #222;
        }

        .receipt {
            width: 100%;
            max-width: 380px;
            margin: auto;
            padding: 25px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 3px 15px rgba(0,0,0,.08);
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header img {
            width: 75px;
            height: 75px;
            object-fit: contain;
            margin-bottom: 8px;
        }

        .header h2 {
            margin: 5px 0;
            font-size: 20px;
        }

        .header p {
            margin: 4px 0;
            font-size: 12px;
            color: #666;
        }

        .divider {
            border-top: 1px dashed #999;
            margin: 15px 0;
        }

        .info {
            font-size: 12px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin: 7px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th {
            text-align: left;
            padding: 8px 0;
            border-bottom: 1px solid #ddd;
        }

        td {
            padding: 8px 0;
            vertical-align: top;
        }

        .right {
            text-align: right;
        }

        .total {
            font-size: 15px;
            font-weight: bold;
        }

        .status {
            margin-top: 18px;
            padding: 10px;
            text-align: center;
            border: 1px dashed #198754;
            color: #198754;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #666;
        }

        .actions {
            max-width: 380px;
            margin: 15px auto;
            display: flex;
            gap: 10px;
        }

        .actions a,
        .actions button {
            flex: 1;
            padding: 11px;
            border: none;
            border-radius: 5px;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-print {
            background: #198754;
            color: white;
        }

        .btn-back {
            background: #6c757d;
            color: white;
        }

        @media print {
            body {
                padding: 0;
                background: white;
            }

            .receipt {
                max-width: 100%;
                box-shadow: none;
                border-radius: 0;
            }

            .actions {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="receipt">

    <div class="header">
        <img src="{{ asset('images/logo/logo.jpeg') }}" alt="Logo Ranatavan Dimsum">

        <h2>RANATAVAN DIMSUM</h2>
        <p>Terima kasih telah berbelanja</p>
    </div>

    <div class="divider"></div>

    <div class="info">
        <div class="info-row">
            <span>No. Invoice</span>
            <strong>{{ $order->invoice_number }}</strong>
        </div>

        <div class="info-row">
            <span>Tanggal</span>
            <span>{{ $order->order_date ? \Carbon\Carbon::parse($order->order_date)->format('d/m/Y H:i') : $order->created_at->format('d/m/Y H:i') }}</span>
        </div>

        <div class="info-row">
            <span>Kasir</span>
            <span>{{ $order->user?->name ?? '-' }}</span>
        </div>

        <div class="info-row">
            <span>Pembayaran</span>
            <span>{{ strtoupper($order->payment?->payment_method ?? '-') }}</span>
        </div>
    </div>

    <div class="divider"></div>

    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th class="right">Qty</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($order->orderDetails as $detail)
                <tr>
                    <td>
                        <strong>{{ $detail->product?->name ?? 'Produk' }}</strong>

                        @if ($detail->productSize)
                            <br>
                            <small>{{ $detail->productSize->name }}</small>
                        @endif

                        <br>
                        <small>
                            Rp{{ number_format($detail->price, 0, ',', '.') }}
                        </small>
                    </td>

                    <td class="right">
                        {{ $detail->quantity }}
                    </td>

                    <td class="right">
                        Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="divider"></div>

    <div class="info">
        <div class="info-row total">
            <span>TOTAL</span>
            <span>Rp{{ number_format($order->total_price, 0, ',', '.') }}</span>
        </div>

        <div class="info-row">
            <span>Uang Dibayar</span>
            <span>Rp{{ number_format($order->amount_paid, 0, ',', '.') }}</span>
        </div>

        @if (strtolower($order->payment?->payment_method ?? '') === 'cash')
            <div class="info-row">
                <span>Kembalian</span>
                <span>Rp{{ number_format($order->change_amount, 0, ',', '.') }}</span>
            </div>
        @endif
    </div>

    <div class="status">
        PEMBAYARAN LUNAS
    </div>

    <div class="footer">
        <p>Terima kasih atas kunjungan Anda!</p>
        <strong>Ranatavan Dimsum</strong>
    </div>

</div>

<div class="actions">
    <a href="{{ route('kasir.riwayat') }}" class="btn-back">
        Kembali
    </a>

    <button onclick="window.print()" class="btn-print">
        Cetak Struk
    </button>
</div>

</body>
</html>
