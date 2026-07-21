@extends('layouts.app')

@section('title', 'Inventori Toko')
@section('subtitle', 'Monitoring inventori fisik toko')

@section('header-action')
@endsection

@section('content')
<div class="space-y-6">

    {{-- Summary Cards --}}
    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
        <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100">
            <p class="text-sm font-medium text-gray-500">Total Stok</p>
            <p class="mt-2 text-3xl font-bold text-blue-600">{{ number_format($summary['total_stok']) }}</p>
            <p class="mt-2 text-sm text-gray-500">Total kuantitas barang di gudang.</p>
        </div>
        <div class="rounded-2xl bg-orange-50 p-6 shadow-sm border border-orange-100">
            <p class="text-sm font-medium text-orange-600">Perlu Restock</p>
            <p class="mt-2 text-3xl font-bold text-orange-600">{{ $summary['restock_needed'] }}</p>
            <p class="mt-1 text-xs text-orange-500">Produk dengan stok kurang dari 10 unit.</p>
        </div>
        <div class="rounded-2xl bg-red-50 p-6 shadow-sm border border-red-100">
            <p class="text-sm font-medium text-red-600">Stok Habis</p>
            <p class="mt-2 text-3xl font-bold text-red-600">{{ $summary['stok_habis'] }}</p>
            <p class="mt-1 text-xs text-red-500">Produk yang perlu segera diisi ulang.</p>
        </div>
    </div>

    {{-- Stock Table --}}
    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden">
        <div class="border-b border-gray-100 px-6 py-5">
            <h3 class="text-lg font-bold text-gray-900">Daftar Persediaan</h3>
            <p class="text-sm text-gray-500">Pantau dan perbarui stok barang</p>
        </div>
        <div class="px-6 py-4 flex items-center justify-end">
            <label class="mr-3 text-sm text-gray-600">Tampilkan per halaman</label>
            <select onchange="window.location.href = this.value" class="rounded-xl border border-gray-200 bg-white py-2 px-3 text-sm outline-none">
                <option value="{{ request()->fullUrlWithQuery(['per_page' => 10]) }}" {{ (int)request('per_page', 10) === 10 ? 'selected' : '' }}>10</option>
                <option value="{{ request()->fullUrlWithQuery(['per_page' => 20]) }}" {{ (int)request('per_page') === 20 ? 'selected' : '' }}>20</option>
                <option value="{{ request()->fullUrlWithQuery(['per_page' => 30]) }}" {{ (int)request('per_page') === 30 ? 'selected' : '' }}>30</option>
                <option value="{{ request()->fullUrlWithQuery(['per_page' => 50]) }}" {{ (int)request('per_page') === 50 ? 'selected' : '' }}>50</option>
            </select>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-6 py-4">Produk</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Batas Minimum</th>
                        <th class="px-6 py-4">Lokasi Rak</th>
                        <th class="px-6 py-4">Stok</th>
                        <th class="px-6 py-4">Terakhir Di-update</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($products as $product)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $product['name'] }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $product['category'] }}</td>
                            <td class="px-6 py-4 text-gray-900">{{ $product['min_stock'] }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $product['location'] }}</td>
                            <td class="px-6 py-4">
                                <span class="font-bold {{ $product['stock'] <= 0 ? 'text-red-600' : ($product['stock'] <= 10 ? 'text-orange-600' : 'text-green-600') }}">
                                    {{ $product['stock'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-600">{{ $product['last_updated'] }}</td>
                            <td class="px-6 py-4">
                                @if ($product['status'] === 'Habis')
                                    <span class="whitespace-nowrap rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">Habis</span>
                                @elseif ($product['status'] === 'Menipis')
                                    <span class="whitespace-nowrap rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-700">Menipis</span>
                                @else
                                    <span class="whitespace-nowrap rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">Tersedia</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <form action="{{ route('inventory.update') }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $product['id'] }}">
                                    <input type="number" name="stock" value="{{ $product['stock'] }}" min="0" class="w-20 rounded-lg border border-gray-200 px-2 py-1.5 text-sm outline-none focus:border-blue-500">
                                    <button type="submit" class="rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-700">Update</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t border-gray-100 bg-white px-6 py-4 text-right">
            {{ $products->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
