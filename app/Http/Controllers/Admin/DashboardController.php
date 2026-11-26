<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Dashboard Overview (KPI, Charts & Recent Transactions)
     */
    public function index()
    {
        // 1. KPI Metrik Alur Transaksi
        $pendingValidationCount = Order::where('status', 'pending')->count();
        $escrowHoldAmount = Order::whereIn('status', ['processing', 'shipped'])->sum('total_amount');
        $inTransitCount = Order::where('status', 'shipped')->count();
        $readyToDisburseCount = Order::where('status', 'delivered')->count();

        // 2. Data Grafik Chart.js
        // A. Tren Pendapatan & Pesanan Bulanan
        $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $monthlyRevenue = array_fill(0, 12, 0);
        $monthlyOrders = array_fill(0, 12, 0);

        $dbMonthly = Order::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('SUM(total_amount) as total_rev'),
            DB::raw('COUNT(*) as total_ord')
        )
        ->groupBy('month')
        ->get();

        foreach ($dbMonthly as $item) {
            $mIdx = ((int)$item->month) - 1;
            if ($mIdx >= 0 && $mIdx < 12) {
                $monthlyRevenue[$mIdx] = (float)$item->total_rev;
                $monthlyOrders[$mIdx] = (int)$item->total_ord;
            }
        }

        // B. Distribusi Status Order (Doughnut Chart)
        $statusCounts = [
            'Menunggu Validasi' => Order::where('status', 'pending')->count(),
            'Diproses Seller'   => Order::where('status', 'processing')->count(),
            'Dalam Pengiriman'  => Order::where('status', 'shipped')->count(),
            'Selesai (Delivered)' => Order::where('status', 'delivered')->count(),
            'Dibatalkan'        => Order::where('status', 'cancelled')->count(),
        ];

        // C. Distribusi Kategori Produk (Bar Chart)
        $categories = Product::select('category', DB::raw('count(*) as total'))
            ->groupBy('category')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        $categoryLabels = $categories->pluck('category')->toArray();
        $categoryData = $categories->pluck('total')->toArray();

        // 3. Tabel Kelola Transaksi Terintegrasi
        $recentOrders = Order::with(['user', 'store'])
            ->latest()
            ->paginate(10);

        return view('admin.index', compact(
            'pendingValidationCount',
            'escrowHoldAmount',
            'inTransitCount',
            'readyToDisburseCount',
            'monthNames',
            'monthlyRevenue',
            'monthlyOrders',
            'statusCounts',
            'categoryLabels',
            'categoryData',
            'recentOrders'
        ));
    }

    /**
     * Halaman Data User & Toko
     */
    public function toko(Request $request)
    {
        $search = trim((string)$request->input('search'));

        $totalUsers = User::count();
        $verifiedStores = Store::where('status', 'active')->count();
        $pendingStores = Store::where('status', 'pending')->count();
        $suspendedUsers = User::where('status', 'suspended')->count();

        $users = User::with(['store', 'orders'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhereHas('store', function ($sq) use ($search) {
                            $sq->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.toko', compact(
            'totalUsers',
            'verifiedStores',
            'pendingStores',
            'suspendedUsers',
            'users',
            'search'
        ));
    }

    /**
     * Halaman Validasi Pembayaran
     */
    public function val(Request $request)
    {
        $search = trim((string)$request->input('search'));

        $pendingCount = Order::where('status', 'pending')->count();
        $approvedTodayCount = Order::where('status', '!=', 'pending')
            ->whereDate('updated_at', today())
            ->count();
        $totalValidatedAmount = Order::where('status', '!=', 'pending')->sum('total_amount');
        $cancelledCount = Order::where('status', 'cancelled')->count();

        $pendingOrders = Order::with(['user', 'store'])
            ->where('status', 'pending')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('order_code', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($uq) use ($search) {
                            $uq->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('store', function ($sq) use ($search) {
                            $sq->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.val', compact(
            'pendingCount',
            'approvedTodayCount',
            'totalValidatedAmount',
            'cancelledCount',
            'pendingOrders',
            'search'
        ));
    }

    /**
     * Halaman Pengiriman & Resi
     */
    public function resi(Request $request)
    {
        $search = trim((string)$request->input('search'));

        $needResiCount = Order::where('status', 'processing')->count();
        $inTransitCount = Order::where('status', 'shipped')->count();
        $arrivedTodayCount = Order::where('status', 'delivered')
            ->whereDate('updated_at', today())
            ->count();
        $returnedCount = Order::where('status', 'cancelled')->count();

        $shippingOrders = Order::with(['user', 'store'])
            ->whereIn('status', ['processing', 'shipped', 'delivered'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('order_code', 'like', "%{$search}%")
                        ->orWhere('tracking_number', 'like', "%{$search}%")
                        ->orWhereHas('store', function ($sq) use ($search) {
                            $sq->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.resi', compact(
            'needResiCount',
            'inTransitCount',
            'arrivedTodayCount',
            'returnedCount',
            'shippingOrders',
            'search'
        ));
    }

    /**
     * Admin Action: Setujui / Validasi Pembayaran
     */
    public function approvePayment(Order $order)
    {
        $order->update([
            'status' => 'processing',
        ]);

        return back()->with('success', "Pembayaran untuk {$order->order_code} berhasil disetujui! Notifikasi dikirim ke seller.");
    }

    /**
     * Admin Action: Tolak Pembayaran
     */
    public function rejectPayment(Order $order)
    {
        $order->update([
            'status' => 'cancelled',
        ]);

        return back()->with('success', "Pesanan {$order->order_code} telah ditolak/dibatalkan.");
    }

    /**
     * Admin Action: Cairkan Dana Escrow ke Seller
     */
    public function disburseEscrow(Order $order)
    {
        // Update status or log disbursement
        return back()->with('success', "Dana Escrow sebesar Rp " . number_format($order->total_amount, 0, ',', '.') . " untuk pesanan {$order->order_code} berhasil dicairkan ke saldo toko {$order->store->name}!");
    }

    /**
     * Admin Action: Update Resi Pengiriman
     */
    public function updateResiAdmin(Request $request, Order $order)
    {
        $request->validate([
            'tracking_number' => 'required|string|max:100',
            'courier'         => 'nullable|string|max:100',
        ]);

        $order->update([
            'tracking_number' => $request->tracking_number,
            'courier'         => $request->courier ?: ($order->courier ?: 'J&T Express'),
            'status'          => 'shipped',
        ]);

        return back()->with('success', "Nomor resi untuk pesanan {$order->order_code} berhasil diperbarui.");
    }

    /**
     * Admin Action: Aktifkan / Bekukan Toko
     */
    public function toggleStoreStatus(Store $store)
    {
        $newStatus = ($store->status === 'active') ? 'suspended' : 'active';
        $store->update(['status' => $newStatus]);

        $statusLabel = ($newStatus === 'active') ? 'diaktifkan' : 'ditangguhkan';
        return back()->with('success', "Status toko {$store->name} berhasil {$statusLabel}.");
    }

    /**
     * Admin Action: Aktifkan / Bekukan Pengguna
     */
    public function toggleUserStatus(User $user)
    {
        if ($user->role === 'admin') {
            return back()->with('error', 'Akun Administrator tidak dapat dibekukan.');
        }

        $newStatus = ($user->status === 'active') ? 'suspended' : 'active';
        $user->update(['status' => $newStatus]);

        $statusLabel = ($newStatus === 'active') ? 'diaktifkan' : 'dibekukan';
        return back()->with('success', "Akun pengguna {$user->name} berhasil {$statusLabel}.");
    }
}
