<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\Persediaan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahBarang = Barang::count();
        $jumlahTransaksi = Transaksi::count();
        $jumlahPelanggan = User::count();
        $totalPendapatan = Transaksi::sum('total_harga');
        $stokMenipis = Persediaan::where('stok', '>', 0)->where('stok', '<=', 10)->count();

        $summary = [
            'products' => $jumlahBarang,
            'orders' => $jumlahTransaksi,
            'customers' => $jumlahPelanggan,
            'revenue' => 'Rp ' . number_format($totalPendapatan, 0, ',', '.'),
            'revenue_raw' => $totalPendapatan,
            'low_stock' => $stokMenipis,
        ];

        $orders = Transaksi::with('user')
            ->orderBy('tanggal_transaksi', 'desc')
            ->limit(8)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id_transaksi,
                    'customer' => $item->user->name ?? 'Pelanggan',
                    'total' => 'Rp ' . number_format($item->total_harga, 0, ',', '.'),
                    'status' => 'Selesai',
                    'date' => $item->tanggal_transaksi,
                ];
            });

        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $chartLabels[] = $date->translatedFormat('d M');
            $chartData[] = (int) Transaksi::whereDate('tanggal_transaksi', $date)->sum('total_harga');
        }

        $topProducts = Barang::withCount('detailTransaksi')
            ->orderByDesc('detail_transaksi_count')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->nama_barang,
                    'sold' => $item->detail_transaksi_count,
                ];
            });

        $activities = collect();

        foreach ($orders->take(4) as $order) {
            $activities->push([
                'type' => 'transaction',
                'message' => 'Transaksi #' . $order['id'] . ' selesai — ' . $order['total'],
                'time' => $order['date'],
            ]);
        }

        $lowStockItems = Barang::with('persediaan')
            ->get()
            ->filter(fn ($b) => ($b->persediaan->stok ?? 0) > 0 && ($b->persediaan->stok ?? 0) <= 10)
            ->take(3);

        foreach ($lowStockItems as $item) {
            $activities->push([
                'type' => 'warning',
                'message' => 'Stok ' . $item->nama_barang . ' menipis (' . ($item->persediaan->stok ?? 0) . ' unit)',
                'time' => now(),
            ]);
        }

        return view('dashboard', compact(
            'summary',
            'orders',
            'chartLabels',
            'chartData',
            'topProducts',
            'activities'
        ));
    }
}
