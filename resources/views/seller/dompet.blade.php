@extends('layouts.seller')

@section('title', 'Dompet Toko - Seller Dashboard NusaMart')

@section('content')
    <!-- Top Header -->
    <div class="top-header">
        <div class="page-title">
            <h2>Dompet Toko ({{ $store->name ?? 'Toko Anda' }})</h2>
            <p>Pantau saldo hasil penjualan, pencairan dana escrow, dan riwayat penarikan ke rekening.</p>
        </div>
    </div>

    <!-- Dompet Toko & Metrik Ringkas -->
    <div class="dashboard-cards">
        <div class="card wallet-card">
            <div>
                <p>Saldo Siap Ditarik</p>
                <h3>Rp {{ number_format($walletBalance ?? 0, 0, ',', '.') }}</h3>
            </div>
            <button type="button" class="btn-withdraw" onclick="tarikDana()">Tarik Dana Ke Rekening</button>
        </div>

        <div class="card kpi-card">
            <p>Dana Tertahan (Escrow)</p>
            <h3 style="color: #D97706;">Rp {{ number_format($pendingEscrow ?? 0, 0, ',', '.') }}</h3>
        </div>

        <div class="card kpi-card">
            <p>Total Pesanan Selesai</p>
            <h3>{{ count($completedOrders ?? []) }} Order</h3>
        </div>

        <div class="card kpi-card">
            <p>Total Akumulasi Penjualan</p>
            <h3 style="color: #059669;">Rp {{ number_format(($walletBalance ?? 0) + ($pendingEscrow ?? 0), 0, ',', '.') }}</h3>
        </div>
    </div>

    <!-- Tabel Riwayat Transaksi Dompet (Mutasi Saldo) -->
    <div class="table-container">
        <div class="table-header">
            <h3>Riwayat Mutasi Saldo & Penjualan Selesai</h3>
            <div class="bank-info-box">
                🏦 Rekening Tujuan: <strong>BCA •••• 8821 (a.n. {{ auth()->user()->name ?? 'Penjual' }})</strong>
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
                @forelse($completedOrders ?? [] as $item)
                    <tr>
                        <td>{{ $item->updated_at ? $item->updated_at->format('d M Y, H:i') : '-' }}</td>
                        <td><strong>{{ $item->order_code }}</strong></td>
                        <td>{{ $item->user->name ?? 'Pelanggan NusaMart' }}</td>
                        <td><span class="amount-in" style="color: #059669; font-weight: 700;">+ Rp {{ number_format($item->total_amount, 0, ',', '.') }}</span></td>
                        <td><span class="badge badge-green">Pencairan Selesai</span></td>
                        <td>Dana pesanan telah masuk ke saldo toko</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 24px; color: #64748B;">
                            Belum ada riwayat pesanan selesai / pencairan dana.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

@push('scripts')
<script>
    function tarikDana() {
        const saldo = "{{ number_format($walletBalance ?? 0, 0, ',', '.') }}";
        alert('Permintaan penarikan dana sebesar Rp ' + saldo + ' berhasil diajukan ke rekening BCA Anda!');
    }
</script>
@endpush
