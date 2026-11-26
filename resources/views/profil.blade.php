@extends('layouts.app')

@section('title', 'Profil Saya - NusaMart')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
    <style>
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
        .order-history-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 14px;
        }
        .order-history-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #F1F5F9;
            padding-bottom: 10px;
            margin-bottom: 12px;
        }
    </style>
@endpush

@section('content')
<main class="full-container">

    <!-- Container Utama Layout Profil 2 Kolom -->
    <div class="profile-wrapper">

        <!-- Sidebar Kiri: Ringkasan Pengguna & Menu Navigasi Akun -->
        <aside class="profile-sidebar">
            <div class="user-card-header">
                <div class="user-avatar-lg">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </div>
                <div class="user-info-text">
                    <h3 class="user-name">{{ auth()->user()->name ?? 'User NusaMart' }}</h3>
                    <p class="user-email">{{ auth()->user()->email ?? 'user@nusamart.id' }}</p>
                    <span class="user-role-badge">
                        <i class="fa-solid fa-shield-halved"></i> {{ ucfirst(auth()->user()->role ?? 'Customer') }}
                    </span>
                </div>
            </div>

            <nav class="profile-nav-menu">
                <a href="#biodata" class="nav-item active" onclick="switchProfileTab('biodata', this)">
                    <i class="fa-regular fa-user"></i> <span>Biodata Diri</span>
                </a>
                <a href="#pesanan" class="nav-item" onclick="switchProfileTab('pesanan', this)">
                    <i class="fa-solid fa-box-archive"></i> <span>Riwayat Pesanan</span>
                    @if(isset($orders) && count($orders) > 0)
                        <span style="background: #2563EB; color: white; padding: 2px 7px; border-radius: 10px; font-size: 11px; margin-left: auto;">{{ count($orders) }}</span>
                    @endif
                </a>
                <a href="#alamat" class="nav-item" onclick="switchProfileTab('alamat', this)">
                    <i class="fa-solid fa-map-location-dot"></i> <span>Daftar Alamat</span>
                </a>
                <a href="#keamanan" class="nav-item" onclick="switchProfileTab('keamanan', this)">
                    <i class="fa-solid fa-lock"></i> <span>Keamanan & Password</span>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="logout-form">
                    @csrf
                    <button type="submit" class="nav-item logout-btn">
                        <i class="fa-solid fa-right-from-bracket"></i> <span>Keluar Akun</span>
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Konten Utama Kanan: Form Edit Profil & Info Detail -->
        <section class="profile-content-body">

            <!-- Alert Notifikasi -->
            @if(session('success'))
                <div style="background-color: #ECFDF5; border-left: 4px solid #10B981; color: #065F46; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; font-weight: 600;">
                    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div style="background-color: #FEF2F2; border-left: 4px solid #EF4444; color: #991B1B; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; font-size: 14px;">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- 1. TAB BIODATA DIRI -->
            <div id="tab-biodata" class="tab-content active">
                <div class="profile-card">
                    <div class="card-title-header">
                        <h3><i class="fa-solid fa-user-pen"></i> Ubah Biodata Diri</h3>
                        <p>Kelola informasi nama dan kontak Anda untuk memudahkan pengiriman transaksi.</p>
                    </div>

                    <form action="{{ route('profile.update') }}" method="POST" class="profile-form">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="name">Nama Lengkap <span style="color: #E11D48;">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" required placeholder="Masukkan nama lengkap">
                        </div>

                        <div class="form-group">
                            <label for="email">Alamat Email</label>
                            <input type="email" id="email" value="{{ auth()->user()->email ?? '' }}" disabled class="input-disabled">
                            <small class="help-text">Email tidak dapat diubah demi keamanan akun.</small>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone">Nomor HP / WhatsApp</label>
                                <input type="text" id="phone" name="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" placeholder="Contoh: 08123456789">
                            </div>

                            <div class="form-group">
                                <label for="gender">Jenis Kelamin</label>
                                <select id="gender" name="gender">
                                    <option value="male" {{ (old('gender', auth()->user()->gender) == 'male') ? 'selected' : '' }}>Laki-Laki</option>
                                    <option value="female" {{ (old('gender', auth()->user()->gender) == 'female') ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="address">Alamat Pengiriman Utama</label>
                            <textarea id="address" name="address" rows="3" placeholder="Masukkan alamat lengkap pengiriman">{{ old('address', auth()->user()->address ?? '') }}</textarea>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-save-profile">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- 2. TAB RIWAYAT PESANAN -->
            <div id="tab-pesanan" class="tab-content">
                <div class="profile-card">
                    <div class="card-title-header">
                        <h3><i class="fa-solid fa-box-archive"></i> Riwayat Pesanan Saya</h3>
                        <p>Daftar seluruh pesanan Anda di NusaMart beserta status pengiriman terkini.</p>
                    </div>

                    @forelse($orders ?? [] as $order)
                        <div class="order-history-card">
                            <div class="order-history-header">
                                <div>
                                    <strong style="color: #0F172A;">{{ $order->order_code }}</strong>
                                    <span style="font-size: 12px; color: #64748B; margin-left: 8px;">{{ $order->created_at->format('d M Y, H:i') }}</span>
                                </div>
                                <div>
                                    @if($order->status === 'delivered')
                                        <span class="badge badge-green" style="padding: 4px 10px; border-radius: 6px; font-size: 12px; background: #ECFDF5; color: #059669; font-weight: 700;">Selesai</span>
                                    @elseif($order->status === 'shipped')
                                        <span class="badge badge-blue" style="padding: 4px 10px; border-radius: 6px; font-size: 12px; background: #EFF6FF; color: #2563EB; font-weight: 700;">Sedang Dikirim</span>
                                    @elseif($order->status === 'processing')
                                        <span class="badge badge-amber" style="padding: 4px 10px; border-radius: 6px; font-size: 12px; background: #FEF3C7; color: #D97706; font-weight: 700;">Diproses Penjual</span>
                                    @else
                                        <span class="badge" style="padding: 4px 10px; border-radius: 6px; font-size: 12px; background: #F1F5F9; color: #64748B; font-weight: 700;">Menunggu</span>
                                    @endif
                                </div>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <p style="margin: 0 0 4px; font-size: 13px; color: #475569;">
                                        Toko: <strong>{{ $order->store->name ?? 'NusaMart Store' }}</strong>
                                    </p>
                                    <p style="margin: 0; font-size: 14px; font-weight: 800; color: #0F172A;">
                                        Total: Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                    </p>
                                </div>
                                <div>
                                    <a href="{{ route('lacak-pesanan', ['q' => $order->order_code]) }}" style="padding: 8px 14px; background: #2563EB; color: white; border-radius: 8px; text-decoration: none; font-size: 12px; font-weight: 700;">
                                        <i class="fa-solid fa-truck-fast"></i> Lacak Paket
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div style="text-align: center; padding: 40px 10px; color: #64748B;">
                            <div style="font-size: 40px; margin-bottom: 8px;">📦</div>
                            <h4>Belum Ada Pesanan</h4>
                            <p style="font-size: 13px; margin-top: 4px;">Anda belum melakukan transaksi belanja apapun.</p>
                            <a href="{{ route('home') }}" class="btn-save-profile" style="display: inline-block; margin-top: 14px; text-decoration: none;">Mulai Belanja</a>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- 3. TAB DAFTAR ALAMAT -->
            <div id="tab-alamat" class="tab-content">
                <div class="profile-card">
                    <div class="card-title-header">
                        <h3><i class="fa-solid fa-map-location-dot"></i> Daftar Alamat Pengiriman</h3>
                        <p>Alamat tersimpan untuk mempercepat pengisian data saat checkout.</p>
                    </div>

                    <div style="border: 1.5px solid #CBD5E1; border-radius: 12px; padding: 20px; background: #F8FAFC;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                            <strong>Alamat Utama</strong>
                            <span style="font-size: 11px; font-weight: 700; color: #059669; background: #ECFDF5; padding: 3px 8px; border-radius: 4px;">UTAMA</span>
                        </div>
                        <p style="font-size: 14px; color: #334155; margin: 0 0 8px; line-height: 1.5;">
                            {{ auth()->user()->address ?: 'Belum ada alamat tersimpan. Silakan isi alamat di tab Biodata Diri.' }}
                        </p>
                        <p style="font-size: 12px; color: #64748B; margin: 0;">
                            Penerima: {{ auth()->user()->name }} ({{ auth()->user()->phone ?: 'No HP belum diisi' }})
                        </p>
                    </div>
                </div>
            </div>

            <!-- 4. TAB KEAMANAN & PASSWORD -->
            <div id="tab-keamanan" class="tab-content">
                <div class="profile-card">
                    <div class="card-title-header">
                        <h3><i class="fa-solid fa-lock"></i> Ubah Kata Sandi Akun</h3>
                        <p>Pastikan Anda menggunakan kata sandi yang kuat untuk menjaga keamanan akun Anda.</p>
                    </div>

                    <form action="{{ route('profile.password') }}" method="POST" class="profile-form">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="current_password">Kata Sandi Saat Ini <span style="color: #E11D48;">*</span></label>
                            <input type="password" id="current_password" name="current_password" required placeholder="Masukkan kata sandi lama">
                        </div>

                        <div class="form-group">
                            <label for="password">Kata Sandi Baru <span style="color: #E11D48;">*</span></label>
                            <input type="password" id="password" name="password" required placeholder="Minimal 6 karakter">
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation">Konfirmasi Kata Sandi Baru <span style="color: #E11D48;">*</span></label>
                            <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Ulangi kata sandi baru">
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-save-profile">Ubah Kata Sandi</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Card Ringkasan Aktivitas Akun -->
            <div class="activity-summary-grid">
                <div class="summary-box">
                    <div class="summary-icon"><i class="fa-solid fa-bag-shopping"></i></div>
                    <div>
                        <h4>{{ count($orders ?? []) }} Pesanan</h4>
                        <p>Total Transaksi</p>
                    </div>
                </div>
                <div class="summary-box">
                    <div class="summary-icon" style="background-color: #FEF3C7; color: #D97706;"><i class="fa-solid fa-truck-fast"></i></div>
                    <div>
                        <h4>{{ $pendingOrdersCount ?? 0 }} Pesanan</h4>
                        <p>Dalam Pengiriman / Proses</p>
                    </div>
                </div>
                <div class="summary-box">
                    <div class="summary-icon" style="background-color: #ECFDF5; color: #10B981;"><i class="fa-solid fa-circle-check"></i></div>
                    <div>
                        <h4>{{ $completedOrdersCount ?? 0 }} Pesanan</h4>
                        <p>Pesanan Selesai</p>
                    </div>
                </div>
            </div>

        </section>

    </div>

</main>
@endsection

@push('scripts')
<script>
    function switchProfileTab(tabName, linkEl) {
        // Hapus kelas active dari semua konten tab
        document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
        // Hapus kelas active dari link navigasi
        document.querySelectorAll('.profile-nav-menu .nav-item').forEach(el => el.classList.remove('active'));

        // Aktifkan tab yang dipilih
        const targetTab = document.getElementById('tab-' + tabName);
        if (targetTab) {
            targetTab.classList.add('active');
        }
        if (linkEl) {
            linkEl.classList.add('active');
        }
    }

    // Cek apakah ada hash di URL (misal #pesanan)
    document.addEventListener('DOMContentLoaded', () => {
        const hash = window.location.hash.replace('#', '');
        if (hash) {
            const link = document.querySelector(`.profile-nav-menu a[href="#${hash}"]`);
            if (link) {
                switchProfileTab(hash, link);
            }
        }
    });
</script>
@endpush
