<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'NusaMart - Toko Online Terpercaya'); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo e(asset('css/beranda.css')); ?>">
    <style>
        /* Cart Drawer Styles */
        .cart-drawer-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            z-index: 99998;
            backdrop-filter: blur(2px);
        }
        .cart-drawer {
            position: fixed;
            top: 0;
            right: -420px;
            width: 100%;
            max-width: 420px;
            height: 100vh;
            background: #FFFFFF;
            z-index: 99999;
            box-shadow: -10px 0 25px rgba(0,0,0,0.15);
            display: flex;
            flex-direction: column;
            transition: right 0.3s ease;
        }
        .cart-drawer.open {
            right: 0;
        }
        .cart-drawer-header {
            padding: 20px;
            border-bottom: 1px solid #E2E8F0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .cart-drawer-header h3 {
            margin: 0;
            font-size: 18px;
            font-weight: 800;
            color: #0F172A;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .cart-drawer-close {
            background: transparent;
            border: none;
            font-size: 20px;
            color: #64748B;
            cursor: pointer;
        }
        .cart-drawer-body {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
        }
        .cart-item-card {
            display: flex;
            gap: 12px;
            padding: 12px;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            margin-bottom: 12px;
            align-items: center;
        }
        .cart-item-icon {
            font-size: 28px;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #F8FAFC;
            border-radius: 8px;
        }
        .cart-item-info {
            flex: 1;
        }
        .cart-item-title {
            font-size: 13px;
            font-weight: 700;
            color: #0F172A;
            margin-bottom: 4px;
        }
        .cart-item-price {
            font-size: 13px;
            font-weight: 800;
            color: #EA580C;
        }
        .cart-qty-ctrl {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 6px;
        }
        .cart-qty-btn {
            width: 24px;
            height: 24px;
            border: 1px solid #CBD5E1;
            background: #F8FAFC;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .cart-qty-num {
            font-size: 12px;
            font-weight: 700;
            min-width: 20px;
            text-align: center;
        }
        .cart-item-remove {
            background: transparent;
            border: none;
            color: #EF4444;
            cursor: pointer;
            font-size: 14px;
            padding: 4px;
        }
        .cart-drawer-footer {
            padding: 20px;
            border-top: 1px solid #E2E8F0;
            background: #F8FAFC;
        }
        .cart-total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 14px;
            color: #64748B;
        }
        .cart-total-row.grand {
            font-size: 16px;
            font-weight: 800;
            color: #0F172A;
        }
        .btn-checkout-cart {
            width: 100%;
            padding: 14px;
            background: #2563EB;
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background 0.2s;
        }
        .btn-checkout-cart:hover {
            background: #1D4ED8;
        }

        /* Notification Dropdown */
        .notif-dropdown {
            display: none;
            position: absolute;
            top: 48px;
            right: 0;
            width: 320px;
            background: #FFFFFF;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
            border: 1px solid #E2E8F0;
            z-index: 1000;
            padding: 12px;
        }
        .notif-dropdown.show {
            display: block;
        }
        .notif-item {
            padding: 10px;
            border-bottom: 1px solid #F1F5F9;
            font-size: 12px;
        }
        .notif-item:last-child {
            border-bottom: none;
        }
        .notif-title {
            font-weight: 700;
            color: #0F172A;
            margin-bottom: 2px;
        }
        .notif-desc {
            color: #64748B;
        }

        /* Profile Dropdown */
        .profile-dropdown-container {
            position: relative;
        }
        .profile-dropdown {
            display: none;
            position: absolute;
            top: 48px;
            right: 0;
            width: 220px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
            border: 1px solid #E2E8F0;
            z-index: 1000;
            padding: 8px 0;
        }
        .profile-dropdown.show {
            display: block;
        }
        .profile-dropdown a, .profile-dropdown button {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 16px;
            color: #334155;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            width: 100%;
            border: none;
            background: transparent;
            cursor: pointer;
            text-align: left;
        }
        .profile-dropdown a:hover, .profile-dropdown button:hover {
            background: #F8FAFC;
            color: #2563EB;
        }

        /* Toast Alert */
        .toast-container {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 999999;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .toast-item {
            background: #0F172A;
            color: white;
            padding: 12px 20px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideIn 0.3s ease;
        }
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

    <header class="navbar">
        <div class="full-container nav-container">
            <a href="<?php echo e(route('home')); ?>" class="brand-logo">
                <div class="logo-badge">N</div>
                <span>NusaMart</span>
            </a>

            <!-- Search Form Aktif -->
            <div class="search-wrapper">
                <form action="<?php echo e(route('home')); ?>" method="GET" class="search-box">
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari produk flash sale, barang promo, elektronik...">
                    <button type="submit" class="search-btn"><i class="fa-solid fa-magnifying-glass"></i></button>
                </form>
                <div class="search-keywords">
                    <span class="label">Pencarian populer:</span>
                    <a href="<?php echo e(route('home', ['search' => 'iPhone 15'])); ?>">iPhone 15</a>
                    <a href="<?php echo e(route('home', ['search' => 'Kemeja'])); ?>">Kemeja</a>
                    <a href="<?php echo e(route('home', ['search' => 'Air Fryer'])); ?>">Air Fryer</a>
                    <a href="<?php echo e(route('home', ['search' => 'Headphone'])); ?>">Headphone</a>
                </div>
            </div>

            <div class="nav-right-group">
                <div class="nav-icons" style="position: relative;">
                    <!-- Tombol Lacak Pesanan Langsung -->
                    <a href="<?php echo e(route('lacak-pesanan')); ?>" class="icon-btn" title="Lacak Pesanan" style="text-decoration: none; color: inherit;">
                        <i class="fa-solid fa-truck-fast"></i>
                    </a>

                    <!-- Tombol Notifikasi -->
                    <div class="icon-btn" onclick="toggleNotifDropdown()" title="Notifikasi" style="cursor: pointer;">
                        <i class="fa-regular fa-bell"></i>
                    </div>

                    <!-- Notifikasi Popup -->
                    <div id="notifDropdown" class="notif-dropdown">
                        <div style="font-weight: 800; font-size: 14px; margin-bottom: 8px; color: #0F172A;">Notifikasi Anda</div>
                        <div class="notif-item">
                            <div class="notif-title">⚡ Flash Sale Hari Ini Dimulai!</div>
                            <div class="notif-desc">Dapatkan potongan harga hingga 90% untuk berbagai produk pilihan.</div>
                        </div>
                        <div class="notif-item">
                            <div class="notif-title">🚚 Voucher Gratis Ongkir Siap Digunakan</div>
                            <div class="notif-desc">Klaim voucher subsidi ongkir tanpa minimal transaksi ke seluruh Indonesia.</div>
                        </div>
                        <div class="notif-item">
                            <div class="notif-title">📦 Lacak Paket Anda</div>
                            <div class="notif-desc">Pantau status pesanan dan nomor resi secara real-time di menu Lacak Pesanan.</div>
                        </div>
                    </div>

                    <!-- Tombol Keranjang Belanja -->
                    <div class="icon-btn" onclick="toggleCartDrawer()" title="Keranjang Belanja" style="cursor: pointer;">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <span class="badge-count" id="cartBadgeCount">0</span>
                    </div>
                </div>

                <?php if(auth()->guard()->check()): ?>
                    <div class="profile-dropdown-container">
                        <div class="btn-profile-nav" onclick="toggleProfileDropdown()" style="cursor: pointer;">
                            <i class="fa-regular fa-user"></i> <?php echo e(auth()->user()->name); ?> <i class="fa-solid fa-chevron-down" style="font-size: 10px; margin-left: 4px;"></i>
                        </div>
                        <div id="profileDropdown" class="profile-dropdown">
                            <a href="<?php echo e(route('profil')); ?>"><i class="fa-regular fa-id-card"></i> Profil Saya</a>
                            <a href="<?php echo e(route('profil')); ?>#pesanan"><i class="fa-solid fa-box"></i> Riwayat Pesanan</a>
                            <a href="<?php echo e(route('lacak-pesanan')); ?>"><i class="fa-solid fa-truck-fast"></i> Lacak Pengiriman</a>
                            <?php if(auth()->user()->role === 'seller'): ?>
                                <a href="<?php echo e(route('seller.dashboard')); ?>" style="color: #2563EB;"><i class="fa-solid fa-shop"></i> Dashboard Seller</a>
                            <?php endif; ?>
                            <?php if(auth()->user()->role === 'admin'): ?>
                                <a href="<?php echo e(route('admin.dashboard')); ?>" style="color: #7C3AED;"><i class="fa-solid fa-chart-line"></i> Dashboard Admin</a>
                            <?php endif; ?>
                            <form action="<?php echo e(route('logout')); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <button type="submit" style="color: #EF4444;"><i class="fa-solid fa-right-from-bracket"></i> Keluar Akun</button>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="auth-buttons">
                        <a href="<?php echo e(route('login')); ?>" class="btn-login">Masuk</a>
                        <a href="<?php echo e(route('register')); ?>" class="btn-register">Daftar</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Cart Drawer Slide-over -->
    <div id="cartDrawerOverlay" class="cart-drawer-overlay" onclick="toggleCartDrawer()"></div>
    <div id="cartDrawer" class="cart-drawer">
        <div class="cart-drawer-header">
            <h3><i class="fa-solid fa-cart-shopping" style="color: #2563EB;"></i> Keranjang Belanja</h3>
            <button type="button" class="cart-drawer-close" onclick="toggleCartDrawer()">✕</button>
        </div>
        <div class="cart-drawer-body" id="cartItemsContainer">
            <!-- Dynamic Items by JavaScript -->
        </div>
        <div class="cart-drawer-footer">
            <div class="cart-total-row">
                <span>Subtotal Produk</span>
                <strong id="cartSubtotalText">Rp 0</strong>
            </div>
            <div class="cart-total-row">
                <span>Diskon Promo / Voucher</span>
                <span style="color: #059669;" id="cartDiscountText">- Rp 0</span>
            </div>
            <div class="cart-total-row grand">
                <span>Total Pembayaran</span>
                <span id="cartGrandTotalText" style="color: #EA580C;">Rp 0</span>
            </div>
            <button type="button" class="btn-checkout-cart" onclick="processCartCheckout()">
                <i class="fa-solid fa-bag-shopping"></i> Checkout Pesanan Sekarang
            </button>
        </div>
    </div>

    <!-- Toast Notification Container -->
    <div id="toastContainer" class="toast-container"></div>

    <main class="main-content">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="site-footer">
        <div class="full-container footer-container">
            <div class="footer-brand">
                <a href="<?php echo e(route('home')); ?>" class="brand-logo">
                    <div class="logo-badge">N</div>
                    <span>NusaMart</span>
                </a>
                <p>Toko online terpercaya untuk semua kebutuhanmu dengan proteksi transaksi escrow.</p>
            </div>

            <div class="footer-links">
                <h4>Bantuan</h4>
                <a href="<?php echo e(route('lacak-pesanan')); ?>">Lacak Pesanan</a>
                <a href="javascript:void(0)" onclick="alert('Panduan Belanja di NusaMart:\n1. Pilih produk favorit Anda.\n2. Klik Beli Langsung atau Tambah ke Keranjang.\n3. Masukkan alamat pengiriman Anda.\n4. Pesanan akan otomatis diproses dan dikirim oleh Penjual!')">Cara Belanja</a>
                <a href="<?php echo e(route('gratis-ongkir')); ?>">Info Pengiriman & Ongkir</a>
                <a href="javascript:void(0)" onclick="alert('Hubungi Layanan Pelanggan NusaMart:\nEmail: support@nusamart.id\nWhatsApp: +62 812-3456-7890\nJam Operasional: Senin - Minggu (24 Jam)')">Hubungi Kami</a>
            </div>

            <div class="footer-links">
                <h4>Tentang</h4>
                <a href="<?php echo e(route('kategori')); ?>">Katalog Kategori</a>
                <a href="<?php echo e(route('flash-sale')); ?>">Promo Flash Sale</a>
                <a href="javascript:void(0)" onclick="alert('NusaMart adalah platform e-commerce multi-seller modern dengan jaminan perlindungan dana escrow dan sistem pelacakan logistik real-time.')">Tentang NusaMart</a>
            </div>
        </div>

        <div class="footer-bottom">
            &copy; <?php echo e(date('Y')); ?> NusaMart. Semua hak dilindungi.
        </div>
    </footer>

    <!-- Global Cart & UI JavaScript -->
    <script>
        // Inisialisasi Cart dari localStorage
        let cart = JSON.parse(localStorage.getItem('nusamart_cart') || '[]');

        function saveCart() {
            localStorage.setItem('nusamart_cart', JSON.stringify(cart));
            updateCartBadge();
            renderCartDrawer();
        }

        function updateCartBadge() {
            const countEl = document.getElementById('cartBadgeCount');
            const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
            if (countEl) countEl.innerText = totalQty;
        }

        function toggleCartDrawer() {
            const drawer = document.getElementById('cartDrawer');
            const overlay = document.getElementById('cartDrawerOverlay');
            if (drawer.classList.contains('open')) {
                drawer.classList.remove('open');
                overlay.style.display = 'none';
            } else {
                renderCartDrawer();
                drawer.classList.add('open');
                overlay.style.display = 'block';
            }
        }

        function toggleNotifDropdown() {
            const el = document.getElementById('notifDropdown');
            el.classList.toggle('show');
        }

        function toggleProfileDropdown() {
            const el = document.getElementById('profileDropdown');
            if (el) el.classList.toggle('show');
        }

        // Tutup dropdown saat klik di luar
        window.addEventListener('click', function(e) {
            if (!e.target.closest('.profile-dropdown-container')) {
                const el = document.getElementById('profileDropdown');
                if (el) el.classList.remove('show');
            }
            if (!e.target.closest('.icon-btn') && !e.target.closest('#notifDropdown')) {
                const el = document.getElementById('notifDropdown');
                if (el) el.classList.remove('show');
            }
        });

        // Tambah Produk ke Keranjang
        window.addToCart = function(product) {
            const existingIndex = cart.findIndex(item => item.id == product.id);
            if (existingIndex > -1) {
                cart[existingIndex].qty += 1;
            } else {
                cart.push({
                    id: product.id,
                    name: product.name,
                    price: parseFloat(product.price),
                    icon: product.icon || '📦',
                    qty: 1
                });
            }
            saveCart();
            showToast(`✅ "${product.name}" berhasil ditambahkan ke keranjang!`);
        };

        // Beli Langsung (Instant Checkout)
        window.buyNow = function(productId, productName, price) {
            const address = prompt(`Konfirmasi Pembelian untuk "${productName}"\n\nMasukkan alamat pengiriman Anda:`, 'Jl. Kebon Jeruk No. 8, Jakarta Barat');
            if (!address) return;

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '<?php echo e(route("customer.checkout")); ?>';

            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = '<?php echo e(csrf_token()); ?>';
            form.appendChild(csrfInput);

            const prodInput = document.createElement('input');
            prodInput.type = 'hidden';
            prodInput.name = 'product_id';
            prodInput.value = productId;
            form.appendChild(prodInput);

            const qtyInput = document.createElement('input');
            qtyInput.type = 'hidden';
            qtyInput.name = 'quantity';
            qtyInput.value = '1';
            form.appendChild(qtyInput);

            const addrInput = document.createElement('input');
            addrInput.type = 'hidden';
            addrInput.name = 'address';
            addrInput.value = address;
            form.appendChild(addrInput);

            document.body.appendChild(form);
            form.submit();
        };

        function changeQty(index, delta) {
            if (cart[index]) {
                cart[index].qty += delta;
                if (cart[index].qty <= 0) {
                    cart.splice(index, 1);
                }
                saveCart();
            }
        }

        function removeCartItem(index) {
            cart.splice(index, 1);
            saveCart();
            showToast('🗑️ Produk dihapus dari keranjang.');
        }

        function renderCartDrawer() {
            const container = document.getElementById('cartItemsContainer');
            if (!container) return;

            if (cart.length === 0) {
                container.innerHTML = `
                    <div style="text-align: center; padding: 40px 10px; color: #64748B;">
                        <div style="font-size: 48px; margin-bottom: 12px;">🛒</div>
                        <h4 style="font-size: 16px; color: #0F172A; margin-bottom: 6px;">Keranjang Masih Kosong</h4>
                        <p style="font-size: 13px;">Jelajahi produk favorit Anda dan klik tombol "Beli" atau "+Keranjang".</p>
                    </div>
                `;
                document.getElementById('cartSubtotalText').innerText = 'Rp 0';
                document.getElementById('cartGrandTotalText').innerText = 'Rp 0';
                return;
            }

            let html = '';
            let subtotal = 0;

            cart.forEach((item, idx) => {
                const itemTotal = item.price * item.qty;
                subtotal += itemTotal;
                html += `
                    <div class="cart-item-card">
                        <div class="cart-item-icon">${item.icon}</div>
                        <div class="cart-item-info">
                            <div class="cart-item-title">${item.name}</div>
                            <div class="cart-item-price">Rp ${itemTotal.toLocaleString('id-ID')}</div>
                            <div class="cart-qty-ctrl">
                                <button class="cart-qty-btn" onclick="changeQty(${idx}, -1)">-</button>
                                <span class="cart-qty-num">${item.qty}</span>
                                <button class="cart-qty-btn" onclick="changeQty(${idx}, 1)">+</button>
                            </div>
                        </div>
                        <button class="cart-item-remove" onclick="removeCartItem(${idx})"><i class="fa-solid fa-trash-can"></i></button>
                    </div>
                `;
            });

            container.innerHTML = html;
            document.getElementById('cartSubtotalText').innerText = 'Rp ' + subtotal.toLocaleString('id-ID');
            document.getElementById('cartGrandTotalText').innerText = 'Rp ' + subtotal.toLocaleString('id-ID');
        }

        function processCartCheckout() {
            if (cart.length === 0) {
                alert('Keranjang belanja Anda masih kosong!');
                return;
            }

            const firstItem = cart[0];
            const address = prompt(`Konfirmasi Checkout Keranjang (${cart.length} Jenis Produk)\n\nMasukkan alamat pengiriman lengkap:`, 'Jl. Kebon Jeruk No. 8, Jakarta Barat');
            if (!address) return;

            // Submit order item
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '<?php echo e(route("customer.checkout")); ?>';

            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = '<?php echo e(csrf_token()); ?>';
            form.appendChild(csrfInput);

            const prodInput = document.createElement('input');
            prodInput.type = 'hidden';
            prodInput.name = 'product_id';
            prodInput.value = firstItem.id;
            form.appendChild(prodInput);

            const qtyInput = document.createElement('input');
            qtyInput.type = 'hidden';
            qtyInput.name = 'quantity';
            qtyInput.value = firstItem.qty;
            form.appendChild(qtyInput);

            const addrInput = document.createElement('input');
            addrInput.type = 'hidden';
            addrInput.name = 'address';
            addrInput.value = address;
            form.appendChild(addrInput);

            // Bersihkan keranjang
            localStorage.removeItem('nusamart_cart');

            document.body.appendChild(form);
            form.submit();
        }

        function showToast(message) {
            const container = document.getElementById('toastContainer');
            if (!container) return;
            const toast = document.createElement('div');
            toast.className = 'toast-item';
            toast.innerHTML = message;
            container.appendChild(toast);
            setTimeout(() => {
                toast.style.transition = 'opacity 0.4s';
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 400);
            }, 3000);
        }

        // Perbarui badge saat halaman pertama kali dimuat
        document.addEventListener('DOMContentLoaded', () => {
            updateCartBadge();
        });
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\Nusamart\resources\views/layouts/app.blade.php ENDPATH**/ ?>