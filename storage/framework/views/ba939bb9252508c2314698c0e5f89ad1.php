<section class="category-menu">
    <a href="<?php echo e(route('home')); ?>" class="cat-item <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">
        <div class="cat-icon"><i class="fa-solid fa-store"></i></div>
        <span class="cat-label">Official Store</span>
    </a>
    <a href="<?php echo e(route('flash-sale')); ?>" class="cat-item <?php echo e(request()->routeIs('flash-sale') ? 'active' : ''); ?>">
        <div class="cat-icon"><i class="fa-solid fa-bolt"></i></div>
        <span class="cat-label">Flash Sale</span>
    </a>
    <a href="<?php echo e(route('gratis-ongkir')); ?>" class="cat-item <?php echo e(request()->routeIs('gratis-ongkir') ? 'active' : ''); ?>">
        <div class="cat-icon"><i class="fa-solid fa-truck-fast"></i></div>
        <span class="cat-label">Gratis Ongkir</span>
    </a>
    <a href="<?php echo e(route('lacak-pesanan')); ?>" class="cat-item <?php echo e(request()->routeIs('lacak-pesanan') ? 'active' : ''); ?>">
        <div class="cat-icon"><i class="fa-solid fa-clipboard-list"></i></div>
        <span class="cat-label">Lacak Pesanan</span>
    </a>
    <a href="<?php echo e(route('kategori')); ?>" class="cat-item <?php echo e(request()->routeIs('kategori') ? 'active' : ''); ?>">
        <div class="cat-icon"><i class="fa-solid fa-border-all"></i></div>
        <span class="cat-label">Kategori Produk</span>
    </a>
</section>
<?php /**PATH C:\laragon\www\Nusamart\resources\views/components/category-menu.blade.php ENDPATH**/ ?>