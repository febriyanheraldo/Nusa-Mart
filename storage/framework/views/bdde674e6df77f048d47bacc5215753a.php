<?php $__env->startSection('title', 'Validasi Pembayaran - Admin Panel NusaMart'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Top Header -->
    <div class="top-header">
        <div class="page-title">
            <h2>Validasi Pembayaran</h2>
            <p>Verifikasi bukti transfer transaksi pembeli dan konfirmasi status pembayaran.</p>
        </div>
        <form action="<?php echo e(route('admin.val')); ?>" method="GET" style="display: flex; gap: 8px;">
            <input type="text" name="search" value="<?php echo e($search ?? ''); ?>" class="search-admin" placeholder="Cari ID Order atau Pelanggan...">
            <button type="submit" class="btn-action" style="padding: 0 16px;">Cari</button>
            <?php if(!empty($search)): ?>
                <a href="<?php echo e(route('admin.val')); ?>" class="btn-action-outline" style="text-decoration: none; padding: 10px 14px;">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Alert Notifikasi -->
    <?php if(session('success')): ?>
        <div style="background-color: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; padding: 12px 16px; border-radius: 10px; margin-bottom: 24px; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-circle-check"></i> <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <!-- Metrik Validasi (KPI) -->
    <div class="kpi-grid">
        <div class="kpi-card">
            <p>Perlu Validasi</p>
            <h3 class="text-amber"><?php echo e($pendingCount ?? 0); ?> Order</h3>
        </div>
        <div class="kpi-card">
            <p>Divalidasi Hari Ini</p>
            <h3 class="text-emerald"><?php echo e($approvedTodayCount ?? 0); ?> Order</h3>
        </div>
        <div class="kpi-card">
            <p>Total Nominal Divalidasi</p>
            <h3>Rp <?php echo e(number_format($totalValidatedAmount ?? 0, 0, ',', '.')); ?></h3>
        </div>
        <div class="kpi-card">
            <p>Dibatalkan / Ditolak</p>
            <h3 class="text-rose"><?php echo e($cancelledCount ?? 0); ?> Order</h3>
        </div>
    </div>

    <!-- Tabel Khusus Validasi Pembayaran -->
    <div class="table-container">
        <div class="table-header">
            <h3>Antrean Pembayaran Perlu Diverifikasi</h3>
        </div>
        <table>
            <thead>
                <tr>
                    <th>ID Order</th>
                    <th>Pelanggan</th>
                    <th>Penjual / Toko</th>
                    <th>Total Bayar</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Aksi Admin</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $pendingOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><strong>#<?php echo e($order->order_code); ?></strong></td>
                        <td><?php echo e($order->user->name ?? '-'); ?></td>
                        <td><?php echo e($order->store->name ?? '-'); ?></td>
                        <td><strong>Rp <?php echo e(number_format($order->total_amount, 0, ',', '.')); ?></strong></td>
                        <td><span style="font-size: 12px; font-weight: 600; color: #475569;">Bank Transfer / QRIS</span></td>
                        <td><span class="badge badge-amber">Menunggu Validasi</span></td>
                        <td>
                            <div class="action-group">
                                <form action="<?php echo e(route('admin.val.approve', $order->id)); ?>" method="POST" onsubmit="return confirm('Setujui pembayaran order #<?php echo e($order->order_code); ?>?');" style="display: inline;">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn-action" style="cursor: pointer;">Setujui Bayar</button>
                                </form>

                                <form action="<?php echo e(route('admin.val.reject', $order->id)); ?>" method="POST" onsubmit="return confirm('Tolak order #<?php echo e($order->order_code); ?>?');" style="display: inline;">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn-action-reject" style="cursor: pointer;">Tolak</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 32px; color: #64748B;">
                            <div style="font-size: 28px; margin-bottom: 8px;">🎉</div>
                            <p style="font-weight: 700;">Tidak ada antrean pembayaran yang perlu divalidasi saat ini.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div style="margin-top: 16px;">
            <?php echo e($pendingOrders->links()); ?>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Nusamart\resources\views/admin/val.blade.php ENDPATH**/ ?>