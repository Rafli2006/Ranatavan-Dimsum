@extends('layouts.master')

@section('title', 'Data Produk')

@section('content')

@php
    use App\Models\Category;
    use App\Models\Variant;

    $logoUrl = asset('images/logo/logo.jpeg');
    $totalCategories = Category::count();
    $totalVariants = Variant::count();
@endphp

<div class="admin-dashboard product-dashboard">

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

            <a href="{{ route('admin.produk.index') }}" class="sidebar-link active">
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

                <h5>Data Produk</h5>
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
        <div class="dashboard-content">

            {{-- PAGE BANNER --}}
            <section class="product-banner">

                <div class="product-banner-content">

                    <span class="product-tag">
                        <i class="bi bi-box-seam"></i>
                        MANAJEMEN PRODUK
                    </span>

                    <h1>Data Produk Dimsum</h1>

                    <p>
                        Kelola produk, ukuran, harga, dan persediaan
                        Ranatavan Dimsum dengan mudah.
                    </p>

                </div>

                <div class="product-banner-decoration">
                    🥟
                </div>

                <a href="{{ route('admin.produk.create') }}"
                   class="add-product-button">
                    <i class="bi bi-plus-lg"></i>
                    Tambah Produk
                </a>

            </section>

            {{-- NOTIFIKASI --}}
            @if (session('success'))
                <div class="alert alert-success product-alert">
                    <i class="bi bi-check-circle-fill"></i>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger product-alert">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger product-alert">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <div>
                        <strong>Terjadi kesalahan:</strong>
                        <ul class="mb-0 mt-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            {{-- SECTION HEADING --}}
            <div class="section-heading">

                <div>
                    <span class="section-eyebrow">OVERVIEW</span>
                    <h4>Ringkasan Data</h4>
                    <p>Informasi keseluruhan produk, kategori, dan varian.</p>
                </div>

                <div class="overview-date">
                    <i class="bi bi-clock-history"></i>
                    Data saat ini
                </div>

            </div>

            {{-- STATISTICS --}}
            <div class="stats-grid product-stats-grid">

                <div class="stat-card">

                    <div class="stat-top">
                        <div class="stat-icon icon-orange">
                            <i class="bi bi-box-seam"></i>
                        </div>

                        <span class="stat-label">TOTAL PRODUK</span>
                    </div>

                    <h2>{{ number_format($products->total()) }}</h2>

                    <p>Produk terdaftar</p>

                    <a href="#daftar-produk">
                        Lihat produk
                        <i class="bi bi-arrow-down"></i>
                    </a>

                </div>

                <div class="stat-card">

                    <div class="stat-top">
                        <div class="stat-icon icon-peach">
                            <i class="bi bi-grid"></i>
                        </div>

                        <span class="stat-label">DITAMPILKAN</span>
                    </div>

                    <h2>{{ number_format($products->count()) }}</h2>

                    <p>Pada halaman ini</p>

                    <a href="{{ route('admin.kategori.index') }}">
                        {{ $totalCategories }} Kategori
                        <i class="bi bi-arrow-up-right"></i>
                    </a>

                </div>

                <div class="stat-card">

                    <div class="stat-top">
                        <div class="stat-icon icon-green">
                            <i class="bi bi-rulers"></i>
                        </div>

                        <span class="stat-label">JENIS UKURAN</span>
                    </div>

                    <h2>{{ number_format($products->sum(fn($product) => $product->sizes->where('is_active', true)->count())) }}</h2>

                    <p>Ukuran aktif pada halaman ini</p>

                    <a href="{{ route('admin.varian.index') }}">
                        {{ $totalVariants }} Varian
                        <i class="bi bi-arrow-up-right"></i>
                    </a>

                </div>

            </div>

            {{-- PRODUCT TABLE --}}
            <section class="product-table-card" id="daftar-produk">

                <div class="table-card-heading">

                    <div class="d-flex align-items-center gap-3">
                        <div class="table-heading-icon">
                            <i class="bi bi-list-ul"></i>
                        </div>

                        <div>
                            <h5>Daftar Produk</h5>
                            <p>
                                Informasi lengkap produk yang tersedia di toko.
                            </p>
                        </div>
                    </div>

                    <div class="product-count-pill">
                        <i class="bi bi-box-seam"></i>
                        {{ number_format($products->total()) }} Produk
                    </div>

                </div>

                <div class="table-responsive">

                    <table class="table product-table align-middle mb-0">

                        <thead>
                            <tr>
                                <th width="55">NO.</th>
                                <th>NAMA PRODUK</th>
                                <th>KATEGORI</th>
                                <th>VARIAN</th>
                                <th>UKURAN &amp; HARGA</th>
                                <th>STOK</th>
                                <th>STATUS</th>
                                <th class="text-center" width="150">AKSI</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($products as $product)

                                @php
                                    $activeSizes = $product->sizes->where('is_active', true);

                                    $productName = mb_strtolower(trim($product->name ?? ''));
                                    $variantName = mb_strtolower(trim($product->variant->name ?? ''));
                                    $productSearch = $productName . ' ' . $variantName;

                                    $productImage = null;

                                    if (str_contains($productSearch, 'kukus') && str_contains($productSearch, 'mentai')) {
                                        $productImage = 'dimsum mentai isi 6.jpeg';
                                    } elseif (str_contains($productSearch, 'kukus') && (str_contains($productSearch, 'ori') || str_contains($productSearch, 'original'))) {
                                        $productImage = 'dimsum ori isi 6.jpeg';
                                    } elseif (str_contains($productSearch, 'goreng') && str_contains($productSearch, 'mentai')) {
                                        $productImage = file_exists(public_path('images/products/dimsum goreng mentai isi 3.jpeg'))
                                            ? 'dimsum goreng mentai isi 3.jpeg'
                                            : 'dimsum goreng mentai isi 6.jpeg';
                                    } elseif (str_contains($productSearch, 'goreng')) {
                                        $productImage = file_exists(public_path('images/products/dimsum goreng isi 3.jpeg'))
                                            ? 'dimsum goreng isi 3.jpeg'
                                            : 'dimsum goreng isi 6.jpeg';
                                    } elseif (str_contains($productSearch, 'bakar')) {
                                        $productImage = 'dimsum bakar.jpeg';
                                    } elseif (str_contains($productSearch, 'mentai')) {
                                        $productImage = 'dimsum mentai isi 6.jpeg';
                                    } elseif (str_contains($productSearch, 'ori') || str_contains($productSearch, 'original')) {
                                        $productImage = 'dimsum ori isi 6.jpeg';
                                    }

                                    $imagePath = $productImage ? public_path('images/products/' . $productImage) : null;
                                    $imageExists = $imagePath && file_exists($imagePath);

                                    $rawStatus = strtolower(trim((string) ($product->status ?? '')));
                                    $isStatusActive = in_array($rawStatus, ['active', 'aktif', 'tersedia', 'available', '1', 'true'], true)
                                        || ((bool) ($product->is_active ?? false) === true);
                                @endphp

                                <tr>

                                    <td>
                                        <span class="number-badge">
                                            {{ ($products->firstItem() ?? 1) + $loop->index }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="product-name">

                                            <div class="product-image-wrapper">
                                                @if ($imageExists)
                                                    <img
                                                        src="{{ asset('images/products/' . rawurlencode($productImage)) }}"
                                                        alt="{{ $product->name }}"
                                                        class="product-image"
                                                        loading="lazy"
                                                    >
                                                @else
                                                    <div class="product-image-fallback">
                                                        🥟
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="product-detail">
                                                <strong>{{ $product->name }}</strong>
                                                <small>{{ $product->description ?: 'Produk Ranatavan Dimsum' }}</small>
                                            </div>

                                        </div>
                                    </td>

                                    <td>
                                        <span class="category-label">
                                            <i class="bi bi-tag-fill"></i>
                                            {{ $product->category->name ?? '-' }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="variant-text">
                                            {{ $product->variant->name ?? '-' }}
                                        </span>
                                    </td>

                                    <td>
                                        @forelse ($activeSizes as $size)
                                            <div class="size-info">
                                                <span>{{ $size->name }}</span>
                                                <strong>Rp{{ number_format($size->price, 0, ',', '.') }}</strong>
                                            </div>
                                        @empty
                                            <span class="empty-text">Belum ada ukuran aktif</span>
                                        @endforelse
                                    </td>

                                    <td>
                                        @forelse ($activeSizes as $size)
                                            <div class="stock-info">
                                                <i class="bi bi-box"></i>
                                                {{ number_format($size->stock) }}
                                                <small>stok</small>
                                            </div>
                                        @empty
                                            <span class="empty-text">-</span>
                                        @endforelse
                                    </td>

                                    <td>
                                        @if ($isStatusActive && $activeSizes->isNotEmpty())
                                            <span class="status-badge available">
                                                <i class="bi bi-check-circle-fill"></i>
                                                Tersedia
                                            </span>
                                        @else
                                            <span class="status-badge unavailable">
                                                <i class="bi bi-x-circle-fill"></i>
                                                Tidak tersedia
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="action-buttons">

                                            <a href="{{ route('admin.produk.edit', $product->id) }}"
                                               class="action-button edit-button">
                                                <i class="bi bi-pencil-square"></i>
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.produk.destroy', $product->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus produk {{ $product->name }}?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="action-button delete-button">
                                                    <i class="bi bi-trash"></i>
                                                    Hapus
                                                </button>

                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8">
                                        <div class="empty-state">
                                            <i class="bi bi-inbox"></i>
                                            <h6>Belum Ada Produk</h6>
                                            <p>
                                                Kamu belum menambahkan produk dimsum.
                                                Mulai tambahkan produk pertama sekarang.
                                            </p>

                                            <a href="{{ route('admin.produk.create') }}"
                                               class="add-product-button empty-add-button">
                                                <i class="bi bi-plus-lg"></i>
                                                Tambah Produk
                                            </a>
                                        </div>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                {{-- PAGINATION --}}
                @if ($products->hasPages())

                    <div class="product-pagination">

                        <div class="pagination-info">
                            Menampilkan
                            <strong>{{ $products->firstItem() }}</strong>
                            sampai
                            <strong>{{ $products->lastItem() }}</strong>
                            dari
                            <strong>{{ $products->total() }}</strong>
                            produk
                        </div>

                        <div>
                            {{ $products->links() }}
                        </div>

                    </div>

                @endif

            </section>

            {{-- FOOTER --}}
            <footer class="dashboard-footer">

                <span>
                    © {{ date('Y') }} Ranatavan Dimsum
                </span>

                <span>
                    Made with <i class="bi bi-heart-fill"></i>
                    for delicious moments
                </span>

            </footer>

        </div>

    </main>

</div>

@endsection

@push('styles')
<style>

/* =====================================
   PRODUCT DASHBOARD
   Mengikuti desain Data Kategori
===================================== */

.product-dashboard {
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

.product-dashboard .admin-sidebar {
    width: 258px;
    min-width: 258px;
    background: #fff;
    border-right: 1px solid #f4e5d9;
    padding: 27px 17px 18px;
    display: flex;
    flex-direction: column;
}

.product-dashboard .sidebar-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 0 9px 30px;
}

.product-dashboard .brand-icon {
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

.product-dashboard .brand-icon img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
}

.product-dashboard .sidebar-brand h5 {
    font-family: 'Playfair Display', Georgia, serif;
    font-weight: 700;
    font-size: 19px;
    margin: 0;
    color: var(--brown);
}

.product-dashboard .sidebar-brand span {
    display: block;
    color: #b58b70;
    font-size: 9px;
    letter-spacing: 1.4px;
    margin-top: 3px;
    font-weight: 800;
}

.product-dashboard .sidebar-label {
    padding: 0 11px;
    color: #b5a49a;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
    margin-bottom: 10px;
}

.product-dashboard .sidebar-menu {
    position: relative;
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.product-dashboard .sidebar-hover-pill {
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

.product-dashboard .sidebar-link {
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

.product-dashboard .sidebar-link i,
.product-dashboard .sidebar-link span {
    position: relative;
    z-index: 1;
}

.product-dashboard .sidebar-link i {
    font-size: 17px;
    width: 20px;
    text-align: center;
}

.product-dashboard .sidebar-link:hover,
.product-dashboard .sidebar-link.is-hovered {
    color: var(--orange-dark);
}

.product-dashboard .sidebar-link.active {
    background: linear-gradient(110deg, #f07828, #ff9d52);
    color: white;
    box-shadow: 0 6px 14px rgba(240,120,40,.22);
}

.product-dashboard .sidebar-bottom {
    margin-top: auto;
    padding-top: 20px;
    border-top: 1px solid #f1e7df;
}

.product-dashboard .sidebar-profile {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0 5px 16px;
}

.product-dashboard .profile-avatar,
.product-dashboard .topbar-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    background: #ffead8;
    color: var(--orange-dark);
    font-weight: 800;
}

.product-dashboard .profile-info strong,
.product-dashboard .topbar-user strong {
    display: block;
    font-size: 12px;
    color: var(--brown);
}

.product-dashboard .profile-info span,
.product-dashboard .topbar-user span {
    display: block;
    color: #a08f82;
    font-size: 10px;
    margin-top: 3px;
}

.product-dashboard .logout-button {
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

.product-dashboard .logout-button i {
    margin-right: 8px;
}

.product-dashboard .logout-button:hover {
    background: #fff1e5;
    border-color: #f3b18a;
    color: #b94723;
}

/* MAIN AND TOPBAR */

.product-dashboard .admin-main {
    flex: 1;
    min-width: 0;
}

.product-dashboard .admin-topbar {
    min-height: 83px;
    background: white;
    border-bottom: 1px solid #f4e5d9;
    padding: 15px 36px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.product-dashboard .topbar-caption {
    font-size: 9px;
    letter-spacing: 1.4px;
    color: #bd9278;
    font-weight: 800;
    margin-bottom: 5px;
}

.product-dashboard .admin-topbar h5 {
    margin: 0;
    color: var(--brown);
    font-size: 19px;
    font-weight: 800;
}

.product-dashboard .topbar-right {
    display: flex;
    align-items: center;
    gap: 25px;
}

.product-dashboard .topbar-date {
    color: #8e7e72;
    font-size: 12px;
}

.product-dashboard .topbar-date i {
    margin-right: 6px;
    color: var(--orange);
}

.product-dashboard .topbar-user {
    display: flex;
    align-items: center;
    gap: 9px;
    padding-left: 20px;
    border-left: 1px solid #f1e7df;
}

.product-dashboard .topbar-avatar {
    width: 36px;
    height: 36px;
}

/* CONTENT */

.product-dashboard .dashboard-content {
    padding: 30px 36px;
    max-width: 1600px;
    margin: auto;
}

/* PRODUCT BANNER */

.product-banner {
    position: relative;
    overflow: hidden;
    min-height: 174px;
    border-radius: 19px;
    padding: 28px 30px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    background: linear-gradient(110deg, #fff 45%, #fff0e3);
    border: 1px solid #f3e4d8;
    box-shadow: 0 8px 20px rgba(120,65,30,.035);
}

.product-banner-content {
    position: relative;
    z-index: 2;
}

.product-tag {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    color: var(--orange);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.5px;
    margin-bottom: 10px;
}

.product-banner h1 {
    color: var(--brown);
    font-size: 28px;
    font-weight: 800;
    margin: 0 0 8px;
}

.product-banner p {
    color: #9a8b80;
    font-size: 12px;
    margin: 0;
}

.product-banner-decoration {
    position: absolute;
    right: 34%;
    top: 50%;
    transform: translateY(-50%) rotate(-15deg);
    font-size: 95px;
    opacity: .07;
}

.add-product-button {
    position: relative;
    z-index: 2;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 13px 19px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(110deg, #f07828, #ff9d52);
    color: white;
    font-size: 11px;
    font-weight: 800;
    text-decoration: none;
    box-shadow: 0 6px 14px rgba(240,120,40,.18);
    transition: .2s;
    white-space: nowrap;
}

.add-product-button:hover {
    background: linear-gradient(110deg, #d95d16, #f07828);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 9px 18px rgba(240,120,40,.24);
}

/* ALERT */

.product-alert {
    margin-top: 18px;
    border-radius: 10px;
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 12px;
}

.product-alert > i {
    margin-top: 2px;
}

/* SECTION HEADING */

.product-dashboard .section-heading {
    display: flex;
    justify-content: space-between;
    align-items: end;
    margin: 31px 0 17px;
}

.product-dashboard .section-eyebrow {
    display: block;
    color: var(--orange);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.5px;
    margin-bottom: 5px;
}

.product-dashboard .section-heading h4 {
    color: var(--brown);
    font-size: 18px;
    font-weight: 800;
    margin: 0 0 5px;
}

.product-dashboard .section-heading p {
    color: #9a8b80;
    font-size: 11px;
    margin: 0;
}

.product-dashboard .overview-date {
    color: #a18c7d;
    background: white;
    border: 1px solid #f2e4d9;
    padding: 8px 12px;
    border-radius: 8px;
    font-size: 10px;
}

.product-dashboard .overview-date i {
    color: var(--orange);
    margin-right: 5px;
}

/* STATISTICS */

.product-dashboard .stats-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
}

.product-dashboard .stat-card {
    position: relative;
    overflow: hidden;
    background: white;
    border: 1px solid #f3e6dc;
    border-radius: 14px;
    padding: 19px;
    min-width: 0;
    transition: .2s;
}

.product-dashboard .stat-card::after {
    content: '';
    position: absolute;
    width: 75px;
    height: 75px;
    border-radius: 50%;
    background: #fff5ed;
    right: -25px;
    bottom: -35px;
}

.product-dashboard .stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 22px rgba(120,65,30,.08);
    border-color: #f3c6a8;
}

.product-dashboard .stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.product-dashboard .stat-icon {
    width: 42px;
    height: 42px;
    display: grid;
    place-items: center;
    border-radius: 12px;
    font-size: 19px;
}

.product-dashboard .stat-label {
    color: #b1a397;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1px;
}

.product-dashboard .icon-orange {
    background: #ffeadb;
    color: #e96d22;
}

.product-dashboard .icon-peach {
    background: #fff1e5;
    color: #d78b53;
}

.product-dashboard .icon-green {
    background: #e9f5ed;
    color: #438b60;
}

.product-dashboard .stat-card h2 {
    color: var(--brown);
    font-size: 27px;
    font-weight: 800;
    margin: 15px 0 4px;
}

.product-dashboard .stat-card p {
    color: #9a8b80;
    font-size: 11px;
    margin: 0 0 17px;
}

.product-dashboard .stat-card a {
    position: relative;
    z-index: 2;
    color: var(--orange);
    text-decoration: none;
    font-size: 11px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.product-dashboard .stat-card a:hover {
    color: var(--orange-dark);
}

/* PRODUCT TABLE CARD */

.product-table-card {
    margin-top: 28px;
    background: white;
    border: 1px solid #f2e4d9;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 8px 20px rgba(120,65,30,.035);
}

.table-card-heading {
    padding: 20px 23px;
    border-bottom: 1px solid #f4eae2;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}

.table-heading-icon {
    width: 40px;
    height: 40px;
    border-radius: 11px;
    background: #fff0e3;
    color: var(--orange);
    display: grid;
    place-items: center;
    font-size: 18px;
    flex-shrink: 0;
}

.table-card-heading h5 {
    margin: 0 0 3px;
    color: var(--brown);
    font-size: 15px;
    font-weight: 800;
}

.table-card-heading p {
    margin: 0;
    color: #9a8b80;
    font-size: 11px;
}

.product-count-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #fff5ec;
    color: #a96837;
    border: 1px solid #f3dfd0;
    padding: 7px 12px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 700;
}

/* TABLE */

.product-table {
    min-width: 900px;
}

.product-table thead th {
    background: linear-gradient(110deg, #f07828, #ed6820);
    color: #ffffff;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.7px;
    padding: 14px 13px;
    border: none;
    white-space: nowrap;
}

.product-table tbody td {
    padding: 14px 13px;
    border-color: #f4ece5;
    font-size: 12px;
    color: #5c4738;
}

.product-table tbody tr:hover {
    background: #fffaf6;
}

.number-badge {
    display: inline-grid;
    place-items: center;
    width: 28px;
    height: 28px;
    border-radius: 8px;
    background: #fff3e8;
    color: var(--brown);
    font-weight: 700;
    font-size: 11px;
}

.product-name {
    display: flex;
    align-items: center;
    gap: 11px;
}

.product-image-wrapper {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    overflow: hidden;
    background: #fff2e6;
    border: 1px solid #f3e0d0;
    flex-shrink: 0;
    display: grid;
    place-items: center;
}

.product-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.product-image-fallback {
    font-size: 20px;
}

.product-detail strong {
    display: block;
    color: var(--brown);
    font-size: 13px;
    font-weight: 700;
}

.product-detail small {
    display: block;
    color: #9b8980;
    font-size: 11px;
}

.category-label {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #fff0e3;
    color: #b86227;
    padding: 5px 9px;
    border-radius: 7px;
    font-size: 11px;
    font-weight: 700;
}

.variant-text {
    font-weight: 600;
    color: #6f5747;
}

.size-info {
    display: flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 4px;
}

.size-info:last-child {
    margin-bottom: 0;
}

.size-info span {
    background: #f6ede4;
    color: #6f472d;
    padding: 2px 7px;
    border-radius: 5px;
    font-size: 10px;
    font-weight: 700;
}

.size-info strong {
    color: var(--brown);
    font-size: 11px;
}

.stock-info {
    display: flex;
    align-items: center;
    gap: 5px;
    margin-bottom: 4px;
    color: #5c4738;
    font-weight: 600;
}

.stock-info:last-child {
    margin-bottom: 0;
}

.stock-info small {
    color: #9b8980;
    font-size: 10px;
}

.empty-text {
    color: #b5a49a;
    font-size: 11px;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.status-badge.available {
    background: #e8f7ed;
    color: #269653;
}

.status-badge.unavailable {
    background: #fcebea;
    color: #bd554c;
}

/* ACTION BUTTONS */

.action-buttons {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}

.action-button {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 6px 10px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: .2s ease;
    white-space: nowrap;
}

.edit-button {
    background: #fff6ed;
    color: #8a5734;
    border: 1px solid #e8d3c0;
}

.edit-button:hover {
    background: #ed7628;
    color: #ffffff;
    border-color: #ed7628;
}

.delete-button {
    background: #fcebea;
    color: #bd554c;
    border: 1px solid #f5cbc7;
}

.delete-button:hover {
    background: #c9453a;
    color: #ffffff;
    border-color: #c9453a;
}

/* EMPTY STATE */

.empty-state {
    padding: 45px 20px;
    text-align: center;
}

.empty-state i {
    font-size: 38px;
    color: #d6b69d;
    display: block;
    margin-bottom: 10px;
}

.empty-state h6 {
    color: var(--brown);
    font-weight: 800;
    margin-bottom: 5px;
}

.empty-state p {
    color: #9b8980;
    font-size: 12px;
    max-width: 420px;
    margin: 0 auto 16px;
}

.empty-add-button {
    display: inline-flex;
}

/* PAGINATION */

.product-pagination {
    padding: 16px 23px;
    border-top: 1px solid #f4ece5;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.pagination-info {
    font-size: 11px;
    color: #998477;
}

/* FOOTER */

.product-dashboard .dashboard-footer {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    padding: 23px 0 5px;
    margin-top: 25px;
    border-top: 1px solid #f0e3d9;
    color: #a39488;
    font-size: 10px;
}

.product-dashboard .dashboard-footer i {
    color: #ed7542;
    font-size: 9px;
}

/* RESPONSIVE */

@media(max-width: 992px) {
    .product-dashboard .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 850px) {
    .product-dashboard .admin-sidebar {
        width: 215px;
        min-width: 215px;
    }

    .product-dashboard .dashboard-content {
        padding: 24px 20px;
    }

    .product-dashboard .admin-topbar {
        padding: 15px 20px;
    }

    .product-dashboard .topbar-date {
        display: none;
    }
}

@media(max-width: 600px) {
    .product-dashboard {
        display: block;
    }

    .product-dashboard .admin-sidebar {
        width: 100%;
        min-width: 0;
        padding: 15px;
    }

    .product-dashboard .sidebar-menu {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .product-dashboard .dashboard-content {
        padding: 17px 12px;
    }

    .product-banner {
        padding: 21px;
        flex-direction: column;
        align-items: flex-start;
    }

    .product-banner h1 {
        font-size: 23px;
    }

    .product-dashboard .stats-grid {
        grid-template-columns: 1fr;
    }

    .product-dashboard .section-heading {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }
}

</style>
@endpush