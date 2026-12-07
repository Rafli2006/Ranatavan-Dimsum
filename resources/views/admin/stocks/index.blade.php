@extends('layouts.master')

@section('title', 'Manajemen Stok')

@section('content')

@php
    $logoUrl = asset('images/logo/logo.jpeg');
@endphp

<div class="admin-dashboard stock-dashboard">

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

            <a href="{{ route('admin.stok.index') }}" class="sidebar-link active">
                <i class="bi bi-boxes"></i>
                <span>Manajemen Stok</span>
            </a>

            <a href="{{ route('admin.laporan.index') }}" class="sidebar-link">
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

        <div class="table-responsive">
            <table class="table stock-table align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Produk</th>
                        <th>Ukuran</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @php $no = 1; @endphp

                    @forelse($products as $product)
                        @foreach($product->sizes as $size)
                            @php
                                $searchText = mb_strtolower(trim(($product->name ?? '') . ' ' . ($size->name ?? '')));
                                $stockImage = null;

                                if (str_contains($searchText, 'bakar') && str_contains($searchText, 'mentai')) {
                                    $stockImage = 'dimsum bakar mentai.jpeg';
                                } elseif (str_contains($searchText, 'bakar')) {
                                    $stockImage = 'dimsum bakar.jpeg';
                                } elseif (str_contains($searchText, 'goreng') && str_contains($searchText, 'mentai')) {
                                    if (str_contains($searchText, '6')) {
                                        $stockImage = 'dimsum goreng mentai isi 6.jpeg';
                                    } elseif (str_contains($searchText, '3')) {
                                        $stockImage = 'dimsum goreng mentai isi 3.jpeg';
                                    } else {
                                        $stockImage = file_exists(public_path('images/products/dimsum goreng mentai isi 3.jpeg'))
                                            ? 'dimsum goreng mentai isi 3.jpeg'
                                            : 'dimsum goreng mentai isi 6.jpeg';
                                    }
                                } elseif (str_contains($searchText, 'goreng')) {
                                    if (str_contains($searchText, '6')) {
                                        $stockImage = 'dimsum goreng isi 6.jpeg';
                                    } elseif (str_contains($searchText, '3')) {
                                        $stockImage = 'dimsum goreng isi 3.jpeg';
                                    } else {
                                        $stockImage = file_exists(public_path('images/products/dimsum goreng isi 3.jpeg'))
                                            ? 'dimsum goreng isi 3.jpeg'
                                            : 'dimsum goreng isi 6.jpeg';
                                    }
                                } elseif (str_contains($searchText, 'mentai')) {
                                    if (str_contains($searchText, '6')) {
                                        $stockImage = 'dimsum mentai isi 6.jpeg';
                                    } elseif (str_contains($searchText, '3')) {
                                        $stockImage = 'dimsum mentai isi 3.jpeg';
                                    } else {
                                        $stockImage = 'dimsum mentai isi 6.jpeg';
                                    }
                                } elseif (str_contains($searchText, 'ori') || str_contains($searchText, 'original')) {
                                    if (str_contains($searchText, '6')) {
                                        $stockImage = 'dimsum ori isi 6.jpeg';
                                    } elseif (str_contains($searchText, '3')) {
                                        $stockImage = 'dimsum ori isi 3.jpeg';
                                    } else {
                                        $stockImage = 'dimsum ori isi 6.jpeg';
                                    }
                                }

                                $stockImagePath = $stockImage
                                    ? public_path('images/products/' . $stockImage)
                                    : null;

                                $stockImageExists = $stockImagePath && file_exists($stockImagePath);
                            @endphp

                            <tr>
                                <td>{{ $no++ }}</td>

                                <td>
                                    <div class="stock-product">
                                        <div class="product-icon">
                                            @if($stockImageExists)
                                                <img
                                                    src="{{ asset('images/products/' . rawurlencode($stockImage)) }}"
                                                    alt="{{ $product->name }}"
                                                    loading="lazy"
                                                >
                                            @else
                                                🥟
                                            @endif
                                        </div>
                                        <strong>{{ $product->name }}</strong>
                                    </div>
                                </td>

                                <td>
                                    <span class="size-label">{{ $size->name }}</span>
                                </td>

                                <td>
                                    Rp{{ number_format($size->price, 0, ',', '.') }}
                                </td>

                                <td>
                                    <strong class="stock-number">
                                        {{ number_format($size->stock) }}
                                    </strong>
                                    <small>unit</small>
                                </td>

                                <td>
                                    @if($size->stock <= 0)
                                        <span class="stock-status empty">
                                            <i class="bi bi-x-circle-fill"></i> Habis
                                        </span>
                                    @elseif($size->stock <= 5)
                                        <span class="stock-status low">
                                            <i class="bi bi-exclamation-circle-fill"></i> Menipis
                                        </span>
                                    @else
                                        <span class="stock-status available">
                                            <i class="bi bi-check-circle-fill"></i> Tersedia
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <button type="button" class="btn-stock"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalStok{{ $size->id }}">
                                        <i class="bi bi-pencil-square"></i>
                                        Kelola
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <div>🥟</div>
                                    <h5>Belum Ada Persediaan</h5>
                                    <p>Produk belum memiliki ukuran aktif.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- RIWAYAT PERUBAHAN STOK --}}
    <div class="stock-card history-card">

        <div class="card-heading">
            <div class="heading-left">
                <div class="heading-icon">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div>
                    <h5>Riwayat Perubahan Stok</h5>
                    <p>Catatan aktivitas penambahan dan pengurangan stok.</p>
                </div>
            </div>

            <span class="product-count">
                <i class="bi bi-journal-text"></i>
                {{ $histories->total() }} Riwayat
            </span>
        </div>

        {{-- FILTER RIWAYAT --}}
        <div class="history-filter">
            <form action="{{ route('admin.stok.index') }}" method="GET">
                <div class="filter-search">
                    <label for="search">Cari Riwayat</label>
                    <div class="search-input">
                        <i class="bi bi-search"></i>
                        <input type="text" id="search" name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari produk, petugas, atau keterangan...">
                    </div>
                </div>

                <div class="filter-date">
                    <label for="tanggal_mulai">Tanggal Mulai</label>
                    <input type="date" id="tanggal_mulai"
                        name="tanggal_mulai"
                        value="{{ request('tanggal_mulai') }}">
                </div>

                <div class="filter-date">
                    <label for="tanggal_akhir">Tanggal Akhir</label>
                    <input type="date" id="tanggal_akhir"
                        name="tanggal_akhir"
                        value="{{ request('tanggal_akhir') }}">
                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn-filter">
                        <i class="bi bi-funnel"></i> Cari
                    </button>

                    <a href="{{ route('admin.stok.index') }}" class="btn-reset">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>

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

                <h5>Manajemen Stok</h5>
            </div>

            <div class="topbar-right">

                <div class="topbar-date">
                    <i class="bi bi-calendar3"></i>
                    {{ now()->translatedFormat('d F Y') }}
                </div>

    {{-- MODAL KELOLA STOK --}}
    @foreach($products as $product)
        @foreach($product->sizes as $size)
            @php
                $modalSearchText = mb_strtolower(trim(($product->name ?? '') . ' ' . ($size->name ?? '')));
                $modalImage = null;

                if (str_contains($modalSearchText, 'bakar') && str_contains($modalSearchText, 'mentai')) {
                    $modalImage = 'dimsum bakar mentai.jpeg';
                } elseif (str_contains($modalSearchText, 'bakar')) {
                    $modalImage = 'dimsum bakar.jpeg';
                } elseif (str_contains($modalSearchText, 'goreng') && str_contains($modalSearchText, 'mentai')) {
                    if (str_contains($modalSearchText, '6')) {
                        $modalImage = 'dimsum goreng mentai isi 6.jpeg';
                    } elseif (str_contains($modalSearchText, '3')) {
                        $modalImage = 'dimsum goreng mentai isi 3.jpeg';
                    } else {
                        $modalImage = file_exists(public_path('images/products/dimsum goreng mentai isi 3.jpeg'))
                            ? 'dimsum goreng mentai isi 3.jpeg'
                            : 'dimsum goreng mentai isi 6.jpeg';
                    }
                } elseif (str_contains($modalSearchText, 'goreng')) {
                    if (str_contains($modalSearchText, '6')) {
                        $modalImage = 'dimsum goreng isi 6.jpeg';
                    } elseif (str_contains($modalSearchText, '3')) {
                        $modalImage = 'dimsum goreng isi 3.jpeg';
                    } else {
                        $modalImage = file_exists(public_path('images/products/dimsum goreng isi 3.jpeg'))
                            ? 'dimsum goreng isi 3.jpeg'
                            : 'dimsum goreng isi 6.jpeg';
                    }
                } elseif (str_contains($modalSearchText, 'mentai')) {
                    if (str_contains($modalSearchText, '6')) {
                        $modalImage = 'dimsum mentai isi 6.jpeg';
                    } elseif (str_contains($modalSearchText, '3')) {
                        $modalImage = 'dimsum mentai isi 3.jpeg';
                    } else {
                        $modalImage = 'dimsum mentai isi 6.jpeg';
                    }
                } elseif (str_contains($modalSearchText, 'ori') || str_contains($modalSearchText, 'original')) {
                    if (str_contains($modalSearchText, '6')) {
                        $modalImage = 'dimsum ori isi 6.jpeg';
                    } elseif (str_contains($modalSearchText, '3')) {
                        $modalImage = 'dimsum ori isi 3.jpeg';
                    } else {
                        $modalImage = 'dimsum ori isi 6.jpeg';
                    }
                }

                $modalImagePath = $modalImage
                    ? public_path('images/products/' . $modalImage)
                    : null;

                $modalImageExists = $modalImagePath && file_exists($modalImagePath);
            @endphp
