@extends('layouts.seller')

@section('title', 'Dashboard Seller - NusaMart')

@section('content')
    <!-- Top Header -->
    <div class="top-header">
        <div class="page-title">
            <h2>Dashboard Seller ({{ $store->name ?? 'Toko Anda' }})</h2>
            <p>Kelola pesanan masuk, kemas barang, dan input resi untuk pengiriman pembeli.</p>
        </div>
    </div>

    @if(session('success'))
        <div style="background-color: #ECFDF5; border-left: 4px solid #10B981; color: #065F46; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; font-size: 14px;">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div style="background-color: #FEF2F2; border-left: 4px solid #EF4444; color: #991B1B; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; font-size: 14px;">
            {{ session('error') }}
        </div>
    @endif

    <!-- Dompet Toko & Metrik Ringkas -->
    <div class="dashboard-cards">
        <div class="card wallet-card">
            <div>
                <p>Saldo Toko (Siap Ditarik)</p>
                <h3>Rp {{ number_format($walletBalance ?? 0, 0, ',', '.') }}</h3>
            </div>
            <a href="{{ route('seller.dompet') }}" class="btn-withdraw" style="text-decoration: none; text-align: center;">Tarik Dana</a>
        </div>

        <div class="card kpi-card">
            <p>Pesanan Perlu Dikirim</p>
            <h3 style="color: #D97706;">{{ $needToShipCount ?? 0 }} Order</h3>
        </div>

        <div class="card kpi-card">
            <p>Sedang Dalam Pengiriman</p>
            <h3 style="color: #2563EB;">{{ $inTransitCount ?? 0 }} Order</h3>
        </div>

        <div class="card kpi-card">
            <p>Total Produk Aktif</p>
            <h3>{{ $activeProductsCount ?? 0 }} Item</h3>
        </div>
    </div>

    <!-- Tabel Kelola Pesanan & Input Resi -->
    <div class="table-container">
        <div class="table-header">
            <h3>Daftar Pesanan Masuk Toko</h3>
        </div>
        <table>
            <thead>
                <tr>
                    <th>ID Order</th>
                    <th>Pembeli</th>
                    <th>Total Belanja</th>
                    <th>Metode / Status</th>
                    <th>Status Pengiriman</th>
                    <th>Aksi Penjual (Input Resi)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders ?? [] as $order)
                    <tr>
                        <td>
                            <strong>{{ $order->order_code }}</strong>
                            <div style="font-size: 11px; color: #64748B;">{{ $order->created_at->format('d M Y, H:i') }}</div>
                        </td>
                        <td>
                            <strong>{{ $order->user->name ?? 'Pelanggan NusaMart' }}</strong>
                            <div style="font-size: 11px; color: #64748B;">{{ $order->shipping_address ?? 'Alamat Terdaftar' }}</div>
                        </td>
                        <td><strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></td>
                        <td>
                            <span class="badge {{ in_array($order->payment_status, ['paid', 'settlement']) ? 'badge-green' : 'badge-amber' }}">
                                {{ strtoupper($order->payment_status) }}
                            </span>
                        </td>
                        <td>
                            @if($order->status === 'pending')
                                <span class="badge badge-amber">Menunggu Pembayaran</span>
                            @elseif($order->status === 'processing')
                                <span class="badge badge-amber" style="background:#FEF3C7; color:#92400E;">Perlu Dikirim</span>
                            @elseif($order->status === 'shipped')
                                <span class="badge badge-blue">Sedang Dikirim</span>
                            @elseif($order->status === 'delivered')
                                <span class="badge badge-green">Pesanan Selesai</span>
                            @elseif($order->status === 'cancelled')
                                <span class="badge" style="background:#FEE2E2; color:#991B1B;">Dibatalkan</span>
                            @endif
                        </td>
                        <td>
                            @if($order->status === 'processing')
                                <form action="{{ route('seller.order.resi', $order->id) }}" method="POST" style="display: flex; gap: 6px; align-items: center;">
                                    @csrf
                                    <input type="text" name="tracking_number" class="input-resi" placeholder="No. Resi Kurir..." required style="padding: 6px 10px; font-size: 12px; border: 1px solid #CBD5E1; border-radius: 6px; width: 140px;">
                                    <button type="submit" class="btn-submit-resi" style="padding: 6px 12px; font-size: 12px; background: #2563EB; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: 600;">Kirim</button>
                                </form>
                            @elseif($order->tracking_number)
                                <div style="font-size: 12px;">
                                    <span style="color: #64748B;">{{ $order->courier ?? 'Kurir' }}:</span>
                                    <strong>{{ $order->tracking_number }}</strong>
                                </div>
                            @elseif($order->status === 'delivered')
                                <span style="color: #059669; font-size: 12px; font-weight: 600;">Dana Dicairkan</span>
                            @else
                                <span style="color: #94A3B8; font-size: 12px;">Menunggu Konfirmasi</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 32px; color: #64748B;">
                            Belum ada pesanan masuk untuk toko ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if(isset($orders) && method_exists($orders, 'links'))
            <div style="padding: 16px;">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection
