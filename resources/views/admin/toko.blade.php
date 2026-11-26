@extends('layouts.admin')

@section('title', 'Data User & Toko - Admin Panel NusaMart')

@section('content')
    <!-- Top Header -->
    <div class="top-header">
        <div class="page-title">
            <h2>Data User & Toko</h2>
            <p>Kelola akun pengguna, verifikasi data toko/seller, dan pantau status keaktifan.</p>
        </div>
        <form action="{{ route('admin.toko') }}" method="GET" style="display: flex; gap: 8px;">
            <input type="text" name="search" value="{{ $search ?? '' }}" class="search-admin" placeholder="Cari Nama, Email, atau Toko...">
            <button type="submit" class="btn-action" style="padding: 0 16px;">Cari</button>
            @if(!empty($search))
                <a href="{{ route('admin.toko') }}" class="btn-action-outline" style="text-decoration: none; padding: 10px 14px;">Reset</a>
            @endif
        </form>
    </div>

    <!-- Alert Notifikasi -->
    @if(session('success'))
        <div style="background-color: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; padding: 12px 16px; border-radius: 10px; margin-bottom: 24px; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background-color: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; padding: 12px 16px; border-radius: 10px; margin-bottom: 24px; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-triangle-exclamation"></i> {{ session('error') }}
        </div>
    @endif

    <!-- Metrik User & Toko (KPI) -->
    <div class="kpi-grid">
        <div class="kpi-card">
            <p>Total Pengguna</p>
            <h3 class="text-emerald">{{ $totalUsers ?? 0 }} User</h3>
        </div>
        <div class="kpi-card">
            <p>Toko Terverifikasi</p>
            <h3 class="text-purple">{{ $verifiedStores ?? 0 }} Toko</h3>
        </div>
        <div class="kpi-card">
            <p>Pendaftaran Toko Pending</p>
            <h3>{{ $pendingStores ?? 0 }} Toko</h3>
        </div>
        <div class="kpi-card">
            <p>Akun Ditangguhkan</p>
            <h3 style="color: #E11D48;">{{ $suspendedUsers ?? 0 }} Akun</h3>
        </div>
    </div>

    <!-- Tabel Data User & Toko -->
    <div class="table-container">
        <div class="table-header">
            <h3>Daftar Pengguna & Toko Terdaftar</h3>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Pengguna</th>
                    <th>Tipe Akun (Role)</th>
                    <th>Nama Toko / Bisnis</th>
                    <th>Total Transaksi</th>
                    <th>Tanggal Bergabung</th>
                    <th>Status</th>
                    <th>Aksi Admin</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            <div class="user-cell">
                                <div class="user-avatar-sm" style="background: {{ $user->role === 'admin' ? '#0F172A' : ($user->role === 'seller' ? '#047857' : '#4338CA') }}; color: white;">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                                <div>
                                    <div class="user-name">{{ $user->name }}</div>
                                    <div class="user-email">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($user->role === 'admin')
                                <span class="badge" style="background: #0F172A; color: white;">Super Admin</span>
                            @elseif($user->role === 'seller')
                                <span class="badge badge-role-seller">Penjual (Seller)</span>
                            @else
                                <span class="badge badge-role-buyer">Pembeli (Customer)</span>
                            @endif
                        </td>
                        <td>
                            @if($user->store)
                                <strong>{{ $user->store->name }}</strong>
                                <span style="font-size: 11px; display: block; color: #64748B;">Slug: {{ $user->store->slug }}</span>
                            @else
                                <span style="color: #94A3B8; font-style: italic;">Belum Ada Toko</span>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $user->orders->count() }} Order</strong>
                        </td>
                        <td>{{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}</td>
                        <td>
                            @if($user->status === 'active')
                                <span class="badge badge-active">Aktif</span>
                            @else
                                <span class="badge badge-suspended" style="background: #FEE2E2; color: #991B1B;">Dibekukan</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-group">
                                @if($user->role !== 'admin')
                                    <form action="{{ route('admin.user.toggle', $user->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Ubah status akun {{ $user->name }}?');">
                                        @csrf
                                        <button type="submit" class="{{ $user->status === 'active' ? 'btn-action-danger' : 'btn-action' }}" style="cursor: pointer; padding: 4px 10px; font-size: 11px;">
                                            {{ $user->status === 'active' ? 'Bekukan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                @endif

                                @if($user->store)
                                    <form action="{{ route('admin.toko.toggle', $user->store->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Ubah status toko {{ $user->store->name }}?');">
                                        @csrf
                                        <button type="submit" class="btn-action-outline" style="cursor: pointer; padding: 4px 10px; font-size: 11px;">
                                            {{ $user->store->status === 'active' ? 'Tangguhkan Toko' : 'Verifikasi Toko' }}
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 24px; color: #64748B;">
                            Tidak ada data pengguna yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 16px;">
            {{ $users->links() }}
        </div>
    </div>
@endsection
