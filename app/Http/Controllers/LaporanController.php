<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $categories = Kategori::orderBy('nama_kategori', 'asc')->get();
        $period = $request->query('rekap', 'harian');
        $periodLabels = [
            'harian' => 'Harian',
            'mingguan' => 'Mingguan',
            'bulanan' => 'Bulanan',
            'tahunan' => 'Tahunan',
        ];
        $periodLabel = $periodLabels[$period] ?? 'Harian';

        $query = Transaksi::with('user', 'detail.barang.kategori')
            ->orderBy('tanggal_transaksi', 'desc');

        if ($request->filled('dari')) {
            $query->whereDate('tanggal_transaksi', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_transaksi', '<=', $request->sampai);
        }

        if (! $request->filled('dari') && ! $request->filled('sampai')) {
            $today = Carbon::today();
            switch ($period) {
                case 'mingguan':
                    $query->whereBetween('tanggal_transaksi', [now()->startOfWeek(), now()->endOfWeek()]);
                    break;
                case 'bulanan':
                    $query->whereMonth('tanggal_transaksi', now()->month)
                          ->whereYear('tanggal_transaksi', now()->year);
                    break;
                case 'tahunan':
                    $query->whereYear('tanggal_transaksi', now()->year);
                    break;
                case 'harian':
                default:
                    $query->whereDate('tanggal_transaksi', $today);
                    break;
            }
        }

        if ($request->filled('kategori')) {
            $query->whereHas('detail.barang', function ($builder) use ($request) {
                $builder->whereHas('kategori', function ($builder) use ($request) {
                    $builder->where('id_kategori', $request->kategori);
                });
            });
        }

        $transaksi = $query->get();

        $totalPendapatan = $transaksi->sum('total_harga');
        $totalTransaksi = $transaksi->count();
        $totalItemTerjual = $transaksi->sum(function ($trx) {
            return $trx->detail->sum('jumlah');
        });
        $averageTransaction = $totalTransaksi > 0 ? round($totalPendapatan / $totalTransaksi) : 0;

        $topProductData = $transaksi->flatMap(function ($trx) {
            return $trx->detail->map(function ($detail) {
                return [
                    'name' => $detail->barang->nama_barang ?? 'Produk Tidak Diketahui',
                    'qty' => $detail->jumlah,
                ];
            });
        })->groupBy('name')->map(function ($items, $name) {
            return [
                'name' => $name,
                'qty' => $items->sum('qty'),
            ];
        })->sortByDesc('qty')->values()->first();

        $topProductName = $topProductData['name'] ?? 'Tidak ada data';
        $topProductQty = $topProductData['qty'] ?? 0;

        if ($request->filled('dari') || $request->filled('sampai')) {
            $fromDate = $request->filled('dari') ? Carbon::parse($request->dari)->locale('id')->translatedFormat('d F Y') : 'Awal';
            $toDate = $request->filled('sampai') ? Carbon::parse($request->sampai)->locale('id')->translatedFormat('d F Y') : Carbon::now()->locale('id')->translatedFormat('d F Y');
            $periodTitle = "Laporan Penjualan {$periodLabel} - {$fromDate} s.d. {$toDate}";
        } else {
            $now = Carbon::now()->locale('id');
            $periodTitle = match ($period) {
                'mingguan' => 'Laporan Penjualan Mingguan - ' . $now->startOfWeek()->translatedFormat('d F') . ' s.d. ' . $now->endOfWeek()->translatedFormat('d F Y'),
                'bulanan' => 'Laporan Penjualan Bulanan - ' . $now->translatedFormat('F Y'),
                'tahunan' => 'Laporan Penjualan Tahunan - ' . $now->format('Y'),
                default => 'Laporan Penjualan Harian - ' . $now->translatedFormat('d F Y'),
            };
        }

        return view('orders', compact(
            'transaksi',
            'totalPendapatan',
            'totalTransaksi',
            'totalItemTerjual',
            'averageTransaction',
            'topProductName',
            'topProductQty',
            'categories',
            'period',
            'periodLabel',
            'periodTitle'
        ));
    }
}
