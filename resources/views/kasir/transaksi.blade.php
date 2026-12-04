@extends('layouts.master')

@section('title', 'Transaksi Baru')

@section('content')

<div class="transaction-page">

    <div class="transaction-header">
        <div>
            <span class="header-label">KASIR RANATAVAN DIMSUM</span>
            <h2>Transaksi Baru</h2>
            <p>Pilih produk dan mulai transaksi penjualan.</p>
        </div>

        <a href="{{ route('kasir.dashboard') }}" class="back-button js-exit-confirm" data-exit-url="{{ route('kasir.dashboard') }}">
            <i class="bi bi-arrow-left"></i> Dashboard
        </a>
    </div>

    <div class="row g-4">

        {{-- DAFTAR PRODUK --}}
        <div class="col-lg-8">
            <div class="transaction-panel">

                <div class="panel-heading">
                    <h5>🥟 Pilih Produk</h5>
                    <span id="visible-product-count">0 Produk</span>
                </div>

                <div class="filter-bar" role="group" aria-label="Filter jenis olahan">
                    <button type="button" class="filter-btn is-active" data-filter="semua">Semua</button>
                    <button type="button" class="filter-btn" data-filter="bakar">Bakar</button>
                    <button type="button" class="filter-btn" data-filter="goreng">Goreng</button>
                    <button type="button" class="filter-btn" data-filter="kukus">Kukus</button>
                </div>

                <div class="row g-3" id="product-list-grid">

                    @php
                        $folderPublik = public_path('images/products');
                        $daftarFile = [];
                        if (is_dir($folderPublik)) {
                            foreach (scandir($folderPublik) ?: [] as $namaFile) {
                                if ($namaFile !== '.' && $namaFile !== '..' && is_file($folderPublik . DIRECTORY_SEPARATOR . $namaFile)) {
                                    $daftarFile[] = $namaFile;
                                }
                            }
                        }

                        // Normalisasi spasi ganda / spasi sebelum ekstensi agar file seperti "isi 3 .jpeg" tetap cocok
                        $normalisasi = function (string $teks): string {
                            $teks = strtolower($teks);
                            $teks = preg_replace('/\s*\./', '.', $teks) ?? $teks;
                            $teks = preg_replace('/\s+/', ' ', $teks) ?? $teks;
                            return trim($teks);
                        };

                        $cariFile = function (array $wajib, array $hindari = []) use ($daftarFile, $normalisasi): ?array {
                            foreach ($daftarFile as $file) {
                                $low = $normalisasi($file);
                                foreach ($wajib as $w) {
                                    $wNorm = $normalisasi($w);
                                    if ($wNorm !== '' && !str_contains($low, $wNorm)) {
                                        continue 2;
                                    }
                                }
                                foreach ($hindari as $h) {
                                    $hNorm = $normalisasi($h);
                                    if ($hNorm !== '' && str_contains($low, $hNorm)) {
                                        continue 2;
                                    }
                                }
                                return [
                                    'filename' => $file,
                                    'url' => asset('images/products/' . rawurlencode($file)),
                                ];
                            }
                            return null;
                        };
                    @endphp

                    @forelse($products as $product)
                        @foreach($product->sizes as $size)
                            @php
                                $namaProduk = $normalisasi($product->name ?? '');
                                $namaVarian = $normalisasi($product->variant->name ?? '');
                                $namaSize = $normalisasi($size->name ?? '');
                                $pcsAngka = (int) ($size->piece_count ?? 0);
                                $gabungan = trim($namaProduk . ' ' . $namaVarian . ' ' . $namaSize . ' ' . ($pcsAngka > 0 ? $pcsAngka : ''));

                                $isEnam = str_contains($gabungan, '6')
                                    || str_contains($gabungan, 'besar')
                                    || str_contains($gabungan, 'large');

                                $angkaTarget = $isEnam ? '6' : '3';
                                $angkaLain = $isEnam ? '3' : '6';

                                $hasilFile = null;

                                if (str_contains($gabungan, 'bakar') && str_contains($gabungan, 'mentai')) {
                                    $hasilFile = $cariFile(['bakar', 'mentai']);
                                } elseif (str_contains($gabungan, 'bakar')) {
                                    $hasilFile = $cariFile(['bakar'], ['mentai']);
                                } elseif (str_contains($gabungan, 'goreng') && str_contains($gabungan, 'mentai')) {
                                    $hasilFile = $cariFile(['goreng', 'mentai', 'isi ' . $angkaTarget], [$angkaLain])
                                        ?? $cariFile(['goreng', 'mentai', $angkaTarget], [$angkaLain])
                                        ?? $cariFile(['goreng', 'mentai']);
                                } elseif (str_contains($gabungan, 'goreng')) {
                                    $hasilFile = $cariFile(['goreng', 'isi ' . $angkaTarget], ['mentai', $angkaLain])
                                        ?? $cariFile(['goreng', $angkaTarget], ['mentai', $angkaLain])
                                        ?? $cariFile(['goreng'], ['mentai']);
                                } elseif (str_contains($gabungan, 'mentai')) {
                                    $hasilFile = $cariFile(['mentai', 'isi ' . $angkaTarget], ['goreng', 'bakar', $angkaLain])
                                        ?? $cariFile(['mentai', $angkaTarget], ['goreng', 'bakar', $angkaLain]);
                                } elseif (str_contains($gabungan, 'ori')) {
                                    $hasilFile = $cariFile(['ori', 'isi ' . $angkaTarget], ['goreng', 'bakar', $angkaLain])
                                        ?? $cariFile(['ori', $angkaTarget], ['goreng', 'bakar', $angkaLain]);
                                }

                                $urlGambarTampil = $hasilFile['url']
                                    ?? ($product->image ? asset('storage/' . $product->image) : null);

                                $hargaSatuan = (float) ($size->price ?? 0);
                                $stokAngka = (int) ($size->stock ?? 0);
                                $stokHabis = $stokAngka <= 0;

                                if (str_contains($gabungan, 'bakar')) {
                                    $kategoriOlahan = 'bakar';
                                } elseif (str_contains($gabungan, 'goreng')) {
                                    $kategoriOlahan = 'goreng';
                                } else {
                                    $kategoriOlahan = 'kukus';
                                }
                            @endphp

                            <div class="col-md-6 col-xl-4 product-item-col" data-category="{{ $kategoriOlahan }}">

                                <div class="product-card {{ $stokHabis ? 'is-out-of-stock' : '' }}">

                                    <div class="product-image">
                                        @if($urlGambarTampil)
                                            <img src="{{ $urlGambarTampil }}"
                                                 alt="{{ $product->name }}">
                                        @else
                                            <span>🥟</span>
                                        @endif
                                    </div>

                                    <div class="product-info">
                                        <h6>{{ $product->name }}</h6>

                                        <div class="size-info">
                                            {{ $size->name }}
                                            @if($pcsAngka > 0)
                                                · {{ $pcsAngka }} pcs
                                            @endif
                                        </div>

                                        <div class="stock-info {{ $stokHabis ? 'is-empty' : '' }}">
                                            Stok: {{ $stokAngka }}
                                        </div>

                                        <strong>
                                            Rp {{ number_format($hargaSatuan, 0, ',', '.') }}
                                        </strong>

                                        <button
                                            type="button"
                                            class="add-product"
                                            data-id="{{ $size->id }}"
                                            data-product="{{ $product->name }}"
                                            data-size="{{ $size->name }}"
                                            data-price="{{ $hargaSatuan }}"
                                            data-stock="{{ $stokAngka }}"
                                            {{ $stokHabis ? 'disabled' : '' }}
                                        >
                                            @if($stokHabis)
                                                Stok Habis
                                            @else
                                                <i class="bi bi-plus-lg"></i>
                                                Tambahkan
                                            @endif
                                        </button>
                                    </div>

                                </div>

                            </div>

                        @endforeach
                    @empty
                        <div class="col-12">
                            <div class="empty-product">
                                Belum ada produk yang tersedia.
                            </div>
                        </div>
                    @endforelse

                    <div class="col-12" id="filter-empty-state" style="display: none;">
                        <div class="empty-product">
                            Tidak ada produk pada kategori ini.
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- KERANJANG --}}
        <div class="col-lg-4">
            <div class="cart-panel">

                <div class="panel-heading">
                    <h5><i class="bi bi-cart3"></i> Keranjang</h5>
                    <span id="cart-count">0 item</span>
                </div>

                <div id="cart-items">
                    <div class="empty-cart">
                        <i class="bi bi-basket"></i>
                        <p>Keranjang masih kosong</p>
                        <small>Silakan pilih produk terlebih dahulu.</small>
                    </div>
                </div>

                <div class="cart-summary">
                    <div class="summary-row">
                        <span>Total Item</span>
                        <strong id="total-items">0</strong>
                    </div>

                    <div class="summary-row total-row">
                        <span>Total Belanja</span>
                        <strong id="grand-total">Rp 0</strong>
                    </div>

                    <button type="button" id="checkout-button" disabled>
                        Lanjut Pembayaran
                        <i class="bi bi-arrow-right"></i>
                    </button>

                    <button type="button" id="clear-cart">
                        Kosongkan Keranjang
                    </button>
                </div>

            </div>
        </div>

    </div>