>>>>>>> d6e7adb36cac2768dd7b43f4866247d6c8157ff9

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
        <div class="dashboard-content stock-page">

            {{-- HEADER --}}
            <div class="stock-header">
                <div>
                    <span class="header-label">
                        <i class="bi bi-boxes"></i>
                        MANAJEMEN PERSEDIAAN
                    </span>

                    <h2>Manajemen Stok</h2>
                    <p>Pantau dan kelola persediaan produk Ranatavan Dimsum.</p>
                </div>

                <a href="{{ route('admin.dashboard') }}" class="btn-dashboard">
                    <i class="bi bi-arrow-left"></i> Dashboard
                </a>
            </div>

            {{-- ALERT --}}
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong><i class="bi bi-exclamation-circle me-2"></i> Perhatian</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- RINGKASAN --}}
            <div class="stock-summary">

                <div class="summary-card">
                    <div class="summary-icon orange">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div class="summary-info">
                        <span>Total Persediaan</span>
                        <h3>{{ number_format($totalStock) }}</h3>
                        <small>Unit seluruh ukuran aktif</small>
                    </div>
                    <div class="summary-decoration">📦</div>
                </div>

                <div class="summary-card">
                    <div class="summary-icon peach">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                    <div class="summary-info">
                        <span>Stok Menipis</span>
                        <h3>{{ number_format($lowStock) }}</h3>
                        <small>Ukuran dengan stok maksimal 5</small>
                    </div>
                    <div class="summary-decoration">⚠️</div>
                </div>

                <div class="summary-card">
                    <div class="summary-icon green">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div class="summary-info">
                        <span>Total Riwayat</span>
                        <h3>{{ number_format($historyTotal) }}</h3>
                        <small>Seluruh perubahan stok</small>
                    </div>
                    <div class="summary-decoration">📋</div>
                </div>

            </div>

            {{-- DAFTAR PERSEDIAAN --}}
            <div class="stock-card">

                <div class="card-heading">
                    <div class="heading-left">
                        <div class="heading-icon">
                            <i class="bi bi-boxes"></i>
                        </div>
                        <div>
                            <h5>Daftar Persediaan Produk</h5>
                            <p>Informasi stok berdasarkan ukuran produk.</p>
                        </div>
                    </div>

                    <span class="product-count">
                        <i class="bi bi-box"></i>
                        {{ $products->sum(fn($product) => $product->sizes->count()) }} Ukuran Produk
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table stock-table align-middle">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Produk</th>
                                <th>Ukuran</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @php $no = 1; @endphp

                            @forelse($products as $product)
                                @foreach($product->sizes as $size)
                                    <tr>
                                        <td>{{ $no++ }}</td>

                                        <td>
                                            <div class="stock-product">
                                                <div class="product-icon">🥟</div>
                                                <strong>{{ $product->name }}</strong>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="size-label">{{ $size->name }}</span>
                                        </td>

                                        <td>
                                            Rp{{ number_format($size->price, 0, ',', '.') }}
                                        </td>

                                        <td>
                                            <strong class="stock-number">
                                                {{ number_format($size->stock) }}
                                            </strong>
                                            <small>unit</small>
                                        </td>

                                        <td>
                                            @if($size->stock <= 0)
                                                <span class="stock-status empty">
                                                    <i class="bi bi-x-circle-fill"></i> Habis
                                                </span>
                                            @elseif($size->stock <= 5)
                                                <span class="stock-status low">
                                                    <i class="bi bi-exclamation-circle-fill"></i> Menipis
                                                </span>
                                            @else
                                                <span class="stock-status available">
                                                    <i class="bi bi-check-circle-fill"></i> Tersedia
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            <button type="button" class="btn-stock"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalStok{{ $size->id }}">
                                                <i class="bi bi-pencil-square"></i>
                                                Kelola
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <div>🥟</div>
                                            <h5>Belum Ada Persediaan</h5>
                                            <p>Produk belum memiliki ukuran aktif.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- RIWAYAT PERUBAHAN STOK --}}
            <div class="stock-card history-card">

                <div class="card-heading">
                    <div class="heading-left">
                        <div class="heading-icon">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <div>
                            <h5>Riwayat Perubahan Stok</h5>
                            <p>Catatan aktivitas penambahan dan pengurangan stok.</p>
                        </div>
                    </div>

                    <span class="product-count">
                        <i class="bi bi-journal-text"></i>
                        {{ $histories->total() }} Riwayat
                    </span>
                </div>

                {{-- FILTER RIWAYAT --}}
                <div class="history-filter">
                    <form action="{{ route('admin.stok.index') }}" method="GET">
                        <div class="filter-search">
                            <label for="search">Cari Riwayat</label>
                            <div class="search-input">
                                <i class="bi bi-search"></i>
                                <input type="text" id="search" name="search"
                                    value="{{ request('search') }}"
                                    placeholder="Cari produk, petugas, atau keterangan...">
                            </div>
                        </div>

                        <div class="filter-date">
                            <label for="tanggal_mulai">Tanggal Mulai</label>
                            <input type="date" id="tanggal_mulai"
                                name="tanggal_mulai"
                                value="{{ request('tanggal_mulai') }}">
                        </div>

                        <div class="filter-date">
                            <label for="tanggal_akhir">Tanggal Akhir</label>
                            <input type="date" id="tanggal_akhir"
                                name="tanggal_akhir"
                                value="{{ request('tanggal_akhir') }}">
                        </div>

