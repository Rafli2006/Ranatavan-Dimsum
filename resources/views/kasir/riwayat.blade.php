@extends('layouts.master')

@section('title', 'Riwayat Penjualan')

@section('content')

@php
    $logoUrl = asset('images/logo/logo.jpeg');
    $metodeDipilih = strtolower(request('metode', $metodeAktif ?? 'semua'));

    if (!in_array($metodeDipilih, ['semua', 'cash', 'qris'])) {
        $metodeDipilih = 'semua';
    }
@endphp

<div class="admin-dashboard cashier-dashboard cashier-history-page">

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

        <div class="sidebar-label">MENU KASIR</div>

        <nav class="sidebar-menu">
            <a href="{{ route('kasir.dashboard') }}" class="sidebar-link">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('kasir.transaksi') }}" class="sidebar-link">
                <i class="bi bi-cart-plus"></i>
                <span>Transaksi Baru</span>
            </a>

            <a href="{{ route('kasir.riwayat') }}" class="sidebar-link active">
                <i class="bi bi-receipt"></i>
                <span>Riwayat Penjualan</span>
            </a>
        </nav>

        <div class="sidebar-label mt-4">INFORMASI</div>

        <div class="sidebar-info-box">
            <div class="info-box-icon">
                <i class="bi bi-cup-hot"></i>
            </div>
            <div>
                <strong>Selamat Bekerja!</strong>
                <p>Berikan pelayanan terbaik kepada pelanggan Ranatavan Dimsum.</p>
            </div>
        </div>

        <div class="sidebar-bottom">
            <div class="sidebar-profile">
                <div class="profile-avatar">
                    {{ strtoupper(substr(Auth::user()->name ?? 'K', 0, 1)) }}
                </div>
                <div class="profile-info">
                    <strong>{{ Auth::user()->name ?? 'Kasir' }}</strong>
                    <span>Kasir</span>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">
                    <i class="bi bi-box-arrow-left"></i>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- MAIN --}}
    <main class="admin-main">

        <header class="admin-topbar">
            <div>
                <div class="topbar-caption">
                    RANATAVAN DIMSUM / CASHIER
                </div>
                <h5>Riwayat Penjualan</h5>
            </div>

            <div class="topbar-right">
                <div class="topbar-date">
                    <i class="bi bi-calendar3"></i>
                    {{ now()->translatedFormat('d F Y') }}
                </div>

                <a href="{{ route('kasir.dashboard') }}" class="btn-back-orange">
                    <i class="bi bi-arrow-left"></i>
                    Kembali
                </a>

                <div class="topbar-user">
                    <div class="topbar-avatar">
                        {{ strtoupper(substr(Auth::user()->name ?? 'K', 0, 1)) }}
                    </div>
                    <div>
                        <strong>{{ Auth::user()->name ?? 'Kasir' }}</strong>
                        <span>Kasir</span>
                    </div>
                </div>
            </div>
        </header>

        <div class="dashboard-content">

            {{-- BANNER --}}
            <section class="cashier-welcome-banner">
                <div class="welcome-content">
                    <span class="welcome-tag">
                        <i class="bi bi-receipt-cutoff"></i>
                        SALES HISTORY
                    </span>

                    <h2>Riwayat Penjualan</h2>

                    <p>
                        Daftar transaksi yang telah diproses oleh kasir.
                        Pantau pemasukan dan pembayaran pelanggan.
                    </p>

                    <div class="welcome-date">
                        <i class="bi bi-calendar-check"></i>
                        {{ now()->translatedFormat('l, d F Y') }}
                    </div>
                </div>

                <div class="welcome-decoration">
                    <span>🧾</span>
                </div>
            </section>

            {{-- HEADING --}}
            <div class="section-heading">
                <div>
                    <span class="section-eyebrow">DATA TRANSAKSI</span>
                    <h3>Daftar Transaksi</h3>
                    <p>Pantau seluruh transaksi penjualan.</p>
                </div>

                <div class="history-count-badge">
                    {{ $riwayat->count() }} Transaksi
                </div>
            </div>

            {{-- FILTER --}}
            <div class="history-panel-card">

                <form method="GET"
                      action="{{ route('kasir.riwayat') }}"
                      class="history-filter-form">

                    <div class="history-method-group">
                        <a href="{{ route('kasir.riwayat', array_filter([
                            'cari' => request('cari'),
                            'tanggal' => request('tanggal')
                        ])) }}"
                           class="history-method-btn {{ $metodeDipilih === 'semua' ? 'active' : '' }}">
                            Semua
                        </a>

                        <a href="{{ route('kasir.riwayat', array_filter([
                            'metode' => 'cash',
                            'cari' => request('cari'),
                            'tanggal' => request('tanggal')
                        ])) }}"
                           class="history-method-btn {{ $metodeDipilih === 'cash' ? 'active' : '' }}">
                            Cash
                        </a>

                        <a href="{{ route('kasir.riwayat', array_filter([
                            'metode' => 'qris',
                            'cari' => request('cari'),
                            'tanggal' => request('tanggal')
                        ])) }}"
                           class="history-method-btn {{ $metodeDipilih === 'qris' ? 'active' : '' }}">
                            QRIS
                        </a>
                    </div>

                    <input type="text"
                           name="cari"
                           value="{{ request('cari') }}"
                           class="history-input"
                           placeholder="Cari kode transaksi...">

                    <input type="date"
                           name="tanggal"
                           value="{{ request('tanggal') }}"
                           class="history-input">

                    <button type="submit" class="history-btn-primary">
                        <i class="bi bi-funnel"></i>
                        Filter
                    </button>

                    @if(request()->filled('cari') ||
                        request()->filled('tanggal') ||
                        $metodeDipilih !== 'semua')
                        <a href="{{ route('kasir.riwayat') }}"
                           class="history-btn-reset">
                            Reset
                        </a>
                    @endif
                </form>

                {{-- TABLE --}}
                @if($riwayat->count() > 0)

                    <div class="table-responsive">
                        <table class="history-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Transaksi</th>
                                    <th>Tanggal</th>
                                    <th>Metode</th>
                                    <th>Total Bayar</th>
                                    <th>Dibayar</th>
                                    <th>Kembalian</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($riwayat as $index => $item)

                                    @php
                                        $metode = strtolower(
                                            $item->payment->payment_method ?? '-'
                                        );

                                        $total = (float) $item->total_price;

                                        $statusPembayaran = strtolower(
                                            $item->payment->payment_status
                                            ?? 'pending'
                                        );

                                        $statusOrder = strtolower(
                                            $item->status ?? 'pending'
                                        );

                                        $sudahLunas = (
                                            $statusPembayaran === 'success'
                                            && $statusOrder === 'paid'
                                        );

                                        $status = $sudahLunas
                                            ? 'success'
                                            : (
                                                $statusOrder === 'expired'
                                                || $statusPembayaran === 'expired'
                                                    ? 'expired'
                                                    : (
                                                        $statusOrder === 'failed'
                                                        || $statusPembayaran === 'failed'
                                                        || $statusPembayaran === 'deny'
                                                        || $statusPembayaran === 'cancel'
                                                            ? 'failed'
                                                            : 'pending'
                                                    )
                                            );

                                        $dibayar = (float) (
                                            $item->amount_paid ?? 0
                                        );

                                        $kembalian = (float) (
                                            $item->change_amount ?? 0
                                        );

                                        if ($metode === 'qris' && $sudahLunas) {
                                            $dibayar = $total;
                                        }
                                    @endphp

                                    <tr>
                                        <td>{{ $index + 1 }}</td>

                                        <td>
                                            <strong>
                                                {{ $item->invoice_number }}
                                            </strong>
                                        </td>

                                        <td>
                                            {{ $item->created_at
                                                ? $item->created_at->format('d/m/Y H:i')
                                                : '-' }}
                                        </td>

                                        <td>
                                            @if($metode === 'qris')
                                                <span class="history-method-badge is-qris">
                                                    QRIS
                                                </span>
                                            @elseif($metode === 'cash')
                                                <span class="history-method-badge is-cash">
                                                    Cash
                                                </span>
                                            @else
                                                -
                                            @endif
                                        </td>

                                        <td>
                                            <strong class="history-amount">
                                                Rp {{ number_format($total, 0, ',', '.') }}
                                            </strong>
                                        </td>

                                        <td>
                                            Rp {{ number_format($dibayar, 0, ',', '.') }}
                                        </td>

                                        <td>
                                            Rp {{ number_format($kembalian, 0, ',', '.') }}
                                        </td>

                                        <td>
                                            @if($status === 'success')
                                                <span class="status-badge status-success">
                                                    Lunas
                                                </span>
                                            @elseif($status === 'pending')
                                                <span class="status-badge status-pending">
                                                    Menunggu
                                                </span>
                                            @elseif($status === 'expired')
                                                <span class="status-badge status-expired">
                                                    Kedaluwarsa
                                                </span>
                                            @else
                                                <span class="status-badge status-failed">
                                                    Gagal
                                                </span>
                                            @endif
                                        </td>

                                        {{-- AKSI STRUK --}}
                                        <td>
                                            @if($sudahLunas)
                                                <a href="{{ route('kasir.transaksi.struk', $item->id) }}"
                                                   class="history-receipt-btn"
                                                   target="_blank">
                                                    <i class="bi bi-receipt"></i>
                                                    Lihat Struk
                                                </a>
                                            @else
                                                <span class="history-no-receipt">
                                                    Belum tersedia
                                                </span>
                                            @endif
                                        </td>
                                    </tr>

                                @endforeach
                            </tbody>
                        </table>
                    </div>

                @else

                    <div class="history-empty-state">
                        <div class="empty-icon-wrap">🧾</div>
                        <h4>Belum Ada Transaksi</h4>
                        <p>
                            Belum ada transaksi yang sesuai dengan filter.
                        </p>

                        <a href="{{ route('kasir.transaksi') }}"
                           class="history-btn-primary">
                            <i class="bi bi-cart-plus"></i>
                            Buat Transaksi Baru
                        </a>
                    </div>

                @endif

            </div>

            <footer class="dashboard-footer">
                <span>© {{ date('Y') }} Ranatavan Dimsum</span>
                <span>Cashier Management System</span>
            </footer>

        </div>
    </main>
