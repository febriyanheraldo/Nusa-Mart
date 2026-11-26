<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk - {{ $store->name }} - NusaMart</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background-color: #F8FAFC;
            color: #0F172A;
            padding: 24px;
            font-size: 13px;
        }

        .no-print-bar {
            background: #0F172A;
            color: white;
            padding: 14px 24px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .btn-print {
            background: #10B981;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back {
            color: #94A3B8;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-back:hover {
            color: white;
        }

        .sheet {
            background: #FFFFFF;
            max-width: 960px;
            margin: 0 auto;
            padding: 40px;
            border-radius: 16px;
            border: 1px solid #E2E8F0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #E2E8F0;
            padding-bottom: 24px;
            margin-bottom: 24px;
        }

        .brand-logo {
            font-size: 24px;
            font-weight: 800;
            color: #0F172A;
            letter-spacing: -0.5px;
        }

        .brand-logo span {
            color: #10B981;
        }

        .doc-title {
            text-align: right;
        }

        .doc-title h1 {
            font-size: 20px;
            font-weight: 800;
            color: #0F172A;
        }

        .doc-title p {
            color: #64748B;
            font-size: 12px;
            margin-top: 4px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .info-card {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            padding: 12px 16px;
            border-radius: 10px;
        }

        .info-card p {
            color: #64748B;
            font-size: 11px;
            text-transform: uppercase;
            font-weight: 700;
        }

        .info-card h4 {
            font-size: 16px;
            color: #0F172A;
            font-weight: 800;
            margin-top: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 28px;
        }

        th {
            background-color: #0F172A;
            color: #FFFFFF;
            text-align: left;
            padding: 10px 12px;
            font-size: 11px;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        td {
            padding: 10px 12px;
            border-bottom: 1px solid #E2E8F0;
            font-size: 12px;
            vertical-align: middle;
        }

        tr:nth-child(even) td {
            background-color: #F8FAFC;
        }

        .qr-thumb {
            width: 48px;
            height: 48px;
            object-fit: contain;
            border: 1px solid #E2E8F0;
            border-radius: 6px;
            background: white;
            padding: 2px;
        }

        .badge-active {
            background: #DCFCE7;
            color: #166534;
            padding: 3px 8px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 700;
        }

        .badge-out {
            background: #FEE2E2;
            color: #991B1B;
            padding: 3px 8px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 700;
        }

        .footer-sign {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px dashed #CBD5E1;
        }

        .stamp-box {
            border: 2px dashed #94A3B8;
            padding: 12px 24px;
            border-radius: 8px;
            color: #64748B;
            font-size: 11px;
            text-align: center;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }
            .no-print-bar {
                display: none !important;
            }
            .sheet {
                border: none;
                box-shadow: none;
                padding: 0;
                max-width: 100%;
            }
            tr {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>

    <!-- Bar Aksi Non-Print -->
    <div class="no-print-bar">
        <div>
            <strong>Laporan Katalog Produk</strong> — Toko {{ $store->name }}
        </div>
        <div style="display: flex; align-items: center; gap: 16px;">
            <a href="{{ route('seller.produk1') }}" class="btn-back">← Kembali ke Katalog</a>
            <button onclick="window.print()" class="btn-print">🖨️ Cetak / Simpan PDF</button>
        </div>
    </div>

    <div class="sheet">
        <!-- Header Dokumen -->
        <div class="header-section">
            <div>
                <div class="brand-logo">NUSA<span>MART</span></div>
                <p style="color: #64748B; font-size: 12px; margin-top: 4px;">Platform E-Commerce & Marketplace Resmi</p>
                <p style="font-size: 13px; font-weight: 700; color: #0F172A; margin-top: 8px;">Toko: {{ $store->name }}</p>
                <p style="font-size: 12px; color: #64748B;">Pemilik: {{ auth()->user()->name }} ({{ auth()->user()->email }})</p>
            </div>
            <div class="doc-title">
                <h1>KATALOG PRODUK TOKO</h1>
                <p>Dicetak Pada: {{ now()->translatedFormat('d F Y, H:i') }} WIB</p>
                <p>Status Toko: <strong style="color: #10B981;">Aktif & Terverifikasi</strong></p>
            </div>
        </div>

        <!-- Ringkasan Statistik -->
        <div class="info-grid">
            <div class="info-card">
                <p>Total Item Produk</p>
                <h4>{{ $products->count() }} Produk</h4>
            </div>
            <div class="info-card">
                <p>Total Unit Stok</p>
                <h4>{{ $products->sum('stock') }} Pcs</h4>
            </div>
            <div class="info-card">
                <p>Nilai Aset Inventaris</p>
                <h4 style="color: #10B981;">Rp {{ number_format($totalInventoryValue, 0, ',', '.') }}</h4>
            </div>
            <div class="info-card">
                <p>Produk Stok Menipis</p>
                <h4 style="color: #D97706;">{{ $products->where('stock', '>', 0)->where('stock', '<', 5)->count() }} Item</h4>
            </div>
        </div>

        <!-- Tabel Produk -->
        <table>
            <thead>
                <tr>
                    <th style="width: 40px; text-align: center;">No</th>
                    <th style="width: 60px; text-align: center;">QR Code</th>
                    <th style="width: 120px;">Kode SKU</th>
                    <th>Nama Produk</th>
                    <th style="width: 140px;">Kategori</th>
                    <th style="width: 110px; text-align: right;">Harga (Rp)</th>
                    <th style="width: 65px; text-align: center;">Stok</th>
                    <th style="width: 80px; text-align: center;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $index => $product)
                    <tr>
                        <td style="text-align: center; color: #64748B; font-weight: 600;">{{ $index + 1 }}</td>
                        <td style="text-align: center;">
                            @if(isset($qrCodes[$product->id]))
                                <img src="{{ $qrCodes[$product->id] }}" alt="QR" class="qr-thumb">
                            @endif
                        </td>
                        <td><strong style="font-family: monospace; font-size: 11px;">{{ $product->sku }}</strong></td>
                        <td>
                            <strong>{{ $product->name }}</strong>
                            @if($product->description)
                                <div style="font-size: 11px; color: #64748B; margin-top: 2px;">{{ Str::limit($product->description, 60) }}</div>
                            @endif
                        </td>
                        <td>{{ $product->category }}</td>
                        <td style="text-align: right; font-weight: 700;">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td style="text-align: center; font-weight: 700;">{{ $product->stock }}</td>
                        <td style="text-align: center;">
                            @if($product->stock > 0)
                                <span class="badge-active">Aktif</span>
                            @else
                                <span class="badge-out">Habis</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 24px; color: #94A3B8;">Tidak ada data produk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Footer Pengesahan -->
        <div class="footer-sign">
            <div class="stamp-box">
                <p>NusaMart Verified Merchant</p>
                <p style="font-weight: 700; color: #0F172A; margin-top: 4px;">DOKUMEN RESMI TOKO</p>
            </div>
            <div style="text-align: center; width: 220px;">
                <p style="color: #64748B; font-size: 12px; margin-bottom: 60px;">Penanggung Jawab Toko,</p>
                <p style="font-weight: 800; border-bottom: 1.5px solid #0F172A; padding-bottom: 4px;">{{ auth()->user()->name }}</p>
                <p style="color: #64748B; font-size: 11px; margin-top: 2px;">{{ $store->name }}</p>
            </div>
        </div>
    </div>

</body>
</html>
