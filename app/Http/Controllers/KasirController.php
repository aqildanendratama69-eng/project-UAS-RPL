<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Persediaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    public function index()
    {
        $barang = Barang::with(['kategori', 'persediaan'])->get();
        $cart = session('cart', []);
        $total = collect($cart)->sum(fn ($item) => $item['price'] * $item['qty']);

        return view('cart', compact('barang', 'cart', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate(['id' => 'required|integer']);

        $barang = Barang::with('persediaan')->findOrFail($request->id);
        $stok = $barang->persediaan->stok ?? 0;

        if ($stok <= 0) {
            return redirect('/cart')->with('error', 'Stok produk habis.');
        }

        $cart = session('cart', []);

        if (isset($cart[$request->id])) {
            if ($cart[$request->id]['qty'] < $stok) {
                $cart[$request->id]['qty']++;
            } else {
                return redirect('/cart')->with('error', 'Stok tidak mencukupi.');
            }
        } else {
            $cart[$request->id] = [
                'id' => $barang->id_barang,
                'name' => $barang->nama_barang,
                'price' => $barang->harga,
                'qty' => 1,
                'stok' => $stok,
            ];
        }

        session(['cart' => $cart]);

        return redirect('/cart')->with('success', 'Produk ditambahkan ke pesanan.');
    }

    public function remove(Request $request)
    {
        $cart = session('cart', []);

        if ($request->has('action') && $request->action === 'decrease' && isset($cart[$request->id])) {
            $cart[$request->id]['qty']--;
            if ($cart[$request->id]['qty'] <= 0) {
                unset($cart[$request->id]);
            }
        } else {
            unset($cart[$request->id]);
        }

        session(['cart' => $cart]);

        return redirect('/cart');
    }

    public function checkout(Request $request)
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect('/cart')->with('error', 'Keranjang masih kosong.');
        }

        $subtotal = collect($cart)->sum(fn ($item) => $item['price'] * $item['qty']);
        $tax = (int) round($subtotal * 0.11);
        $total = $subtotal + $tax;

        $request->validate([
            'payment_method' => 'required|in:cash,qris,transfer',
            'cash_received' => ['nullable', 'numeric', 'min:0'],
        ]);

        if ($request->payment_method === 'cash') {
            $request->validate([
                'cash_received' => ['required', 'numeric', 'min:' . $total],
            ]);
        }

        $paymentMethod = match ($request->payment_method) {
            'qris' => 'QRIS',
            'transfer' => 'Transfer / Debit',
            default => 'Cash',
        };

        $cashReceived = $request->input('cash_received', 0);
        $change = $request->payment_method === 'cash' ? max(0, $cashReceived - $total) : 0;
        $receipt = [];

        DB::transaction(function () use ($cart, &$receipt, $paymentMethod, $subtotal, $tax, $total, $cashReceived, $change) {
            $transaksi = Transaksi::create([
                'id_user' => 1,
                'tanggal_transaksi' => now(),
                'total_harga' => $total,
            ]);

            foreach ($cart as $item) {
                DetailTransaksi::create([
                    'id_transaksi' => $transaksi->id_transaksi,
                    'id_barang' => $item['id'],
                    'jumlah' => $item['qty'],
                    'harga' => $item['price'],
                    'subtotal' => $item['price'] * $item['qty'],
                ]);

                $persediaan = Persediaan::where('id_barang', $item['id'])->first();
                if ($persediaan) {
                    $persediaan->update(['stok' => max(0, $persediaan->stok - $item['qty'])]);
                }
            }

            $receipt = [
                'orderId' => $transaksi->id_transaksi,
                'orderDate' => now()->format('d M Y H:i'),
                'paymentMethod' => $paymentMethod,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'cashReceived' => $cashReceived,
                'change' => $change,
                'items' => collect($cart)->map(fn ($item) => [
                    'name' => $item['name'],
                    'qty' => $item['qty'],
                    'price' => $item['price'],
                    'subtotal' => $item['price'] * $item['qty'],
                ])->values()->all(),
            ];
        });

        session()->forget('cart');

        return redirect('/cart')
            ->with('success', 'Pembayaran berhasil!')
            ->with('receipt', $receipt);
    }
}
