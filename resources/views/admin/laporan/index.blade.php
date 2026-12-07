@extends('layouts.master')

@section('title', 'Laporan Penjualan')

@section('content')

@php
    $logoUrl = asset('images/logo/logo.jpeg');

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

    $isCashMethod = function ($order) {
        $rawMethod = strtolower(trim(
            $order->payment->payment_method
            ?? $order->payment->method
            ?? $order->payment_method
            ?? ''
        ));

        return in_array($rawMethod, ['cash', 'tunai'], true);
    };

    $ordersCollection = method_exists($orders ?? null, 'getCollection')
        ? $orders->getCollection()
        : collect($orders ?? []);

    // Ringkasan atas selalu memakai total keseluruhan dari controller agar konsisten di semua halaman pagination
    $totalPendapatanTampil = (float) ($totalPendapatan ?? 0);
    $pendapatanCashTampil = (float) ($totalCash ?? 0);
    $pendapatanQrisTampil = (float) ($totalQris ?? ($totalTransfer ?? 0));
@endphp

<div class="admin-dashboard report-dashboard">

    {{-- SIDEBAR --}}
    <aside class="admin-sidebar">

        <div class="sidebar-brand">
            <div class="brand-icon">
                @if (file_exists(public_path('images/logo/logo.jpeg')))
                    <img src="{{ $logoUrl }}" alt="Logo Dimsum Ranatavan">
                @else
                    🥟
                @endif
            </div>
            <div>
                <h5>Ranatavan</h5>
                <span>DIMSUM MANAGEMENT</span>
            </div>
        </div>

        <div class="sidebar-label">MENU UTAMA</div>

        <nav class="sidebar-menu">
            <div class="sidebar-hover-pill" aria-hidden="true"></div>

            <a href="{{ route('admin.dashboard') }}" class="sidebar-link">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.kasir.index') }}" class="sidebar-link">
                <i class="bi bi-people"></i>
                <span>Data Kasir</span>
            </a>

            <a href="{{ route('admin.kategori.index') }}" class="sidebar-link">
                <i class="bi bi-tags"></i>
                <span>Data Kategori</span>
            </a>

            <a href="{{ route('admin.varian.index') }}" class="sidebar-link">
                <i class="bi bi-grid"></i>
                <span>Data Varian</span>
            </a>

            <a href="{{ route('admin.produk.index') }}" class="sidebar-link">
                <i class="bi bi-box-seam"></i>
                <span>Data Produk</span>
            </a>

        </nav>

        <div class="sidebar-label mt-4">LAINNYA</div>

        <nav class="sidebar-menu">
            <div class="sidebar-hover-pill" aria-hidden="true"></div>

            <a href="{{ route('admin.stok.index') }}" class="sidebar-link">
                <i class="bi bi-boxes"></i>
                <span>Manajemen Stok</span>
            </a>

            <a href="{{ route('admin.laporan.index') }}" class="sidebar-link active">
                <i class="bi bi-receipt"></i>
                <span>Laporan Penjualan</span>
            </a>

        </nav>

        <div class="sidebar-bottom">

            <div class="sidebar-profile">
                <div class="profile-avatar">
                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                </div>

                <div class="profile-info">
                    <strong>{{ Auth::user()->name ?? 'Administrator' }}</strong>
                    <span>Administrator</span>
                </div>
            </div>

            <form id="logout-form" action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-button">
                    <i class="bi bi-box-arrow-left"></i>
                    Keluar
                </button>
            </form>

        </div>

    </aside>

    {{-- MAIN AREA --}}
    <main class="admin-main">

        {{-- TOPBAR --}}
        <header class="admin-topbar">

            <div>
                <div class="topbar-caption">
                    RANATAVAN DIMSUM / ADMIN
                </div>

                <h5>Laporan Penjualan</h5>
            </div>

            <div class="topbar-right">

                <div class="topbar-date">
                    <i class="bi bi-calendar3"></i>
                    {{ now()->translatedFormat('d F Y') }}
                </div>

                <div class="topbar-user">

                    <div class="topbar-avatar">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>

                    <div>
                        <strong>{{ Auth::user()->name ?? 'Administrator' }}</strong>
                        <span>Administrator</span>
                    </div>

                </div>

            </div>

        </header>

        {{-- CONTENT --}}
        <div class="dashboard-content report-page">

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
                        Rp {{ number_format($totalPendapatanTampil, 0, ',', '.') }}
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
                        {{ number_format($jumlahTransaksi ?? 0, 0, ',', '.') }}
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
                        {{ number_format($totalProdukTerjual ?? 0, 0, ',', '.') }}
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
                        Rp {{ number_format($pendapatanCashTampil, 0, ',', '.') }}
                    </div>

                    <small style="color:#927d70;">
                        Total pembayaran tunai berhasil
                    </small>
                </div>

                {{-- PENDAPATAN QRIS --}}
                <div class="report-card">
                    <div class="report-card-top">
                        <div class="report-card-icon icon-blue">
                            <i class="bi bi-qr-code-scan"></i>
                        </div>
                    </div>

                    <div class="report-card-label">Pendapatan QRIS</div>

                    <div class="report-card-value">
                        Rp {{ number_format($pendapatanQrisTampil, 0, ',', '.') }}
                    </div>

                    <small style="color:#927d70;">
                        Total pembayaran QRIS berhasil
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
                                $transaksiCash = $ordersCollection->filter(function ($order) use ($isCashMethod) {
                                    return $isCashMethod($order);
                                });

                                $transaksiQris = $ordersCollection->filter(function ($order) use ($isQrisMethod) {
                                    return $isQrisMethod($order);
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

                            @forelse($transaksiCash as $order)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="invoice-code">
                                        {{ $order->invoice_number ?? 'INV-' . $order->id }}
                                    </td>
                                    <td>
                                        {{ $order->order_date
                                            ? \Carbon\Carbon::parse($order->order_date)->format('d/m/Y H:i')
                                            : ($order->created_at ? $order->created_at->format('d/m/Y H:i') : '-') }}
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

                            {{-- BAGIAN PEMBAYARAN QRIS --}}
                            <tr>
                                <td colspan="8"
                                    style="background:#eaf2ff; color:#4779c9; font-weight:700;">
                                    <i class="bi bi-qr-code-scan"></i>
                                    PEMBAYARAN QRIS
                                </td>
                            </tr>

                            @forelse($transaksiQris as $order)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="invoice-code">
                                        {{ $order->invoice_number ?? 'INV-' . $order->id }}
                                    </td>
                                    <td>
                                        {{ $order->order_date
                                            ? \Carbon\Carbon::parse($order->order_date)->format('d/m/Y H:i')
                                            : ($order->created_at ? $order->created_at->format('d/m/Y H:i') : '-') }}
                                    </td>
                                    <td>{{ $order->user->name ?? '-' }}</td>
                                    <td>QRIS</td>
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
                                        Belum ada transaksi pembayaran QRIS.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                @if($orders->hasPages())
                    <div class="report-pagination">
                        <div class="pagination-info">
                            Menampilkan {{ $orders->firstItem() }}–{{ $orders->lastItem() }}
                            dari {{ $orders->total() }} transaksi
                        </div>

                        <div class="pagination-links">
                            {{ $orders->appends(request()->query())->onEachSide(1)->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                @endif
            </div>

            {{-- FOOTER --}}
            <footer class="dashboard-footer">
                <span>© {{ date('Y') }} Ranatavan Dimsum</span>
                <span>Made with <i class="bi bi-heart-fill"></i> for delicious moments</span>
            </footer>

        </div>

    </main>

</div>

@endsection

@push('styles')
<style>
.report-dashboard {
    --orange: #f07828;
    --orange-dark: #d95d16;
    --orange-light: #ff9d52;
    --peach: #fff1e5;
    --brown: #713d25;
    --text: #38271f;
    --muted: #9b8980;
    --ease-smooth: cubic-bezier(0.22, 1, 0.36, 1);

    min-height: 100vh;
    display: flex;
    background: #fff9f4;
    color: var(--text);
    font-family: 'DM Sans', Arial, sans-serif;
}

/* SIDEBAR */
.report-dashboard .admin-sidebar {
    width: 258px;
    min-width: 258px;
    background: #fff;
    border-right: 1px solid #f4e5d9;
    padding: 27px 17px 18px;
    display: flex;
    flex-direction: column;
}

.report-dashboard .sidebar-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 0 9px 30px;
}

.report-dashboard .brand-icon {
    width: 47px;
    height: 47px;
    border-radius: 15px;
    display: grid;
    place-items: center;
    background: #ffffff;
    border: 1.5px solid #fce3d2;
    box-shadow: 0 3px 10px rgba(240, 120, 40, .06);
    font-size: 26px;
    overflow: hidden;
    flex-shrink: 0;
}

.report-dashboard .brand-icon img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
}

.report-dashboard .sidebar-brand h5 {
    font-family: 'Playfair Display', Georgia, serif;
    font-weight: 700;
    font-size: 19px;
    margin: 0;
    color: var(--brown);
}

.report-dashboard .sidebar-brand span {
    display: block;
    color: #b58b70;
    font-size: 9px;
    letter-spacing: 1.4px;
    margin-top: 3px;
    font-weight: 800;
}

.report-dashboard .sidebar-label {
    padding: 0 11px;
    color: #b5a49a;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
    margin-bottom: 10px;
}

.report-dashboard .sidebar-menu {
    position: relative;
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.report-dashboard .sidebar-hover-pill {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 45px;
    border-radius: 10px;
    background: #ffe8d6 !important;
    border: 1.5px solid #ff9d52 !important;
    box-shadow: 0 6px 16px rgba(240, 120, 40, 0.16) !important;
    pointer-events: none;
    z-index: 0;
    opacity: 0;
    will-change: transform, width, height, opacity;
    transition:
        transform 0.32s var(--ease-smooth),
        width 0.26s var(--ease-smooth),
        height 0.26s var(--ease-smooth),
        opacity 0.2s ease;
}

.report-dashboard .sidebar-link {
    position: relative;
    z-index: 1;
    min-height: 45px;
    padding: 0 12px;
    display: flex;
    align-items: center;
    gap: 12px;
    color: #79665a;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    border-radius: 10px;
    transition: .2s ease;
}

.report-dashboard .sidebar-link i,
.report-dashboard .sidebar-link span {
    position: relative;
    z-index: 1;
}

.report-dashboard .sidebar-link i {
    font-size: 17px;
    width: 20px;
    text-align: center;
}

.report-dashboard .sidebar-link:hover,
.report-dashboard .sidebar-link.is-hovered {
    color: var(--orange-dark);
}

.report-dashboard .sidebar-link.active {
    background: linear-gradient(110deg, #f07828, #ff9d52);
    color: white;
    box-shadow: 0 6px 14px rgba(240,120,40,.22);
}

.report-dashboard .sidebar-bottom {
    margin-top: auto;
    padding-top: 20px;
    border-top: 1px solid #f1e7df;
}

.report-dashboard .sidebar-profile {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0 5px 16px;
}

.report-dashboard .profile-avatar,
.report-dashboard .topbar-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    background: #ffead8;
    color: var(--orange-dark);
    font-weight: 800;
}

.report-dashboard .profile-info strong,
.report-dashboard .topbar-user strong {
    display: block;
    font-size: 12px;
    color: var(--brown);
}

.report-dashboard .profile-info span,
.report-dashboard .topbar-user span {
    display: block;
    color: #a08f82;
    font-size: 10px;
    margin-top: 3px;
}

.report-dashboard .logout-button {
    width: 100%;
    border: 1px solid #f5dfd0;
    border-radius: 9px;
    padding: 10px;
    background: white;
    color: #bd6340;
    font-size: 12px;
    font-weight: 700;
    text-align: left;
    transition: .2s;
    cursor: pointer;
}

.report-dashboard .logout-button i {
    margin-right: 8px;
}

.report-dashboard .logout-button:hover {
    background: #fff1e5;
    border-color: #f3b18a;
    color: #b94723;
}

/* MAIN AND TOPBAR */
.report-dashboard .admin-main {
    flex: 1;
    min-width: 0;
}

.report-dashboard .admin-topbar {
    min-height: 83px;
    background: white;
    border-bottom: 1px solid #f4e5d9;
    padding: 15px 36px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.report-dashboard .topbar-caption {
    font-size: 9px;
    letter-spacing: 1.4px;
    color: #bd9278;
    font-weight: 800;
    margin-bottom: 5px;
}

.report-dashboard .admin-topbar h5 {
    margin: 0;
    color: var(--brown);
    font-size: 19px;
    font-weight: 800;
}

.report-dashboard .topbar-right {
    display: flex;
    align-items: center;
    gap: 25px;
}

.report-dashboard .topbar-date {
    color: #8e7e72;
    font-size: 12px;
}

.report-dashboard .topbar-date i {
    margin-right: 6px;
    color: var(--orange);
}

.report-dashboard .topbar-user {
    display: flex;
    align-items: center;
    gap: 9px;
    padding-left: 20px;
    border-left: 1px solid #f1e7df;
}

.report-dashboard .topbar-avatar {
    width: 36px;
    height: 36px;
}

/* CONTENT */
.report-dashboard .dashboard-content.report-page {
    background: transparent;
    padding: 30px 36px;
    max-width: 1600px;
    margin: auto;
    min-height: auto;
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

.report-pagination {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 18px;
    padding-top: 15px;
    border-top: 1px solid #f1e8e1;
}

.pagination-info {
    color: #998477;
    font-size: 11px;
}

.pagination-links {
    margin-left: auto;
}

.pagination-links .pagination {
    margin-bottom: 0;
    gap: 4px;
}

.pagination-links .page-link {
    color: #ed7628;
    border-color: #f0e1d6;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 600;
}

.pagination-links .page-link svg {
    width: 13px !important;
    height: 13px !important;
    display: block;
}

.pagination-links .page-item.active .page-link {
    background: #ed7628;
    border-color: #ed7628;
    color: white;
}

.pagination-links .page-link:hover {
    background: #ed7628;
    border-color: #ed7628;
    color: white;
}

/* FOOTER */
.report-dashboard .dashboard-footer {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    padding: 23px 0 5px;
    margin-top: 25px;
    border-top: 1px solid #f0e3d9;
    color: #a39488;
    font-size: 10px;
}

.report-dashboard .dashboard-footer i {
    color: #ed7542;
    font-size: 9px;
}

@media (max-width: 992px) {
    .report-summary {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 850px) {
    .report-dashboard .admin-sidebar {
        width: 215px;
        min-width: 215px;
    }

    .report-dashboard .dashboard-content.report-page {
        padding: 24px 20px;
    }

    .report-dashboard .admin-topbar {
        padding: 15px 20px;
    }

    .report-dashboard .topbar-date {
        display: none;
    }
}

@media (max-width: 600px) {
    .report-dashboard {
        display: block;
    }

    .report-dashboard .admin-sidebar {
        width: 100%;
        min-width: 0;
        padding: 15px;
    }

    .report-dashboard .sidebar-menu {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .report-dashboard .dashboard-content.report-page {
        padding: 17px;
    }

    .report-summary {
        grid-template-columns: 1fr;
    }

    .report-header h2 {
        font-size: 22px;
    }

    .report-pagination {
        align-items: flex-start;
        flex-direction: column;
    }

    .pagination-links {
        margin-left: 0;
    }
}
</style>
@endpush