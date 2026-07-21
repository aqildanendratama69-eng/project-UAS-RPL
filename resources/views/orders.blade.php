@extends('layouts.app')

@section('title', 'Laporan')
@section('subtitle', 'Laporan penjualan dan transaksi toko')

@section('header-action')
<button onclick="window.print()" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-blue-600/20 transition hover:bg-blue-700 print:hidden">
    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
    Cetak Laporan
</button>
@endsection

@push('styles')
<style>
@media print {
    body {
        background: #fff;
        color: #111;
    }
    aside,
    header,
    .print-hidden,
    .print\:hidden {
        display: none !important;
    }
    main {
        margin: 0 !important;
        padding: 0 !important;
    }
    table {
        page-break-inside: avoid;
    }
}
</style>
@endpush

@section('content')
<div class="space-y-6 print:space-y-4">

    {{-- Print Header --}}
    <div class="hidden print:block text-center mb-6">
        <h1 class="text-2xl font-bold">{{ $periodTitle }}</h1>
        <p class="text-sm text-gray-600">Admin Toko Kelontong Sepakat</p>
        <p class="text-xs text-gray-500">{{ now()->format('d F Y') }}</p>
    </div>

    {{-- Rekap Tabs --}}
    <div class="mb-6 flex flex-wrap items-center gap-3 print:hidden">
        @php
            $tabs = [
                'harian' => 'Harian',
                'mingguan' => 'Mingguan',
                'bulanan' => 'Bulanan',
                'tahunan' => 'Tahunan',
            ];
            $currentPeriod = request('rekap', 'harian');
        @endphp
        @foreach ($tabs as $key => $label)
            <a href="{{ route('orders', array_merge(request()->except(['page', 'rekap']), ['rekap' => $key])) }}" class="rounded-full px-4 py-2 text-sm font-semibold transition {{ $currentPeriod === $key ? 'bg-blue-600 text-white shadow-sm' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- Filters --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm print:hidden">
            <form method="GET" action="{{ route('orders') }}" class="grid gap-4 lg:grid-cols-4 lg:items-end">
                <input type="hidden" name="rekap" value="{{ request('rekap', 'harian') }}">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Dari Tanggal</label>
                    <input type="date" name="dari" value="{{ request('dari') }}" class="rounded-xl border border-gray-200 px-4 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 w-full">
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Sampai Tanggal</label>
                    <input type="date" name="sampai" value="{{ request('sampai') }}" class="rounded-xl border border-gray-200 px-4 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 w-full">
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Kategori</label>
                    <select name="kategori" class="rounded-xl border border-gray-200 px-4 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 w-full">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id_kategori }}" {{ request('kategori') == $category->id_kategori ? 'selected' : '' }}>{{ $category->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-3 flex-wrap">
                    <button type="submit" class="rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Filter</button>
                    <a href="{{ route('orders', ['rekap' => request('rekap', 'harian')]) }}" class="rounded-xl border border-gray-200 px-6 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">Reset</a>
                </div>
    </div>

    {{-- Summary --}}
    <div class="grid gap-5 xl:grid-cols-4">
        <div class="rounded-3xl bg-blue-600 p-6 shadow-md shadow-blue-600/20 text-white">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-blue-100">Total Pendapatan</p>
                    <p class="mt-3 text-3xl font-bold">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/20 text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="mt-5 text-sm text-blue-100/80">Kumulatif pendapatan penjualan berdasarkan rekap.</p>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-gray-500">Total Transaksi</p>
                    <p class="mt-3 text-3xl font-bold text-gray-900">{{ number_format($totalTransaksi) }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m0 6H7a2 2 0 01-2-2V5a2 2 0 012-2h5a2 2 0 012 2v4m0 0V5m0 4H9"/></svg>
                </div>
            </div>
            <p class="mt-5 text-sm text-gray-500">Jumlah transaksi yang termasuk pada periode rekap.</p>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-gray-500">Produk Terlaris</p>
                    <p class="mt-3 text-3xl font-bold text-gray-900">{{ $topProductName }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-50 text-orange-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18v4H3V3zm4 8h10v10H7V11z"/></svg>
                </div>
            </div>
            <p class="mt-5 text-sm text-gray-500">Item dengan total jumlah terjual terbanyak.</p>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-gray-500">Rata-rata Transaksi</p>
                    <p class="mt-3 text-3xl font-bold text-gray-900">Rp {{ number_format($averageTransaction, 0, ',', '.') }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-50 text-sky-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/></svg>
                </div>
            </div>
            <p class="mt-5 text-sm text-gray-500">Rata-rata nilai transaksi untuk periode rekap.</p>
        </div>
    </div>

    {{-- Print Report Preview --}}
    <div class="hidden print:block">
        <div class="mx-auto mt-10 max-w-5xl rounded-[2rem] border border-slate-200 bg-white p-8 shadow-lg">
            <div class="flex flex-col gap-4">
                <div class="flex flex-col gap-2 text-center">
                    <p class="text-sm uppercase tracking-[0.3em] text-slate-500">Laporan Penjualan Admin</p>
                    <h1 class="text-3xl font-bold text-slate-900">Admin Toko Kelontong Sepakat</h1>
                    <p class="text-sm text-slate-500">Laporan penjualan lengkap untuk periode yang dipilih.</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                        <p class="text-xs uppercase tracking-[0.3em] text-slate-500">Periode</p>
                        <p class="mt-2 text-sm font-semibold text-slate-900">
                            {{ request('dari') ? 
                                \Carbon\Carbon::parse(request('dari'))->format('d M Y') : 'Awal' }}
                            -
                            {{ request('sampai') ? 
                                \Carbon\Carbon::parse(request('sampai'))->format('d M Y') : 'Sekarang' }}
                        </p>
                    </div>
                    <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                        <p class="text-xs uppercase tracking-[0.3em] text-slate-500">Total Pendapatan</p>
                        <p class="mt-2 text-sm font-semibold text-slate-900">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                    </div>
                    <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                        <p class="text-xs uppercase tracking-[0.3em] text-slate-500">Total Transaksi</p>
                        <p class="mt-2 text-sm font-semibold text-slate-900">{{ number_format($totalTransaksi) }}</p>
                    </div>
                </div>

                <div class="mt-8 overflow-hidden rounded-3xl border border-slate-200">
                    <table class="min-w-full text-sm text-slate-700">
                        <thead class="bg-slate-100 text-left text-xs uppercase tracking-[0.25em] text-slate-500">
                            <tr>
                                <th class="px-4 py-4">No</th>
                                <th class="px-4 py-4">ID Transaksi</th>
                                <th class="px-4 py-4">Tanggal</th>
                                <th class="px-4 py-4">Pelanggan</th>
                                <th class="px-4 py-4 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @foreach ($transaksi as $index => $trx)
                                <tr>
                                    <td class="px-4 py-4 text-slate-600">{{ $index + 1 }}</td>
                                    <td class="px-4 py-4 font-medium text-slate-900">#{{ $trx->id_transaksi }}</td>
                                    <td class="px-4 py-4 text-slate-600">{{ \Carbon\Carbon::parse($trx->tanggal_transaksi)->format('d M Y H:i') }}</td>
                                    <td class="px-4 py-4 text-slate-600">{{ $trx->user->name ?? 'Pelanggan' }}</td>
                                    <td class="px-4 py-4 text-right font-semibold text-slate-900">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-8 grid gap-4 sm:grid-cols-3">
                    <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                        <p class="text-xs uppercase tracking-[0.3em] text-slate-500">Item Terjual</p>
                        <p class="mt-2 text-sm font-semibold text-slate-900">{{ number_format($totalItemTerjual) }}</p>
                    </div>
                    <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                        <p class="text-xs uppercase tracking-[0.3em] text-slate-500">Total Transaksi</p>
                        <p class="mt-2 text-sm font-semibold text-slate-900">{{ number_format($totalTransaksi) }}</p>
                    </div>
                    <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                        <p class="text-xs uppercase tracking-[0.3em] text-slate-500">Total Pendapatan</p>
                        <p class="mt-2 text-sm font-semibold text-slate-900">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(session('receipt'))
        @php $receipt = session('receipt'); @endphp
        <div id="receiptModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
            <div class="w-full max-w-3xl overflow-hidden rounded-[2rem] bg-white shadow-2xl">
                <div class="flex items-start justify-between border-b border-slate-200 px-6 py-5">
                    <div>
                        <p class="text-sm uppercase tracking-[0.25em] text-slate-500">Pembayaran Berhasil</p>
                        <h2 class="mt-2 text-2xl font-semibold text-slate-900">Struk Pembayaran</h2>
                    </div>
                    <button type="button" onclick="closeReceiptModal()" class="rounded-full p-2 text-slate-500 transition hover:bg-slate-100 hover:text-slate-800">
                        <span class="text-2xl">×</span>
                    </button>
                </div>
                <div class="space-y-6 px-6 py-6">
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                            <p class="text-xs uppercase tracking-[0.25em] text-slate-500">No. Order</p>
                            <p class="mt-2 font-semibold text-slate-900">#{{ $receipt['orderId'] }}</p>
                        </div>
                        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                            <p class="text-xs uppercase tracking-[0.25em] text-slate-500">Tanggal</p>
                            <p class="mt-2 font-semibold text-slate-900">{{ $receipt['orderDate'] }}</p>
                        </div>
                        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                            <p class="text-xs uppercase tracking-[0.25em] text-slate-500">Metode</p>
                            <p class="mt-2 font-semibold text-slate-900">{{ $receipt['paymentMethod'] }}</p>
                        </div>
                    </div>

                    <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
                        <div class="flex items-center gap-4">
                            <div class="flex h-12 w-12 items-center justify-center rounded-3xl bg-emerald-100 text-emerald-600">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <p class="text-sm uppercase tracking-[0.25em] text-slate-500">Total Pembayaran</p>
                                <p class="mt-2 text-3xl font-semibold text-slate-900">Rp {{ number_format($receipt['total'], 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-3xl border border-slate-200">
                        <table class="w-full text-sm text-slate-700">
                            <thead class="bg-slate-100 text-left text-xs uppercase tracking-[0.25em] text-slate-500">
                                <tr>
                                    <th class="px-4 py-3">Produk</th>
                                    <th class="px-4 py-3 text-center">Qty</th>
                                    <th class="px-4 py-3 text-right">Harga</th>
                                    <th class="px-4 py-3 text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 bg-white">
                                @foreach($receipt['items'] as $item)
                                    <tr>
                                        <td class="px-4 py-3">{{ $item['name'] }}</td>
                                        <td class="px-4 py-3 text-center">{{ $item['qty'] }}</td>
                                        <td class="px-4 py-3 text-right">Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                                        <td class="px-4 py-3 text-right">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-slate-50 text-sm font-semibold text-slate-900">
                                <tr>
                                    <td colspan="3" class="px-4 py-3 text-right">Subtotal</td>
                                    <td class="px-4 py-3 text-right">Rp {{ number_format($receipt['subtotal'], 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="px-4 py-3 text-right">Pajak (11%)</td>
                                    <td class="px-4 py-3 text-right">Rp {{ number_format($receipt['tax'], 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="px-4 py-3 text-right">Total</td>
                                    <td class="px-4 py-3 text-right">Rp {{ number_format($receipt['total'], 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                        <button type="button" onclick="closeReceiptModal()" class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 sm:w-auto">Tutup</button>
                        <button type="button" onclick="window.print()" class="w-full rounded-2xl bg-sky-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-700 sm:w-auto">Cetak Struk</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Transaction Table --}}
    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden">
        <div class="border-b border-gray-100 px-6 py-5 print:hidden">
            <h3 class="text-lg font-bold text-gray-900">Riwayat Transaksi</h3>
            <p class="text-sm text-gray-500">{{ $totalTransaksi }} transaksi ditemukan</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-6 py-4">ID Transaksi</th>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Pelanggan</th>
                        <th class="px-6 py-4">Item</th>
                        <th class="px-6 py-4">Total</th>
                        <th class="px-6 py-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($transaksi as $trx)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-medium text-gray-900">#{{ $trx->id_transaksi }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ \Carbon\Carbon::parse($trx->tanggal_transaksi)->format('d M Y H:i') }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $trx->user->name ?? 'Pelanggan' }}</td>
                            <td class="px-6 py-4 text-gray-500">{{ $trx->detail->count() }} item</td>
                            <td class="px-6 py-4 font-semibold text-gray-900">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">Selesai</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">Tidak ada transaksi pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
    function closeReceiptModal() {
        const modal = document.getElementById('receiptModal');
        if (modal) {
            modal.classList.add('hidden');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('receiptModal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    });
</script>
@endpush
@push('styles')
<style>
@media print {
    aside, header, .print\\:hidden { display: none !important; }
    body { background: white !important; }
    main { padding: 0 !important; margin: 0 !important; }
    .ml-64 { margin-left: 0 !important; }
}
</style>
@endpush
