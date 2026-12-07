@extends('layouts.master')

@section('title', 'Detail Transaksi')

@section('content')

@php
    $rawMethod = strtolower(trim(
        $order->payment->payment_method
        ?? $order->payment->method
        ?? $order->payment_method
        ?? ''
    ));

    if (in_array($rawMethod, ['qris', 'qr_code', 'gopay', 'shopeepay', 'dana', 'ovo', 'midtrans'], true) || str_contains($rawMethod, 'qris')) {
        $labelMetode = 'QRIS';
    } elseif (in_array($rawMethod, ['cash', 'tunai'], true)) {
        $labelMetode = 'Cash';
    } else {
        $labelMetode = strtoupper($rawMethod) ?: '-';
    }
@endphp

<style>
    .detail-page {
        background: #fffaf6;
        min-height: 100vh;
        padding: 28px;
        color: #493326;
    }

    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 24px;
    }

    .detail-header h2 {
        font-size: 25px;
        font-weight: 700;
        margin: 5px 0;
    }

    .detail-header p {
        color: #927d70;
        font-size: 13px;
        margin: 0;
    }

    .detail-label {
        color: #ed7628;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.3px;
    }

    .detail-back {
        background: white;
        color: #ed7628;
        border: 1px solid #f5c49f;
        border-radius: 9px;
        padding: 10px 16px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .detail-back:hover {
        background: #fff0e5;
        color: #ed7628;
    }

    .detail-panel {
        background: white;
        border: 1px solid #f0e4da;
        border-radius: 13px;
        padding: 22px;
        margin-bottom: 20px;
        box-shadow: 0 3px 12px rgba(90, 55, 30, .04);
    }

    .detail-panel h5 {
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .detail-info {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
    }

    .detail-info small {
        display: block;
        color: #9b887b;
        font-size: 11px;
        margin-bottom: 5px;
    }

    .detail-info strong {
        font-size: 13px;
        color: #493326;
    }

    .detail-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        min-width: 550px;
    }

    .detail-table th {
        background: linear-gradient(135deg, #f07828, #ed6820);
        color: white;
        padding: 13px;
        font-size: 12px;
        text-align: left;
    }

    .detail-table th:first-child {
        border-radius: 8px 0 0 0;
    }

    .detail-table th:last-child {
        border-radius: 0 8px 0 0;
    }

    .detail-table td {
        padding: 13px;
        border-bottom: 1px solid #f1e8e1;
        font-size: 12px;
        color: #624b3c;
    }

    .detail-total {
        margin-top: 18px;
        margin-left: auto;
        max-width: 330px;
        background: #fff8f2;
        border: 1px solid #f5e3d4;
        border-radius: 10px;
        padding: 17px;
    }

    .detail-total div {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        font-size: 13px;
    }

    .detail-total strong {
        color: #ed7628;
        font-size: 18px;
    }

    .detail-status {
        display: inline-block;
        background: #e8f7ed;
        color: #269653;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    @media(max-width: 576px) {
        .detail-page {
            padding: 17px;
        }

        .detail-info {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="detail-page">

    <div class="detail-header">
        <div>
            <div class="detail-label">MANAJEMEN LAPORAN</div>
            <h2>Detail Transaksi</h2>
            <p>Informasi lengkap transaksi penjualan Ranatavan Dimsum.</p>
        </div>

        <a href="{{ route('admin.laporan.index') }}"
           class="detail-back">
            <i class="bi bi-arrow-left"></i> Kembali ke Laporan
        </a>
    </div>

    <div class="detail-panel">
        <h5><i class="bi bi-receipt" style="color:#ed7628;"></i> Informasi Transaksi</h5>

        <div class="detail-info">
            <div>
                <small>Nomor Invoice</small>
                <strong>{{ $order->invoice_number ?? 'INV-' . $order->id }}</strong>
            </div>

            <div>
                <small>Tanggal Transaksi</small>
                <strong>
                    {{ $order->order_date
                        ? \Carbon\Carbon::parse($order->order_date)->format('d/m/Y H:i')
                        : '-' }}
                </strong>
            </div>

            <div>
                <small>Nama Kasir</small>
                <strong>{{ $order->user->name ?? '-' }}</strong>
            </div>

            <div>
                <small>Metode Pembayaran</small>
                <strong>{{ $labelMetode }}</strong>
            </div>

            <div>
                <small>ID Transaksi Pembayaran</small>
                <strong>{{ $order->payment->transaction_id ?? '-' }}</strong>
            </div>

            <div>
                <small>Status Pembayaran</small>
                <span class="detail-status">
                    <i class="bi bi-check-circle-fill"></i> Berhasil
                </span>
            </div>
        </div>
    </div>

    <div class="detail-panel">
        <h5><i class="bi bi-bag-check" style="color:#ed7628;"></i> Rincian Produk</h5>

        <div class="table-responsive">
            <table class="detail-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($order->orderDetails as $index => $detail)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $detail->product->name ?? '-' }}</td>
                            <td>{{ number_format($detail->quantity) }}</td>
                            <td>
                                Rp {{ number_format($detail->price, 0, ',', '.') }}
                            </td>
                            <td>
                                Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                Belum ada rincian produk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="detail-total">
            <div>
                <span>Total Pembayaran</span>
                <strong>
                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                </strong>
            </div>
        </div>
    </div>

    <div class="text-center" style="color:#ad998b;font-size:11px;">
        Ranatavan Dimsum · Detail Transaksi
    </div>

</div>

@endsection