</div>

@endsection

@push('styles')
<style>
.cashier-history-page {
    --orange: #f07828;
    --orange-dark: #d95d16;
    --brown: #713d25;
    --muted: #9b8980;
    display: flex;
    min-height: 100vh;
    background: #fff9f4;
    color: #38271f;
}

.cashier-history-page .admin-sidebar {
    width: 258px;
    min-width: 258px;
    min-height: 100vh;
    background: white;
    border-right: 1px solid #f4e5d9;
    padding: 27px 17px 18px;
    display: flex;
    flex-direction: column;
}

.cashier-history-page .sidebar-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 0 9px;
    margin-bottom: 32px;
}

.cashier-history-page .brand-icon {
    width: 47px;
    height: 47px;
    border-radius: 15px;
    background: #ffffff;
    border: 1.5px solid #fce3d2;
    box-shadow: 0 3px 10px rgba(240, 120, 40, .06);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 25px;
    overflow: hidden;
    flex-shrink: 0;
}

.cashier-history-page .brand-icon img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
}

.cashier-history-page .sidebar-brand h5 {
    font-size: 18px;
    font-weight: 800;
    color: var(--brown);
    margin: 0;
}

.cashier-history-page .sidebar-brand span,
.cashier-history-page .sidebar-label {
    font-size: 10px;
    color: var(--muted);
    font-weight: 700;
    letter-spacing: 1px;
}

