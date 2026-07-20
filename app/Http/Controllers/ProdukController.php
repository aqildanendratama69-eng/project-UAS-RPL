<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Persediaan;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with('kategori', 'persediaan');

        if ($request->filled('search')) {
            $search = '%' . $request->search . '%';
            $query->where(function ($builder) use ($search) {
                $builder->where('nama_barang', 'like', $search);
                if (Schema::hasColumn('barang', 'sku')) {
                    $builder->orWhere('sku', 'like', $search);
                }
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('kategori', function ($builder) use ($request) {
                $builder->where('nama_kategori', $request->category);
            });
        }

        $rawProducts = $query->get()->map(function ($item) {
            $stock = $item->persediaan->stok ?? 0;
            $minStock = $item->min_stok ?? 5;
            $status = $stock <= 0 ? 'Habis' : ($stock <= $minStock ? 'Hampir Habis' : 'Tersedia');

            return [
                'id' => $item->id_barang,
                'sku' => $item->sku,
                'name' => $item->nama_barang,
                'description' => $item->deskripsi,
                'category' => $item->kategori->nama_kategori ?? '-',
                'category_id' => $item->id_kategori,
                'price' => $item->harga,
                'buy_price' => $item->harga_beli,
                'min_stock' => $minStock,
                'stock' => $stock,
                'status' => $status,
                'photo' => $item->foto,
            ];
        });

        if ($request->filled('status')) {
            $statusFilter = $request->status;
            $rawProducts = $rawProducts->filter(fn ($product) => $statusFilter === '' || $product['status'] === $statusFilter);
        }

        $summary = [
            'total_produk' => $rawProducts->count(),
            'total_stok' => $rawProducts->sum('stock'),
            'stok_menipis' => $rawProducts->filter(fn ($product) => $product['stock'] > 0 && $product['stock'] <= $product['min_stock'])->count(),
            'stok_habis' => $rawProducts->filter(fn ($product) => $product['stock'] <= 0)->count(),
        ];

        $perPage = 8;
        $page = Paginator::resolveCurrentPage();
        $products = new LengthAwarePaginator(
            $rawProducts->forPage($page, $perPage)->values(),
            $rawProducts->count(),
            $perPage,
            $page,
            ['path' => Paginator::resolveCurrentPath(), 'query' => $request->query()]
        );

        $kategoris = Kategori::all();

        return view('products', compact('products', 'kategoris', 'summary'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'sku' => 'required|string|max:50|unique:barang,sku',
            'name' => 'required|string|max:100',
            'category' => 'required|string|max:100',
            'deskripsi' => 'nullable|string|max:500',
            'price' => 'required|integer|min:0',
            'harga_beli' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'min_stok' => 'required|integer|min:0',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $kategori = Kategori::firstOrCreate(['nama_kategori' => $request->category]);

        $foto = null;
        if ($request->hasFile('foto')) {
            $foto = time() . '_' . $request->foto->getClientOriginalName();
            $request->foto->move(public_path('uploads'), $foto);
        }

        $barang = Barang::create([
            'id_kategori' => $kategori->id_kategori,
            'sku' => $request->sku,
            'nama_barang' => $request->name,
            'deskripsi' => $request->deskripsi,
            'harga_beli' => $request->harga_beli,
            'harga' => $request->price,
            'min_stok' => $request->min_stok,
            'foto' => $foto,
        ]);

        Persediaan::create([
            'id_barang' => $barang->id_barang,
            'stok' => $request->stock,
        ]);

        return redirect('/products')
            ->with('success', 'Produk berhasil ditambahkan.')
            ->with('successAdded', [
                'sku' => $barang->sku,
                'name' => $barang->nama_barang,
                'category' => $kategori->nama_kategori,
                'stock' => $request->stock,
            ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'sku' => 'required|string|max:50|unique:barang,sku,' . $request->id . ',id_barang',
            'name' => 'required|string|max:100',
            'category' => 'required|string|max:100',
            'deskripsi' => 'nullable|string|max:500',
            'price' => 'required|integer|min:0',
            'harga_beli' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'min_stok' => 'required|integer|min:0',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $barang = Barang::findOrFail($request->id);
        $kategori = Kategori::firstOrCreate(['nama_kategori' => $request->category]);

        $data = [
            'id_kategori' => $kategori->id_kategori,
            'sku' => $request->sku,
            'nama_barang' => $request->name,
            'deskripsi' => $request->deskripsi,
            'harga_beli' => $request->harga_beli,
            'harga' => $request->price,
            'min_stok' => $request->min_stok,
        ];

        if ($request->hasFile('foto')) {
            $foto = time() . '_' . $request->foto->getClientOriginalName();
            $request->foto->move(public_path('uploads'), $foto);
            $data['foto'] = $foto;
        }

        $barang->update($data);

        Persediaan::updateOrCreate(
            ['id_barang' => $barang->id_barang],
            ['stok' => $request->stock]
        );

        return redirect('/products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Request $request)
    {
        $request->validate(['id' => 'required|integer']);

        $barang = Barang::findOrFail($request->id);
        Persediaan::where('id_barang', $barang->id_barang)->delete();
        $barang->delete();

        return redirect('/products')->with('success', 'Produk berhasil dihapus.');
    }
}
