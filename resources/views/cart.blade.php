@extends('layouts.app')

@section('title', 'Kasir')
@section('subtitle', 'Point of Sale — transaksi penjualan')

@section('header-action')
<div class="relative">
    <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
    <input id="productSearch" type="text" placeholder="Cari produk..." class="w-72 rounded-xl border border-gray-200 bg-gray-50 py-2.5 pl-10 pr-4 text-sm outline-none focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100">
</div>
@endsection

@section('content')
<div class="grid gap-6 lg:grid-cols-[1fr_380px]">

    {{-- Product Grid --}}
    <div>
        <div class="mb-4 flex flex-wrap gap-2">
            <button type="button" data-filter="all" class="filter-btn rounded-full bg-blue-600 px-4 py-1.5 text-xs font-semibold text-white">Semua</button>
            @foreach ($barang->pluck('kategori.nama_kategori')->unique()->filter() as $kat)
                <button type="button" data-filter="{{ $kat }}" class="filter-btn rounded-full bg-white px-4 py-1.5 text-xs font-semibold text-gray-600 border border-gray-200 hover:bg-gray-50">{{ $kat }}</button>
            @endforeach
        </div>

        <div id="productGrid" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($barang as $item)
                @php $stok = $item->persediaan->stok ?? 0; @endphp
                <div class="product-card rounded-2xl border border-gray-100 bg-white p-4 shadow-sm transition hover:shadow-md"
                     data-name="{{ strtolower($item->nama_barang) }}"
                     data-category="{{ strtolower($item->kategori->nama_kategori ?? '') }}">
                    <p class="text-xs font-medium text-blue-600">{{ $item->kategori->nama_kategori ?? '-' }}</p>
                    <h3 class="mt-1 font-semibold text-gray-900">{{ $item->nama_barang }}</h3>
                    <div class="mt-3 flex items-center justify-between">
                        <p class="text-lg font-bold text-gray-900">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                        @if ($stok > 0)
                            <span class="rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-700">Stok {{ $stok }}</span>
                        @else
                            <span class="rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-700">Habis</span>
                        @endif
                    </div>
                    @if ($stok > 0)
                        <form action="{{ route('cart.add') }}" method="POST" class="mt-4">
                            @csrf
                            <input type="hidden" name="id" value="{{ $item->id_barang }}">
                            <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                Tambah
                            </button>
                        </form>
                    @else
                        <button disabled class="mt-4 w-full rounded-xl bg-gray-100 py-2.5 text-sm font-semibold text-gray-400">Stok Habis</button>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    {{-- Order Sidebar --}}
    <div class="lg:sticky lg:top-28 lg:self-start">
        <div class="rounded-2xl border border-gray-100 bg-white shadow-sm">
            <div class="border-b border-gray-100 px-6 py-5">
                <h3 class="text-lg font-bold text-gray-900">Daftar Pesanan</h3>
                <p class="text-sm text-gray-500">{{ count($cart) }} item</p>
            </div>

            <div class="max-h-80 overflow-y-auto px-6 py-4">
                @forelse ($cart as $item)
                    <div class="mb-4 flex items-center gap-3 border-b border-gray-50 pb-4 last:mb-0 last:border-0 last:pb-0">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium text-gray-900">{{ $item['name'] }}</p>
                            <p class="text-xs text-gray-500">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                        </div>
                        <div class="flex items-center gap-1">
                            <form action="{{ route('cart.remove') }}" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{ $item['id'] }}">
                                <input type="hidden" name="action" value="decrease">
                                <button type="submit" class="flex h-7 w-7 items-center justify-center rounded-lg bg-gray-100 text-gray-600 hover:bg-gray-200">−</button>
                            </form>
                            <span class="w-8 text-center text-sm font-semibold">{{ $item['qty'] }}</span>
                            <form action="{{ route('cart.add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{ $item['id'] }}">
                                <button type="submit" class="flex h-7 w-7 items-center justify-center rounded-lg bg-gray-100 text-gray-600 hover:bg-gray-200">+</button>
                            </form>
                        </div>
                        <p class="w-20 text-right text-sm font-semibold text-gray-900">Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</p>
                    </div>
                @empty
                    <div class="py-10 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <p class="mt-3 text-sm text-gray-500">Belum ada item pesanan</p>
                    </div>
                @endforelse
            </div>

            @php
                $subtotal = $total;
                $tax = (int) round($subtotal * 0.11);
                $grandTotal = $subtotal + $tax;
            @endphp

            <div class="border-t border-gray-100 px-6 py-5 space-y-2">
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Pajak (11%)</span>
                    <span>Rp {{ number_format($tax, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between pt-2 text-lg font-bold text-gray-900">
                    <span>Total</span>
                    <span>Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                </div>

                @if (count($cart) > 0)
                    <form action="{{ route('transaction.confirm') }}" method="POST" class="space-y-4 pt-3">
                        @csrf
                        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                            <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Metode Pembayaran</p>
                            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-slate-200 bg-white px-4 py-3 transition hover:border-sky-500">
                                    <input type="radio" name="payment_method" value="cash" checked class="h-4 w-4 text-sky-600" />
                                    <div>
                                        <p class="font-semibold text-slate-900">Cash</p>
                                        <p class="text-xs text-slate-500">Bayar langsung di kasir.</p>
                                    </div>
                                </label>
                                <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-slate-200 bg-white px-4 py-3 transition hover:border-sky-500">
                                    <input type="radio" name="payment_method" value="qris" class="h-4 w-4 text-sky-600" />
                                    <div>
                                        <p class="font-semibold text-slate-900">QRIS</p>
                                        <p class="text-xs text-slate-500">Bayar dengan scan QRIS.</p>
                                    </div>
                                </label>
                            </div>
                        </div>
                        <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-600/25 transition hover:bg-blue-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            Bayar Sekarang
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('productSearch');
    const cards = Array.from(document.querySelectorAll('.product-card'));
    const filterBtns = document.querySelectorAll('.filter-btn');
    let activeFilter = 'all';

    function filterProducts() {
        const query = (searchInput?.value ?? '').toLowerCase().trim();
        cards.forEach(card => {
            const name = (card.dataset.name ?? '').toLowerCase();
            const category = (card.dataset.category ?? '').toLowerCase();
            const matchSearch = query === '' || name.includes(query);
            const matchFilter = activeFilter === 'all' || category === activeFilter;
            card.style.display = matchSearch && matchFilter ? '' : 'none';
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', filterProducts);
    }

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            activeFilter = (btn.dataset.filter ?? 'all').toLowerCase();
            filterBtns.forEach(b => {
                b.classList.remove('bg-blue-600', 'text-white');
                b.classList.add('bg-white', 'text-gray-600', 'border', 'border-gray-200');
            });
            btn.classList.add('bg-blue-600', 'text-white');
            btn.classList.remove('bg-white', 'text-gray-600', 'border', 'border-gray-200');
            filterProducts();
        });
    });
});
</script>
@endpush
