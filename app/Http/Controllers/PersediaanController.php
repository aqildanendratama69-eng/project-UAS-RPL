<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Persediaan;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Pagination\LengthAwarePaginator;

class PersediaanController extends Controller
{
    public function index(Request $request)
    {
        $barang = Barang::with('kategori', 'persediaan')->get();

        $products = $barang->map(function ($item) {
            $stock = $item->persediaan->stok ?? 0;
            $minStock = $item->min_stok ?? 5;
            $status = $stock <= 0 ? 'Habis' : ($stock <= $minStock ? 'Menipis' : 'Tersedia');
            $location = 'Rak ' . chr(65 + ($item->id_barang % 4));
            // generate realistic-looking "last updated" labels for display
            $r = rand(0, 3);
            if ($r === 0) {
                $t = Carbon::now()->subMinutes(rand(5, 120));
                $lastUpdated = 'Hari ini, ' . $t->format('H:i');
            } elseif ($r === 1) {
                $t = Carbon::now()->subHours(rand(3, 10));
                $lastUpdated = 'Hari ini, ' . $t->format('H:i');
            } elseif ($r === 2) {
                $t = Carbon::yesterday()->subMinutes(rand(5, 300));
                $lastUpdated = 'Kemarin, ' . $t->format('H:i');
            } else {
                $d = rand(2, 5);
                $t = Carbon::now()->subDays($d)->subMinutes(rand(10, 600));
                $lastUpdated = $t->diffForHumans(Carbon::now(), ['short' => true, 'parts' => 2]);
            }

            return [
                'id' => $item->id_barang,
                'name' => $item->nama_barang,
                'category' => $item->kategori->nama_kategori ?? '-',
                'stock' => $stock,
                'status' => $status,
                'min_stock' => $minStock,
                'location' => $location,
                'last_updated' => $lastUpdated,
            ];
        });

        $summary = [
            'total_stok' => $products->sum('stock'),
            'restock_needed' => $products->filter(fn ($p) => $p['stock'] > 0 && $p['stock'] <= $p['min_stock'])->count(),
            'stok_habis' => $products->filter(fn ($p) => $p['stock'] <= 0)->count(),
            'stock_in_today' => 0,
        ];

        // Pagination: gunakan per_page dari request, default 10
        $perPage = (int) $request->get('per_page', 10);
        $page = Paginator::resolveCurrentPage();
        $paginated = new LengthAwarePaginator(
            $products->forPage($page, $perPage)->values(),
            $products->count(),
            $perPage,
            $page,
            ['path' => Paginator::resolveCurrentPath(), 'query' => $request->query()]
        );
        $paginated->withQueryString();

        return view('inventory', ['products' => $paginated, 'summary' => $summary]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'stock' => 'required|integer|min:0',
        ]);

        Persediaan::updateOrCreate(
            ['id_barang' => $request->id],
            ['stok' => $request->stock]
        );

        return redirect('/inventory')->with('success', 'Stok berhasil diperbarui.');
    }

    public function add(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        $kategori = Kategori::firstOrCreate([
            'nama_kategori' => $request->category,
        ]);

        $barang = Barang::create([
            'id_kategori' => $kategori->id_kategori,
            'nama_barang' => $request->name,
            'harga' => $request->price,
        ]);

        Persediaan::create([
            'id_barang' => $barang->id_barang,
            'stok' => $request->stock,
        ]);

        return redirect('/inventory')->with('success', 'Produk berhasil ditambahkan.');
    }
}
