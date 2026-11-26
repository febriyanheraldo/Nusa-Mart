<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Label Produk - {{ $product->sku }} - NusaMart</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background-color: #F1F5F9;
            padding: 30px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .no-print {
            margin-bottom: 24px;
            display: flex;
            gap: 12px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
            border: none;
        }

        .btn-primary {
            background: #10B981;
            color: white;
        }

        .btn-secondary {
            background: #0F172A;
            color: white;
        }

        /* Label Sticker Container (Ukuran Standar Label Termal 100mm x 75mm) */
        .label-sticker {
            background: #FFFFFF;
            width: 380px;
            border: 2px solid #0F172A;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        }

        .label-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1.5px solid #E2E8F0;
            padding-bottom: 10px;
            margin-bottom: 12px;
        }

        .brand-name {
            font-weight: 800;
            font-size: 15px;
            color: #0F172A;
        }

        .brand-name span {
            color: #10B981;
        }

        .store-badge {
            font-size: 11px;
            background: #F1F5F9;
            color: #475569;
            padding: 3px 8px;
            border-radius: 6px;
            font-weight: 600;
        }

        .product-name {
            font-size: 15px;
            font-weight: 800;
            color: #0F172A;
            line-height: 1.3;
            margin-bottom: 4px;
        }

        .product-cat {
            font-size: 11px;
            color: #64748B;
            margin-bottom: 12px;
        }

        .codes-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 12px;
        }

        .qr-box {
            text-align: center;
        }

        .qr-box img {
            width: 100px;
            height: 100px;
            display: block;
        }

        .barcode-box {
            flex: 1;
            padding-left: 14px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .barcode-box img {
            width: 100%;
            max-width: 180px;
            height: auto;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1.5px dashed #CBD5E1;
            padding-top: 10px;
        }

        .price-tag {
            font-size: 18px;
            font-weight: 800;
            color: #10B981;
        }

        .stock-tag {
            font-size: 11px;
            font-weight: 700;
            color: #64748B;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }
            .no-print {
                display: none;
            }
            .label-sticker {
                box-shadow: none;
                border: 1.5px solid #000;
                margin: 0;
            }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <a href="{{ route('seller.produk1.show', $product->id) }}" class="btn btn-secondary">← Kembali ke Detail Produk</a>
        <button onclick="window.print()" class="btn btn-primary">🖨️ Cetak Label (Print)</button>
    </div>

    <div class="label-sticker">
        <div class="label-header">
            <div class="brand-name">NUSA<span>MART</span></div>
            <div class="store-badge">{{ $store->name }}</div>
        </div>

        <div class="product-name">{{ $product->name }}</div>
        <div class="product-cat">Kategori: {{ $product->category }} • SKU: <strong>{{ $product->sku }}</strong></div>

        <div class="codes-row">
            <div class="qr-box">
                <img src="{{ $qrDataUri }}" alt="QR Code">
                <span style="font-size: 9px; color: #64748B; font-weight: 700;">SCAN PRODUK</span>
            </div>
            <div class="barcode-box">
                <img src="{{ $barcodeDataUri }}" alt="Barcode">
            </div>
        </div>

        <div class="price-row">
            <div>
                <span style="font-size: 10px; color: #64748B; display: block;">HARGA RESMI:</span>
                <span class="price-tag">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
            </div>
            <div class="stock-tag">
                Stok: {{ $product->stock }} Pcs
            </div>
        </div>
    </div>

</body>
</html>