</div>

{{-- MODAL PILIH METODE PEMBAYARAN (CASH & QRIS) --}}
<div id="payment-method-modal" class="app-modal-backdrop" aria-hidden="true">
    <div class="app-modal-card" role="dialog" aria-modal="true" aria-labelledby="payment-modal-title">
        <div class="app-modal-header">
            <div>
                <span class="header-label">METODE PEMBAYARAN</span>
                <h5 id="payment-modal-title">Pilih Metode Pembayaran</h5>
                <div class="app-modal-subtitle">Total Belanja: <strong id="payment-total-label">Rp 0</strong></div>
            </div>
            <button type="button" id="close-payment-modal" class="close-modal-btn" aria-label="Tutup">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="app-modal-body">
            <div class="payment-options">
                <button type="button" class="payment-option-btn is-selected" data-method="cash">
                    <i class="bi bi-cash-stack"></i>
                    <span>Cash</span>
                    <small>Pembayaran tunai</small>
                </button>

                <button type="button" class="payment-option-btn" data-method="qris">
                    <i class="bi bi-qr-code-scan"></i>
                    <span>QRIS</span>
                    <small>Scan QR Code</small>
                </button>
            </div>

            {{-- PANEL CASH --}}
            <div id="cash-payment-panel" class="payment-detail-panel">
                <label for="cash-received-input" class="payment-label">Uang Diterima (Rp)</label>
                <input type="number" id="cash-received-input" class="payment-input" min="0" step="500" placeholder="Masukkan nominal uang">

                <div class="quick-cash-row">
                    <button type="button" class="quick-cash-btn" data-cash="pas">Uang Pas</button>
                    <button type="button" class="quick-cash-btn" data-cash="20000">Rp 20.000</button>
                    <button type="button" class="quick-cash-btn" data-cash="50000">Rp 50.000</button>
                    <button type="button" class="quick-cash-btn" data-cash="100000">Rp 100.000</button>
                </div>

                <div class="payment-change-box">
                    <span>Kembalian</span>
                    <strong id="cash-change-label">Rp 0</strong>
                </div>
            </div>

            {{-- PANEL QRIS MIDTRANS --}}
            <div id="qris-payment-panel" class="payment-detail-panel" style="display: none;">
                <div class="qris-box">
                    <div class="qris-icon"><i class="bi bi-shield-check"></i></div>
                    <strong class="qris-title">Pembayaran QRIS melalui Midtrans</strong>
                    <p class="qris-caption">
                        Setelah menekan tombol di bawah, halaman pembayaran aman Midtrans akan terbuka.
                        Pilih QRIS lalu pindai kode QR menggunakan aplikasi pembayaran Anda.
                    </p>
                    <div class="qris-total">
                        Total pembayaran: <strong id="qris-total-label">Rp 0</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="app-modal-footer">
            <button type="button" id="cancel-payment-btn" class="secondary-modal-btn">Batal</button>
            <button type="button" id="confirm-payment-btn" class="primary-modal-btn">Konfirmasi Pembayaran</button>
        </div>
    </div>
