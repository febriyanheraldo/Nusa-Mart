<?php $__env->startSection('title', 'Pengiriman & Resi - Admin Panel NusaMart'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Top Header -->
    <div class="top-header">
        <div class="page-title">
            <h2>Pengiriman & Resi</h2>
            <p>Pantau proses pengiriman logistik, lacak nomor resi, dan verifikasi barang sampai.</p>
        </div>
        <form action="<?php echo e(route('admin.resi')); ?>" method="GET" style="display: flex; gap: 8px;">
            <input type="text" name="search" value="<?php echo e($search ?? ''); ?>" class="search-admin" placeholder="Cari ID Order, Resi, atau Toko...">
            <button type="submit" class="btn-action" style="padding: 0 16px;">Cari</button>
            <?php if(!empty($search)): ?>
                <a href="<?php echo e(route('admin.resi')); ?>" class="btn-action-outline" style="text-decoration: none; padding: 10px 14px;">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Alert Notifikasi -->
    <?php if(session('success')): ?>
        <div style="background-color: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; padding: 12px 16px; border-radius: 10px; margin-bottom: 24px; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-circle-check"></i> <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <!-- Metrik Pengiriman (KPI) -->
    <div class="kpi-grid">
        <div class="kpi-card">
            <p>Perlu Input Resi (Seller)</p>
            <h3 class="text-amber"><?php echo e($needResiCount ?? 0); ?> Order</h3>
        </div>
        <div class="kpi-card">
            <p>Dalam Pengiriman (Transit)</p>
            <h3 class="text-blue"><?php echo e($inTransitCount ?? 0); ?> Order</h3>
        </div>
        <div class="kpi-card">
            <p>Sampai di Tujuan Hari Ini</p>
            <h3 class="text-emerald"><?php echo e($arrivedTodayCount ?? 0); ?> Order</h3>
        </div>
        <div class="kpi-card">
            <p>Kendala / Dibatalkan</p>
            <h3 style="color: #E11D48;"><?php echo e($returnedCount ?? 0); ?> Order</h3>
        </div>
    </div>

    <!-- Tabel Pengiriman & Logistik -->
    <div class="table-container">
        <div class="table-header">
            <h3>Lacak & Kelola Pengiriman Transaksi</h3>
        </div>
        <table>
            <thead>
                <tr>
                    <th>ID Order</th>
                    <th>Penjual / Toko</th>
                    <th>Penerima & Alamat</th>
                    <th>Ekspedisi</th>
                    <th>No. Resi</th>
                    <th>Status Pengiriman</th>
                    <th>Aksi Admin</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $shippingOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><strong>#<?php echo e($order->order_code); ?></strong></td>
                        <td><?php echo e($order->store->name ?? '-'); ?></td>
                        <td>
                            <strong><?php echo e($order->user->name ?? 'Pembeli'); ?></strong><br>
                            <small style="color: #64748B;"><?php echo e(Str::limit($order->shipping_address, 35)); ?></small>
                        </td>
                        <td><span class="courier-tag"><?php echo e($order->courier ?: 'Kurir Rekanan'); ?></span></td>
                        <td>
                            <?php if($order->tracking_number): ?>
                                <span class="resi-text" style="font-family: monospace; font-weight: 700;"><?php echo e($order->tracking_number); ?></span>
                            <?php else: ?>
                                <span style="color: #D97706; font-size: 11px; font-weight: 600;">(Menunggu input seller)</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($order->status === 'processing'): ?>
                                <span class="badge badge-amber">Diproses Seller</span>
                            <?php elseif($order->status === 'shipped'): ?>
                                <span class="badge badge-blue">Shipped (Dikirim)</span>
                            <?php elseif($order->status === 'delivered'): ?>
                                <span class="badge badge-green">Tiba di Tujuan</span>
                            <?php else: ?>
                                <span class="badge badge-rose">Dibatalkan</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <form action="<?php echo e(route('admin.resi.update', $order->id)); ?>" method="POST" style="display: flex; gap: 4px; align-items: center;">
                                <?php echo csrf_field(); ?>
                                <input type="text" name="tracking_number" value="<?php echo e($order->tracking_number); ?>" placeholder="Update Resi..." style="padding: 6px 10px; border: 1px solid #CBD5E1; border-radius: 6px; font-size: 11px; width: 130px;" required>
                                <button type="submit" class="btn-action" style="padding: 6px 10px; font-size: 11px; cursor: pointer;">Simpan</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 32px; color: #64748B;">
                            Belum ada transaksi dalam proses pengiriman.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div style="margin-top: 16px;">
            <?php echo e($shippingOrders->links()); ?>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Nusamart\resources\views/admin/resi.blade.php ENDPATH**/ ?>