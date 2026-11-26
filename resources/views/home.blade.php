@extends('layouts.app')

@section('title', 'NusaMart - Toko Online Terpercaya')

@section('content')
<main class="full-container">

    <!-- Hero Banner Promo -->
    <section class="hero-banner">
        <div class="banner-text">
            <span class="banner-tag">9.9 SUPER SHOPPING DAY</span>
            <h1 class="banner-title">Diskon Heboh sampai 90%</h1>
            <p class="banner-subtitle">Belanja produk favorit, nikmati gratis ongkir se-Indonesia & proteksi transaksi.</p>
            <a href="{{ route('flash-sale') }}" class="btn-banner">Belanja Sekarang →</a>
        </div>
        <div class="banner-image-mockup">
            <div class="banner-img-placeholder">🛍️</div>
            <div class="banner-img-placeholder" style="height: 280px;">⚡</div>
        </div>
    </section>

    <!-- Navigasi Fitur / Kategori (5 Item) -->
    @include('components.category-menu')

    <!-- Section Flash Sale -->
    <section class="section-container">
        <div class="section-header">
            <div class="section-title">
                <h3>⚡ FLASH SALE</h3>
                <div class="countdown-box">
                    <span class="timer">01</span> :
                    <span class="timer">24</span> :
                    <span class="timer">50</span>
                </div>
            </div>
            <a href="{{ route('flash-sale') }}" class="see-all">Lihat Semua →</a>
        </div>

        <div class="product-grid">
            @forelse($flashSaleProducts ?? [] as $product)
                <div class="product-card" style="display: flex; flex-direction: column; justify-content: space-between;">
                    <span class="discount-badge">{{ $product->discount }}% OFF</span>
                    <div class="product-thumb">{{ $product->icon ?? '📦' }}</div>
                    <div class="product-info" style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <div class="product-title">{{ $product->name }}</div>
                            <div class="original-price">Rp {{ number_format($product->original_price, 0, ',', '.') }}</div>
                            <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                        </div>
                        <div class="product-meta" style="margin-top: 8px;">
                            <span>{{ $product->location ?? 'Indonesia' }}</span>
                            <span><span class="product-rating">★ {{ $product->rating ?? '4.8' }}</span> • {{ $product->sold ?? '0' }}</span>
                        </div>
                        <div style="display: flex; gap: 6px; margin-top: 12px;">
                            <button type="button" onclick="addToCart({ id: {{ $product->id }}, name: '{{ addslashes($product->name) }}', price: {{ $product->price }}, icon: '{{ $product->icon ?? '📦' }}' })" style="flex: 1; padding: 7px 4px; font-size: 11px; font-weight: 700; background: #F1F5F9; color: #0F172A; border: 1px solid #CBD5E1; border-radius: 6px; cursor: pointer;">
                                +Keranjang
                            </button>
                            <button type="button" onclick="buyNow({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }})" style="flex: 1; padding: 7px 4px; font-size: 11px; font-weight: 700; background: #EA580C; color: white; border: none; border-radius: 6px; cursor: pointer;">
                                Beli
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div style="grid-column: 1 / -1; text-align: center; padding: 30px; color: #64748B;">
                    Tidak ada produk flash sale saat ini.
                </div>
            @endforelse
        </div>
    </section>

    <!-- Section Rekomendasi Produk -->
    <section class="section-container" id="katalog">
        <div class="section-header">
            <div class="section-title">
                <h3 style="color: #0F172A;">Rekomendasi Produk</h3>
            </div>
            <a href="{{ route('kategori') }}" class="see-all">Lihat Semua →</a>
        </div>

        <!-- Filter Tabs Aktif -->
        <div class="filter-tabs">
            <a href="{{ route('home') }}" class="tab-item {{ empty($category) ? 'active' : '' }}" style="text-decoration: none; color: inherit;">Semua Produk</a>
            <a href="{{ route('home', ['category' => 'Elektronik & Audio']) }}" class="tab-item {{ $category === 'Elektronik & Audio' ? 'active' : '' }}" style="text-decoration: none; color: inherit;">Elektronik</a>
            <a href="{{ route('home', ['category' => 'Gadget & Wearable']) }}" class="tab-item {{ $category === 'Gadget & Wearable' ? 'active' : '' }}" style="text-decoration: none; color: inherit;">Gadget</a>
            <a href="{{ route('home', ['category' => 'Aksesoris Komputer']) }}" class="tab-item {{ $category === 'Aksesoris Komputer' ? 'active' : '' }}" style="text-decoration: none; color: inherit;">Komputer</a>
            <a href="{{ route('home', ['category' => 'Pakaian & Fashion']) }}" class="tab-item {{ $category === 'Pakaian & Fashion' ? 'active' : '' }}" style="text-decoration: none; color: inherit;">Fashion</a>
        </div>

        @if(!empty($search))
            <div style="margin-bottom: 16px; font-size: 14px; color: #64748B;">
                Menampilkan hasil pencarian untuk: <strong>"{{ $search }}"</strong>
                <a href="{{ route('home') }}" style="color: #2563EB; margin-left: 8px; font-size: 13px;">✕ Reset</a>
            </div>
        @endif

        <div class="product-grid recommendation-grid">
            @forelse($recommendations ?? [] as $product)
                <div class="product-card" style="display: flex; flex-direction: column; justify-content: space-between;">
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
                            <button type="button" onclick="buyNow({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }})" style="flex: 1; padding: 7px 4px; font-size: 11px; font-weight: 700; background: #2563EB; color: white; border: none; border-radius: 6px; cursor: pointer;">
                                Beli
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #64748B;">
                    <div style="font-size: 32px; margin-bottom: 8px;">🔍</div>
                    <p style="font-weight: 600;">Tidak ada produk yang cocok dengan pencarian.</p>
                </div>
            @endforelse
        </div>
    </section>

</main>
@endsection
