<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\QrCodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductController extends Controller
{
    // Menampilkan daftar produk yang dimiliki seller (+ fitur pencarian & KPI)
    public function index(?Request $request = null)
    {
        $request = $request ?: request();
        $store = auth()->user()->store;

        if (!$store) {
            return redirect()->route('seller.store.create')
                ->with('warning', 'Silakan buat toko Anda terlebih dahulu.');
        }

        // Eloquent ORM + Relasi
        $allProducts = Product::with('store')
            ->where('store_id', $store->id)
            ->get();

        // Hitung Total Produk
        $activeCount = $allProducts->count();

        // Hitung Stok Menipis
        $lowStockCount = $allProducts->filter(function ($product) {
            return $product->stock > 0 && $product->stock < 5;
        })->count();

        // Hitung Stok Habis
        $outOfStockCount = $allProducts->filter(function ($product) {
            return $product->stock <= 0;
        })->count();

        // Kata kunci pencarian (dari ?search=...)
        $search = trim((string) $request->input('search'));

        // Data produk dengan pencarian + paginasi
        $products = Product::with('store')
            ->where('store_id', $store->id)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('sku', 'like', "%{$search}%")
                      ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('seller.produk1', compact(
            'products',
            'activeCount',
            'lowStockCount',
            'outOfStockCount',
            'search'
        ));
    }

    // Menampilkan form untuk menambahkan produk baru
    public function create()
    {
        return view('seller.produk-create-1');
    }

    // Menyimpan produk baru ke database
    public function store(Request $request)
    {
        $store = auth()->user()->store;

        if (!$store) {
            return redirect()->route('seller.store.create');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:products,sku',
            'category' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'description' => 'nullable|string',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $status = $request->stock > 0 ? 'active' : 'out_of_stock';

        $store->products()->create([
            'name' => $request->name,
            'sku' => $request->sku,
            'category' => $request->category,
            'price' => $request->price,
            'stock' => $request->stock,
            'description' => $request->description,
            'image' => $imagePath,
            'status' => $status,
        ]);

        return redirect()->route('seller.produk1')->with('success', 'Produk berhasil ditambahkan ke katalog!');
    }

    // Menampilkan detail satu produk
    public function show(Product $product)
    {
        if ($product->store_id !== auth()->user()->store->id) {
            abort(403, 'Akses ditolak. Produk ini bukan milik toko Anda.');
        }

        $qrService = new QrCodeService();
        $qrPayload = json_encode([
            'sku' => $product->sku,
            'name' => $product->name,
            'price' => (float)$product->price,
            'store' => auth()->user()->store->name,
            'url' => route('home') . '?search=' . urlencode($product->sku),
        ], JSON_UNESCAPED_SLASHES);

        $qrSvg = $qrService->generateSvg($qrPayload, 160);
        $qrDataUri = $qrService->generateDataUri($qrPayload, 220);

        $barcodeService = new \App\Services\BarcodeService();
        $barcodeSvg = $barcodeService->generateSvg($product->sku, 220, 55);
        $barcodeDataUri = $barcodeService->generateDataUri($product->sku, 220, 55);

        return view('seller.produk-show-1', compact('product', 'qrSvg', 'qrDataUri', 'barcodeSvg', 'barcodeDataUri'));
    }

    // Menampilkan form untuk mengedit produk
    public function edit(Product $product)
    {
        if ($product->store_id !== auth()->user()->store->id) {
            abort(403, 'Akses ditolak.');
        }

        return view('seller.produk-edit-1', compact('product'));
    }

    // Menyimpan perubahan produk ke database
    public function update(Request $request, Product $product)
    {
        if ($product->store_id !== auth()->user()->store->id) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:products,sku,' . $product->id,
            'category' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'description' => 'nullable|string',
        ]);

        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $status = $request->stock > 0 ? 'active' : 'out_of_stock';

        $product->update([
            'name' => $request->name,
            'sku' => $request->sku,
            'category' => $request->category,
            'price' => $request->price,
            'stock' => $request->stock,
            'description' => $request->description,
            'image' => $imagePath,
            'status' => $status,
        ]);

        return redirect()->route('seller.produk1')->with('success', 'Produk berhasil diperbarui!');
    }

    // Menghapus produk dari database
    public function destroy(Product $product)
    {
        if ($product->store_id !== auth()->user()->store->id) {
            abort(403);
        }

        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();
        return redirect()->route('seller.produk1')->with('success', 'Produk berhasil dihapus dari katalog.');
    }

    // ==========================================
    // EXPORT PDF KATALOG PRODUK SELLER
    // ==========================================
    public function exportPdf(?Request $request = null)
    {
        $store = auth()->user()->store;
        $products = Product::where('store_id', $store->id)->latest()->get();

        $qrService = new QrCodeService();
        $qrCodes = [];

        foreach ($products as $p) {
            $payload = json_encode([
                'sku' => $p->sku,
                'name' => $p->name,
                'price' => (float)$p->price,
                'store' => $store->name,
                'url' => route('home') . '?search=' . urlencode($p->sku),
            ], JSON_UNESCAPED_SLASHES);

            $qrCodes[$p->id] = $qrService->generateDataUri($payload, 80);
        }

        $totalInventoryValue = $products->sum(function ($p) {
            return $p->price * $p->stock;
        });

        return view('seller.produk-pdf', compact('store', 'products', 'qrCodes', 'totalInventoryValue'));
    }

    // ==========================================
    // CETAK LABEL QR CODE PRODUK SATUAN
    // ==========================================
    public function printLabel($product)
    {
        if (!($product instanceof Product)) {
            $product = Product::findOrFail($product);
        }

        if ($product->store_id !== auth()->user()->store->id) {
            abort(403);
        }

        $store = auth()->user()->store;
        $qrService = new QrCodeService();
        $payload = json_encode([
            'sku' => $product->sku,
            'name' => $product->name,
            'price' => (float)$product->price,
            'store' => $store->name,
            'url' => route('home') . '?search=' . urlencode($product->sku),
        ], JSON_UNESCAPED_SLASHES);

        $qrDataUri = $qrService->generateDataUri($payload, 180);

        $barcodeService = new \App\Services\BarcodeService();
        $barcodeDataUri = $barcodeService->generateDataUri($product->sku, 240, 60);

        return view('seller.produk-label', compact('product', 'store', 'qrDataUri', 'barcodeDataUri'));
    }

    // ==========================================
    // EXPORT EXCEL (CSV / SPREADSHEET DENGAN BOM)
    // ==========================================
    public function exportExcel(?Request $request = null): StreamedResponse
    {
        $store = auth()->user()->store;
        $products = Product::where('store_id', $store->id)->latest()->get();

        $fileName = 'Katalog_Produk_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', $store->name) . '_' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($products) {
            $handle = fopen('php://output', 'w');
            // Menulis UTF-8 BOM agar Microsoft Excel langsung membaca karakter spesial dengan benar
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Header kolom
            fputcsv($handle, [
                'ID Produk',
                'Kode SKU',
                'Nama Produk',
                'Kategori',
                'Harga (Rp)',
                'Jumlah Stok',
                'Status',
                'Deskripsi',
                'Tanggal Ditambahkan'
            ]);

            foreach ($products as $p) {
                fputcsv($handle, [
                    $p->id,
                    $p->sku,
                    $p->name,
                    $p->category,
                    $p->price,
                    $p->stock,
                    $p->status,
                    str_replace(["\r", "\n"], ' ', $p->description ?? ''),
                    $p->created_at ? $p->created_at->format('Y-m-d H:i:s') : '-'
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    // ==========================================
    // DOWNLOAD TEMPLATE IMPORT EXCEL
    // ==========================================
    public function templateExcel(): StreamedResponse
    {
        $fileName = 'Template_Import_Produk_NusaMart.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, [
                'Kode SKU',
                'Nama Produk',
                'Kategori',
                'Harga Jual',
                'Jumlah Stok',
                'Deskripsi'
            ]);

            // Sample rows
            fputcsv($handle, [
                'SKU-SAMPLE-001',
                'Headphone Wireless Pro Max',
                'Elektronik & Audio',
                '350000',
                '15',
                'Headphone dengan suara jernih dan bass bertenaga.'
            ]);
            fputcsv($handle, [
                'SKU-SAMPLE-002',
                'Kemeja Flanel Casual Pria',
                'Pakaian & Fashion',
                '125000',
                '30',
                'Bahan katun premium nyaman digunakan sehari-hari.'
            ]);

            fclose($handle);
        }, 200, $headers);
    }

    // ==========================================
    // IMPORT EXCEL (CSV / SPREADSHEET)
    // ==========================================
    public function importExcel(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:csv,txt,xlsx,xls|max:5120',
        ], [
            'excel_file.required' => 'Pilih berkas file CSV atau Excel yang akan diunggah.',
            'excel_file.mimes'    => 'Format berkas harus berupa .csv atau file teks berformat tabel.',
        ]);

        $store = auth()->user()->store;
        $file = $request->file('excel_file');

        $path = $file->getRealPath();
        $handle = fopen($path, 'r');

        if (!$handle) {
            return back()->with('error', 'Gagal membaca berkas yang diunggah.');
        }

        // Baca baris pertama untuk deteksi delimiter (koma atau titik koma)
        $firstLine = fgets($handle);
        $delimiter = (substr_count($firstLine, ';') > substr_count($firstLine, ',')) ? ';' : ',';
        rewind($handle);

        $rowCount = 0;
        $createdCount = 0;
        $updatedCount = 0;
        $skippedCount = 0;

        // Lewati baris header jika ada
        $header = fgetcsv($handle, 0, $delimiter);

        while (($data = fgetcsv($handle, 0, $delimiter)) !== false) {
            $rowCount++;

            // Abaikan baris kosong
            if (empty(array_filter($data))) {
                continue;
            }

            // Normalisasi data baris
            // Kolom yang diharapkan:
            // Jika ada 6 kolom: [SKU, Nama, Kategori, Harga, Stok, Deskripsi]
            // Jika ada 9 kolom (dari format export): [ID, SKU, Nama, Kategori, Harga, Stok, Status, Deskripsi, Tanggal]
            $sku = '';
            $name = '';
            $category = 'Lainnya';
            $price = 0;
            $stock = 0;
            $desc = '';

            if (count($data) >= 9) {
                $sku = trim((string)($data[1] ?? ''));
                $name = trim((string)($data[2] ?? ''));
                $category = trim((string)($data[3] ?? 'Lainnya'));
                $price = floatval(preg_replace('/[^0-9.]/', '', str_replace(',', '.', (string)($data[4] ?? '0'))));
                $stock = intval(preg_replace('/[^0-9]/', '', (string)($data[5] ?? '0')));
                $desc = trim((string)($data[7] ?? ''));
            } else {
                $sku = trim((string)($data[0] ?? ''));
                $name = trim((string)($data[1] ?? ''));
                $category = trim((string)($data[2] ?? 'Lainnya'));
                $price = floatval(preg_replace('/[^0-9.]/', '', str_replace(',', '.', (string)($data[3] ?? '0'))));
                $stock = intval(preg_replace('/[^0-9]/', '', (string)($data[4] ?? '0')));
                $desc = trim((string)($data[5] ?? ''));
            }

            if (empty($name) || empty($sku)) {
                $skippedCount++;
                continue;
            }

            $status = $stock > 0 ? 'active' : 'out_of_stock';

            // Cek apakah produk dengan SKU tersebut sudah ada di toko ini
            $existing = Product::where('store_id', $store->id)
                ->where('sku', $sku)
                ->first();

            if ($existing) {
                $existing->update([
                    'name' => $name,
                    'category' => $category ?: 'Lainnya',
                    'price' => max(0, $price),
                    'stock' => max(0, $stock),
                    'status' => $status,
                    'description' => $desc ?: $existing->description,
                ]);
                $updatedCount++;
            } else {
                Product::create([
                    'store_id' => $store->id,
                    'sku' => $sku,
                    'name' => $name,
                    'category' => $category ?: 'Lainnya',
                    'price' => max(0, $price),
                    'stock' => max(0, $stock),
                    'status' => $status,
                    'description' => $desc,
                ]);
                $createdCount++;
            }
        }

        fclose($handle);

        $msg = "Import selesai! Berhasil menambahkan {$createdCount} produk baru dan memperbarui {$updatedCount} produk.";
        if ($skippedCount > 0) {
            $msg .= " ({$skippedCount} baris dilewati karena format tidak lengkap).";
        }

        return redirect()->route('seller.produk1')->with('success', $msg);
    }
}
