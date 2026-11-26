@extends('layouts.app')

@section('title', 'Flash Sale Diskon Heboh - NusaMart')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/fs.css') }}">
@endpush

@section('content')
<main class="full-container">

    <!-- Hero Banner Flash Sale -->
    <section class="flash-hero-banner">
        <div class="banner-text">
            <div class="flash-badge-title">
                <i class="fa-solid fa-bolt"></i> FLASH SALE SPESIAL
            </div>
            <h1 class="banner-title">Diskon Kilat Hingga 90%</h1>
            <p class="banner-subtitle">Promo terbatas setiap hari! Dapatkan barang impian Anda sebelum kehabisan stok.</p>

            <!-- Timer Countdown Besar -->
            <div class="flash-countdown-container">
                <span>Berakhir dalam:</span>
                <div class="countdown-timer-large">
                    <div class="time-block"><strong id="hours">01</strong><small>JAM</small></div> :
                    <div class="time-block"><strong id="minutes">24</strong><small>MENIT</small></div> :
                    <div class="time-block"><strong id="seconds">50</strong><small>DETIK</small></div>
                </div>
            </div>
        </div>
        <div class="banner-image-mockup">
            <div class="banner-img-placeholder">⚡</div>
            <div class="banner-img-placeholder" style="height: 250px;">🔥</div>
        </div>
    </section>

    @include('components.category-menu')

    <!-- Slot Sesi Flash Sale -->
    <section class="flash-schedule-bar">
        <div class="schedule-item active" onclick="switchSchedule(this)">
            <span class="time">00:00 - 12:00</span>
            <span class="status">Sedang Berlangsung</span>
        </div>
        <div class="schedule-item" onclick="switchSchedule(this)">
            <span class="time">12:00 - 18:00</span>
            <span class="status">Akan Datang</span>
        </div>
        <div class="schedule-item" onclick="switchSchedule(this)">
            <span class="time">18:00 - 24:00</span>
            <span class="status">Akan Datang</span>
        </div>
    </section>

    <!-- Katalog Produk Flash Sale -->
    <section class="section-container">
        <div class="section-header">
            <div class="section-title">
                <h3 style="color: #EA580C;"><i class="fa-solid fa-fire"></i> Produk Flash Sale Hari Ini</h3>
            </div>
        </div>

        <!-- Filter Kategori Flash Sale -->
        <div class="filter-tabs">
            <div class="tab-item active" onclick="filterCategory('all', this)">Semua Promo</div>
            <div class="tab-item" onclick="filterCategory('Elektronik & Audio', this)">Elektronik & Audio</div>
            <div class="tab-item" onclick="filterCategory('Gadget & Wearable', this)">Gadget & Wearable</div>
            <div class="tab-item" onclick="filterCategory('Aksesoris Komputer', this)">Aksesoris Komputer</div>
            <div class="tab-item" onclick="filterCategory('Pakaian & Fashion', this)">Fashion & Pakaian</div>
        </div>

        <div class="product-grid recommendation-grid" id="fsGrid">
            @forelse($products ?? [] as $product)
                <div class="product-card" data-category="{{ $product->category }}" style="display: flex; flex-direction: column; justify-content: space-between;">
                    <span class="discount-badge">{{ $product->discount }}% OFF</span>
                    <div class="product-thumb">{{ $product->icon ?? '⚡' }}</div>
                    <div class="product-info" style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <div class="product-title">{{ $product->name }}</div>
                            <div class="original-price">Rp {{ number_format($product->original_price, 0, ',', '.') }}</div>
                            <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                        </div>
                        <div class="stock-progress-container" style="margin-top: 8px;">
                            <div class="stock-progress-bar" style="width: {{ $product->percent_sold ?? 65 }}%;"></div>
                            <span class="stock-text">Terjual {{ $product->percent_sold ?? 65 }}%</span>
                        </div>
                        <div style="display: flex; gap: 6px; margin-top: 12px;">
                            <button type="button" onclick="addToCart({ id: {{ $product->id }}, name: '{{ addslashes($product->name) }}', price: {{ $product->price }}, icon: '{{ $product->icon ?? '⚡' }}' })" style="flex: 1; padding: 7px 4px; font-size: 11px; font-weight: 700; background: #F1F5F9; color: #0F172A; border: 1px solid #CBD5E1; border-radius: 6px; cursor: pointer;">
                                +Keranjang
                            </button>
                            <button type="button" onclick="buyNow({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }})" style="flex: 1; padding: 7px 4px; font-size: 11px; font-weight: 700; background: #EA580C; color: white; border: none; border-radius: 6px; cursor: pointer;">
                                Beli
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #64748B;">
                    Belum ada produk untuk sesi ini.
                </div>
            @endforelse
        </div>
    </section>

</main>
@endsection

@push('scripts')
<script>
    // Countdown Timer
    let hours = 1, minutes = 24, seconds = 50;
    const hoursEl = document.getElementById('hours');
    const minutesEl = document.getElementById('minutes');
    const secondsEl = document.getElementById('seconds');

    setInterval(() => {
        if (seconds > 0) seconds--;
        else {
            if (minutes > 0) { minutes--; seconds = 59; }
            else { if (hours > 0) { hours--; minutes = 59; seconds = 59; } }
        }
        if (hoursEl) hoursEl.textContent = String(hours).padStart(2, '0');
        if (minutesEl) minutesEl.textContent = String(minutes).padStart(2, '0');
        if (secondsEl) secondsEl.textContent = String(seconds).padStart(2, '0');
    }, 1000);

    function switchSchedule(el) {
        document.querySelectorAll('.schedule-item').forEach(item => item.classList.remove('active'));
        el.classList.add('active');
        showToast('🕒 Menampilkan sesi promo: ' + el.querySelector('.time').innerText);
    }

    function filterCategory(cat, el) {
        document.querySelectorAll('.filter-tabs .tab-item').forEach(item => item.classList.remove('active'));
        el.classList.add('active');

        const cards = document.querySelectorAll('#fsGrid .product-card');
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
