<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Store;
use App\Services\QrCodeService;
use App\Services\BarcodeService;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_id',
        'name',
        'sku',
        'category',
        'price',
        'stock',
        'description',
        'image',
        'status'
    ];

    /**
     * Relasi Eloquent: Product belongs to Store
     */
    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    /**
     * Local Scope Eloquent: Hanya produk berstatus Aktif
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Local Scope Eloquent: Filter produk dengan stok menipis (< 5)
     */
    public function scopeLowStock($query)
    {
        return $query->where('stock', '>', 0)->where('stock', '<', 5);
    }

    /**
     * Local Scope Eloquent: Filter pencarian nama atau SKU
     */
    public function scopeSearch($query, $keyword)
    {
        if ($keyword) {
            return $query->where(function($q) use ($keyword) {
                $q->where('name', 'LIKE', "%{$keyword}%")
                  ->orWhere('sku', 'LIKE', "%{$keyword}%");
            });
        }
        return $query;
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Accessor: Generate Crisp SVG QR Code
     */
    public function getQrCodeSvgAttribute(): string
    {
        $qr = new QrCodeService();
        $payload = json_encode([
            'sku' => $this->sku,
            'name' => $this->name,
            'price' => (float)$this->price,
            'store' => $this->store->name ?? 'NusaMart',
            'url' => route('home') . '?search=' . urlencode($this->sku)
        ], JSON_UNESCAPED_SLASHES);

        return $qr->generateSvg($payload, 160);
    }

    /**
     * Accessor: Generate Base64 Data URI SVG QR Code
     */
    public function getQrCodeDataUriAttribute(): string
    {
        $qr = new QrCodeService();
        $payload = json_encode([
            'sku' => $this->sku,
            'name' => $this->name,
            'price' => (float)$this->price,
            'store' => $this->store->name ?? 'NusaMart',
            'url' => route('home') . '?search=' . urlencode($this->sku)
        ], JSON_UNESCAPED_SLASHES);

        return $qr->generateDataUri($payload, 200);
    }

    /**
     * Accessor: Generate SVG Barcode (Code 128)
     */
    public function getBarcodeSvgAttribute(): string
    {
        $barcode = new BarcodeService();
        return $barcode->generateSvg($this->sku, 200, 50);
    }

    /**
     * Accessor: Generate Base64 Data URI SVG Barcode
     */
    public function getBarcodeDataUriAttribute(): string
    {
        $barcode = new BarcodeService();
        return $barcode->generateDataUri($this->sku, 200, 50);
    }
}