</div>

{{-- MODAL KONFIRMASI KELUAR --}}
<div id="exit-confirm-modal" class="app-modal-backdrop" aria-hidden="true">
    <div class="app-modal-card confirm-card" role="dialog" aria-modal="true" aria-labelledby="exit-modal-title">
        <div class="app-modal-header">
            <div>
                <span class="header-label">KONFIRMASI</span>
                <h5 id="exit-modal-title">Keluar dari Kasir</h5>
            </div>
            <button type="button" id="close-exit-modal" class="close-modal-btn" aria-label="Tutup">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="app-modal-body">
            <p class="confirm-message">Apakah Anda yakin ingin keluar ke dashboard?</p>
        </div>

        <div class="app-modal-footer">
            <button type="button" id="cancel-exit-btn" class="secondary-modal-btn">Batal</button>
            <button type="button" id="confirm-exit-btn" class="primary-modal-btn">Ya, Keluar</button>
        </div>
    </div>
</div>

<style>
.transaction-page {
    padding: 25px;
    background: #fffaf5;
    min-height: 100vh;
    color: #573923;
}

.transaction-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.header-label {
    color: #e97927;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.transaction-header h2 {
    font-weight: 800;
    margin: 7px 0;
}

.transaction-header p {
    color: #a08d7e;
    font-size: 13px;
}

