<?php $__env->startSection('title', 'Katalog Produk - Seller Dashboard NusaMart'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Top Header -->
    <div class="top-header" style="flex-wrap: wrap; gap: 16px;">
        <div class="page-title">
            <h2>Katalog Produk</h2>
            <p>Kelola daftar barang dagangan, stok produk, harga, QR code, dan variasi toko Anda.</p>
        </div>

        <!-- Tombol Aksi CRUD, Export & Import -->
        <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
            <a href="<?php echo e(route('seller.produk1.create')); ?>" class="btn-add-product" style="background: #10B981;">
                ➕ Tambah Produk
            </a>
            <a href="<?php echo e(route('seller.produk1.export-pdf')); ?>" target="_blank" class="btn-add-product" style="background: #E11D48;">
                📄 Export PDF
            </a>
            <a href="<?php echo e(route('seller.produk1.export-excel')); ?>" class="btn-add-product" style="background: #059669;">
                📊 Export Excel
            </a>
            <button type="button" onclick="openModal('modalImport')" class="btn-add-product" style="background: #3B82F6; border: none; cursor: pointer;">
                📥 Import Excel
            </button>
        </div>
    </div>

    <!-- Alert Notifikasi Sukses / Error -->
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

    <?php if($errors->any()): ?>
        <div style="background-color: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; padding: 12px 16px; border-radius: 10px; margin-bottom: 24px; font-size: 14px;">
            <strong>Terdapat kesalahan:</strong>
            <ul style="margin-left: 20px; margin-top: 4px;">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($err); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Metrik Ringkasan Katalog (KPI) -->
    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-info">
                <p>Total Produk Aktif</p>
                <h3 class="text-green"><?php echo e($activeCount ?? 0); ?> Item</h3>
            </div>
            <div class="kpi-icon bg-green">
                <i class="fa-solid fa-box-archive"></i>
            </div>
        </div>

        <div class="kpi-card">
            <div class="kpi-info">
                <p>Stok Produk Menipis (&lt; 5)</p>
                <h3 class="text-amber"><?php echo e($lowStockCount ?? 0); ?> Item</h3>
            </div>
            <div class="kpi-icon bg-amber">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
        </div>

        <div class="kpi-card">
            <div class="kpi-info">
                <p>Stok Habis</p>
                <h3 class="text-rose"><?php echo e($outOfStockCount ?? 0); ?> Item</h3>
            </div>
            <div class="kpi-icon bg-rose">
                <i class="fa-solid fa-circle-xmark"></i>
            </div>
        </div>

        <div class="kpi-card">
            <div class="kpi-info">
                <p>Total Produk Terjual</p>
                <h3 class="text-blue">0 Pcs</h3>
            </div>
            <div class="kpi-icon bg-blue">
                <i class="fa-solid fa-chart-line"></i>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Produk Toko (Dynamic Data) -->
    <div class="table-container">
        <div class="table-header" style="flex-wrap: wrap; gap: 12px;">
            <h3>Daftar Produk Toko</h3>

            <!-- Form Pencarian Produk -->
            <form action="<?php echo e(route('seller.produk1')); ?>" method="GET" style="display: flex; gap: 8px;">
                <input type="text" name="search" value="<?php echo e($search ?? ''); ?>" placeholder="Cari nama, SKU, kategori..." style="padding: 8px 12px; border: 1.5px solid #CBD5E1; border-radius: 8px; font-size: 13px; min-width: 240px;">
                <button type="submit" style="background: #0F172A; color: white; border: none; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer;">
                    🔍 Cari
                </button>
                <?php if(!empty($search)): ?>
                    <a href="<?php echo e(route('seller.produk1')); ?>" style="background: #E2E8F0; color: #475569; padding: 8px 12px; border-radius: 8px; font-size: 13px; text-decoration: none; font-weight: 600;">
                        Reset
                    </a>
                <?php endif; ?>
            </form>
        </div>

        <?php if(!empty($search)): ?>
            <p class="search-info" style="margin: 0 0 16px 0; color: #64748B; font-size: 13px;">
                Hasil pencarian untuk "<strong><?php echo e($search); ?></strong>": <?php echo e($products->total()); ?> produk ditemukan.
            </p>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>Info Produk</th>
                    <th>Kode QR & Barcode</th>
                    <th>Kategori</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi Penjual</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <div class="product-cell">
                                <div class="product-img">
                                    <?php if($product->image): ?>
                                        <img src="<?php echo e(asset('storage/' . $product->image)); ?>" alt="<?php echo e($product->name); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                    <?php else: ?>
                                        <span style="font-weight: 700; color: #10B981; font-size: 16px;">
                                            <?php echo e(strtoupper(substr($product->name, 0, 1))); ?>

                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div class="product-info">
                                    <h5>
                                        <a href="<?php echo e(route('seller.produk1.show', $product->id)); ?>" class="product-link"><?php echo e($product->name); ?></a>
                                    </h5>
                                    <p>SKU: <strong><?php echo e($product->sku); ?></strong></p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <!-- Thumbnail QR Code yang bisa diklik untuk membuka modal popup -->
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div onclick="showQrModal('<?php echo e($product->name); ?>', '<?php echo e($product->sku); ?>', '<?php echo e($product->qr_code_data_uri); ?>', '<?php echo e($product->barcode_data_uri); ?>', '<?php echo e(route('seller.produk1.label-pdf', $product->id)); ?>')" 
                                     style="cursor: pointer; width: 42px; height: 42px; border: 1.5px solid #CBD5E1; border-radius: 6px; padding: 2px; background: white; display: flex; align-items: center; justify-content: center;"
                                     title="Klik untuk memperbesar QR Code & Barcode">
                                    <img src="<?php echo e($product->qr_code_data_uri); ?>" alt="QR" style="width: 100%; height: 100%; object-fit: contain;">
                                </div>
                                <button type="button" 
                                        onclick="showQrModal('<?php echo e($product->name); ?>', '<?php echo e($product->sku); ?>', '<?php echo e($product->qr_code_data_uri); ?>', '<?php echo e($product->barcode_data_uri); ?>', '<?php echo e(route('seller.produk1.label-pdf', $product->id)); ?>')"
                                        style="background: #F1F5F9; border: 1px solid #CBD5E1; padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 600; color: #0F172A; cursor: pointer;">
                                    📱 Scan QR
                                </button>
                            </div>
                        </td>
                        <td><?php echo e($product->category); ?></td>
                        <td><strong>Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?></strong></td>
                        <td>
                            <?php if($product->stock > 0 && $product->stock < 5): ?>
                                <span style="color: #D97706; font-weight: 700;"><?php echo e($product->stock); ?> Pcs</span>
                            <?php elseif($product->stock <= 0): ?>
                                <span style="color: #E11D48; font-weight: 700;">0 Pcs</span>
                            <?php else: ?>
                                <?php echo e($product->stock); ?> Pcs
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($product->stock > 0): ?>
                                <span class="badge badge-green">Aktif</span>
                            <?php else: ?>
                                <span class="badge badge-rose">Stok Habis</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="action-group" style="display: flex; gap: 6px; align-items: center;">
                                <a href="<?php echo e(route('seller.produk1.show', $product->id)); ?>" class="btn-action-detail" title="Lihat Detail">
                                    Detail
                                </a>

                                <a href="<?php echo e(route('seller.produk1.edit', $product->id)); ?>" class="btn-action-edit" title="Edit Data">
                                    <?php echo e($product->stock == 0 ? 'Restok' : 'Edit'); ?>

                                </a>

                                <a href="<?php echo e(route('seller.produk1.label-pdf', $product->id)); ?>" target="_blank" class="btn-action-outline" style="padding: 4px 8px; font-size: 11px; border-color: #0284C7; color: #0284C7; text-decoration: none;" title="Cetak Label Stiker">
                                    🏷️ Label
                                </a>

                                <form action="<?php echo e(route('seller.produk1.destroy', $product->id)); ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk <?php echo e($product->name); ?>?');" style="display: inline;">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn-action-delete" title="Hapus Produk">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" style="text-align: center; color: #64748B; padding: 36px 16px;">
                            <?php if(!empty($search)): ?>
                                <div style="font-size: 32px; margin-bottom: 8px;">🔍</div>
                                <p style="font-weight: 600; font-size: 14px;">Produk "<?php echo e($search); ?>" tidak ditemukan</p>
                                <p style="font-size: 12px; opacity: 0.8; margin-top: 4px;">Coba kata kunci lain atau klik tombol Reset.</p>
                            <?php else: ?>
                                <div style="font-size: 32px; margin-bottom: 8px;">🛍️</div>
                                <p style="font-weight: 600; font-size: 14px;">Belum Ada Produk di Toko Anda</p>
                                <p style="font-size: 12px; opacity: 0.8; margin-top: 4px;">Klik tombol "Tambah Produk Baru" atau gunakan "Import Excel" untuk mulai mengunggah katalog dagangan.</p>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div style="margin-top: 20px;">
            <?php echo e($products->links()); ?>

        </div>
    </div>

    <!-- ========================================== -->
    <!-- MODAL IMPORT EXCEL / CSV                    -->
    <!-- ========================================== -->
    <div id="modalImport" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); z-index: 9999; justify-content: center; align-items: center; padding: 20px;">
        <div style="background: white; border-radius: 16px; width: 100%; max-width: 520px; padding: 28px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="font-size: 18px; font-weight: 800; color: #0F172A; display: flex; align-items: center; gap: 8px;">
                    📥 Import Produk dari Excel / CSV
                </h3>
                <button type="button" onclick="closeModal('modalImport')" style="background: transparent; border: none; font-size: 20px; color: #64748B; cursor: pointer;">✕</button>
            </div>

            <p style="font-size: 13px; color: #64748B; margin-bottom: 16px; line-height: 1.5;">
                Unggah berkas spreadsheet (format <strong>.csv</strong> atau <strong>.xls / .txt</strong>). Sistem akan otomatis menambahkan produk baru atau memperbarui stok produk jika SKU sudah terdaftar.
            </p>

            <!-- Download Template Box -->
            <div style="background: #F8FAFC; border: 1.5px dashed #CBD5E1; border-radius: 10px; padding: 14px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <strong style="font-size: 13px; color: #0F172A; display: block;">Belum punya template?</strong>
                    <span style="font-size: 11px; color: #64748B;">Unduh contoh format berkas CSV siap pakai.</span>
                </div>
                <a href="<?php echo e(route('seller.produk1.template-excel')); ?>" class="btn-action-outline" style="background: white; text-decoration: none; font-size: 12px; font-weight: 700; padding: 6px 12px;">
                    ⬇️ Unduh Template
                </a>
            </div>

            <form action="<?php echo e(route('seller.produk1.import-excel')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 8px;">
                        Pilih Berkas Excel / CSV <span style="color: #E11D48;">*</span>
                    </label>
                    <input type="file" name="excel_file" accept=".csv,.xls,.xlsx,.txt" required style="width: 100%; padding: 10px; border: 1.5px solid #CBD5E1; border-radius: 8px; font-size: 13px;">
                    <small style="color: #64748B; font-size: 11px; display: block; margin-top: 6px;">
                        Maksimal ukuran file: 5 MB. Delimiter yang didukung: Koma (,) atau Titik-Koma (;).
                    </small>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 10px;">
                    <button type="button" onclick="closeModal('modalImport')" style="padding: 10px 16px; border: 1px solid #CBD5E1; background: white; border-radius: 8px; font-weight: 600; cursor: pointer; color: #475569;">
                        Batal
                    </button>
                    <button type="submit" style="padding: 10px 20px; background: #3B82F6; color: white; border: none; border-radius: 8px; font-weight: 700; cursor: pointer;">
                        Unggah & Proses Import
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- MODAL PREVIEW QR CODE & BARCODE             -->
    <!-- ========================================== -->
    <div id="modalQr" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); z-index: 9999; justify-content: center; align-items: center; padding: 20px;">
        <div style="background: white; border-radius: 16px; width: 100%; max-width: 440px; padding: 28px; text-align: center; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <h3 style="font-size: 16px; font-weight: 800; color: #0F172A;" id="modalQrTitle">Kode Identifikasi Produk</h3>
                <button type="button" onclick="closeModal('modalQr')" style="background: transparent; border: none; font-size: 20px; color: #64748B; cursor: pointer;">✕</button>
            </div>

            <p style="font-size: 13px; color: #64748B; margin-bottom: 16px;" id="modalQrSku">SKU: -</p>

            <!-- Box Tampilan QR & Barcode -->
            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 18px; margin-bottom: 20px;">
                <div style="margin-bottom: 14px;">
                    <img id="modalQrImg" src="" alt="QR Code" style="width: 140px; height: 140px; background: white; padding: 6px; border: 1.5px solid #CBD5E1; border-radius: 8px;">
                    <span style="display: block; font-size: 10px; font-weight: 700; color: #64748B; margin-top: 4px;">KODE QR STANDAR</span>
                </div>

                <div>
                    <img id="modalBarcodeImg" src="" alt="Barcode" style="width: 100%; max-width: 220px; height: auto; background: white; padding: 4px; border: 1.5px solid #CBD5E1; border-radius: 6px;">
                    <span style="display: block; font-size: 10px; font-weight: 700; color: #64748B; margin-top: 4px;">BARCODE CODE 128</span>
                </div>
            </div>

            <div style="display: flex; justify-content: center; gap: 10px; flex-wrap: wrap;">
                <a id="modalDownloadQr" href="#" download="QR_Product.svg" class="btn-action-outline" style="text-decoration: none; padding: 8px 14px; font-size: 12px; font-weight: 700;">
                    ⬇️ Unduh QR
                </a>
                <a id="modalDownloadBarcode" href="#" download="Barcode_Product.svg" class="btn-action-outline" style="text-decoration: none; padding: 8px 14px; font-size: 12px; font-weight: 700;">
                    ⬇️ Unduh Barcode
                </a>
                <a id="modalPrintLabel" href="#" target="_blank" class="btn-action-detail" style="text-decoration: none; padding: 8px 14px; font-size: 12px; font-weight: 700; background: #0284C7; color: white;">
                    🖨️ Cetak Stiker Label
                </a>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.style.display = 'flex';
        }
    }

    function closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.style.display = 'none';
        }
    }

    function showQrModal(name, sku, qrDataUri, barcodeDataUri, printLabelUrl) {
        document.getElementById('modalQrTitle').textContent = name;
        document.getElementById('modalQrSku').textContent = 'SKU: ' + sku;
        
        document.getElementById('modalQrImg').src = qrDataUri;
        document.getElementById('modalBarcodeImg').src = barcodeDataUri;

        document.getElementById('modalDownloadQr').href = qrDataUri;
        document.getElementById('modalDownloadQr').download = 'QR_' + sku + '.svg';

        document.getElementById('modalDownloadBarcode').href = barcodeDataUri;
        document.getElementById('modalDownloadBarcode').download = 'Barcode_' + sku + '.svg';

        document.getElementById('modalPrintLabel').href = printLabelUrl;

        openModal('modalQr');
    }

    // Tutup modal jika user klik di luar area dialog
    window.onclick = function(event) {
        const mImport = document.getElementById('modalImport');
        const mQr = document.getElementById('modalQr');
        if (event.target === mImport) {
            mImport.style.display = 'none';
        }
        if (event.target === mQr) {
            mQr.style.display = 'none';
        }
    };
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.seller', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Nusamart\resources\views/seller/produk1.blade.php ENDPATH**/ ?>