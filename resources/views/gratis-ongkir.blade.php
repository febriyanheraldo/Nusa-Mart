@extends('layouts.app')

@section('title', 'Gratis Ongkir Se-Indonesia - NusaMart')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/go.css') }}">
@endpush

@section('content')
<main class="full-container">

    <!-- Hero Banner Gratis Ongkir -->
    <section class="ongkir-hero-banner">
        <div class="banner-text">
            <span class="ongkir-badge"><i class="fa-solid fa-truck-fast"></i> GRATIS ONGKIR SE-INDONESIA</span>
            <h1 class="banner-title">Belanja Hemat Bebas Ongkos Kirim</h1>
            <p class="banner-subtitle">Klaim voucher gratis ongkir setiap hari tanpa minimum belanja untuk seluruh ekspedisi pengiriman terpercaya.</p>
        </div>
        <div class="banner-image-mockup">
            <div class="banner-img-placeholder">🚚</div>
            <div class="banner-img-placeholder" style="height: 250px;">📦</div>
        </div>
    </section>

    @include('components.category-menu')

    <!-- Section Klaim Voucher -->
    <section class="section-container">
        <div class="section-header">
            <div class="section-title">
                <h3 style="color: #059669;"><i class="fa-solid fa-ticket"></i> Klaim Voucher Gratis Ongkir Anda</h3>
            </div>
        </div>

        <div class="voucher-grid">
            <!-- Voucher 1 -->
            <div class="voucher-card">
                <div class="voucher-left">
                    <i class="fa-solid fa-truck-fast"></i>
                    <span>GRATIS ONGKIR</span>
                </div>
                <div class="voucher-right">
                    <h4>s/d Rp 20.000</h4>
                    <p>Min. Belanja Rp 0 • Semua Ekspedisi</p>
                    <button class="btn-claim-voucher" onclick="claimVoucher(this, 'Diskon Ongkir Rp 20.000')">Klaim</button>
                </div>
            </div>

            <!-- Voucher 2 -->
            <div class="voucher-card">
                <div class="voucher-left">
                    <i class="fa-solid fa-truck-fast"></i>
                    <span>GRATIS ONGKIR</span>
                </div>
                <div class="voucher-right">
                    <h4>s/d Rp 50.000</h4>
                    <p>Min. Belanja Rp 100rb • Luar Jawa</p>
                    <button class="btn-claim-voucher" onclick="claimVoucher(this, 'Diskon Ongkir Rp 50.000')">Klaim</button>
                </div>
            </div>

            <!-- Voucher 3 -->
            <div class="voucher-card">
                <div class="voucher-left">
                    <i class="fa-solid fa-bolt"></i>
                    <span>EXTRA ONGKIR</span>
                </div>
                <div class="voucher-right">
                    <h4>s/d Rp 100.000</h4>
                    <p>Min. Belanja Rp 250rb • Cargo / Instant</p>
                    <button class="btn-claim-voucher" onclick="claimVoucher(this, 'Diskon Ongkir Rp 100.000')">Klaim</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Katalog Produk Didukung Gratis Ongkir -->
    <section class="section-container">
        <div class="section-header">
            <div class="section-title">
                <h3 style="color: #0F172A;">Produk Bebas Ongkir Pilihan</h3>
            </div>
            <a href="{{ route('kategori') }}" class="see-all">Lihat Semua →</a>
        </div>

        <!-- Filter Tabs -->
        <div class="filter-tabs">
            <div class="tab-item active" onclick="filterOngkir('all', this)">Semua Produk</div>
            <div class="tab-item" onclick="filterOngkir('Elektronik & Audio', this)">Elektronik</div>
            <div class="tab-item" onclick="filterOngkir('Gadget & Wearable', this)">Gadget</div>
            <div class="tab-item" onclick="filterOngkir('Pakaian & Fashion', this)">Fashion</div>
        </div>

        <div class="product-grid recommendation-grid" id="ongkirGrid">
            @forelse($products ?? [] as $product)
                <div class="product-card" data-category="{{ $product->category }}" style="display: flex; flex-direction: column; justify-content: space-between;">
                    <span class="ongkir-tag-badge"><i class="fa-solid fa-truck-fast"></i> Gratis Ongkir</span>
                    <div class="product-thumb">{{ $product->icon ?? '📱' }}</div>
                    <div class="product-info" style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <div class="product-title">{{ $product->name }}</div>
                            <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                        </div>
                        <div class="product-meta" style="margin-top: 8px;">
                            <span>{{ $product->location }}</span>
                            <span>★ {{ $product->rating }} • {{ $product->sold }} terjual</span>
                        </div>
                        <div style="display: flex; gap: 6px; margin-top: 12px;">
                            <button type="button" onclick="addToCart({ id: {{ $product->id }}, name: '{{ addslashes($product->name) }}', price: {{ $product->price }}, icon: '{{ $product->icon ?? '📱' }}' })" style="flex: 1; padding: 7px 4px; font-size: 11px; font-weight: 700; background: #F1F5F9; color: #0F172A; border: 1px solid #CBD5E1; border-radius: 6px; cursor: pointer;">
                                +Keranjang
                            </button>
                            <button type="button" onclick="buyNow({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }})" style="flex: 1; padding: 7px 4px; font-size: 11px; font-weight: 700; background: #059669; color: white; border: none; border-radius: 6px; cursor: pointer;">
                                Beli
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #64748B;">
                    Belum ada produk untuk kategori ini.
                </div>
            @endforelse
        </div>
    </section>

</main>
@endsection

@push('scripts')
<script>
    function claimVoucher(button, voucherName) {
        button.innerText = "Terklaim ✓";
        button.disabled = true;
        button.style.backgroundColor = "#E2E8F0";
        button.style.color = "#64748B";
        button.style.cursor = "default";
        showToast(`🎉 Berhasil! ${voucherName} telah tersimpan di akun Anda.`);
    }

    function filterOngkir(cat, el) {
        document.querySelectorAll('.filter-tabs .tab-item').forEach(item => item.classList.remove('active'));
        el.classList.add('active');

        const cards = document.querySelectorAll('#ongkirGrid .product-card');
        cards.forEach(card => {
            if (cat === 'all' || card.getAttribute('data-category') === cat) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    }
</script>
@endpush
