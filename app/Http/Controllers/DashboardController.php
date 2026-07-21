<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\Persediaan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $dashboardData = $this->getPeriodData($request->query('period', 'daily'));
        $chartLabels = $dashboardData['chartLabels'];
        $chartData = $dashboardData['chartData'];

        $jumlahBarang = Barang::count();
        $jumlahPelanggan = User::count();
        $stokMenipis = Persediaan::where('stok', '>', 0)->where('stok', '<=', 10)->count();

        $summary = [
            'products' => $jumlahBarang,
            'orders' => $dashboardData['totalOrders'],
            'customers' => $jumlahPelanggan,
            'revenue' => 'Rp ' . number_format($dashboardData['totalRevenue'], 0, ',', '.'),
            'revenue_raw' => $dashboardData['totalRevenue'],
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
            'activities',
            'dashboardData'
        ));
    }

    public function data(Request $request)
    {
        $dashboardData = $this->getPeriodData($request->query('period', 'daily'));

        return response()->json($dashboardData);
    }

    protected function getPeriodData(string $period = 'daily'): array
    {
        $period = in_array($period, ['daily', 'weekly', 'monthly']) ? $period : 'daily';
        $labels = [];
        $data = [];
        $now = Carbon::now();

        if ($period === 'weekly') {
            $start = $now->copy()->subDays(6)->startOfDay();
            $end = $now->copy()->endOfDay();
            for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
                $labels[] = $date->translatedFormat('d M');
                $data[] = (int) Transaksi::whereDate('tanggal_transaksi', $date)->sum('total_harga');
            }
            $rangeLabel = $start->translatedFormat('d M Y') . ' - ' . $end->translatedFormat('d M Y');
        } elseif ($period === 'monthly') {
            $start = $now->copy()->startOfMonth();
            $end = $now->copy()->endOfMonth();
            for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
                $labels[] = $date->format('d');
                $data[] = (int) Transaksi::whereDate('tanggal_transaksi', $date)->sum('total_harga');
            }
            $rangeLabel = $start->translatedFormat('d M Y') . ' - ' . $end->translatedFormat('d M Y');
        } else {
            $start = $now->copy()->startOfDay();
            $end = $now->copy()->endOfDay();
            for ($hour = 0; $hour < 24; $hour++) {
                $labels[] = str_pad($hour, 2, '0', STR_PAD_LEFT) . ':00';
                $data[] = (int) Transaksi::whereDate('tanggal_transaksi', $now)
                    ->whereRaw('HOUR(tanggal_transaksi) = ?', [$hour])
                    ->sum('total_harga');
            }
            $rangeLabel = $start->translatedFormat('d M Y');
        }

        $totalOrders = Transaksi::whereBetween('tanggal_transaksi', [$start, $end])->count();
        $totalRevenue = Transaksi::whereBetween('tanggal_transaksi', [$start, $end])->sum('total_harga');

        return [
            'period' => $period,
            'period_label' => match ($period) {
                'weekly' => 'Mingguan',
                'monthly' => 'Bulanan',
                default => 'Harian',
            },
            'date_range_label' => $rangeLabel,
            'totalOrders' => $totalOrders,
            'totalRevenue' => $totalRevenue,
            'formattedRevenue' => 'Rp ' . number_format($totalRevenue, 0, ',', '.'),
            'chartLabels' => $labels,
            'chartData' => $data,
        ];
    }
}
