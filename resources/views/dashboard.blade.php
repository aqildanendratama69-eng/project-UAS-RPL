@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('subtitle', 'Ringkasan operasional toko hari ini')

@section('header-action')
@endsection

@section('content')
<div class="space-y-6">

    {{-- Stat Cards --}}
    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Pelanggan</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ number_format($summary['customers']) }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-green-600 font-medium">↑ Pengguna terdaftar</p>
        </div>

        <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Order</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ number_format($summary['orders']) }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-gray-500">Transaksi tercatat</p>
        </div>

        <div class="rounded-2xl bg-blue-600 p-6 shadow-md shadow-blue-600/20">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-blue-100">Pendapatan</p>
                    <p class="mt-2 text-2xl font-bold text-white">{{ $summary['revenue'] }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/20 text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-blue-100">Total penjualan keseluruhan</p>
        </div>

        <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Stok Menipis</p>
                    <p class="mt-2 text-3xl font-bold text-orange-600">{{ $summary['low_stock'] }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-orange-600 font-medium">Perlu restock segera</p>
        </div>
    </div>

    {{-- Chart + Top Products --}}
    <div class="grid gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2 rounded-2xl bg-white p-6 shadow-sm border border-gray-100">
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Statistik Penjualan</h3>
                    <p class="text-sm text-gray-500">7 hari terakhir</p>
                </div>
            </div>
            <div class="h-72">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-900">Produk Terlaris</h3>
            <p class="text-sm text-gray-500">Berdasarkan jumlah terjual</p>
            <div class="mt-6 space-y-4">
                @forelse ($topProducts as $index => $product)
                    <div class="flex items-center gap-4">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-sm font-bold text-blue-600">
                            {{ $index + 1 }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-medium text-gray-900">{{ $product['name'] }}</p>
                            <p class="text-xs text-gray-500">{{ $product['sold'] }} terjual</p>
                        </div>
                        <div class="h-2 w-16 overflow-hidden rounded-full bg-gray-100">
                            @php $pct = $topProducts->max('sold') > 0 ? ($product['sold'] / $topProducts->max('sold')) * 100 : 0; @endphp
                            <div class="h-full rounded-full bg-blue-600" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Belum ada data penjualan.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Transactions + Activity --}}
    <div class="grid gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2 rounded-2xl bg-white shadow-sm border border-gray-100 overflow-hidden">
            <div class="border-b border-gray-100 px-6 py-5">
                <h3 class="text-lg font-bold text-gray-900">Transaksi Terbaru</h3>
                <p class="text-sm text-gray-500">Daftar transaksi terakhir</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="px-6 py-4">ID</th>
                            <th class="px-6 py-4">Pelanggan</th>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Total</th>
                            <th class="px-6 py-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($orders as $order)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-900">#{{ $order['id'] }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $order['customer'] }}</td>
                                <td class="px-6 py-4 text-gray-500">{{ \Carbon\Carbon::parse($order['date'])->format('d M Y') }}</td>
                                <td class="px-6 py-4 font-semibold text-gray-900">{{ $order['total'] }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">{{ $order['status'] }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-gray-500">Belum ada transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-900">Activity</h3>
            <p class="text-sm text-gray-500">Aktivitas terbaru toko</p>
            <div class="mt-6 space-y-5">
                @forelse ($activities as $activity)
                    <div class="flex gap-4">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full {{ $activity['type'] === 'warning' ? 'bg-orange-100 text-orange-600' : 'bg-green-100 text-green-600' }}">
                            @if ($activity['type'] === 'warning')
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01"/></svg>
                            @else
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            @endif
                        </div>
                        <div>
                            <p class="text-sm text-gray-800">{{ $activity['message'] }}</p>
                            <p class="mt-1 text-xs text-gray-400">{{ \Carbon\Carbon::parse($activity['time'])->diffForHumans() }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Belum ada aktivitas.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('salesChart');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Penjualan (Rp)',
                data: @json($chartData),
                backgroundColor: 'rgba(37, 99, 235, 0.85)',
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (ctx) => ' Rp ' + ctx.raw.toLocaleString('id-ID')
                    }
                }
            },
            scales: {
                x: { grid: { display: false }, border: { display: false } },
                y: {
                    grid: { color: '#f3f4f6' },
                    border: { display: false },
                    ticks: {
                        callback: (v) => 'Rp ' + (v / 1000).toFixed(0) + 'k'
                    }
                }
            }
        }
    });
});
</script>
@endpush