.cashier-history-page .sidebar-label {
    padding: 0 12px;
    margin-bottom: 10px;
}

.cashier-history-page .sidebar-menu {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.cashier-history-page .sidebar-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px;
    border-radius: 10px;
    text-decoration: none;
    color: #79675e;
    font-size: 13px;
    font-weight: 600;
}

.cashier-history-page .sidebar-link.active {
    color: white;
    background: linear-gradient(120deg,#f58b3e,#e96620);
}

.cashier-history-page .sidebar-info-box {
    background: #fff8f2;
    border: 1px solid #f5e2d2;
    border-radius: 14px;
    padding: 14px;
    display: flex;
    align-items: flex-start;
    gap: 11px;
}

.cashier-history-page .info-box-icon {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background: #ffead8;
    color: var(--orange-dark);
    display: grid;
    place-items: center;
    font-size: 16px;
    flex-shrink: 0;
}

.cashier-history-page .sidebar-info-box strong {
    display: block;
    font-size: 12px;
    color: var(--brown);
    margin-bottom: 4px;
}

.cashier-history-page .sidebar-info-box p {
    margin: 0;
    font-size: 11px;
    line-height: 1.45;
    color: #968377;
}

.cashier-history-page .sidebar-bottom {
    margin-top: auto;
}

.cashier-history-page .sidebar-profile,
.cashier-history-page .topbar-user {
    display: flex;
    align-items: center;
    gap: 10px;
}

.cashier-history-page .sidebar-profile {
    padding: 12px 8px;
    border-top: 1px solid #f3e9e2;
}

.cashier-history-page .profile-avatar,
.cashier-history-page .topbar-avatar {
    width: 38px;
    height: 38px;
    border-radius: 12px;
    background: #fff1e5;
    color: var(--orange-dark);
    display: flex;
    justify-content: center;
    align-items: center;
    font-weight: 800;
}

.cashier-history-page .profile-info strong,
.cashier-history-page .topbar-user strong {
    display: block;
    font-size: 12px;
    color: var(--brown);
}

.cashier-history-page .profile-info span,
.cashier-history-page .topbar-user span {
    font-size: 10px;
    color: var(--muted);
}

.cashier-history-page .logout-button {
    width: 100%;
    border: 0;
    background: #fff3eb;
    color: #c65b27;
    border-radius: 9px;
    padding: 11px;
    font-weight: 700;
    cursor: pointer;
}

.cashier-history-page .admin-main {
    flex: 1;
    min-width: 0;
}

.cashier-history-page .admin-topbar {
    min-height: 83px;
    background: white;
    border-bottom: 1px solid #f4e5d9;
    padding: 15px 36px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}

.cashier-history-page .topbar-caption {
    font-size: 9px;
    color: #b19b8e;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.cashier-history-page .admin-topbar h5 {
    color: var(--brown);
    font-size: 19px;
    font-weight: 800;
    margin: 5px 0 0;
}

.cashier-history-page .topbar-right {
    display: flex;
    align-items: center;
    gap: 15px;
}

.cashier-history-page .topbar-date {
    font-size: 12px;
    color: #88766d;
}

.cashier-history-page .btn-back-orange,
.cashier-history-page .history-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 10px 15px;
    border-radius: 9px;
    background: linear-gradient(120deg,#f58b3e,#e96620);
    color: white;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    border: 0;
    cursor: pointer;
}

.cashier-history-page .dashboard-content {
    max-width: 1600px;
    padding: 30px 36px;
    margin: auto;
}

.cashier-history-page .cashier-welcome-banner {
    min-height: 185px;
    padding: 28px 34px;
    border-radius: 18px;
    background: linear-gradient(115deg,#fff0e3,#ffe1c8);
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 30px;
}

.cashier-history-page .welcome-tag {
    color: #d96524;
    font-size: 10px;
    font-weight: 800;
}

.cashier-history-page .cashier-welcome-banner h2 {
    color: var(--brown);
    font-size: 27px;
    font-weight: 800;
    margin: 12px 0 8px;
}

.cashier-history-page .cashier-welcome-banner p {
    color: #95766a;
    font-size: 13px;
}

.cashier-history-page .welcome-decoration {
    font-size: 75px;
}

.cashier-history-page .section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
}

.cashier-history-page .section-eyebrow {
    color: var(--orange);
    font-size: 10px;
    font-weight: 800;
}

.cashier-history-page .section-heading h3 {
    color: var(--brown);
    font-size: 21px;
    font-weight: 800;
    margin: 5px 0;
}

.cashier-history-page .section-heading p {
    color: var(--muted);
    font-size: 12px;
}

.cashier-history-page .history-count-badge {
    background: #fff0e3;
    color: var(--orange-dark);
    padding: 8px 14px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 800;
}

.cashier-history-page .history-panel-card {
    background: white;
    border: 1px solid #f1e5dc;
    border-radius: 16px;
    padding: 24px;
}

.cashier-history-page .history-filter-form {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
    margin-bottom: 22px;
}

.cashier-history-page .history-method-group {
    display: flex;
    background: #fff5ed;
    border-radius: 10px;
    padding: 3px;
}

.cashier-history-page .history-method-btn {
    padding: 8px 14px;
    border-radius: 8px;
    color: var(--brown);
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
}

.cashier-history-page .history-method-btn.active {
    background: var(--orange);
    color: white;
}

.cashier-history-page .history-input {
    padding: 10px 14px;
    border: 1px solid #eaded5;
    border-radius: 9px;
    font-size: 13px;
}

.cashier-history-page .history-btn-reset {
    padding: 10px 14px;
    border: 1px solid #eaded5;
    border-radius: 9px;
    color: var(--brown);
    text-decoration: none;
    font-size: 12px;
}

.cashier-history-page .history-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}

