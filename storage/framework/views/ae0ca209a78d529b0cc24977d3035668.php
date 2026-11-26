<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Seller Dashboard - NusaMart'); ?></title>
    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo e(asset('css/seller.css')); ?>">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head> 
<body class="seller-body">

    <!-- Sidebar Navigasi Seller -->
    <aside class="seller-sidebar">
        <div>
            <div class="brand">DASHBOARD<span> SELLER</span></div>

            <!-- Profil Toko/Seller (Bisa diklik menuju Edit Toko) -->
            <a href="<?php echo e(route('seller.toko.edit')); ?>" class="store-badge" style="text-decoration: none; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#E2E8F0';" onmouseout="this.style.backgroundColor='#F1F5F9';">
                <div class="store-avatar">
                    <?php echo e(strtoupper(substr(auth()->user()->store->name ?? auth()->user()->name ?? 'S', 0, 1))); ?>

                </div>
                <div class="store-info">
                    <h4><?php echo e(auth()->user()->store->name ?? 'Toko Saya'); ?> <i class="fa-solid fa-pen-to-square" style="font-size: 10px; color: #10B981; margin-left: 4px;"></i></h4>
                    <p>Official Merchant</p>
                </div>
            </a>

            <ul class="nav-menu">
                <li class="nav-item <?php echo e(request()->routeIs('seller.dashboard') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('seller.dashboard')); ?>">📦 Pesanan Masuk</a>
                </li>
                <li class="nav-item <?php echo e(request()->routeIs('seller.produk1*') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('seller.produk1')); ?>">🛍️ Katalog Produk</a>
                </li>
                <li class="nav-item <?php echo e(request()->routeIs('seller.dompet') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('seller.dompet')); ?>">💰 Dompet Toko</a>
                </li>
                <li class="nav-item <?php echo e(request()->routeIs('seller.ulasan') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('seller.ulasan')); ?>">⭐ Ulasan Pembeli</a>
                </li>
                <li class="nav-item <?php echo e(request()->routeIs('seller.toko*') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('seller.toko.edit')); ?>">⚙️ Pengaturan Toko</a>
                </li>
            </ul>
        </div>

        <div>
            <form action="<?php echo e(route('logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="logout-btn">
                    <div class="nav-item" style="padding: 0;">
                        <a style="color: #E11D48;"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a>
                    </div>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="seller-main">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\Nusamart\resources\views/layouts/seller.blade.php ENDPATH**/ ?>