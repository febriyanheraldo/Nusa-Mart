<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StoreController extends Controller
{
    /**
     * Menampilkan halaman pembuatan toko
     */
    public function create()
    {
        $userId = auth()->id();

        $store = Store::where('user_id', $userId)->first();

        // Jika sudah memiliki toko, langsung ke dashboard
        if ($store) {
            return redirect()->route('seller.dashboard');
        }

        return view('seller.toko.create');
    }

    /**
     * Menyimpan toko baru
     */
    public function store(Request $request)
    {
        $userId = auth()->id();

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $slug = Str::slug($request->name) . '-' . Str::random(4);

        Store::create([
            'user_id' => $userId,
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
            'status' => 'active',
        ]);

        return redirect()
            ->route('seller.dashboard')
            ->with('success', 'Toko Anda berhasil dibuat!');
    }

    /**
     * Dashboard Seller (Metrik Toko & Pesanan Masuk)
     */
    public function dashboard()
    {
        $store = auth()->user()->store;

        if (!$store) {
            return redirect()->route('seller.store.create')
                ->with('warning', 'Anda harus membuat toko terlebih dahulu!');
        }

        // Saldo siap ditarik (dari pesanan selesai)
        $walletBalance = Order::where('store_id', $store->id)
            ->where('status', 'delivered')
            ->sum('total_amount');

        // Pesanan perlu dikirim
        $needToShipCount = Order::where('store_id', $store->id)
            ->where('status', 'processing')
            ->count();

        // Dalam pengiriman
        $inTransitCount = Order::where('store_id', $store->id)
            ->where('status', 'shipped')
            ->count();

        // Total produk aktif
        $activeProductsCount = Product::where('store_id', $store->id)
            ->where('status', 'active')
            ->count();

        // Daftar pesanan masuk untuk toko ini
        $orders = Order::with('user')
            ->where('store_id', $store->id)
            ->latest()
            ->paginate(10);

        return view('seller.index', compact(
            'store',
            'walletBalance',
            'needToShipCount',
            'inTransitCount',
            'activeProductsCount',
            'orders'
        ));
    }

    /**
     * Seller Action: Input No. Resi Pengiriman
     */
    public function updateResi(Request $request, Order $order)
    {
        $store = auth()->user()->store;

        if ($order->store_id !== $store->id) {
            abort(403, 'Akses ditolak. Pesanan bukan milik toko Anda.');
        }

        $request->validate([
            'tracking_number' => 'required|string|max:100',
        ], [
            'tracking_number.required' => 'Nomor resi wajib diisi.',
        ]);

        $order->update([
            'tracking_number' => $request->tracking_number,
            'courier'         => $request->courier ?: ($order->courier ?: 'J&T Express'),
            'status'          => 'shipped',
        ]);

        return back()->with('success', "Resi pengiriman untuk order {$order->order_code} berhasil diperbarui!");
    }

    /**
     * Halaman Dompet Toko
     */
    public function dompet()
    {
        $store = auth()->user()->store;

        $walletBalance = Order::where('store_id', $store->id)
            ->where('status', 'delivered')
            ->sum('total_amount');

        $pendingEscrow = Order::where('store_id', $store->id)
            ->whereIn('status', ['processing', 'shipped'])
            ->sum('total_amount');

        $completedOrders = Order::with('user')
            ->where('store_id', $store->id)
            ->where('status', 'delivered')
            ->latest()
            ->get();

        return view('seller.dompet', compact('store', 'walletBalance', 'pendingEscrow', 'completedOrders'));
    }

    /**
     * Halaman Ulasan Pembeli
     */
    public function ulasan()
    {
        $store = auth()->user()->store;
        return view('seller.ulasan', compact('store'));
    }

    /**
     * Menampilkan pengaturan profil toko
     */
    public function edit()
    {
        $userId = auth()->id();
        $store = Store::where('user_id', $userId)->first();

        if (!$store) {
            abort(404, 'Toko Anda belum terdaftar.');
        }

        return view('seller.toko.edit', compact('store'));
    }

    /**
     * Memperbarui profil toko
     */
    public function update(Request $request)
    {
        $userId = auth()->id();
        $store = Store::where('user_id', $userId)->first();

        if (!$store) {
            abort(404, 'Toko Anda belum terdaftar.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $slug = Str::slug($request->name) . '-' . Str::random(4);

        $store->update([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
        ]);

        return redirect()
            ->route('seller.dashboard')
            ->with('success', 'Profil toko berhasil diperbarui!');
    }
}
