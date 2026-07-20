<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::with('kategori')->latest()->get();

        return view('produk.index', compact('barang'));
    }

    public function create()
    {
        $kategori = Kategori::all();

        return view('produk.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'id_kategori' => 'required',
            'harga' => 'required|numeric',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $foto = null;

        if ($request->hasFile('foto')) {

            $foto = time().'.'.$request->foto->extension();

            $request->foto->move(public_path('uploads'), $foto);
        }

        Barang::create([
            'nama_barang' => $request->nama_barang,
            'id_kategori' => $request->id_kategori,
            'harga' => $request->harga,
            'foto' => $foto,
        ]);

        return redirect()->route('produk.index')
            ->with('success','Produk berhasil ditambahkan');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);

        $kategori = Kategori::all();

        return view('produk.edit', compact('barang','kategori'));
    }

    public function update(Request $request,$id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            'nama_barang'=>'required',
            'id_kategori'=>'required',
            'harga'=>'required|numeric',
        ]);

        $data = [
            'nama_barang'=>$request->nama_barang,
            'id_kategori'=>$request->id_kategori,
            'harga'=>$request->harga,
        ];

        if($request->hasFile('foto')){

            $foto = time().'.'.$request->foto->extension();

            $request->foto->move(public_path('uploads'),$foto);

            $data['foto']=$foto;
        }

        $barang->update($data);

        return redirect()->route('produk.index')
            ->with('success','Produk berhasil diperbarui');
    }

    public function destroy($id)
    {
        Barang::destroy($id);

        return redirect()->route('produk.index')
            ->with('success','Produk berhasil dihapus');
    }
}