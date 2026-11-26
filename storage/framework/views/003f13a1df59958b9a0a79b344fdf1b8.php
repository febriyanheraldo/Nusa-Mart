<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin Panel Dashboard - NusaMart'); ?></title>
    <!-- Google Fonts & Font Awesome Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo e(asset('css/admin.css')); ?>">
    <!-- Chart.js for Admin Analytics -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="admin-body">

    <!-- Sidebar Navigasi Admin -->
    <aside class="admin-sidebar" style="display: flex; flex-direction: column; justify-content: space-between;">
        <div>
            <div class="brand">DASHBOARD<span> ADMIN</span></div>
            <ul class="nav-menu">
                <li class="nav-item <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('admin.dashboard')); ?>">📊 Dashboard Overview</a>
                </li>
                <li class="nav-item <?php echo e(request()->routeIs('admin.val') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('admin.val')); ?>">💳 Validasi Pembayaran</a>
                </li>
                <li class="nav-item <?php echo e(request()->routeIs('admin.resi') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('admin.resi')); ?>">🚚 Pengiriman & Resi</a>
                </li>
                <li class="nav-item <?php echo e(request()->routeIs('admin.toko') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('admin.toko')); ?>">👥 Data User & Toko</a>
                </li>
            </ul>
        </div>

        <div>
            <div class="admin-profile">
                <div class="avatar"><?php echo e(strtoupper(substr(auth()->user()->name ?? 'A', 0, 1))); ?></div>
                <div class="profile-info">
                    <h4><?php echo e(auth()->user()->name ?? 'Admin System'); ?></h4>
                    <p>Super Administrator</p>
                </div>
            </div>

            <form action="<?php echo e(route('logout')); ?>" method="POST" style="margin-top: 12px;">
                <?php echo csrf_field(); ?>
                <button type="submit" style="width: 100%; background: #FFF1F2; border: 1px solid #FECDD3; color: #E11D48; padding: 10px; border-radius: 8px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; font-size: 13px;">
                    <i class="fa-solid fa-right-from-bracket"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="admin-main">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\Nusamart\resources\views/layouts/admin.blade.php ENDPATH**/ ?>