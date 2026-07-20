@extends('layouts.app')

@section('title', 'Barang & Stok')
@section('subtitle', 'Monitoring persediaan barang toko')

@section('header-action')
@endsection

@section('content')
<div class="space-y-6">

    {{-- Summary Cards --}}
    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100">
            <p class="text-sm font-medium text-gray-500">Total Produk</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">{{ $summary['total_produk'] }}</p>
        </div>
        <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100">
            <p class="text-sm font-medium text-gray-500">Total Stok</p>
            <p class="mt-2 text-3xl font-bold text-blue-600">{{ number_format($summary['total_stok']) }}</p>
        </div>
        <div class="rounded-2xl bg-orange-50 p-6 shadow-sm border border-orange-100">
            <p class="text-sm font-medium text-orange-600">Stok Menipis</p>
            <p class="mt-2 text-3xl font-bold text-orange-600">{{ $summary['stok_menipis'] }}</p>
            <p class="mt-1 text-xs text-orange-500">≤ 10 unit</p>
        </div>
        <div class="rounded-2xl bg-red-50 p-6 shadow-sm border border-red-100">
            <p class="text-sm font-medium text-red-600">Stok Habis</p>
            <p class="mt-2 text-3xl font-bold text-red-600">{{ $summary['stok_habis'] }}</p>
        </div>
    </div>

    {{-- Stock Table --}}
    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden">
        <div class="border-b border-gray-100 px-6 py-5">
            <h3 class="text-lg font-bold text-gray-900">Daftar Persediaan</h3>
            <p class="text-sm text-gray-500">Pantau dan perbarui stok barang</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-6 py-4">Produk</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Harga</th>
                        <th class="px-6 py-4">Stok</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($products as $product)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $product['name'] }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $product['category'] }}</td>
                            <td class="px-6 py-4 font-semibold text-gray-900">Rp {{ number_format($product['price'], 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                <span class="font-bold {{ $product['stock'] <= 0 ? 'text-red-600' : ($product['stock'] <= 10 ? 'text-orange-600' : 'text-green-600') }}">
                                    {{ $product['stock'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if ($product['status'] === 'Habis')
                                    <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">Habis</span>
                                @elseif ($product['status'] === 'Hampir Habis')
                                    <span class="rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-700">Hampir Habis</span>
                                @else
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">Tersedia</span>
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
    </div>
</div>
@endsection