.back-button {
    padding: 10px 15px;
    background: white;
    border: 1px solid #f2dfcf;
    border-radius: 10px;
    color: #75452b;
    text-decoration: none;
}

.transaction-panel,
.cart-panel {
    background: white;
    border: 1px solid #f1e5da;
    border-radius: 17px;
    padding: 20px;
    box-shadow: 0 5px 20px rgba(90,50,20,.04);
}

.panel-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 14px;
}

.panel-heading h5 {
    font-size: 16px;
    font-weight: 800;
    margin: 0;
}

.panel-heading span {
    font-size: 11px;
    color: #e97927;
    font-weight: 700;
}

.filter-bar {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 18px;
}

.filter-btn {
    padding: 7px 14px;
    border-radius: 999px;
    border: 1px solid #ecd9c8;
    background: #fff8f2;
    color: #75452b;
    font-size: 11px;
    font-weight: 800;
    cursor: pointer;
    transition: .15s;
}

.filter-btn:hover {
    background: #fff0e3;
    border-color: #e59a66;
}

.filter-btn.is-active {
    background: #ed792a;
    border-color: #ed792a;
    color: #ffffff;
}

.product-card {
    height: 100%;
    overflow: hidden;
    border: 1px solid #f0e5db;
    border-radius: 13px;
    transition: .2s;
}

.product-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(100,50,20,.09);
}

.product-card.is-out-of-stock .product-image {
    opacity: .75;
}

.product-image {
    height: 135px;
    background: #fff0e2;
    display: grid;
    place-items: center;
    overflow: hidden;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    mix-blend-mode: multiply;
}

.product-image span {
    font-size: 45px;
}

.product-info {
    padding: 13px;
}

.product-info h6 {
    font-size: 13px;
    font-weight: 800;
    margin-bottom: 5px;
}

.size-info {
    font-size: 10px;
    color: #9b6b47;
    margin-bottom: 4px;
}

.stock-info {
    font-size: 11px;
    font-weight: 700;
    color: #6b4c35;
    margin-bottom: 6px;
}

.stock-info.is-empty {
    color: #c24936;
}

.product-info strong {
    display: block;
    color: #e96d1d;
    font-size: 14px;
}

.add-product {
    width: 100%;
    padding: 9px;
    border: none;
    border-radius: 8px;
    background: #fff0e3;
    color: #e56d20;
    font-size: 11px;
    font-weight: 800;
    margin-top: 12px;
    cursor: pointer;
}

.add-product:hover:not(:disabled) {
    background: #ed792a;
    color: white;
}

.add-product:disabled {
    background: #f3ece6;
    color: #9e8a7a;
    opacity: .9;
    cursor: not-allowed;
}

.cart-panel {
    position: sticky;
    top: 20px;
}

.empty-cart,
.empty-product {
    text-align: center;
    padding: 35px 10px;
    color: #aa9888;
}

.empty-cart i {
    font-size: 40px;
    color: #e9a36f;
}

.empty-cart p {
    font-weight: 800;
    margin: 12px 0 4px;
    color: #755039;
}

.empty-cart small {
    font-size: 10px;
}

.cart-item {
    padding: 12px 0;
    border-bottom: 1px solid #f2e9e0;
}

.cart-item strong {
    display: block;
    font-size: 12px;
}

.cart-item small {
    color: #a08d7e;
    font-size: 10px;
}

.cart-item-controls {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: 9px;
}

.quantity-controls {
    display: flex;
    align-items: center;
    gap: 10px;
}

.quantity-controls button {
    border: none;
    background: #fff0e3;
    color: #df6b20;
    border-radius: 6px;
    width: 25px;
    height: 25px;
}

.remove-item {
    color: #dc5b45;
    border: none;
    background: none;
}

.cart-summary {
    border-top: 1px solid #f1e5da;
    padding-top: 18px;
    margin-top: 15px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    margin-bottom: 13px;
}

.total-row {
    font-size: 14px;
    font-weight: 800;
    color: #df6c1e;
}

#checkout-button,
#clear-cart {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 9px;
    font-size: 12px;
    font-weight: 800;
}

#checkout-button {
    background: #ed792a;
    color: white;
}

#checkout-button:disabled {
    opacity: .45;
    cursor: not-allowed;
}

#clear-cart {
    background: #fff0e3;
    color: #d56b2c;
    margin-top: 9px;
}

/* Modal Pembayaran & Konfirmasi */
.app-modal-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(45, 25, 10, 0.5);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 16px;
    z-index: 1060;
}

.app-modal-backdrop.is-open {
    display: flex;
}

