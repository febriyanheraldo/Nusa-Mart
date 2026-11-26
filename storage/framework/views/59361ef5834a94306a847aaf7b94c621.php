<?php $__env->startSection('title', 'NusaMart - Toko Online Terpercaya'); ?>

<?php $__env->startSection('content'); ?>
<main class="full-container">

    <!-- Hero Banner Promo -->
    <section class="hero-banner">
        <div class="banner-text">
            <span class="banner-tag">9.9 SUPER SHOPPING DAY</span>
            <h1 class="banner-title">Diskon Heboh sampai 90%</h1>
            <p class="banner-subtitle">Belanja produk favorit, nikmati gratis ongkir se-Indonesia & proteksi transaksi.</p>
            <a href="<?php echo e(route('flash-sale')); ?>" class="btn-banner">Belanja Sekarang →</a>
        </div>
        <div class="banner-image-mockup">
            <div class="banner-img-placeholder">🛍️</div>
            <div class="banner-img-placeholder" style="height: 280px;">⚡</div>
        </div>
    </section>

    <!-- Navigasi Fitur / Kategori (5 Item) -->
    <?php echo $__env->make('components.category-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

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
            <a href="<?php echo e(route('flash-sale')); ?>" class="see-all">Lihat Semua →</a>
        </div>

        <div class="product-grid">
            <?php $__empty_1 = true; $__currentLoopData = $flashSaleProducts ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="product-card" style="display: flex; flex-direction: column; justify-content: space-between;">
                    <span class="discount-badge"><?php echo e($product->discount); ?>% OFF</span>
                    <div class="product-thumb"><?php echo e($product->icon ?? '📦'); ?></div>
                    <div class="product-info" style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <div class="product-title"><?php echo e($product->name); ?></div>
                            <div class="original-price">Rp <?php echo e(number_format($product->original_price, 0, ',', '.')); ?></div>
                            <div class="product-price">Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?></div>
                        </div>
                        <div class="product-meta" style="margin-top: 8px;">
                            <span><?php echo e($product->location ?? 'Indonesia'); ?></span>
                            <span><span class="product-rating">★ <?php echo e($product->rating ?? '4.8'); ?></span> • <?php echo e($product->sold ?? '0'); ?></span>
                        </div>
                        <div style="display: flex; gap: 6px; margin-top: 12px;">
                            <button type="button" onclick="addToCart({ id: <?php echo e($product->id); ?>, name: '<?php echo e(addslashes($product->name)); ?>', price: <?php echo e($product->price); ?>, icon: '<?php echo e($product->icon ?? '📦'); ?>' })" style="flex: 1; padding: 7px 4px; font-size: 11px; font-weight: 700; background: #F1F5F9; color: #0F172A; border: 1px solid #CBD5E1; border-radius: 6px; cursor: pointer;">
                                +Keranjang
                            </button>
                            <button type="button" onclick="buyNow(<?php echo e($product->id); ?>, '<?php echo e(addslashes($product->name)); ?>', <?php echo e($product->price); ?>)" style="flex: 1; padding: 7px 4px; font-size: 11px; font-weight: 700; background: #EA580C; color: white; border: none; border-radius: 6px; cursor: pointer;">
                                Beli
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 30px; color: #64748B;">
                    Tidak ada produk flash sale saat ini.
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Section Rekomendasi Produk -->
    <section class="section-container" id="katalog">
        <div class="section-header">
            <div class="section-title">
                <h3 style="color: #0F172A;">Rekomendasi Produk</h3>
            </div>
            <a href="<?php echo e(route('kategori')); ?>" class="see-all">Lihat Semua →</a>
        </div>

        <!-- Filter Tabs Aktif -->
        <div class="filter-tabs">
            <a href="<?php echo e(route('home')); ?>" class="tab-item <?php echo e(empty($category) ? 'active' : ''); ?>" style="text-decoration: none; color: inherit;">Semua Produk</a>
            <a href="<?php echo e(route('home', ['category' => 'Elektronik & Audio'])); ?>" class="tab-item <?php echo e($category === 'Elektronik & Audio' ? 'active' : ''); ?>" style="text-decoration: none; color: inherit;">Elektronik</a>
            <a href="<?php echo e(route('home', ['category' => 'Gadget & Wearable'])); ?>" class="tab-item <?php echo e($category === 'Gadget & Wearable' ? 'active' : ''); ?>" style="text-decoration: none; color: inherit;">Gadget</a>
            <a href="<?php echo e(route('home', ['category' => 'Aksesoris Komputer'])); ?>" class="tab-item <?php echo e($category === 'Aksesoris Komputer' ? 'active' : ''); ?>" style="text-decoration: none; color: inherit;">Komputer</a>
            <a href="<?php echo e(route('home', ['category' => 'Pakaian & Fashion'])); ?>" class="tab-item <?php echo e($category === 'Pakaian & Fashion' ? 'active' : ''); ?>" style="text-decoration: none; color: inherit;">Fashion</a>
        </div>

        <?php if(!empty($search)): ?>
            <div style="margin-bottom: 16px; font-size: 14px; color: #64748B;">
                Menampilkan hasil pencarian untuk: <strong>"<?php echo e($search); ?>"</strong>
                <a href="<?php echo e(route('home')); ?>" style="color: #2563EB; margin-left: 8px; font-size: 13px;">✕ Reset</a>
            </div>
        <?php endif; ?>

        <div class="product-grid recommendation-grid">
            <?php $__empty_1 = true; $__currentLoopData = $recommendations ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="product-card" style="display: flex; flex-direction: column; justify-content: space-between;">
                    <div class="product-thumb"><?php echo e($product->icon ?? '📱'); ?></div>
                    <div class="product-info" style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <div class="product-title"><?php echo e($product->name); ?></div>
                            <div class="product-price">Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?></div>
                        </div>
                        <div class="product-meta" style="margin-top: 8px;">
                            <span><?php echo e($product->location); ?></span>
                            <span>★ <?php echo e($product->rating); ?> • <?php echo e($product->sold); ?> terjual</span>
                        </div>
                        <div style="display: flex; gap: 6px; margin-top: 12px;">
                            <button type="button" onclick="addToCart({ id: <?php echo e($product->id); ?>, name: '<?php echo e(addslashes($product->name)); ?>', price: <?php echo e($product->price); ?>, icon: '<?php echo e($product->icon ?? '📱'); ?>' })" style="flex: 1; padding: 7px 4px; font-size: 11px; font-weight: 700; background: #F1F5F9; color: #0F172A; border: 1px solid #CBD5E1; border-radius: 6px; cursor: pointer;">
                                +Keranjang
                            </button>
                            <button type="button" onclick="buyNow(<?php echo e($product->id); ?>, '<?php echo e(addslashes($product->name)); ?>', <?php echo e($product->price); ?>)" style="flex: 1; padding: 7px 4px; font-size: 11px; font-weight: 700; background: #2563EB; color: white; border: none; border-radius: 6px; cursor: pointer;">
                                Beli
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #64748B;">
                    <div style="font-size: 32px; margin-bottom: 8px;">🔍</div>
                    <p style="font-weight: 600;">Tidak ada produk yang cocok dengan pencarian.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Nusamart\resources\views/home.blade.php ENDPATH**/ ?>