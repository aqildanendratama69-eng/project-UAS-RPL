<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with('user', 'detail.barang')
            ->orderBy('tanggal_transaksi', 'desc');

        if ($request->filled('dari')) {
            $query->whereDate('tanggal_transaksi', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_transaksi', '<=', $request->sampai);
        }

        $transaksi = $query->get();

        $totalPendapatan = $transaksi->sum('total_harga');
        $totalTransaksi = $transaksi->count();

        return view('orders', compact('transaksi', 'totalPendapatan', 'totalTransaksi'));
    }
}
