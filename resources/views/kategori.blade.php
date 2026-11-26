@extends('layouts.app')

@section('title', 'Semua Kategori Produk - NusaMart')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/produk.css') }}">
@endpush

@section('content')
<main class="full-container">

    <!-- Hero Banner Kategori -->
    <section class="category-hero-banner">
        <div class="banner-text">
            <span class="category-badge"><i class="fa-solid fa-layer-group"></i> JELAJAHI KATALOG NUSAMART</span>
            <h1 class="banner-title">Temukan Produk Berdasarkan Kategori</h1>
            <p class="banner-subtitle">Pilih berbagai kategori favorit Anda mulai dari Elektronik, Gadget, Fashion, hingga Kebutuhan Harian.</p>
        </div>
        <div class="banner-image-mockup">
            <div class="banner-img-placeholder">📦</div>
            <div class="banner-img-placeholder" style="height: 250px;">🛒</div>
        </div>
    </section>

    @include('components.category-menu')

    <!-- Grid Utama Kategori Produk -->
    <section class="section-container">
        <div class="section-header">
            <div class="section-title">
                <h3 style="color: #7C3AED;"><i class="fa-solid fa-layer-group"></i> Kategori Pilihan NusaMart</h3>
            </div>
        </div>

        <div class="category-grid">

            <!-- Kategori 1 -->
            <div class="category-card">
                <div class="category-card-header">
                    <div class="cat-card-icon" style="background-color: #EFF6FF; color: #3B82F6;">📱</div>
                    <div>
                        <h4>Elektronik & Gadget</h4>
                        <p>Koleksi Gadget Terbaru</p>
                    </div>
                </div>
                <ul class="subcat-list">
                    <li><a href="{{ route('home', ['category' => 'Elektronik & Audio']) }}">Audio & Headphone</a></li>
                    <li><a href="{{ route('home', ['category' => 'Gadget & Wearable']) }}">Smartwatch & Gadget</a></li>
                    <li><a href="{{ route('home', ['category' => 'Aksesoris Komputer']) }}">Laptop & Komputer</a></li>
                    <li><a href="{{ route('home', ['search' => 'Wireless']) }}">Perangkat Wireless</a></li>
                </ul>
            </div>

            <!-- Kategori 2 -->
            <div class="category-card">
                <div class="category-card-header">
                    <div class="cat-card-icon" style="background-color: #FAF5FF; color: #9333EA;">👔</div>
                    <div>
                        <h4>Fashion & Pakaian</h4>
                        <p>Trend Outfit Modern</p>
                    </div>
                </div>
                <ul class="subcat-list">
                    <li><a href="{{ route('home', ['category' => 'Pakaian & Fashion']) }}">Kemeja & Pakaian Pria</a></li>
                    <li><a href="{{ route('home', ['search' => 'Celana']) }}">Celana & Jeans</a></li>
                    <li><a href="{{ route('home', ['search' => 'Sepatu']) }}">Sepatu & Sneaker</a></li>
                    <li><a href="{{ route('home', ['search' => 'Tas']) }}">Tas & Ransel</a></li>
                </ul>
            </div>

            <!-- Kategori 3 -->
            <div class="category-card">
                <div class="category-card-header">
                    <div class="cat-card-icon" style="background-color: #FFF1F2; color: #E11D48;">🧴</div>
                    <div>
                        <h4>Kecantikan & Perawatan</h4>
                        <p>Produk Skincare Pilihan</p>
                    </div>
                </div>
                <ul class="subcat-list">
                    <li><a href="{{ route('home', ['search' => 'Serum']) }}">Serum Wajah</a></li>
                    <li><a href="{{ route('home', ['search' => 'Sunscreen']) }}">Sunscreen & UV</a></li>
                    <li><a href="{{ route('home', ['search' => 'Perawatan']) }}">Perawatan Tubuh</a></li>
                    <li><a href="{{ route('home', ['search' => 'Parfum']) }}">Parfum & Wewangian</a></li>
                </ul>
            </div>

            <!-- Kategori 4 -->
            <div class="category-card">
                <div class="category-card-header">
                    <div class="cat-card-icon" style="background-color: #FEF3C7; color: #D97706;">🫕</div>
                    <div>
                        <h4>Peralatan Rumah Tangga</h4>
                        <p>Perlengkapan Dapur & Rumah</p>
                    </div>
                </div>
                <ul class="subcat-list">
                    <li><a href="{{ route('home', ['search' => 'Air Fryer']) }}">Dapur & Air Fryer</a></li>
                    <li><a href="{{ route('home', ['search' => 'Rak']) }}">Rak & Dekorasi</a></li>
                    <li><a href="{{ route('home', ['search' => 'Kamar']) }}">Perlengkapan Kamar</a></li>
                    <li><a href="{{ route('home', ['search' => 'Rumah']) }}">Kebersihan Rumah</a></li>
                </ul>
            </div>

            <!-- Kategori 5 -->
            <div class="category-card">
                <div class="category-card-header">
                    <div class="cat-card-icon" style="background-color: #ECFDF5; color: #10B981;">☕</div>
                    <div>
                        <h4>Makanan & Minuman</h4>
                        <p>Kopi & Kuliner Nusantara</p>
                    </div>
                </div>
                <ul class="subcat-list">
                    <li><a href="{{ route('home', ['search' => 'Kopi']) }}">Kopi Arabica & Robusta</a></li>
                    <li><a href="{{ route('home', ['search' => 'Snack']) }}">Camilan & Snack</a></li>
                    <li><a href="{{ route('home', ['search' => 'Bumbu']) }}">Bumbu Dapur & Rempah</a></li>
                    <li><a href="{{ route('home', ['search' => 'Minuman']) }}">Minuman Segar</a></li>
                </ul>
            </div>

            <!-- Kategori 6 -->
            <div class="category-card">
                <div class="category-card-header">
                    <div class="cat-card-icon" style="background-color: #F0FDF4; color: #16A34A;">⚽</div>
                    <div>
                        <h4>Olahraga & Otomotif</h4>
                        <p>Aktivitas Outdoor & Hobi</p>
                    </div>
                </div>
                <ul class="subcat-list">
                    <li><a href="{{ route('home', ['search' => 'Gym']) }}">Perlengkapan Gym</a></li>
                    <li><a href="{{ route('home', ['search' => 'Sport']) }}">Pakaian Olahraga</a></li>
                    <li><a href="{{ route('home', ['search' => 'Motor']) }}">Aksesoris Motor</a></li>
                    <li><a href="{{ route('home', ['search' => 'Kacamata']) }}">Kacamata Polarized</a></li>
                </ul>
            </div>

        </div>
    </section>

    <!-- Kategori Populer Terkait -->
    <section class="section-container">
        <div class="section-header">
            <div class="section-title">
                <h3 style="color: #0F172A;">Rekomendasi Produk Kategori Terpopuler</h3>
            </div>
            <a href="{{ route('home') }}" class="see-all">Semua Katalog →</a>
        </div>

        <div class="product-grid recommendation-grid">
            @forelse($products ?? [] as $product)
                <div class="product-card" style="display: flex; flex-direction: column; justify-content: space-between;">
                    <div class="product-thumb">{{ $product->icon ?? '📦' }}</div>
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
                            <button type="button" onclick="addToCart({ id: {{ $product->id }}, name: '{{ addslashes($product->name) }}', price: {{ $product->price }}, icon: '{{ $product->icon ?? '📦' }}' })" style="flex: 1; padding: 7px 4px; font-size: 11px; font-weight: 700; background: #F1F5F9; color: #0F172A; border: 1px solid #CBD5E1; border-radius: 6px; cursor: pointer;">
                                +Keranjang
                            </button>
                            <button type="button" onclick="buyNow({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }})" style="flex: 1; padding: 7px 4px; font-size: 11px; font-weight: 700; background: #7C3AED; color: white; border: none; border-radius: 6px; cursor: pointer;">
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
