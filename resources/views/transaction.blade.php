@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="rounded-[2rem] bg-white p-8 shadow-lg shadow-slate-200/40 border border-slate-200">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-3xl font-semibold text-slate-900">Struk Transaksi</h2>
                <p class="mt-2 text-slate-600">Periksa detail pesanan Anda sebelum konfirmasi.</p>
            </div>
            <span class="inline-flex rounded-full bg-sky-100 px-5 py-3 text-sm font-semibold text-sky-700">{{ $orderId }}</span>
        </div>
        @if(count($cart) === 0)
            <div class="mt-8 rounded-[1.75rem] bg-slate-50 p-8 text-center text-slate-700">
                <p class="text-lg font-semibold">Keranjang Anda masih kosong.</p>
                <p class="mt-2">Tambahkan produk terlebih dahulu di halaman produk.</p>
                <a href="{{ url('/products') }}" class="mt-6 inline-flex items-center rounded-full bg-sky-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-700">Lihat Produk</a>
            </div>
        @else
            <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_320px]">
                <div class="overflow-x-auto rounded-[1.75rem] border border-slate-200 bg-white">
                    <table class="min-w-full divide-y divide-slate-200 text-sm text-slate-800">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold uppercase tracking-[0.15em] text-slate-500">Produk</th>
                                <th class="px-4 py-3 text-center font-semibold uppercase tracking-[0.15em] text-slate-500">Qty</th>
                                <th class="px-4 py-3 text-right font-semibold uppercase tracking-[0.15em] text-slate-500">Harga</th>
                                <th class="px-4 py-3 text-right font-semibold uppercase tracking-[0.15em] text-slate-500">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach ($cart as $item)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-4">{{ $item['name'] }}</td>
                                    <td class="px-4 py-4 text-center">{{ $item['qty'] }}</td>
                                    <td class="px-4 py-4 text-right">Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                                    <td class="px-4 py-4 text-right font-semibold text-slate-900">Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="rounded-[1.75rem] bg-slate-50 p-6 border border-slate-200">
                    <div class="space-y-5">
                        <div class="rounded-[1.5rem] bg-white p-5 shadow-sm">
                            <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Tanggal Pesanan</p>
                            <p class="mt-2 text-slate-900 font-semibold">{{ $orderDate }}</p>
                        </div>
                        <div class="rounded-[1.5rem] bg-white p-5 shadow-sm">
                            <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Metode Pembayaran</p>
                            <p class="mt-2 text-slate-900 font-semibold">{{ $paymentMethod }}</p>
                        </div>
                        <div class="rounded-[1.5rem] bg-sky-600 p-5 text-white shadow-sm">
                            <p class="text-sm uppercase tracking-[0.2em] text-cyan-100">Total Bayar</p>
                            <p class="mt-3 text-4xl font-semibold">Rp {{ number_format($total, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    <div class="mt-6 space-y-3">
                        <form action="{{ url('/transaction/confirm') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full rounded-full bg-sky-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-700">Konfirmasi Pesanan</button>
                        </form>
                        <a href="{{ url('/cart') }}" class="block rounded-full border border-slate-300 bg-white px-5 py-3 text-center text-sm font-semibold text-slate-900 transition hover:bg-slate-100">Kembali ke Keranjang</a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
