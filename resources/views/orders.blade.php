@extends('layouts.app')

@section('title', 'Laporan')
@section('subtitle', 'Laporan penjualan dan transaksi toko')

@section('header-action')
<button onclick="window.print()" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-blue-600/20 transition hover:bg-blue-700 print:hidden">
    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
    Cetak Laporan
</button>
@endsection

@section('content')
<div class="space-y-6 print:space-y-4">

    {{-- Print Header --}}
    <div class="hidden print:block text-center mb-6">
        <h1 class="text-2xl font-bold">Laporan Penjualan</h1>
        <p class="text-sm text-gray-600">Admin Toko Kelontong Sepakat</p>
        <p class="text-xs text-gray-500">{{ now()->format('d F Y') }}</p>
    </div>

    {{-- Filters --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm print:hidden">
        <form method="GET" action="{{ route('orders') }}" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700">Dari Tanggal</label>
                <input type="date" name="dari" value="{{ request('dari') }}" class="rounded-xl border border-gray-200 px-4 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700">Sampai Tanggal</label>
                <input type="date" name="sampai" value="{{ request('sampai') }}" class="rounded-xl border border-gray-200 px-4 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>
            <button type="submit" class="rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Filter</button>
            <a href="{{ route('orders') }}" class="rounded-xl border border-gray-200 px-6 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">Reset</a>
        </form>
    </div>

    {{-- Summary --}}
    <div class="grid gap-5 sm:grid-cols-2">
        <div class="rounded-2xl bg-blue-600 p-6 shadow-md shadow-blue-600/20">
            <p class="text-sm font-medium text-blue-100">Total Pendapatan</p>
            <p class="mt-2 text-3xl font-bold text-white">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100">
            <p class="text-sm font-medium text-gray-500">Total Transaksi</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">{{ number_format($totalTransaksi) }}</p>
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
