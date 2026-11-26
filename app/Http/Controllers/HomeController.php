<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class HomeController extends Controller
{
    /**
     * Beranda Utama
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search'));
        $category = trim((string) $request->input('category'));

        $query = Product::with('store')
            ->where('status', 'active')
            ->where('stock', '>', 0);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($category !== '') {
            $query->where('category', $category);
        }

        $allActiveProducts = $query->latest()->get();

        // Flash sale products: produk diskon
        $flashSaleProducts = $allActiveProducts->take(6)->map(function ($p, $idx) {
            $discounts = [50, 30, 45, 20, 35, 25];
            $discount = $discounts[$idx % count($discounts)];
            $p->discount = $discount;
            $p->original_price = $p->price * (100 / (100 - $discount));
            $p->location = $p->store->name ?? 'Indonesia';
            $p->rating = number_format(4.7 + (($idx % 3) * 0.1), 1);
            $p->sold = (12 + ($idx * 17)) . ' terjual';
            $p->icon = match ($p->category) {
                'Elektronik & Audio' => '🎧',
                'Gadget & Wearable'  => '⌚',
                'Aksesoris Komputer' => '🖱️',
                'Pakaian & Fashion'  => '👕',
                default              => '📦',
            };
            return $p;
        });

        // Rekomendasi produk
        $recommendations = $allActiveProducts->skip(2)->take(12)->map(function ($p, $idx) {
            $p->location = $p->store->name ?? 'Indonesia';
            $p->rating = number_format(4.8 + (($idx % 2) * 0.1), 1);
            $p->sold = (20 + ($idx * 31));
            $p->icon = match ($p->category) {
                'Elektronik & Audio' => '📱',
                'Gadget & Wearable'  => '⌚',
                'Aksesoris Komputer' => '💻',
                'Pakaian & Fashion'  => '👔',
                default              => '🛍️',
            };
            return $p;
        });

        return view('home', compact('flashSaleProducts', 'recommendations', 'search', 'category'));
    }

    /**
     * Halaman Flash Sale
     */
    public function flashSale(Request $request)
    {
        $products = Product::with('store')
            ->where('status', 'active')
            ->where('stock', '>', 0)
            ->latest()
            ->take(12)
            ->get()
            ->map(function ($p, $idx) {
                $discounts = [50, 40, 60, 35, 45, 70, 30, 55];
                $p->discount = $discounts[$idx % count($discounts)];
                $p->original_price = $p->price * (100 / (100 - $p->discount));
                $p->percent_sold = 30 + (($idx * 13) % 65);
                $p->icon = match ($p->category) {
                    'Elektronik & Audio' => '🎧',
                    'Gadget & Wearable'  => '⌚',
                    'Aksesoris Komputer' => '⌨️',
                    'Pakaian & Fashion'  => '🎒',
                    default              => '🛍️',
                };
                return $p;
            });

        return view('flash-sale', compact('products'));
    }

    /**
     * Halaman Gratis Ongkir
     */
    public function gratisOngkir(Request $request)
    {
        $products = Product::with('store')
            ->where('status', 'active')
            ->where('stock', '>', 0)
            ->latest()
            ->take(12)
            ->get()
            ->map(function ($p, $idx) {
                $p->location = $p->store->name ?? 'Indonesia';
                $p->rating = number_format(4.8 + (($idx % 2) * 0.1), 1);
                $p->sold = (50 + ($idx * 27));
                $p->icon = match ($p->category) {
                    'Elektronik & Audio' => '🎧',
                    'Gadget & Wearable'  => '📱',
                    'Aksesoris Komputer' => '💻',
                    'Pakaian & Fashion'  => '👔',
                    default              => '📦',
                };
                return $p;
            });

        return view('gratis-ongkir', compact('products'));
    }

    /**
     * Halaman Kategori Produk
     */
    public function kategori(Request $request)
    {
        $category = trim((string) $request->input('cat'));

        $query = Product::with('store')
            ->where('status', 'active')
            ->where('stock', '>', 0);

        if ($category !== '') {
            $query->where('category', $category);
        }

        $products = $query->latest()->take(12)->get()->map(function ($p, $idx) {
            $p->location = $p->store->name ?? 'Indonesia';
            $p->rating = number_format(4.8 + (($idx % 2) * 0.1), 1);
            $p->sold = (15 + ($idx * 19));
            $p->icon = match ($p->category) {
                'Elektronik & Audio' => '📱',
                'Gadget & Wearable'  => '⌚',
                'Aksesoris Komputer' => '💻',
                'Pakaian & Fashion'  => '👔',
                default              => '🛍️',
            };
            return $p;
        });

        return view('kategori', compact('products', 'category'));
    }
}