.app-modal-card {
    width: 100%;
    max-width: 470px;
    max-height: 90vh;
    overflow-y: auto;
    background: #ffffff;
    border: 1px solid #f1e5da;
    border-radius: 18px;
    box-shadow: 0 18px 40px rgba(60, 30, 10, 0.22);
    color: #573923;
}

.app-modal-card.confirm-card {
    max-width: 400px;
}

.app-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 16px 20px;
    border-bottom: 1px solid #f3e8de;
}

.app-modal-header h5 {
    margin: 3px 0 2px;
    font-size: 16px;
    font-weight: 800;
}

.app-modal-subtitle {
    font-size: 12px;
    color: #7d5b42;
}

.close-modal-btn {
    width: 32px;
    height: 32px;
    border: 1px solid #f0dfd0;
    border-radius: 9px;
    background: #fff8f2;
    color: #75452b;
    display: grid;
    place-items: center;
    cursor: pointer;
}

.app-modal-body {
    padding: 18px 20px;
}

.payment-options {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
    margin-bottom: 16px;
}

.payment-option-btn {
    padding: 12px;
    border-radius: 12px;
    border: 1px solid #edd9c8;
    background: #fffaf5;
    color: #573923;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 3px;
    cursor: pointer;
    transition: .15s;
}

.payment-option-btn i {
    font-size: 20px;
    color: #e97927;
}

.payment-option-btn span {
    font-size: 13px;
    font-weight: 800;
}

.payment-option-btn small {
    font-size: 10px;
    color: #968171;
}

.payment-option-btn.is-selected {
    background: #fff0e3;
    border-color: #ed792a;
    box-shadow: 0 0 0 1px #ed792a;
}

.payment-detail-panel {
    background: #fffaf5;
    border: 1px solid #f1e5da;
    border-radius: 12px;
    padding: 14px;
}

.payment-label {
    display: block;
    font-size: 11px;
    font-weight: 800;
    margin-bottom: 6px;
    color: #75452b;
}

.payment-input {
    width: 100%;
    padding: 10px 12px;
    border-radius: 9px;
    border: 1px solid #e4cbb6;
    background: #ffffff;
    font-size: 13px;
    font-weight: 700;
    color: #573923;
}

.quick-cash-row {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 10px;
}

.quick-cash-btn {
    padding: 6px 10px;
    border-radius: 7px;
    border: 1px solid #ecd9c8;
    background: #ffffff;
    color: #75452b;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
}

.quick-cash-btn:hover {
    background: #fff0e3;
}

.payment-change-box {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 12px;
    padding-top: 10px;
    border-top: 1px dashed #e6d2c0;
    font-size: 12px;
}

.payment-change-box strong {
    font-size: 14px;
    font-weight: 800;
    color: #df6c1e;
}

.qris-box {
    text-align: center;
}

.qris-icon {
    width: 58px;
    height: 58px;
    margin: 0 auto 10px;
    border-radius: 18px;
    display: grid;
    place-items: center;
    background: #fff0e3;
    color: #e97927;
    font-size: 28px;
}

.qris-title {
    display: block;
    color: #573923;
    font-size: 13px;
    margin-bottom: 7px;
}

.qris-caption {
    max-width: 340px;
    margin: 0 auto;
    font-size: 11px;
    line-height: 1.6;
    color: #8b7564;
}

.qris-total {
    margin-top: 12px;
    padding-top: 10px;
    border-top: 1px dashed #e6d2c0;
    font-size: 12px;
    color: #75452b;
}

.qris-total strong {
    color: #df6c1e;
    font-size: 14px;
}

.confirm-message {
    margin: 0;
    font-size: 13px;
    line-height: 1.5;
}

.app-modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding: 12px 20px 18px;
    border-top: 1px solid #f3e8de;
}

.secondary-modal-btn,
.primary-modal-btn {
    padding: 10px 15px;
    border-radius: 9px;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
}

.secondary-modal-btn {
    background: #fff5ec;
    border: 1px solid #edd9c8;
    color: #75452b;
}

.primary-modal-btn {
    background: #ed792a;
    border: none;
    color: #ffffff;
}

.primary-modal-btn:disabled {
    opacity: .5;
    cursor: not-allowed;
}

@media(max-width: 768px) {
    .transaction-page {
        padding: 15px;
    }

    .transaction-header {
        align-items: flex-start;
        gap: 10px;
    }

    .cart-panel {
        position: static;
    }
}
</style>