<<<<<<< HEAD
                        <div class="filter-actions">
                            <button type="submit" class="btn-filter">
                                <i class="bi bi-funnel"></i> Cari
                            </button>
=======
                                <div class="modal-product-info">
                                    <div class="modal-product-icon">
                                        @if($modalImageExists)
                                            <img
                                                src="{{ asset('images/products/' . rawurlencode($modalImage)) }}"
                                                alt="{{ $product->name }}"
                                                loading="lazy"
                                            >
                                        @else
                                            🥟
                                        @endif
                                    </div>
                                    <div>
                                        <strong>{{ $product->name }}</strong>
                                        <small>{{ $size->name }}</small>
                                    </div>
                                </div>
>>>>>>> d6e7adb36cac2768dd7b43f4866247d6c8157ff9

                            <a href="{{ route('admin.stok.index') }}" class="btn-reset">
                                <i class="bi bi-arrow-counterclockwise"></i> Reset
                            </a>
                        </div>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table stock-table align-middle">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Tanggal</th>
                                <th>Produk</th>
                                <th>Ukuran</th>
                                <th>Jenis</th>
                                <th>Jumlah</th>
                                <th>Sebelum</th>
                                <th>Sesudah</th>
                                <th>Petugas</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($histories as $history)
                                <tr>
                                    <td>{{ $histories->firstItem() + $loop->index }}</td>

                                    <td>
                                        <span class="date-text">
                                            {{ $history->created_at->format('d/m/Y') }}
                                        </span>
                                        <small class="time-text">
                                            {{ $history->created_at->format('H:i') }}
                                        </small>
                                    </td>

                                    <td>
                                        <strong class="history-product">
                                            {{ $history->product->name ?? '-' }}
                                        </strong>
                                    </td>

                                    <td>
                                        <span class="size-label">
                                            {{ $history->productSize->name ?? '-' }}
                                        </span>
                                    </td>

                                    <td>
                                        @if($history->type == 'masuk')
                                            <span class="stock-status available">
                                                <i class="bi bi-plus-circle-fill"></i> Masuk
                                            </span>
                                        @else
                                            <span class="stock-status empty">
                                                <i class="bi bi-dash-circle-fill"></i> Keluar
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <strong>{{ number_format($history->quantity) }}</strong>
                                    </td>

                                    <td>{{ number_format($history->stock_before) }}</td>
                                    <td>{{ number_format($history->stock_after) }}</td>
                                    <td>{{ $history->user->name ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9">
                                        <div class="empty-state">
                                            <div>📋</div>
                                            <h5>Riwayat Tidak Ditemukan</h5>
                                            <p>Belum ada aktivitas stok yang sesuai dengan pencarian.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                @if($histories->hasPages())
                    <div class="pagination-wrapper">
                        <div class="pagination-info">
                            Menampilkan {{ $histories->firstItem() }}–{{ $histories->lastItem() }}
                            dari {{ $histories->total() }} riwayat
                        </div>

                        <div class="pagination-links">
                            {{ $histories->appends(request()->query())->onEachSide(1)->links('pagination::bootstrap-5') }}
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

{{-- MODAL KELOLA STOK --}}
@foreach($products as $product)
    @foreach($product->sizes as $size)

        <div class="modal fade" id="modalStok{{ $size->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content stock-modal">

                    <div class="modal-header">
                        <div>
                            <span class="header-label">PERSEDIAAN PRODUK</span>
                            <h5 class="modal-title">Kelola Stok</h5>
                        </div>

                        <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                    </div>

                    <form action="{{ route('admin.stok.update') }}" method="POST">
                        @csrf

                        <div class="modal-body">

                            <div class="modal-product-info">
                                <div class="modal-product-icon">🥟</div>
                                <div>
                                    <strong>{{ $product->name }}</strong>
                                    <small>{{ $size->name }}</small>
                                </div>
                            </div>

                            <div class="current-stock">
                                <span>Stok Saat Ini</span>
                                <h3>{{ number_format($size->stock) }} unit</h3>
                            </div>

                            <input type="hidden" name="product_size_id"
                                value="{{ $size->id }}">

                            <div class="mb-3">
                                <label class="form-label">Jenis Perubahan</label>
                                <select name="type" class="form-select" required>
                                    <option value="masuk">Tambah Stok</option>
                                    <option value="keluar">Kurangi Stok</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Jumlah Stok</label>
                                <input type="number" name="quantity"
                                    class="form-control" min="1" required
                                    placeholder="Masukkan jumlah">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Keterangan</label>
                                <textarea name="description"
                                    class="form-control" rows="3"
                                    placeholder="Tuliskan keterangan perubahan stok"></textarea>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn-cancel"
                                data-bs-dismiss="modal">
                                Batal
                            </button>

                            <button type="submit" class="btn-save-stock">
                                <i class="bi bi-check-lg"></i>
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

    @endforeach
@endforeach

@endsection

@push('styles')
<style>
.stock-dashboard {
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
.stock-dashboard .admin-sidebar {
    width: 258px;
    min-width: 258px;
    background: #fff;
    border-right: 1px solid #f4e5d9;
    padding: 27px 17px 18px;
    display: flex;
    flex-direction: column;
}

.stock-dashboard .sidebar-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 0 9px 30px;
}

.stock-dashboard .brand-icon {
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

.stock-dashboard .brand-icon img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
}

.stock-dashboard .sidebar-brand h5 {
    font-family: 'Playfair Display', Georgia, serif;
    font-weight: 700;
    font-size: 19px;
    margin: 0;
    color: var(--brown);
}

.stock-dashboard .sidebar-brand span {
    display: block;
    color: #b58b70;
    font-size: 9px;
    letter-spacing: 1.4px;
    margin-top: 3px;
    font-weight: 800;
}

.stock-dashboard .sidebar-label {
    padding: 0 11px;
    color: #b5a49a;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
    margin-bottom: 10px;
}

.stock-dashboard .sidebar-menu {
    position: relative;
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.stock-dashboard .sidebar-hover-pill {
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

.stock-dashboard .sidebar-link {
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

.stock-dashboard .sidebar-link i,
.stock-dashboard .sidebar-link span {
    position: relative;
    z-index: 1;
}

.stock-dashboard .sidebar-link i {
    font-size: 17px;
    width: 20px;
    text-align: center;
}

.stock-dashboard .sidebar-link:hover,
.stock-dashboard .sidebar-link.is-hovered {
    color: var(--orange-dark);
}

.stock-dashboard .sidebar-link.active {
    background: linear-gradient(110deg, #f07828, #ff9d52);
    color: white;
    box-shadow: 0 6px 14px rgba(240,120,40,.22);
}

.stock-dashboard .sidebar-bottom {
    margin-top: auto;
    padding-top: 20px;
    border-top: 1px solid #f1e7df;
}

.stock-dashboard .sidebar-profile {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0 5px 16px;
}

.stock-dashboard .profile-avatar,
.stock-dashboard .topbar-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    background: #ffead8;
    color: var(--orange-dark);
    font-weight: 800;
}

.stock-dashboard .profile-info strong,
.stock-dashboard .topbar-user strong {
    display: block;
    font-size: 12px;
    color: var(--brown);
}

.stock-dashboard .profile-info span,
.stock-dashboard .topbar-user span {
    display: block;
    color: #a08f82;
    font-size: 10px;
    margin-top: 3px;
}

.stock-dashboard .logout-button {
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

.stock-dashboard .logout-button i {
    margin-right: 8px;
}

.stock-dashboard .logout-button:hover {
    background: #fff1e5;
    border-color: #f3b18a;
    color: #b94723;
}

/* MAIN AND TOPBAR */
.stock-dashboard .admin-main {
    flex: 1;
    min-width: 0;
}

.stock-dashboard .admin-topbar {
    min-height: 83px;
    background: white;
    border-bottom: 1px solid #f4e5d9;
    padding: 15px 36px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.stock-dashboard .topbar-caption {
    font-size: 9px;
    letter-spacing: 1.4px;
    color: #bd9278;
    font-weight: 800;
    margin-bottom: 5px;
}

.stock-dashboard .admin-topbar h5 {
    margin: 0;
    color: var(--brown);
    font-size: 19px;
    font-weight: 800;
}

.stock-dashboard .topbar-right {
    display: flex;
    align-items: center;
    gap: 25px;
}

.stock-dashboard .topbar-date {
    color: #8e7e72;
    font-size: 12px;
}

.stock-dashboard .topbar-date i {
    margin-right: 6px;
    color: var(--orange);
}

.stock-dashboard .topbar-user {
    display: flex;
    align-items: center;
    gap: 9px;
    padding-left: 20px;
    border-left: 1px solid #f1e7df;
}

.stock-dashboard .topbar-avatar {
    width: 36px;
    height: 36px;
}

/* CONTENT */
.stock-dashboard .dashboard-content.stock-page {
    padding: 30px 36px;
    max-width: 1600px;
    margin: auto;
    background: transparent;
    min-height: auto;
}

/* HEADER */
.stock-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    padding: 28px 30px;
    margin-bottom: 25px;
    border: 1px solid #f0e3d8;
    border-radius: 18px;
    background: linear-gradient(115deg, #fff 55%, #fff0e3);
}

.header-label {
    display: inline-block;
    color: #bd7541;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
    margin-bottom: 9px;
}

.stock-header h2 {
    color: #563321;
    font-family: inherit;
    font-size: 29px;
    font-weight: 700;
    margin-bottom: 7px;
}

.stock-header p {
    color: #998477;
    font-size: 13px;
    margin: 0;
}

.btn-dashboard,
.btn-stock,
.btn-save-stock,
.btn-cancel,
.btn-filter,
.btn-reset {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 10px 16px;
    border-radius: 9px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    transition: .2s;
}

.btn-dashboard {
    background: #ffffff;
    color: #75472e;
    border: 1px solid #ead8ca;
}

.btn-dashboard:hover {
    background: #fff0e4;
    color: #d95d16;
    border-color: #f5bd91;
    transform: translateY(-2px);
}

/* RINGKASAN */
.stock-summary {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    margin-bottom: 25px;
}

.summary-card {
    position: relative;
    display: flex;
    align-items: center;
    gap: 16px;
    overflow: hidden;
    padding: 22px;
    background: white;
    border: 1px solid #f0e8df;
    border-radius: 16px;
    box-shadow: 0 5px 20px rgba(74,48,29,.04);
}

.summary-icon,
.heading-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    width: 48px;
    height: 48px;
    border-radius: 13px;
    font-size: 21px;
}

.summary-icon.orange {
    background: #fff0df;
    color: #d88742;
}

.summary-icon.peach {
    background: #fff0eb;
    color: #d36e54;
}

.summary-icon.green {
    background: #e9f5ed;
    color: #438b60;
}

.summary-info span {
    color: #918477;
    font-size: 12px;
}

.summary-info h3 {
    color: #563321;
    font-size: 25px;
    font-weight: 800;
    margin: 3px 0;
}

.summary-info small {
    color: #a99b8e;
    font-size: 10px;
}

.summary-decoration {
    position: absolute;
    right: 15px;
    bottom: 8px;
    font-size: 35px;
    opacity: .13;
}

/* KARTU TABEL */
.stock-card {
    overflow: hidden;
    margin-bottom: 24px;
    background: white;
    border: 1px solid #f0e8df;
    border-radius: 16px;
    box-shadow: 0 5px 22px rgba(74,48,29,.045);
}

.card-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 20px 23px;
    border-bottom: 1px solid #f1e9e1;
}

.heading-left {
    display: flex;
    align-items: center;
    gap: 13px;
}

.heading-icon {
    width: 42px;
    height: 42px;
    background: #fff0e3;
    color: #bd7541;
}

.card-heading h5 {
    color: #563321;
    font-size: 14px;
    font-weight: 800;
    margin: 0 0 4px;
}

.card-heading p {
    color: #a09184;
    font-size: 11px;
    margin: 0;
}

.product-count {
    padding: 8px 12px;
    border-radius: 8px;
    background: #fff5ec;
    color: #a96837;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

/* TABEL */
.stock-table {
    min-width: 850px;
    margin-bottom: 0;
}

.stock-table thead th {
    background: linear-gradient(110deg, #f07828, #ed6820);
    color: white;
    padding: 15px 14px;
    border: none;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .5px;
    text-transform: uppercase;
    white-space: nowrap;
}

.stock-table tbody td {
    padding: 14px;
    color: #716358;
    font-size: 12px;
    border-color: #f4eee8;
}

.stock-table tbody tr:hover {
    background: #fffaf6;
}

.stock-product {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #563321;
}

.product-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    flex-shrink: 0;
    overflow: hidden;
    border-radius: 9px;
    background: #fff2e6;
    border: 1px solid #f7dec8;
    font-size: 19px;
}

.product-icon img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.size-label {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 7px;
    color: #93613d;
    background: #faf0e6;
    font-size: 11px;
    font-weight: 700;
}

.stock-number {
    color: #563321;
    font-size: 14px;
}

.stock-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 9px;
    border-radius: 7px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.stock-status.available {
    color: #39805a;
    background: #eaf5ed;
}

.stock-status.low {
    color: #a66d1f;
    background: #fff4dc;
}

.stock-status.empty {
    color: #bd554c;
    background: #fcebea;
}

.btn-stock {
    padding: 8px 11px;
    color: #8a5734;
    border: 1px solid #e8d3c0;
    background: #fff6ed;
}

.btn-stock:hover {
    color: white;
    border-color: #70452c;
    background: #70452c;
}

/* FILTER RIWAYAT */
.history-filter {
    padding: 18px 23px;
    background: #fffdfb;
    border-bottom: 1px solid #f1e9e1;
}

.history-filter form {
    display: flex;
    align-items: end;
    flex-wrap: wrap;
    gap: 12px;
}

.filter-search {
    flex: 1;
    min-width: 220px;
}

.filter-date {
    width: 165px;
}

.filter-search label,
.filter-date label {
    display: block;
    color: #80573b;
    font-size: 11px;
    font-weight: 700;
    margin-bottom: 7px;
}

.search-input {
    position: relative;
}

.search-input i {
    position: absolute;
    top: 50%;
    left: 12px;
    transform: translateY(-50%);
    color: #b49b87;
    font-size: 13px;
}

.search-input input {
    padding-left: 35px;
}

.history-filter input {
    width: 100%;
    height: 39px;
    padding: 8px 11px;
    border: 1px solid #eadfd4;
    border-radius: 8px;
    background: white;
    color: #70452c;
    font-size: 11px;
    outline: none;
}

.history-filter input:focus {
    border-color: #ed7628;
    box-shadow: 0 0 0 3px rgba(237,118,40,.10);
}

.filter-actions {
    display: flex;
    gap: 7px;
}

.btn-filter {
    height: 39px;
    padding: 8px 15px;
    color: white;
    border: 1px solid #ed7628;
    background: #ed7628;
}

.btn-filter:hover {
    color: white;
    background: #d95e17;
}

.btn-reset {
    height: 39px;
    padding: 8px 13px;
    color: #80573b;
    border: 1px solid #e5d6c8;
    background: white;
}

.btn-reset:hover {
    color: white;
    background: #70452c;
}

/* RIWAYAT */
.history-product {
    color: #563321;
}

.date-text,
.time-text {
    display: block;
}

.date-text {
    color: #716358;
    font-weight: 700;
}

.time-text {
    color: #a99b8e;
    font-size: 10px;
    margin-top: 3px;
}

/* EMPTY STATE */
.empty-state {
    padding: 40px 15px;
    text-align: center;
}

.empty-state div {
    font-size: 38px;
    margin-bottom: 10px;
}

.empty-state h5 {
    color: #563321;
    font-weight: 700;
}

.empty-state p {
    color: #a09184;
    font-size: 12px;
    margin-bottom: 0;
}

/* PAGINATION */
.pagination-wrapper {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    padding: 17px 23px;
    border-top: 1px solid #f1e9e1;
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
    color: #80573b;
    border-color: #eadfd4;
    border-radius: 7px;
    font-size: 11px;
    font-weight: 700;
}

.pagination-links .page-link svg {
    width: 13px !important;
    height: 13px !important;
    display: block;
}

.pagination-links .page-item.active .page-link {
    color: white;
    border-color: #ed7628;
    background: #ed7628;
}

.pagination-links .page-link:hover {
    color: white;
    border-color: #ed7628;
    background: #ed7628;
}

/* MODAL */
.stock-modal {
    overflow: hidden;
    border: none;
    border-radius: 16px;
}

.stock-modal .modal-header {
    padding: 20px 23px;
    background: #fff7ef;
    border-bottom: 1px solid #f0e8df;
}

.stock-modal .modal-title {
    color: #563321;
    font-weight: 800;
}

.stock-modal .modal-body {
    padding: 22px;
}

.modal-product-info {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 18px;
}

.modal-product-icon {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 48px;
    height: 48px;
    flex-shrink: 0;
    overflow: hidden;
    background: #fff0e3;
    border: 1px solid #f7dec8;
    border-radius: 12px;
    font-size: 24px;
}

.modal-product-icon img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.modal-product-info strong,
.modal-product-info small {
    display: block;
}

.modal-product-info strong {
    color: #563321;
    font-size: 13px;
}

.modal-product-info small {
    color: #a09184;
    font-size: 11px;
}

.current-stock {
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 11px;
    background: #faf4ed;
}

.current-stock span {
    color: #998477;
    font-size: 11px;
}

.current-stock h3 {
    color: #70452c;
    font-size: 24px;
    font-weight: 800;
    margin: 4px 0 0;
}

.stock-modal .form-label {
    color: #70452c;
    font-size: 12px;
    font-weight: 700;
}

.stock-modal .form-control,
.stock-modal .form-select {
    font-size: 12px;
    border-color: #eadfd4;
    border-radius: 9px;
}

.stock-modal .form-control:focus,
.stock-modal .form-select:focus {
    border-color: #ed7628;
    box-shadow: 0 0 0 3px rgba(237,118,40,.10);
}

.stock-modal .modal-footer {
    padding: 15px 22px;
    border-top: 1px solid #f0e8df;
}

.btn-cancel {
    color: #806d5e;
    background: white;
    border: 1px solid #e5dcd3;
}

.btn-save-stock {
    color: white;
    background: #ed7628;
    border: 1px solid #ed7628;
}

.btn-save-stock:hover {
    color: white;
    background: #d95e17;
}

/* FOOTER */
.stock-dashboard .dashboard-footer {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    padding: 23px 0 5px;
    margin-top: 25px;
    border-top: 1px solid #f0e3d9;
    color: #a39488;
    font-size: 10px;
}

.stock-dashboard .dashboard-footer i {
    color: #ed7542;
    font-size: 9px;
}

/* RESPONSIVE */
@media(max-width: 900px) {
    .stock-summary {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 850px) {
    .stock-dashboard .admin-sidebar {
        width: 215px;
        min-width: 215px;
    }

    .stock-dashboard .dashboard-content.stock-page {
        padding: 24px 20px;
    }

    .stock-dashboard .admin-topbar {
        padding: 15px 20px;
    }

    .stock-dashboard .topbar-date {
        display: none;
    }
}

@media(max-width: 600px) {
    .stock-dashboard {
        display: block;
    }

    .stock-dashboard .admin-sidebar {
        width: 100%;
        min-width: 0;
        padding: 15px;
    }

    .stock-dashboard .sidebar-menu {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .stock-dashboard .dashboard-content.stock-page {
        padding: 17px 12px;
    }

    .stock-header {
        padding: 21px;
        align-items: flex-start;
        flex-direction: column;
    }

    .stock-header h2 {
        font-size: 23px;
    }

    .stock-summary {
        grid-template-columns: 1fr;
    }

    .card-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .filter-search,
    .filter-date {
        width: 100%;
        min-width: 100%;
    }

    .filter-actions {
        width: 100%;
    }

    .filter-actions button,
    .filter-actions a {
        flex: 1;
    }

    .pagination-wrapper {
        align-items: flex-start;
        flex-direction: column;
    }

    .pagination-links {
        margin-left: 0;
    }

    .stock-page .btn-dashboard:hover,
    .stock-page .btn-dashboard:focus {
        background-color: #fff0e5 !important;
        color: #ed7628 !important;
        border-color: #ffb27c !important;
        box-shadow: none !important;
    }

    .stock-page .btn-dashboard {
        transition: all 0.2s ease;
    }
}
</style>
@endpush