<?php $__env->startSection('title', 'Lacak Pesanan & Resi Pengiriman - NusaMart'); ?>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/lp.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<main class="full-container">

    <!-- Hero Banner Lacak Pesanan -->
    <section class="track-hero-banner">
        <div class="banner-text">
            <span class="track-badge"><i class="fa-solid fa-truck-ramp-box"></i> REAL-TIME LOGISTICS TRACKING</span>
            <h1 class="banner-title">Lacak Pengiriman Pesanan Anda</h1>
            <p class="banner-subtitle">Masukkan ID Order (cth: ORD-20261126-7080) atau Nomor Resi pengiriman Anda untuk memantau keberadaan paket secara akurat.</p>

            <!-- Input Form Cek Resi / Order -->
            <form action="<?php echo e(route('lacak-pesanan')); ?>" method="GET" class="track-search-box">
                <i class="fa-solid fa-barcode track-input-icon"></i>
                <input type="text" name="q" value="<?php echo e($query ?? request('q')); ?>" placeholder="Masukkan ID Order (cth: ORD-20261126-7080) atau No. Resi..." required>
                <button type="submit" class="btn-track-submit">Lacak Paket</button>
            </form>
        </div>
        <div class="banner-image-mockup">
            <div class="banner-img-placeholder">🗺️</div>
            <div class="banner-img-placeholder" style="height: 250px;">📍</div>
        </div>
    </section>

    <?php echo $__env->make('components.category-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php if(session('success')): ?>
        <div style="background-color: #ECFDF5; border-left: 4px solid #10B981; color: #065F46; padding: 14px 18px; border-radius: 8px; margin-bottom: 24px; font-size: 14px; font-weight: 600;">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if(!empty($query)): ?>
        <?php if($order): ?>
            <!-- Hasil Tracking Detail Status Pengiriman Real -->
            <section class="section-container" id="trackingResult">
                <div class="section-header">
                    <div class="section-title">
                        <h3 style="color: #2563EB;"><i class="fa-solid fa-box-open"></i> Detail Pengiriman: <?php echo e($order->order_code); ?></h3>
                    </div>
                    <?php if($order->status === 'delivered'): ?>
                        <span class="badge-status-shipped" style="background: #ECFDF5; color: #059669;"><i class="fa-solid fa-circle-check"></i> Pesanan Selesai</span>
                    <?php elseif($order->status === 'shipped'): ?>
                        <span class="badge-status-shipped"><i class="fa-solid fa-truck-fast"></i> Dalam Pengiriman</span>
                    <?php elseif($order->status === 'processing'): ?>
                        <span class="badge-status-shipped" style="background: #FEF3C7; color: #D97706;"><i class="fa-solid fa-box"></i> Sedang Dikemas Penjual</span>
                    <?php else: ?>
                        <span class="badge-status-shipped" style="background: #F1F5F9; color: #64748B;"><i class="fa-solid fa-clock"></i> Menunggu Konfirmasi</span>
                    <?php endif; ?>
                </div>

                <!-- Informasi Ringkas Pesanan -->
                <div class="tracking-info-grid">
                    <div class="track-info-card">
                        <span class="info-label">Ekspedisi Logistik</span>
                        <strong class="info-value"><?php echo e($order->courier ?? 'J&T Express'); ?> (<?php echo e($order->tracking_number ?? 'Belum terbit'); ?>)</strong>
                    </div>
                    <div class="track-info-card">
                        <span class="info-label">Penerima & Toko</span>
                        <strong class="info-value"><?php echo e($order->user->name ?? 'Pelanggan'); ?> • Toko <?php echo e($order->store->name ?? 'NusaMart'); ?></strong>
                    </div>
                    <div class="track-info-card">
                        <span class="info-label">Alamat Tujuan</span>
                        <strong class="info-value"><?php echo e($order->shipping_address); ?></strong>
                    </div>
                    <div class="track-info-card">
                        <span class="info-label">Total Belanja</span>
                        <strong class="info-value" style="color: #059669;">Rp <?php echo e(number_format($order->total_amount, 0, ',', '.')); ?></strong>
                    </div>
                </div>

                <!-- Timeline Tracking Progress Dinamis -->
                <div class="tracking-timeline">
                    <?php if($order->status === 'delivered'): ?>
                        <div class="timeline-item active">
                            <div class="timeline-icon"><i class="fa-solid fa-circle-check"></i></div>
                            <div class="timeline-content">
                                <h4>Paket Telah Berhasil Diterima</h4>
                                <p>Paket telah sampai di alamat tujuan dan diterima oleh pembeli. Transaksi selesai.</p>
                                <span class="timeline-time"><?php echo e($order->updated_at->format('d M Y - H:i')); ?> WIB</span>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if(in_array($order->status, ['shipped', 'delivered'])): ?>
                        <div class="timeline-item <?php echo e($order->status === 'shipped' ? 'active' : 'completed'); ?>">
                            <div class="timeline-icon"><i class="fa-solid fa-truck-fast"></i></div>
                            <div class="timeline-content">
                                <h4>Paket Sedang Dalam Pengiriman Kurir</h4>
                                <p>Kurir <?php echo e($order->courier ?? 'Ekspedisi'); ?> (Resi: <?php echo e($order->tracking_number ?? '-'); ?>) sedang mengantarkan paket menuju alamat penerima.</p>
                                <span class="timeline-time"><?php echo e($order->updated_at->format('d M Y - H:i')); ?> WIB</span>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if(in_array($order->status, ['processing', 'shipped', 'delivered'])): ?>
                        <div class="timeline-item <?php echo e($order->status === 'processing' ? 'active' : 'completed'); ?>">
                            <div class="timeline-icon"><i class="fa-solid fa-box"></i></div>
                            <div class="timeline-content">
                                <h4>Penjual Sedang Mengemas Produk</h4>
                                <p>Penjual <strong><?php echo e($order->store->name ?? 'Toko'); ?></strong> telah mengonfirmasi order dan sedang menyiapkan barang untuk diserahkan ke kurir.</p>
                                <span class="timeline-time"><?php echo e($order->created_at->format('d M Y - H:i')); ?> WIB</span>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="timeline-item completed">
                        <div class="timeline-icon"><i class="fa-solid fa-receipt"></i></div>
                        <div class="timeline-content">
                            <h4>Pesanan Berhasil Dibuat</h4>
                            <p>Transaksi #<?php echo e($order->order_code); ?> telah tercatat dalam sistem proteksi escrow NusaMart.</p>
                            <span class="timeline-time"><?php echo e($order->created_at->format('d M Y - H:i')); ?> WIB</span>
                        </div>
                    </div>
                </div>
            </section>
        <?php else: ?>
            <section class="section-container" style="text-align: center; padding: 48px 20px;">
                <div style="font-size: 48px; margin-bottom: 12px;">🔎</div>
                <h3 style="font-size: 18px; color: #0F172A; margin-bottom: 8px;">Pesanan "<?php echo e($query); ?>" Tidak Ditemukan</h3>
                <p style="font-size: 14px; color: #64748B; max-width: 450px; margin: 0 auto 20px;">
                    Pastikan nomor ID Order atau resi pengiriman yang Anda masukkan sudah benar.
                </p>
                <a href="<?php echo e(route('lacak-pesanan')); ?>" class="btn-banner" style="display: inline-block; padding: 8px 20px; font-size: 13px;">Cari Pesanan Lain</a>
            </section>
        <?php endif; ?>
    <?php else: ?>
        <!-- Contoh Simulasi Tampilan Lacak -->
        <section class="section-container" id="trackingResult">
            <div class="section-header">
                <div class="section-title">
                    <h3 style="color: #2563EB;"><i class="fa-solid fa-circle-info"></i> Petunjuk Pelacakan Pesanan</h3>
                </div>
            </div>
            <div style="background: white; border: 1px solid #E2E8F0; border-radius: 12px; padding: 24px; color: #475569; line-height: 1.6;">
                <p style="margin-bottom: 12px;">Ketikkan <strong>ID Order</strong> (contoh: <code>ORD-20261126-7080</code>) atau <strong>Nomor Resi</strong> kurir pada kotak pencarian di atas, lalu tekan <strong>Lacak Paket</strong>.</p>
                <p>Status pengiriman paket akan diperbarui secara otomatis ketika kurir melakukan pemindaian barcode resi di setiap checkpoint transit.</p>
            </div>
        </section>
    <?php endif; ?>

</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Nusamart\resources\views/lacak-pesanan.blade.php ENDPATH**/ ?>