{{-- Midtrans Snap JS: gunakan Client Key Sandbox dari config/services.php --}}
<script
    src="https://app.sandbox.midtrans.com/snap/snap.js"
    data-client-key="{{ config('services.midtrans.client_key') }}">
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const cart = {};
    let activeFilter = 'semua';
    let selectedPaymentMethod = 'cash';
    let currentGrandTotal = 0;
    let pendingExitUrl = null;
    let isSubmittingPayment = false;

    const rupiah = number =>
        'Rp ' + Number(number || 0).toLocaleString('id-ID');

    const cartItems = document.getElementById('cart-items');
    const productCols = Array.from(document.querySelectorAll('.product-item-col'));
    const filterButtons = Array.from(document.querySelectorAll('.filter-btn'));
    const filterEmptyState = document.getElementById('filter-empty-state');
    const visibleProductCount = document.getElementById('visible-product-count');

    const paymentModal = document.getElementById('payment-method-modal');
    const cashPanel = document.getElementById('cash-payment-panel');
    const qrisPanel = document.getElementById('qris-payment-panel');
    const cashReceivedInput = document.getElementById('cash-received-input');
    const cashChangeLabel = document.getElementById('cash-change-label');
    const confirmPaymentBtn = document.getElementById('confirm-payment-btn');
    const exitModal = document.getElementById('exit-confirm-modal');

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    function setAddButtonLabel(buttonEl, isOutOfStock) {
        buttonEl.textContent = isOutOfStock ? 'Stok Habis' : '';
        if (!isOutOfStock) {
            buttonEl.innerHTML = '<i class="bi bi-plus-lg"></i> Tambahkan';
        }
    }

    function applyCategoryFilter(category) {
        activeFilter = category;

        filterButtons.forEach(btn => {
            btn.classList.toggle('is-active', btn.dataset.filter === category);
        });

        let shownCount = 0;

        productCols.forEach(col => {
            const match = category === 'semua' || col.dataset.category === category;
            col.style.display = match ? '' : 'none';
            if (match) shownCount++;
        });

        if (visibleProductCount) {
            visibleProductCount.textContent = shownCount + ' Produk';
        }

        if (filterEmptyState && productCols.length > 0) {
            filterEmptyState.style.display = shownCount === 0 ? '' : 'none';
        }
    }

    function renderCart() {
        const items = Object.values(cart);

        const totalQuantity = items.reduce(
            (sum, item) => sum + item.quantity, 0
        );

        const totalPrice = items.reduce(
            (sum, item) => sum + item.price * item.quantity, 0
        );

        currentGrandTotal = totalPrice;

        document.getElementById('cart-count').textContent = totalQuantity + ' item';
        document.getElementById('total-items').textContent = totalQuantity;
        document.getElementById('grand-total').textContent = rupiah(totalPrice);
        document.getElementById('checkout-button').disabled = items.length === 0;

        if (items.length === 0) {
            cartItems.innerHTML = `
                <div class="empty-cart">
                    <i class="bi bi-basket"></i>
                    <p>Keranjang masih kosong</p>
                    <small>Silakan pilih produk terlebih dahulu.</small>
                </div>
            `;
            return;
        }

        cartItems.innerHTML = items.map(item => `
            <div class="cart-item">
                <strong>${escapeHtml(item.name)}</strong>
                <small>${escapeHtml(item.size)} · ${rupiah(item.price)}</small>
                <div class="cart-item-controls">
                    <div class="quantity-controls">
                        <button type="button" data-action="minus" data-id="${item.id}">−</button>
                        <strong>${item.quantity}</strong>
                        <button type="button" data-action="plus" data-id="${item.id}">+</button>
                    </div>
                    <strong>${rupiah(item.price * item.quantity)}</strong>
                    <button class="remove-item" type="button"
                        data-action="remove" data-id="${item.id}">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        `).join('');
    }

    function addToCart(payload) {
        // ID pada tombol produk adalah ID product_sizes, bukan ID products.
        const id = String(payload.id);
        const stock = Number(payload.stock);

        if (stock <= 0) {
            alert('Stok habis.');
            return false;
        }

        if (!cart[id]) {
            cart[id] = {
                id: id,
                product_size_id: Number(id),
                name: payload.product,
                size: payload.size,
                price: Number(payload.price),
                stock: stock,
                quantity: 0
            };
        }

        if (cart[id].quantity >= stock) {
            alert('Jumlah melebihi stok yang tersedia.');
            return false;
        }

        cart[id].quantity++;
        renderCart();
        return true;
    }

    function updateCashCalculation() {
        if (selectedPaymentMethod !== 'cash') {
            confirmPaymentBtn.disabled = isSubmittingPayment;
            return;
        }

        const received = Number(cashReceivedInput.value || 0);
        const change = received - currentGrandTotal;

        if (received >= currentGrandTotal && currentGrandTotal > 0) {
            cashChangeLabel.textContent = rupiah(change);
            confirmPaymentBtn.disabled = isSubmittingPayment;
        } else {
            cashChangeLabel.textContent = 'Rp 0';
            confirmPaymentBtn.disabled = true;
        }
    }

    function selectPaymentMethod(method) {
        selectedPaymentMethod = method;

        document.querySelectorAll('.payment-option-btn').forEach(btn => {
            btn.classList.toggle('is-selected', btn.dataset.method === method);
        });

        if (method === 'cash') {
            cashPanel.style.display = 'block';
            qrisPanel.style.display = 'none';
            updateCashCalculation();
        } else {
            cashPanel.style.display = 'none';
            qrisPanel.style.display = 'block';
            document.getElementById('qris-total-label').textContent = rupiah(currentGrandTotal);
            confirmPaymentBtn.disabled = isSubmittingPayment;
        }
    }

    function openPaymentModal() {
        if (currentGrandTotal <= 0) return;

        document.getElementById('payment-total-label').textContent = rupiah(currentGrandTotal);
        document.getElementById('qris-total-label').textContent = rupiah(currentGrandTotal);

        cashReceivedInput.value = '';
        cashChangeLabel.textContent = 'Rp 0';

        paymentModal.classList.add('is-open');
        paymentModal.setAttribute('aria-hidden', 'false');
        selectPaymentMethod('cash');
    }

    function closePaymentModal() {
        if (isSubmittingPayment) return;

        paymentModal.classList.remove('is-open');
        paymentModal.setAttribute('aria-hidden', 'true');
    }

    function openExitModal(url) {
        pendingExitUrl = url;
        exitModal.classList.add('is-open');
        exitModal.setAttribute('aria-hidden', 'false');
    }

    function closeExitModal() {
        exitModal.classList.remove('is-open');
        exitModal.setAttribute('aria-hidden', 'true');
        pendingExitUrl = null;
    }

    function setSubmitting(isSubmitting) {
        isSubmittingPayment = isSubmitting;
        confirmPaymentBtn.disabled = isSubmitting;
        confirmPaymentBtn.textContent = isSubmitting
            ? 'Memproses...'
            : 'Konfirmasi Pembayaran';
        if (!isSubmitting) updateCashCalculation();
    }

    function redirectToHistory(message) {
        if (message) {
            sessionStorage.setItem('transaksi_message', message);
        }
        window.location.href = "{{ route('kasir.riwayat') }}";
    }

    async function submitTransaction() {
        if (isSubmittingPayment) return;

        const itemsPayload = Object.values(cart).map(item => ({
            product_size_id: item.product_size_id,
            quantity: item.quantity
        }));

        if (itemsPayload.length === 0) {
            alert('Keranjang masih kosong.');
            return;
        }

        const receivedVal = selectedPaymentMethod === 'cash'
            ? Number(cashReceivedInput.value || 0)
            : currentGrandTotal;

        if (selectedPaymentMethod === 'cash' && receivedVal < currentGrandTotal) {
            alert('Uang yang diterima belum mencukupi.');
            updateCashCalculation();
            return;
        }

        setSubmitting(true);

        try {
            const response = await fetch("{{ route('kasir.transaksi.store') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    metode_pembayaran: selectedPaymentMethod,
                    total_belanja: currentGrandTotal,
                    uang_diterima: receivedVal,
                    items: itemsPayload
                })
            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok) {
                let message = data.message || 'Gagal menyimpan transaksi.';
                if (data.errors) {
                    message += '\n' + Object.values(data.errors).flat().join('\n');
                }
                throw new Error(message);
            }

            // CASH: server sudah menyimpan transaksi sebagai lunas.
            if (selectedPaymentMethod === 'cash') {
                Object.keys(cart).forEach(id => delete cart[id]);
                renderCart();
                paymentModal.classList.remove('is-open');
                paymentModal.setAttribute('aria-hidden', 'true');
                redirectToHistory(data.message || 'Pembayaran tunai berhasil disimpan.');
                return;
            }

            // QRIS: Snap Token wajib dikembalikan oleh TransaksiController.
            if (!data.snap_token) {
                throw new Error('Snap Token tidak ditemukan dari server. Periksa konfigurasi Midtrans dan respons TransaksiController.');
            }

            if (typeof window.snap === 'undefined') {
                throw new Error('Midtrans Snap belum berhasil dimuat. Periksa koneksi internet dan Client Key Sandbox.');
            }

            // Tutup modal pilihan metode, lalu tampilkan halaman pembayaran Midtrans.
            paymentModal.classList.remove('is-open');
            paymentModal.setAttribute('aria-hidden', 'true');

            window.snap.pay(data.snap_token, {
                onSuccess: function (result) {
                    Object.keys(cart).forEach(id => delete cart[id]);
                    renderCart();
                    redirectToHistory('Pembayaran QRIS berhasil. Status transaksi sedang diperbarui.');
                },
                onPending: function (result) {
                    // Jangan tandai lunas dari browser. Status final ditentukan webhook Midtrans.
                    Object.keys(cart).forEach(id => delete cart[id]);
                    renderCart();
                    redirectToHistory('Pembayaran QRIS masih menunggu penyelesaian.');
                },
                onError: function (result) {
                    alert('Pembayaran QRIS gagal diproses. Silakan coba kembali atau periksa riwayat transaksi.');
                    setSubmitting(false);
                },
                onClose: function () {
                    // Pembeli menutup popup; transaksi tetap dapat berstatus pending.
                    alert('Jendela pembayaran ditutup. Jika belum membayar, transaksi dapat dilanjutkan sesuai status di riwayat.');
                    setSubmitting(false);
                }
            });

        } catch (error) {
            alert(error.message || 'Terjadi kendala saat memproses transaksi.');
            setSubmitting(false);
        }
    }

    filterButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            applyCategoryFilter(this.dataset.filter || 'semua');
        });
    });

    document.querySelectorAll('.add-product').forEach(button => {
        const isOutOfStock = Number(button.dataset.stock || 0) <= 0;
        button.disabled = isOutOfStock;
        setAddButtonLabel(button, isOutOfStock);

        button.addEventListener('click', function () {
            if (Number(this.dataset.stock || 0) <= 0) return;

            addToCart({
                id: this.dataset.id,
                product: this.dataset.product,
                size: this.dataset.size,
                price: this.dataset.price,
                stock: this.dataset.stock
            });
        });
    });

    cartItems.addEventListener('click', function (event) {
        const button = event.target.closest('[data-action]');
        if (!button) return;

        const id = button.dataset.id;
        const action = button.dataset.action;

        if (!cart[id]) return;

        if (action === 'plus') {
            if (cart[id].quantity < cart[id].stock) {
                cart[id].quantity++;
            } else {
                alert('Stok tidak mencukupi.');
            }
        }

        if (action === 'minus') {
            cart[id].quantity--;
            if (cart[id].quantity <= 0) delete cart[id];
        }

        if (action === 'remove') delete cart[id];

        renderCart();
    });

    document.getElementById('clear-cart').addEventListener('click', function () {
        Object.keys(cart).forEach(id => delete cart[id]);
        renderCart();
    });

    document.getElementById('checkout-button').addEventListener('click', openPaymentModal);

    document.querySelectorAll('.payment-option-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            selectPaymentMethod(this.dataset.method || 'cash');
        });
    });

    cashReceivedInput.addEventListener('input', updateCashCalculation);

    document.querySelectorAll('.quick-cash-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const val = this.dataset.cash;
            cashReceivedInput.value = val === 'pas'
                ? currentGrandTotal
                : Number(val);
            updateCashCalculation();
        });
    });

    confirmPaymentBtn.addEventListener('click', submitTransaction);

    document.getElementById('close-payment-modal').addEventListener('click', closePaymentModal);
    document.getElementById('cancel-payment-btn').addEventListener('click', closePaymentModal);

    paymentModal.addEventListener('click', function (event) {
        if (event.target === paymentModal) closePaymentModal();
    });

    document.querySelectorAll('.js-exit-confirm').forEach(link => {
        link.addEventListener('click', function (event) {
            event.preventDefault();
            const targetUrl = this.dataset.exitUrl || this.getAttribute('href');
            if (targetUrl) openExitModal(targetUrl);
        });
    });

    document.getElementById('confirm-exit-btn').addEventListener('click', function () {
        if (pendingExitUrl) window.location.href = pendingExitUrl;
    });

    document.getElementById('close-exit-modal').addEventListener('click', closeExitModal);
    document.getElementById('cancel-exit-btn').addEventListener('click', closeExitModal);

    exitModal.addEventListener('click', function (event) {
        if (event.target === exitModal) closeExitModal();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            if (paymentModal.classList.contains('is-open')) closePaymentModal();
            if (exitModal.classList.contains('is-open')) closeExitModal();
        }
    });

    applyCategoryFilter(activeFilter);
});
</script>

@endsection