.cashier-history-page .history-table th {
    background: #fff9f4;
    color: var(--brown);
    padding: 13px;
    text-align: left;
    font-size: 11px;
    white-space: nowrap;
}

.cashier-history-page .history-table td {
    padding: 14px 13px;
    border-bottom: 1px solid #f4ebe4;
    white-space: nowrap;
}

.cashier-history-page .history-method-badge,
.cashier-history-page .status-badge {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 800;
}

.cashier-history-page .is-cash,
.cashier-history-page .status-success {
    background: #eaf7ef;
    color: #1c7c43;
}

.cashier-history-page .is-qris {
    background: #fff0e3;
    color: var(--orange-dark);
}

.cashier-history-page .status-pending {
    background: #fff4d9;
    color: #a16b00;
}

.cashier-history-page .status-expired,
.cashier-history-page .status-failed {
    background: #ffe9e9;
    color: #c0392b;
}

.cashier-history-page .history-amount {
    color: var(--orange-dark);
}

/* TOMBOL LIHAT STRUK */
.cashier-history-page .history-receipt-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 8px 12px;
    border-radius: 8px;
    background: #eaf7ef;
    color: #1c7c43;
    text-decoration: none;
    font-size: 11px;
    font-weight: 800;
    transition: .2s;
}

.cashier-history-page .history-receipt-btn:hover {
    background: #1c7c43;
    color: white;
}

