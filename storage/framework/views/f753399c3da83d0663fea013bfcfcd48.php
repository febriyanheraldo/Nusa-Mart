<?php $__env->startSection('title', 'Dompet Toko - Seller Dashboard NusaMart'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Top Header -->
    <div class="top-header">
        <div class="page-title">
            <h2>Dompet Toko (<?php echo e($store->name ?? 'Toko Anda'); ?>)</h2>
            <p>Pantau saldo hasil penjualan, pencairan dana escrow, dan riwayat penarikan ke rekening.</p>
        </div>
    </div>

    <!-- Dompet Toko & Metrik Ringkas -->
    <div class="dashboard-cards">
        <div class="card wallet-card">
            <div>
                <p>Saldo Siap Ditarik</p>
                <h3>Rp <?php echo e(number_format($walletBalance ?? 0, 0, ',', '.')); ?></h3>
            </div>
            <button type="button" class="btn-withdraw" onclick="tarikDana()">Tarik Dana Ke Rekening</button>
        </div>

        <div class="card kpi-card">
            <p>Dana Tertahan (Escrow)</p>
            <h3 style="color: #D97706;">Rp <?php echo e(number_format($pendingEscrow ?? 0, 0, ',', '.')); ?></h3>
        </div>

        <div class="card kpi-card">
            <p>Total Pesanan Selesai</p>
            <h3><?php echo e(count($completedOrders ?? [])); ?> Order</h3>
        </div>

        <div class="card kpi-card">
            <p>Total Akumulasi Penjualan</p>
            <h3 style="color: #059669;">Rp <?php echo e(number_format(($walletBalance ?? 0) + ($pendingEscrow ?? 0), 0, ',', '.')); ?></h3>
        </div>
    </div>

    <!-- Tabel Riwayat Transaksi Dompet (Mutasi Saldo) -->
    <div class="table-container">
        <div class="table-header">
            <h3>Riwayat Mutasi Saldo & Penjualan Selesai</h3>
            <div class="bank-info-box">
                🏦 Rekening Tujuan: <strong>BCA •••• 8821 (a.n. <?php echo e(auth()->user()->name ?? 'Penjual'); ?>)</strong>
            </div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Tanggal & Waktu</th>
                    <th>ID Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Nominal</th>
                    <th>Status Escrow</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $completedOrders ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($item->updated_at ? $item->updated_at->format('d M Y, H:i') : '-'); ?></td>
                        <td><strong><?php echo e($item->order_code); ?></strong></td>
                        <td><?php echo e($item->user->name ?? 'Pelanggan NusaMart'); ?></td>
                        <td><span class="amount-in" style="color: #059669; font-weight: 700;">+ Rp <?php echo e(number_format($item->total_amount, 0, ',', '.')); ?></span></td>
                        <td><span class="badge badge-green">Pencairan Selesai</span></td>
                        <td>Dana pesanan telah masuk ke saldo toko</td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 24px; color: #64748B;">
                            Belum ada riwayat pesanan selesai / pencairan dana.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function tarikDana() {
        const saldo = "<?php echo e(number_format($walletBalance ?? 0, 0, ',', '.')); ?>";
        alert('Permintaan penarikan dana sebesar Rp ' + saldo + ' berhasil diajukan ke rekening BCA Anda!');
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.seller', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Nusamart\resources\views/seller/dompet.blade.php ENDPATH**/ ?>