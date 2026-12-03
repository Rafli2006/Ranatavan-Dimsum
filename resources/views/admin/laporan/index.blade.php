
@extends('layouts.master')

@section('title', 'Laporan Penjualan')

@section('content')

<style>
    .report-page {
        background: #fffaf6;
        padding: 28px;
        min-height: 100vh;
        color: #493326;
    }

    
    .report-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;

        background: #ffffff;
        border: 1px solid #f0e4da;
        border-radius: 13px;
        padding: 23px 25px;
        margin-bottom: 25px;

        box-shadow: 0 3px 12px rgba(90, 55, 30, .04);
    }


    .report-subtitle {
        color: #ed7628;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.5px;
        margin-bottom: 7px;
    }

    .report-header h2 {
        font-size: 27px;
        font-weight: 700;
        margin-bottom: 5px;
        color: #493326;
    }

    .report-header p {
        color: #927d70;
        font-size: 13px;
        margin: 0;
    }

    .report-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 17px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: .2s ease;
    }

    .btn-report-dashboard {
        background: white;
        color: #ed7628;
        border: 1px solid #f5c49f;
    }

    .btn-report-dashboard:hover,
    .btn-report-dashboard:focus {
        background: #fff0e5 !important;
        color: #ed7628 !important;
        border-color: #f5b17d !important;
    }

    .btn-report-pdf {
        background: #ed7628;
        color: white;
        border: 1px solid #ed7628;
    }

    .btn-report-pdf:hover,
    .btn-report-pdf:focus {
        background: #d96019 !important;
        color: white !important;
        border-color: #d96019 !important;
    }

    .report-summary {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 17px;
        margin-bottom: 25px;
    }

    .report-card {
        background: white;
        border: 1px solid #f2e6dc;
        border-radius: 13px;
        padding: 19px;
        box-shadow: 0 3px 12px rgba(90, 55, 30, .04);
    }

    .report-card-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .report-card-icon {
        width: 43px;
        height: 43px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .icon-orange {
        background: #fff0e3;
        color: #ed7628;
    }

    .icon-green {
        background: #e8f7ed;
        color: #269653;
    }

    .icon-blue {
        background: #eaf2ff;
        color: #4779c9;
    }

    .icon-purple {
        background: #f2eaff;
        color: #8956c7;
    }

    .report-card-label {
        color: #927d70;
        font-size: 12px;
        margin-bottom: 6px;
    }

    .report-card-value {
        color: #493326;
        font-size: 21px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .report-panel {
        background: white;
        border: 1px solid #f0e4da;
        border-radius: 13px;
        padding: 21px;
        margin-bottom: 23px;
        box-shadow: 0 3px 12px rgba(90, 55, 30, .04);
    }

    .report-panel-title {
        font-size: 16px;
        font-weight: 700;
        color: #493326;
        margin-bottom: 5px;
    }

    .report-panel-desc {
        color: #9b887b;
        font-size: 12px;
        margin-bottom: 18px;
    }

    .report-form label {
        display: block;
        color: #725a49;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .report-form .form-control {
        border: 1px solid #eadbd0;
        border-radius: 8px;
        padding: 10px 12px;
        font-size: 13px;
        color: #493326;
    }

    .report-form .form-control:focus {
        border-color: #ed7628;
        box-shadow: 0 0 0 3px rgba(237, 118, 40, .12);
    }

    .btn-filter {
        background: #ed7628;
        color: white;
        border: 1px solid #ed7628;
        border-radius: 8px;
        padding: 10px 17px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-filter:hover {
        background: #d96019;
        color: white;
    }

    .btn-reset {
        background: white;
        color: #ed7628;
        border: 1px solid #f2c6a5;
        border-radius: 8px;
        padding: 10px 17px;
        font-size: 13px;
        text-decoration: none;
    }

    .btn-reset:hover {
        background: #fff0e5;
        color: #ed7628;
    }

    .best-product {
        display: flex;
        align-items: center;
        gap: 15px;
        background: #fff8f2;
        border: 1px solid #f5e3d4;
        border-radius: 11px;
        padding: 17px;
    }

    .best-product-icon {
        width: 48px;
        height: 48px;
        background: #fff0e3;
        color: #ed7628;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }

    .best-product small {
        color: #927d70;
        font-size: 11px;
    }

    .best-product h5 {
        font-size: 15px;
        font-weight: 700;
        margin: 4px 0;
        color: #493326;
    }

    .best-product p {
        font-size: 12px;
        color: #ed7628;
        margin: 0;
        font-weight: 600;
    }

    .report-table-wrap {
        overflow-x: auto;
    }

    .report-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        min-width: 750px;
    }

    .report-table thead th {
        background: linear-gradient(135deg, #f07828, #ed6820);
        color: white;
        font-size: 12px;
        font-weight: 600;
        padding: 14px 13px;
        white-space: nowrap;
        border: none;
    }

    .report-table thead th:first-child {
        border-radius: 8px 0 0 0;
    }

    .report-table thead th:last-child {
        border-radius: 0 8px 0 0;
    }

    .report-table tbody td {
        padding: 14px 13px;
        font-size: 12px;
        color: #624b3c;
        border-bottom: 1px solid #f1e8e1;
        vertical-align: middle;
    }

    .report-table tbody tr:hover {
        background: #fffaf6;
    }

    .invoice-code {
        color: #d96620;
        font-weight: 700;
    }

    .payment-badge {
        display: inline-block;
        padding: 5px 9px;
        background: #e8f7ed;
        color: #269653;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .btn-detail {
        background: #fff0e3;
        border: 1px solid #f7d2b5;
        color: #e87528;
        padding: 6px 11px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 11px;
        font-weight: 600;
        display: inline-block;
    }

    .btn-detail:hover {
        background: #ffe3ce;
        color: #d96019;
    }

    .report-empty {
        text-align: center;
        padding: 40px 15px !important;
        color: #a28f82 !important;
    }

    .report-empty i {
        display: block;
        font-size: 32px;
        color: #e8b58f;
        margin-bottom: 10px;
    }

    .report-pagination {
        margin-top: 18px;
    }

    .report-pagination .page-link {
        color: #ed7628;
        border-color: #f0e1d6;
        font-size: 12px;
    }

    .report-pagination .active .page-link {
        background: #ed7628;
        border-color: #ed7628;
        color: white;
    }

    @media (max-width: 992px) {
        .report-summary {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 576px) {
        .report-page {
            padding: 17px;
        }

        .report-summary {
            grid-template-columns: 1fr;
        }

        .report-header h2 {
            font-size: 22px;
        }
    }
</style>

<div class="report-page">

    {{-- HEADER --}}
    <div class="report-header">
        <div>
            <div class="report-subtitle">MANAJEMEN LAPORAN</div>
            <h2>Laporan Penjualan</h2>
            <p>Pantau pendapatan dan riwayat transaksi Ranatavan Dimsum.</p>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('admin.dashboard') }}"
               class="report-btn btn-report-dashboard">
                <i class="bi bi-arrow-left"></i> Dashboard
            </a>

            <a href="{{ route('admin.laporan.cetak-pdf', request()->query()) }}"
               class="report-btn btn-report-pdf">
                <i class="bi bi-file-earmark-pdf"></i> Cetak PDF
            </a>
        </div>
    </div>

    {{-- RINGKASAN --}}
    <div class="report-summary">

        <div class="report-card">
            <div class="report-card-top">
                <div class="report-card-icon icon-orange">
                    <i class="bi bi-wallet2"></i>
                </div>
            </div>
            <div class="report-card-label">Total Pendapatan</div>
            <div class="report-card-value">
                Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
            </div>
        </div>

        <div class="report-card">
            <div class="report-card-top">
                <div class="report-card-icon icon-green">
                    <i class="bi bi-receipt"></i>
                </div>
            </div>
            <div class="report-card-label">Jumlah Transaksi Berhasil</div>
            <div class="report-card-value">
                {{ number_format($jumlahTransaksi, 0, ',', '.') }}
            </div>
        </div>

        <div class="report-card">
            <div class="report-card-top">
                <div class="report-card-icon icon-blue">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
            <div class="report-card-label">Total Produk Terjual</div>
            <div class="report-card-value">
                {{ number_format($totalProdukTerjual, 0, ',', '.') }}
            </div>
        </div>

        <div class="report-card">
            <div class="report-card-top">
                <div class="report-card-icon icon-purple">
                    <i class="bi bi-trophy"></i>
                </div>
            </div>
            <div class="report-card-label">Produk Terlaris</div>
            <div class="report-card-value" style="font-size: 16px;">
                {{ $produkTerlaris?->product?->name ?? 'Belum ada' }}
            </div>
            @if($produkTerlaris)
                <small style="color:#ed7628;">
                    {{ $produkTerlaris->total_terjual }} terjual
                </small>
            @endif
        </div>

        {{-- PENDAPATAN CASH --}}
        <div class="report-card">
            <div class="report-card-top">
                <div class="report-card-icon icon-green">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>

            <div class="report-card-label">Pendapatan Cash</div>

            <div class="report-card-value">
                Rp {{ number_format($totalCash, 0, ',', '.') }}
            </div>

            <small style="color:#927d70;">
                Total pembayaran tunai berhasil
            </small>
        </div>

        {{-- PENDAPATAN TRANSFER --}}
        <div class="report-card">
            <div class="report-card-top">
                <div class="report-card-icon icon-blue">
                    <i class="bi bi-bank"></i>
                </div>
            </div>

            <div class="report-card-label">Pendapatan Transfer</div>

            <div class="report-card-value">
                Rp {{ number_format($totalTransfer, 0, ',', '.') }}
            </div>

            <small style="color:#927d70;">
                Total pembayaran transfer berhasil
            </small>
        </div>


    </div>

    {{-- FILTER TANGGAL --}}
    <div class="report-panel">
        <div class="report-panel-title">
            <i class="bi bi-calendar-range" style="color:#ed7628;"></i>
            Filter Periode Laporan
        </div>
        <div class="report-panel-desc">
            Pilih rentang tanggal untuk melihat laporan penjualan.
        </div>

        <form action="{{ route('admin.laporan.index') }}"
              method="GET"
              class="report-form">

            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="tanggal_mulai">Tanggal Mulai</label>
                    <input type="date"
                           name="tanggal_mulai"
                           id="tanggal_mulai"
                           class="form-control"
                           value="{{ $tanggalMulai }}">
                </div>

                <div class="col-md-4">
                    <label for="tanggal_akhir">Tanggal Akhir</label>
                    <input type="date"
                           name="tanggal_akhir"
                           id="tanggal_akhir"
                           class="form-control"
                           value="{{ $tanggalAkhir }}">
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn-filter">
                        <i class="bi bi-search"></i> Terapkan
                    </button>

                    <a href="{{ route('admin.laporan.index') }}"
                       class="btn-reset">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>
            </div>

            @error('tanggal_akhir')
                <div class="text-danger small mt-2">{{ $message }}</div>
            @enderror
        </form>
    </div>

    {{-- PRODUK TERLARIS --}}
    <div class="report-panel">
        <div class="report-panel-title">
            <i class="bi bi-award" style="color:#ed7628;"></i>
            Produk Terlaris
        </div>
        <div class="report-panel-desc">
            Produk dengan jumlah penjualan tertinggi pada periode yang dipilih.
        </div>

        @if($produkTerlaris && $produkTerlaris->product)
            <div class="best-product">
                <div class="best-product-icon">
                    <i class="bi bi-trophy-fill"></i>
                </div>
                <div>
                    <small>Produk paling banyak terjual</small>
                    <h5>{{ $produkTerlaris->product->name }}</h5>
                    <p>{{ number_format($produkTerlaris->total_terjual) }} produk terjual</p>
                </div>
            </div>
        @else
            <div class="best-product">
                <div class="best-product-icon">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div>
                    <h5>Belum ada data penjualan</h5>
                    <small>Produk terlaris akan muncul setelah ada transaksi berhasil.</small>
                </div>
            </div>
        @endif
    </div>

    {{-- RIWAYAT TRANSAKSI --}}
    <div class="report-panel">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <div class="report-panel-title">
                    <i class="bi bi-clock-history" style="color:#ed7628;"></i>
                    Riwayat Transaksi Penjualan
                </div>
                <div class="report-panel-desc mb-0">
                    Daftar transaksi dengan pembayaran berhasil.
                </div>
            </div>

            <span class="badge rounded-pill"
                  style="background:#fff0e3;color:#ed7628;padding:9px 13px;">
                {{ $orders->total() }} Transaksi
            </span>
        </div>

        <div class="report-table-wrap">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Invoice</th>
                        <th>Tanggal</th>
                        <th>Kasir</th>
                        <th>Metode Pembayaran</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Detail</th>
                    </tr>
                </thead>

                
                <tbody>
                    @php
                        $transaksiCash = $orders->getCollection()->filter(function ($order) {
                            return strtolower(trim($order->payment->payment_method ?? '')) === 'cash';
                        });

                        $transaksiTransfer = $orders->getCollection()->filter(function ($order) {
                            return strtolower(trim($order->payment->payment_method ?? '')) === 'transfer';
                        });
                    @endphp

                    {{-- BAGIAN PEMBAYARAN CASH --}}
                    <tr>
                        <td colspan="8"
                            style="background:#e8f7ed; color:#269653; font-weight:700;">
                            <i class="bi bi-cash-stack"></i>
                            PEMBAYARAN TUNAI (CASH)
                        </td>
                    </tr>

                    @forelse($transaksiCash as $index => $order)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="invoice-code">
                                {{ $order->invoice_number ?? 'INV-' . $order->id }}
                            </td>
                            <td>
                                {{ $order->order_date
                                    ? \Carbon\Carbon::parse($order->order_date)->format('d/m/Y H:i')
                                    : '-' }}
                            </td>
                            <td>{{ $order->user->name ?? '-' }}</td>
                            <td>Cash</td>
                            <td class="fw-bold">
                                Rp {{ number_format($order->total_price, 0, ',', '.') }}
                            </td>
                            <td><span class="payment-badge">Berhasil</span></td>
                            <td>
                                <a href="{{ route('admin.laporan.detail', $order->id) }}"
                                class="btn-detail">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-3">
                                Belum ada transaksi pembayaran tunai.
                            </td>
                        </tr>
                    @endforelse

                    {{-- BAGIAN PEMBAYARAN TRANSFER --}}
                    <tr>
                        <td colspan="8"
                            style="background:#eaf2ff; color:#4779c9; font-weight:700;">
                            <i class="bi bi-bank"></i>
                            PEMBAYARAN TRANSFER
                        </td>
                    </tr>

                    @forelse($transaksiTransfer as $index => $order)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="invoice-code">
                                {{ $order->invoice_number ?? 'INV-' . $order->id }}
                            </td>
                            <td>
                                {{ $order->order_date
                                    ? \Carbon\Carbon::parse($order->order_date)->format('d/m/Y H:i')
                                    : '-' }}
                            </td>
                            <td>{{ $order->user->name ?? '-' }}</td>
                            <td>Transfer</td>
                            <td class="fw-bold">
                                Rp {{ number_format($order->total_price, 0, ',', '.') }}
                            </td>
                            <td><span class="payment-badge">Berhasil</span></td>
                            <td>
                                <a href="{{ route('admin.laporan.detail', $order->id) }}"
                                class="btn-detail">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-3">
                                Belum ada transaksi pembayaran transfer.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        @if($orders->hasPages())
            <div class="report-pagination">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

    <div class="text-center pb-2" style="color:#ad998b;font-size:11px;">
        Ranatavan Dimsum · Laporan Penjualan
    </div>

</div>

@endsection