.cashier-history-page .history-no-receipt {
    color: #a7958a;
    font-size: 11px;
    font-style: italic;
}

.cashier-history-page .history-empty-state {
    text-align: center;
    padding: 45px 20px;
    background: #fff9f4;
    border-radius: 14px;
}

.cashier-history-page .empty-icon-wrap {
    font-size: 35px;
}

.cashier-history-page .history-empty-state h4 {
    color: var(--brown);
}

.cashier-history-page .history-empty-state p {
    color: var(--muted);
    font-size: 13px;
}

.cashier-history-page .dashboard-footer {
    display: flex;
    justify-content: space-between;
    border-top: 1px solid #f0e5dc;
    padding-top: 20px;
    margin-top: 35px;
    color: #a7958a;
    font-size: 10px;
}

@media(max-width: 900px) {
    .cashier-history-page .admin-sidebar {
        width: 210px;
        min-width: 210px;
    }

    .cashier-history-page .dashboard-content {
        padding: 20px;
    }
}

@media(max-width: 700px) {
    .cashier-history-page {
        flex-direction: column;
    }

    .cashier-history-page .admin-sidebar {
        width: 100%;
        min-width: 100%;
        min-height: auto;
    }

    .cashier-history-page .admin-topbar {
        padding: 15px;
    }

    .cashier-history-page .topbar-date,
    .cashier-history-page .topbar-user {
        display: none;
    }

    .cashier-history-page .dashboard-content {
        padding: 15px;
    }

    .cashier-history-page .history-panel-card {
        padding: 12px;
    }

    .cashier-history-page .history-input {
        width: 100%;
    }

    .cashier-history-page .dashboard-footer {
        flex-direction: column;
        gap: 8px;
    }
}
</style>
@endpush