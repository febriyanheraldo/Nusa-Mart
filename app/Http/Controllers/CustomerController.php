<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    /**
     * Halaman Profil Pengguna
     */
    public function profil()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $orders = Order::with('store')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $pendingOrdersCount = $orders->whereIn('status', ['pending', 'processing', 'shipped'])->count();
        $completedOrdersCount = $orders->where('status', 'delivered')->count();

        return view('profil', compact('user', 'orders', 'pendingOrdersCount', 'completedOrdersCount'));
    }

    /**
     * Update Biodata Diri
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'nullable|string|max:20',
            'gender'  => 'nullable|in:male,female',
            'address' => 'nullable|string|max:500',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
        ]);

        $user->update([
            'name'    => $request->name,
            'phone'   => $request->phone,
            'gender'  => $request->gender,
            'address' => $request->address,
        ]);

        return back()->with('success', 'Biodata diri Anda berhasil disimpan!');
    }

    /**
     * Update Keamanan / Password Akun
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:6|confirmed',
        ], [
            'current_password.required' => 'Masukkan kata sandi saat ini.',
            'password.required'         => 'Masukkan kata sandi baru.',
            'password.min'              => 'Kata sandi minimal 6 karakter.',
            'password.confirmed'        => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Kata sandi saat ini tidak sesuai.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Kata sandi akun Anda berhasil diperbarui!');
    }

    /**
     * Halaman & Proses Lacak Pesanan
     */
    public function lacak(Request $request)
    {
        $query = trim((string) $request->input('q'));
        $order = null;

        if ($query !== '') {
            $cleaned = ltrim($query, '#');
            $order = Order::with(['user', 'store'])
                ->where('order_code', $query)
                ->orWhere('order_code', '#' . $cleaned)
                ->orWhere('order_code', $cleaned)
                ->orWhere('tracking_number', $query)
                ->first();
        }

        return view('lacak-pesanan', compact('order', 'query'));
    }

    /**
     * Checkout Pesanan Langsung (Beli Sekarang / Dari Keranjang)
     */
    public function checkout(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'address'    => 'nullable|string|max:500',
            'courier'    => 'nullable|string|max:100',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stock < $request->quantity) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Stok produk tidak mencukupi.'], 400);
            }
            return back()->with('error', 'Stok produk tidak mencukupi.');
        }

        // Tentukan user pembeli (jika login pakai auth, jika guest buatkan atau gunakan dummy)
        $user = Auth::user();
        if (!$user) {
            $user = User::where('role', 'customer')->first();
            if (!$user) {
                $user = User::first();
            }
        }

        $totalAmount = $product->price * $request->quantity;
        $orderCode = 'ORD-' . date('Ymd') . '-' . strtoupper(Str::random(4));
        $shippingAddress = $request->address ?: ($user->address ?: 'Jl. Pelajar Raya No. 10, Jakarta Selatan');
        $courier = $request->courier ?: 'J&T Express';

        $order = DB::transaction(function () use ($user, $product, $totalAmount, $orderCode, $shippingAddress, $courier, $request) {
            $ord = Order::create([
                'order_code'       => $orderCode,
                'user_id'          => $user->id,
                'store_id'         => $product->store_id,
                'total_amount'     => $totalAmount,
                'shipping_address' => $shippingAddress,
                'courier'          => $courier,
                'tracking_number'  => null,
                'status'           => 'pending',
            ]);

            // Kurangi stok produk
            $product->decrement('stock', $request->quantity);

            return $ord;
        });

        if ($request->wantsJson()) {
            return response()->json([
                'success'    => true,
                'message'    => 'Pesanan berhasil dibuat!',
                'order_code' => $order->order_code,
                'total'      => number_format($order->total_amount, 0, ',', '.'),
            ]);
        }

        return redirect()->route('lacak-pesanan', ['q' => $order->order_code])
            ->with('success', "Pesanan {$order->order_code} berhasil dibuat! Silakan pantau pengiriman Anda.");
    }
}
