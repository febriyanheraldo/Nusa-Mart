<?php $__env->startSection('title', 'Dashboard Overview - Admin NusaMart'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Top Header -->
    <div class="top-header">
        <div class="page-title">
            <h2>Dashboard Overview</h2>
            <p>Pantau arus transaksi, status pengiriman, grafik analytics, dan pencairan dana escrow.</p>
        </div>
        <div style="font-size: 13px; font-weight: 700; background: white; padding: 8px 16px; border-radius: 10px; border: 1px solid #E2E8F0; color: #475569;">
            📅 <?php echo e(now()->translatedFormat('l, d F Y')); ?>

        </div>
    </div>

    <!-- Alert Notifikasi -->
    <?php if(session('success')): ?>
        <div style="background-color: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; padding: 12px 16px; border-radius: 10px; margin-bottom: 24px; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-circle-check"></i> <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div style="background-color: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; padding: 12px 16px; border-radius: 10px; margin-bottom: 24px; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-triangle-exclamation"></i> <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <!-- Metrik Alur Transaksi (KPI) -->
    <div class="kpi-grid">
        <div class="kpi-card">
            <p>Perlu Validasi Bayar</p>
            <h3 class="text-amber"><?php echo e($pendingValidationCount ?? 0); ?> Order</h3>
        </div>
        <div class="kpi-card">
            <p>Dana Escrow (Tertahan)</p>
            <h3 class="text-emerald">Rp <?php echo e(number_format($escrowHoldAmount ?? 0, 0, ',', '.')); ?></h3>
        </div>
        <div class="kpi-card">
            <p>Dalam Pengiriman (Transit)</p>
            <h3 class="text-blue"><?php echo e($inTransitCount ?? 0); ?> Order</h3>
        </div>
        <div class="kpi-card">
            <p>Siap Dicairkan ke Seller</p>
            <h3 class="text-purple"><?php echo e($readyToDisburseCount ?? 0); ?> Order</h3>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- BAGIAN GRAFIK & ANALYTICS CHART            -->
    <!-- ========================================== -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; margin-bottom: 28px;">
        <!-- Grafik 1: Tren Pendapatan & Pesanan Bulanan -->
        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 24px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px;">
                <div>
                    <h3 style="font-size: 16px; font-weight: 800; color: #0F172A;">📈 Tren Pendapatan & Transaksi NusaMart</h3>
                    <p style="font-size: 12px; color: #64748B; margin-top: 2px;">Grafik pergerakan omset dan volume pesanan platform</p>
                </div>
                <span style="font-size: 12px; font-weight: 700; color: #10B981; background: #ECFDF5; padding: 4px 10px; border-radius: 999px;">Tahun <?php echo e(date('Y')); ?></span>
            </div>
            <div style="height: 280px; position: relative;">
                <canvas id="revenueTrendChart"></canvas>
            </div>
        </div>

        <!-- Grafik 2: Distribusi Status Transaksi -->
        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 24px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
            <div style="margin-bottom: 18px;">
                <h3 style="font-size: 16px; font-weight: 800; color: #0F172A;">🍩 Status Pesanan & Escrow</h3>
                <p style="font-size: 12px; color: #64748B; margin-top: 2px;">Proporsi status alur transaksi saat ini</p>
            </div>
            <div style="height: 280px; position: relative;">
                <canvas id="orderStatusChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Grafik 3: Distribusi Kategori Produk -->
    <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 24px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); margin-bottom: 28px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px;">
            <div>
                <h3 style="font-size: 16px; font-weight: 800; color: #0F172A;">📊 Distribusi Kategori Produk Aktif</h3>
                <p style="font-size: 12px; color: #64748B; margin-top: 2px;">Jumlah produk dagangan yang terdaftar berdasarkan kategori</p>
            </div>
        </div>
        <div style="height: 200px; position: relative;">
            <canvas id="categoryChart"></canvas>
        </div>
    </div>

    <!-- Tabel Kelola Transaksi (Sesuai Flowchart) -->
    <div class="table-container">
        <div class="table-header">
            <h3>Kelola Transaksi Terintegrasi</h3>
        </div>
        <table>
            <thead>
                <tr>
                    <th>ID Order</th>
                    <th>Pelanggan</th>
                    <th>Penjual / Toko</th>
                    <th>Total Bayar</th>
                    <th>Status Order</th>
                    <th>No. Resi</th>
                    <th>Aksi Admin</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><strong>#<?php echo e($order->order_code); ?></strong></td>
                        <td><?php echo e($order->user->name ?? 'Pelanggan'); ?></td>
                        <td><?php echo e($order->store->name ?? '-'); ?></td>
                        <td><strong>Rp <?php echo e(number_format($order->total_amount, 0, ',', '.')); ?></strong></td>
                        <td>
                            <?php if($order->status === 'pending'): ?>
                                <span class="badge badge-amber">Menunggu Validasi</span>
                            <?php elseif($order->status === 'processing'): ?>
                                <span class="badge badge-amber" style="background: #FEF3C7; color: #B45309;">Diproses Seller</span>
                            <?php elseif($order->status === 'shipped'): ?>
                                <span class="badge badge-blue">Shipped (Dikirim)</span>
                            <?php elseif($order->status === 'delivered'): ?>
                                <span class="badge badge-green">Completed (Escrow)</span>
                            <?php else: ?>
                                <span class="badge badge-rose">Dibatalkan</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($order->tracking_number): ?>
                                <strong style="font-family: monospace; color: #0284C7;"><?php echo e($order->tracking_number); ?></strong>
                            <?php else: ?>
                                <span style="color: #94A3B8;">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($order->status === 'pending'): ?>
                                <a href="<?php echo e(route('admin.val')); ?>" class="btn-action">Validasi Bayar</a>
                            <?php elseif($order->status === 'processing' || $order->status === 'shipped'): ?>
                                <a href="<?php echo e(route('admin.resi')); ?>" class="btn-action-outline">Pantau Resi</a>
                            <?php elseif($order->status === 'delivered'): ?>
                                <form action="<?php echo e(route('admin.order.disburse', $order->id)); ?>" method="POST" style="display: inline;" onsubmit="return confirm('Cairkan dana escrow sebesar Rp <?php echo e(number_format($order->total_amount, 0, ',', '.')); ?> ke saldo seller <?php echo e($order->store->name ?? ''); ?>?');">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn-action" style="background: #10B981; cursor: pointer;">Cairkan Dana</button>
                                </form>
                            <?php else: ?>
                                <span style="font-size: 11px; color: #64748B;">Selesai</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 24px; color: #94A3B8;">Belum ada data transaksi pesanan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div style="margin-top: 16px;">
            <?php echo e($recentOrders->links()); ?>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // 1. Chart Tren Pendapatan & Transaksi Bulanan
        const ctxRev = document.getElementById('revenueTrendChart').getContext('2d');
        const months = <?php echo json_encode($monthNames ?? ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des']); ?>;
        const revenueData = <?php echo json_encode($monthlyRevenue ?? array_fill(0, 12, 0)); ?>;
        const ordersData = <?php echo json_encode($monthlyOrders ?? array_fill(0, 12, 0)); ?>;

        new Chart(ctxRev, {
            type: 'line',
            data: {
                labels: months,
                datasets: [
                    {
                        label: 'Pendapatan (Rp)',
                        data: revenueData,
                        borderColor: '#10B981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        borderWidth: 3,
                        tension: 0.35,
                        fill: true,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Jumlah Order',
                        data: ordersData,
                        borderColor: '#6366F1',
                        backgroundColor: 'rgba(99, 102, 241, 0.1)',
                        borderWidth: 2,
                        borderDash: [5, 5],
                        tension: 0.35,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + (value / 1000).toLocaleString('id-ID') + 'k';
                            }
                        },
                        grid: {
                            color: '#F1F5F9'
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        grid: {
                            drawOnChartArea: false,
                        },
                        ticks: {
                            stepSize: 1
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            font: { family: 'Plus Jakarta Sans', weight: '600' }
                        }
                    }
                }
            }
        });

        // 2. Chart Distribusi Status Order (Doughnut)
        const ctxStatus = document.getElementById('orderStatusChart').getContext('2d');
        const statusMap = <?php echo json_encode($statusCounts ?? []); ?>;

        new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: Object.keys(statusMap),
                datasets: [{
                    data: Object.values(statusMap),
                    backgroundColor: [
                        '#F59E0B', // Validasi (Amber)
                        '#3B82F6', // Diproses (Blue)
                        '#6366F1', // Shipped (Indigo)
                        '#10B981', // Delivered (Emerald)
                        '#E11D48'  // Dibatalkan (Rose)
                    ],
                    borderWidth: 2,
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            font: { family: 'Plus Jakarta Sans', size: 11 }
                        }
                    }
                },
                cutout: '65%'
            }
        });

        // 3. Chart Kategori Produk (Bar)
        const ctxCat = document.getElementById('categoryChart').getContext('2d');
        const catLabels = <?php echo json_encode($categoryLabels ?? []); ?>;
        const catData = <?php echo json_encode($categoryData ?? []); ?>;

        new Chart(ctxCat, {
            type: 'bar',
            data: {
                labels: catLabels.length ? catLabels : ['Elektronik & Audio', 'Gadget & Wearable', 'Aksesoris Komputer', 'Pakaian & Fashion', 'Lainnya'],
                datasets: [{
                    label: 'Jumlah Produk',
                    data: catData.length ? catData : [8, 5, 6, 4, 3],
                    backgroundColor: '#0F172A',
                    borderRadius: 8,
                    maxBarThickness: 45
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 },
                        grid: { color: '#F1F5F9' }
                    },
                    x: {
                        grid: { display: false }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Nusamart\resources\views/admin/index.blade.php ENDPATH**/ ?>