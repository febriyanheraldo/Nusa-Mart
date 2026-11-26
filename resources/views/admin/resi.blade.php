@extends('layouts.admin')

@section('title', 'Pengiriman & Resi - Admin Panel NusaMart')

@section('content')
    <!-- Top Header -->
    <div class="top-header">
        <div class="page-title">
            <h2>Pengiriman & Resi</h2>
            <p>Pantau proses pengiriman logistik, lacak nomor resi, dan verifikasi barang sampai.</p>
        </div>
        <form action="{{ route('admin.resi') }}" method="GET" style="display: flex; gap: 8px;">
            <input type="text" name="search" value="{{ $search ?? '' }}" class="search-admin" placeholder="Cari ID Order, Resi, atau Toko...">
            <button type="submit" class="btn-action" style="padding: 0 16px;">Cari</button>
            @if(!empty($search))
                <a href="{{ route('admin.resi') }}" class="btn-action-outline" style="text-decoration: none; padding: 10px 14px;">Reset</a>
            @endif
        </form>
    </div>

    <!-- Alert Notifikasi -->
    @if(session('success'))
        <div style="background-color: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; padding: 12px 16px; border-radius: 10px; margin-bottom: 24px; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    <!-- Metrik Pengiriman (KPI) -->
    <div class="kpi-grid">
        <div class="kpi-card">
            <p>Perlu Input Resi (Seller)</p>
            <h3 class="text-amber">{{ $needResiCount ?? 0 }} Order</h3>
        </div>
        <div class="kpi-card">
            <p>Dalam Pengiriman (Transit)</p>
            <h3 class="text-blue">{{ $inTransitCount ?? 0 }} Order</h3>
        </div>
        <div class="kpi-card">
            <p>Sampai di Tujuan Hari Ini</p>
            <h3 class="text-emerald">{{ $arrivedTodayCount ?? 0 }} Order</h3>
        </div>
        <div class="kpi-card">
            <p>Kendala / Dibatalkan</p>
            <h3 style="color: #E11D48;">{{ $returnedCount ?? 0 }} Order</h3>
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
                @forelse($shippingOrders as $order)
                    <tr>
                        <td><strong>#{{ $order->order_code }}</strong></td>
                        <td>{{ $order->store->name ?? '-' }}</td>
                        <td>
                            <strong>{{ $order->user->name ?? 'Pembeli' }}</strong><br>
                            <small style="color: #64748B;">{{ Str::limit($order->shipping_address, 35) }}</small>
                        </td>
                        <td><span class="courier-tag">{{ $order->courier ?: 'Kurir Rekanan' }}</span></td>
                        <td>
                            @if($order->tracking_number)
                                <span class="resi-text" style="font-family: monospace; font-weight: 700;">{{ $order->tracking_number }}</span>
                            @else
                                <span style="color: #D97706; font-size: 11px; font-weight: 600;">(Menunggu input seller)</span>
                            @endif
                        </td>
                        <td>
                            @if($order->status === 'processing')
                                <span class="badge badge-amber">Diproses Seller</span>
                            @elseif($order->status === 'shipped')
                                <span class="badge badge-blue">Shipped (Dikirim)</span>
                            @elseif($order->status === 'delivered')
                                <span class="badge badge-green">Tiba di Tujuan</span>
                            @else
                                <span class="badge badge-rose">Dibatalkan</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('admin.resi.update', $order->id) }}" method="POST" style="display: flex; gap: 4px; align-items: center;">
                                @csrf
                                <input type="text" name="tracking_number" value="{{ $order->tracking_number }}" placeholder="Update Resi..." style="padding: 6px 10px; border: 1px solid #CBD5E1; border-radius: 6px; font-size: 11px; width: 130px;" required>
                                <button type="submit" class="btn-action" style="padding: 6px 10px; font-size: 11px; cursor: pointer;">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 32px; color: #64748B;">
                            Belum ada transaksi dalam proses pengiriman.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 16px;">
            {{ $shippingOrders->links() }}
        </div>
    </div>
@endsection
