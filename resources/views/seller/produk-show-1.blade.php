@extends('layouts.seller')

@section('title', 'Detail Produk - Seller Dashboard NusaMart')

@section('content')
    <!-- Top Header -->
    <div class="top-header">
        <div class="page-title">
            <h2>Detail Produk</h2>
            <p>Informasi lengkap produk yang ada di toko Anda.</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('seller.produk1.label-pdf', $product->id) }}" target="_blank" class="btn-add-product" style="background: #0284C7;">
                🖨️ Cetak Label (QR & Barcode)
            </a>
            <a href="{{ route('seller.produk1') }}" class="btn-add-product" style="background: #64748B;">
                ← Kembali ke Katalog
            </a>
        </div>
    </div>

    <div class="detail-card">
        <!-- Kolom Gambar & Kode Identifikasi -->
        <div class="detail-image" style="display: flex; flex-direction: column; gap: 16px;">
            <div style="width: 100%; height: 260px; background: #F8FAFC; border-radius: 12px; display: flex; align-items: center; justify-content: center; overflow: hidden; border: 1px solid #E2E8F0;">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <span class="detail-image-placeholder">{{ strtoupper(substr($product->name, 0, 1)) }}</span>
                @endif
            </div>

            <!-- Box QR Code & Barcode -->
            <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px; text-align: center;">
                <h4 style="font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 12px; display: flex; align-items: center; justify-content: center; gap: 6px;">
                    <i class="fa-solid fa-qrcode" style="color: #10B981;"></i> Kode QR & Barcode Resmi
                </h4>
                
                <div style="display: flex; justify-content: center; align-items: center; gap: 16px; margin-bottom: 12px; background: #F8FAFC; padding: 12px; border-radius: 8px;">
                    <!-- QR Code -->
                    <div style="text-align: center;">
                        <img src="{{ $qrDataUri }}" alt="QR Code" style="width: 110px; height: 110px; border-radius: 6px; border: 1px solid #CBD5E1; background: white; padding: 4px;">
                        <span style="display: block; font-size: 10px; font-weight: 700; color: #64748B; margin-top: 4px;">QR PRODUK</span>
                    </div>

                    <!-- Barcode -->
                    <div style="text-align: center; max-width: 150px;">
                        <img src="{{ $barcodeDataUri }}" alt="Barcode" style="width: 100%; height: auto; border-radius: 4px; background: white; padding: 4px; border: 1px solid #CBD5E1;">
                        <span style="display: block; font-size: 10px; font-weight: 700; color: #64748B; margin-top: 4px;">KODE 128</span>
                    </div>
                </div>

                <div style="display: flex; gap: 8px; justify-content: center;">
                    <a href="{{ $qrDataUri }}" download="QR_{{ $product->sku }}.svg" class="btn-action-outline" style="font-size: 11px; padding: 6px 12px; text-decoration: none;">
                        ⬇️ Unduh QR
                    </a>
                    <a href="{{ $barcodeDataUri }}" download="Barcode_{{ $product->sku }}.svg" class="btn-action-outline" style="font-size: 11px; padding: 6px 12px; text-decoration: none;">
                        ⬇️ Unduh Barcode
                    </a>
                </div>
            </div>
        </div>

        <!-- Kolom Informasi -->
        <div class="detail-info">
            <div class="detail-title-row">
                <h3>{{ $product->name }}</h3>
                @if($product->stock > 0)
                    <span class="badge badge-green">Aktif</span>
                @else
                    <span class="badge badge-rose">Stok Habis</span>
                @endif
            </div>

            <p class="detail-price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

            <table class="detail-table">
                <tr>
                    <th>SKU</th>
                    <td><strong style="font-family: monospace; font-size: 13px;">{{ $product->sku }}</strong></td>
                </tr>
                <tr>
                    <th>Kategori</th>
                    <td>{{ $product->category }}</td>
                </tr>
                <tr>
                    <th>Stok Tersedia</th>
                    <td>
                        @if($product->stock > 0 && $product->stock < 5)
                            <span style="color: #D97706; font-weight: 700;">{{ $product->stock }} Pcs (Stok Menipis)</span>
                        @elseif($product->stock <= 0)
                            <span style="color: #E11D48; font-weight: 700;">0 Pcs (Habis)</span>
                        @else
                            {{ $product->stock }} Pcs
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Toko Penjual</th>
                    <td>{{ $product->store->name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Ditambahkan</th>
                    <td>{{ $product->created_at ? $product->created_at->format('d M Y, H:i') : '-' }}</td>
                </tr>
                <tr>
                    <th>Terakhir Diperbarui</th>
                    <td>{{ $product->updated_at ? $product->updated_at->format('d M Y, H:i') : '-' }}</td>
                </tr>
            </table>

            <div class="detail-desc">
                <h4>Deskripsi Produk</h4>
                @if($product->description)
                    <p>{!! nl2br(e($product->description)) !!}</p>
                @else
                    <p style="color: #94A3B8;">Belum ada deskripsi untuk produk ini.</p>
                @endif
            </div>

            <div class="action-group" style="margin-top: 24px;">
                <a href="{{ route('seller.produk1.edit', $product->id) }}" class="btn-action-edit">
                    {{ $product->stock == 0 ? 'Restok' : 'Edit Produk' }}
                </a>

                <a href="{{ route('seller.produk1.label-pdf', $product->id) }}" target="_blank" class="btn-action-outline" style="border-color: #0284C7; color: #0284C7; text-decoration: none;">
                    🖨️ Cetak Stiker Label
                </a>

                <form action="{{ route('seller.produk1.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-action-delete">Hapus</button>
                </form>
            </div>
        </div>
    </div>
@endsection
