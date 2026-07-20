<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Persediaan;
use Illuminate\Http\Request;

class PersediaanController extends Controller
{
    public function index()
    {
        $barang = Barang::with('kategori', 'persediaan')->get();

        $products = $barang->map(function ($item) {
            $stock = $item->persediaan->stok ?? 0;
            $minStock = $item->min_stok ?? 5;
            $status = $stock <= 0 ? 'Habis' : ($stock <= $minStock ? 'Hampir Habis' : 'Tersedia');

            return [
                'id' => $item->id_barang,
                'name' => $item->nama_barang,
                'category' => $item->kategori->nama_kategori ?? '-',
                'price' => $item->harga,
                'stock' => $stock,
                'status' => $status,
                'min_stock' => $minStock,
            ];
        });

        $summary = [
            'total_stok' => $products->sum('stock'),
            'stok_menipis' => $products->filter(fn ($p) => $p['stock'] > 0 && $p['stock'] <= $p['min_stock'])->count(),
            'stok_habis' => $products->filter(fn ($p) => $p['stock'] <= 0)->count(),
            'total_produk' => $products->count(),
        ];

        return view('inventory', compact('products', 'summary'));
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
