@extends('layouts.app')

@section('title', 'Katalog Produk')
@section('subtitle', 'Kelola katalog produk toko')

@section('header-action')
<button onclick="openModal('addModal')" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-blue-600/20 transition hover:bg-blue-700">
    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
    Tambah Produk
</button>
@endsection

@section('content')
<div class="space-y-6">
    @if(session('successAdded'))
        @php $added = session('successAdded'); @endphp
        <div id="successModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
            <div class="w-full max-w-lg rounded-3xl bg-white p-6 shadow-2xl">
                <div class="mb-6 flex items-start gap-4">
                    <div class="mt-1 flex h-14 w-14 items-center justify-center rounded-2xl bg-green-100 text-green-700">
                        <svg class="h-7 w-7" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.707a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Produk Berhasil Ditambahkan</h3>
                        <p class="mt-1 text-sm text-gray-500">Informasi produk telah tercatat secara permanen di dalam sistem inventaris.</p>
                    </div>
                </div>
                <div class="grid gap-4 rounded-3xl bg-gray-50 p-4 sm:grid-cols-2">
                    <div class="rounded-2xl bg-white p-4 shadow-sm">
                        <p class="text-xs uppercase tracking-[0.2em] text-gray-500">Nama Produk</p>
                        <p class="mt-2 font-semibold text-gray-900">{{ $added['name'] }}</p>
                    </div>
                    <div class="rounded-2xl bg-white p-4 shadow-sm">
                        <p class="text-xs uppercase tracking-[0.2em] text-gray-500">SKU</p>
                        <p class="mt-2 font-semibold text-gray-900">{{ $added['sku'] }}</p>
                    </div>
                    <div class="rounded-2xl bg-white p-4 shadow-sm">
                        <p class="text-xs uppercase tracking-[0.2em] text-gray-500">Kategori</p>
                        <p class="mt-2 font-semibold text-gray-900">{{ $added['category'] }}</p>
                    </div>
                    <div class="rounded-2xl bg-white p-4 shadow-sm">
                        <p class="text-xs uppercase tracking-[0.2em] text-gray-500">Stok Awal</p>
                        <p class="mt-2 font-semibold text-gray-900">{{ $added['stock'] }} Unit</p>
                    </div>
                </div>
                <div class="mt-6 flex gap-3">
                    <button type="button" onclick="closeSuccessModal()" class="flex-1 rounded-2xl border border-gray-200 bg-white py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50">Tutup</button>
                    <button type="button" onclick="closeSuccessModal()" class="flex-1 rounded-2xl bg-blue-600 py-3 text-sm font-semibold text-white hover:bg-blue-700">Lihat Daftar Produk</button>
                </div>
            </div>
        </div>
    @endif

    <div class="grid gap-5 grid-cols-1 md:grid-cols-3">
        <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100">
            <p class="text-sm font-medium text-gray-500">Total Jenis Barang</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">13</p>
            <p class="mt-2 text-sm text-gray-500">Variasi produk terdaftar di warung.</p>
        </div>
        <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100">
            <p class="text-sm font-medium text-gray-500">Kelompok Barang</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">3</p>
            <p class="mt-2 text-sm text-gray-500">Kategori: Sembako, Makanan, Minuman.</p>
        </div>
        <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100">
            <p class="text-sm font-medium text-gray-500">Produk Termahal</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">Rp 85.000</p>
            <p class="mt-2 text-sm text-gray-500">Beras Bulog 5Kg (Nilai jual tertinggi).</p>
        </div>
    </div>

    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-4 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-gray-500">Total produk terdaftar dalam sistem</p>
                <p class="text-xl font-semibold text-gray-900">{{ $summary['total_produk'] }}</p>
            </div>
            <form method="GET" action="{{ route('products') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <div class="relative">
                    <input name="search" value="{{ request('search') }}" type="search" placeholder="Cari nama atau SKU..." class="w-full rounded-xl border border-gray-200 bg-white py-2.5 pl-10 pr-4 text-sm text-gray-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 sm:w-72" />
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-gray-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                </div>
                <select name="category" class="rounded-xl border border-gray-200 bg-white py-2.5 px-4 text-sm text-gray-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoris as $kat)
                        <option value="{{ $kat->nama_kategori }}" {{ request('category') === $kat->nama_kategori ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
                <select name="status" class="rounded-xl border border-gray-200 bg-white py-2.5 px-4 text-sm text-gray-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    <option value="">Semua Status</option>
                    <option value="Tersedia" {{ request('status') === 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="Menipis" {{ request('status') === 'Menipis' ? 'selected' : '' }}>Menipis</option>
                    <option value="Habis" {{ request('status') === 'Habis' ? 'selected' : '' }}>Habis</option>
                </select>
                <button type="submit" class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-blue-600/10 transition hover:bg-blue-700">Filter</button>
            </form>
        </div>
    </div>
</div>

<div class="mt-6 rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden">
    @if(session('successAdded'))
        @php $added = session('successAdded'); @endphp
        <div class="border-b border-gray-100 bg-green-50 px-6 py-5">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-full bg-green-100 text-green-700">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.707a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-green-700">Produk Berhasil Ditambahkan</p>
                        <p class="text-sm text-green-600">Informasi produk telah tercatat secara permanen di sistem inventaris.</p>
                    </div>
                </div>
                <button onclick="closeModal('successModal')" class="rounded-xl bg-white px-4 py-2 text-sm font-semibold text-green-700 shadow-sm transition hover:bg-green-50">Tutup</button>
            </div>
        </div>
        <div class="border-b border-gray-100 px-6 py-5 sm:flex sm:items-center sm:justify-between">
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <p class="text-xs text-gray-500">Nama Produk</p>
                    <p class="mt-1 font-semibold text-gray-900">{{ $added['name'] }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">SKU</p>
                    <p class="mt-1 font-semibold text-gray-900">{{ $added['sku'] }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Kategori</p>
                    <p class="mt-1 font-semibold text-gray-900">{{ $added['category'] }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Stok Awal</p>
                    <p class="mt-1 font-semibold text-gray-900">{{ $added['stock'] }} Unit</p>
                </div>
            </div>
        </div>
    @endif

    {{-- Controls Bar (Tampilkan per halaman) --}}
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
        <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Daftar Katalog Barang</span>
        <div class="flex items-center space-x-2">
            <label class="text-xs font-medium text-gray-600">Tampilkan:</label>
            <select onchange="window.location.href = this.value" class="rounded-xl border border-gray-200 bg-white py-1.5 px-3 text-xs font-semibold text-gray-700 outline-none shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition cursor-pointer">
                <option value="{{ request()->fullUrlWithQuery(['per_page' => 10]) }}" {{ (int)request('per_page', 10) === 10 ? 'selected' : '' }}>10 baris</option>
                <option value="{{ request()->fullUrlWithQuery(['per_page' => 20]) }}" {{ (int)request('per_page') === 20 ? 'selected' : '' }}>20 baris</option>
                <option value="{{ request()->fullUrlWithQuery(['per_page' => 30]) }}" {{ (int)request('per_page') === 30 ? 'selected' : '' }}>30 baris</option>
                <option value="{{ request()->fullUrlWithQuery(['per_page' => 50]) }}" {{ (int)request('per_page') === 50 ? 'selected' : '' }}>50 baris</option>
            </select>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                <tr>
                    <th class="px-6 py-4">ID</th>
                    <th class="px-6 py-4">SKU</th>
                    <th class="px-6 py-4">Nama Produk</th>
                    <th class="px-6 py-4">Kategori</th>
                    <th class="px-6 py-4">Harga Beli</th>
                    <th class="px-6 py-4">Harga Jual</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($products as $product)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-medium text-gray-500">#{{ $product['id'] }}</td>
                        <td class="px-6 py-4 font-medium text-gray-600">{{ $product['sku'] }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="h-10 w-10 overflow-hidden rounded-lg bg-gray-100 flex-shrink-0">
                                    @if($product['photo'])
                                        <img src="{{ asset('uploads/' . $product['photo']) }}" alt="{{ $product['name'] }}" class="h-full w-full object-cover">
                                    @else
                                        <div class="flex h-full w-full items-center justify-center text-blue-600">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <span class="font-medium text-gray-900">{{ $product['name'] }}</span>
                                    @if($product['description'])
                                        <p class="text-xs text-gray-500">{{ $product['description'] }}</p>
                                    @else
                                        <p class="text-xs text-gray-400">Tidak ada deskripsi.</p>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">{{ $product['category'] }}</span>
                        </td>
                        <td class="px-6 py-4 font-semibold text-gray-900">Rp {{ number_format($product['buy_price'] ?? 0, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 font-semibold text-gray-900">Rp {{ number_format($product['price'], 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            @if ($product['status'] === 'Habis')
                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">Habis</span>
                            @elseif ($product['status'] === 'Menipis')
                                <span class="rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-700">Menipis</span>
                            @else
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">Tersedia</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <button type="button"
                                        onclick="openEditModal({{ json_encode($product) }})"
                                        class="rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-600 transition hover:bg-blue-100">
                                    Edit
                                </button>
                                <form action="{{ route('products.delete') }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $product['id'] }}">
                                    <button type="submit" class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600 transition hover:bg-red-100">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-gray-500">Belum ada produk. Klik "Tambah Produk" untuk memulai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-gray-100 bg-white px-6 py-4 flex items-center justify-end">
        {{ $products->withQueryString()->links() }}
    </div>
</div>

{{-- Modal Tambah --}}
<div id="addModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
    <div class="w-full max-w-2xl rounded-2xl bg-white p-6 shadow-xl">
        <div class="mb-6 flex items-center justify-between">
            <h3 class="text-lg font-bold text-gray-900">Tambah Produk Baru</h3>
            <button onclick="closeModal('addModal')" class="rounded-lg p-1 text-gray-400 hover:bg-gray-100">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form action="{{ route('products.add') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="grid gap-4 lg:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">SKU / Kode Barang</label>
                    <input name="sku" required class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" placeholder="Contoh: SKU-2026-001">
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Nama Produk</label>
                    <input name="name" required class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" placeholder="Contoh: Beras Premium">
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Kategori</label>
                    <input name="category" required list="kategoriList" class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" placeholder="Pilih Kategori">
                    <datalist id="kategoriList">
                        @foreach ($kategoris as $kat)
                            <option value="{{ $kat->nama_kategori }}">
                        @endforeach
                    </datalist>
                </div>
                <div class="lg:col-span-2">
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Deskripsi Singkat</label>
                    <textarea name="deskripsi" rows="3" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" placeholder="Masukkan detail singkat tentang barang..."></textarea>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Foto Produk</label>
                    <input name="foto" type="file" accept="image/png, image/jpeg, image/webp" class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 outline-none file:mr-4 file:rounded-full file:border-0 file:bg-blue-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Harga Beli (Rp)</label>
                    <input name="harga_beli" type="number" min="0" step="1" inputmode="numeric" required class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" placeholder="Rp 0" oninput="clampNonNegative(this)">
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Harga Jual (Rp)</label>
                    <input name="price" type="number" min="0" step="1" inputmode="numeric" required class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" placeholder="Rp 0" oninput="clampNonNegative(this)">
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Stok Awal</label>
                    <input name="stock" type="number" min="0" step="1" inputmode="numeric" required class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" placeholder="0" oninput="clampNonNegative(this)">
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Min. Stok (Alert)</label>
                    <input name="min_stok" type="number" min="0" step="1" inputmode="numeric" required value="5" class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" placeholder="5" oninput="clampNonNegative(this)">
                </div>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="closeModal('addModal')" class="flex-1 rounded-xl border border-gray-200 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="flex-1 rounded-xl bg-blue-600 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit --}}
<div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
    <div class="w-full max-w-2xl rounded-2xl bg-white p-6 shadow-xl">
        <div class="mb-6 flex items-center justify-between">
            <h3 class="text-lg font-bold text-gray-900">Edit Produk</h3>
            <button onclick="closeModal('editModal')" class="rounded-lg p-1 text-gray-400 hover:bg-gray-100">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form action="{{ route('products.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="hidden" name="id" id="edit_id">
            <div class="grid gap-4 lg:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">SKU / Kode Barang</label>
                    <input name="sku" id="edit_sku" required class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Nama Produk</label>
                    <input name="name" id="edit_name" required class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Kategori</label>
                    <input name="category" id="edit_category" required list="kategoriList" class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>
                <div class="lg:col-span-2">
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Deskripsi Singkat</label>
                    <textarea name="deskripsi" id="edit_deskripsi" rows="3" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" placeholder="Masukkan detail singkat tentang barang..."></textarea>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Foto Produk</label>
                    <input name="foto" id="edit_foto" type="file" accept="image/png, image/jpeg, image/webp" class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 outline-none file:mr-4 file:rounded-full file:border-0 file:bg-blue-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Harga Beli (Rp)</label>
                    <input name="harga_beli" id="edit_harga_beli" type="number" min="0" step="1" inputmode="numeric" required class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" oninput="clampNonNegative(this)">
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Harga Jual (Rp)</label>
                    <input name="price" id="edit_price" type="number" min="0" step="1" inputmode="numeric" required class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" oninput="clampNonNegative(this)">
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Stok</label>
                    <input name="stock" id="edit_stock" type="number" min="0" step="1" inputmode="numeric" required class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" oninput="clampNonNegative(this)">
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Min. Stok (Alert)</label>
                    <input name="min_stok" id="edit_min_stok" type="number" min="0" step="1" inputmode="numeric" required class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" oninput="clampNonNegative(this)">
                </div>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="closeModal('editModal')" class="flex-1 rounded-xl border border-gray-200 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="flex-1 rounded-xl bg-blue-600 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openModal(id) {
    document.getElementById(id).classList.remove('hidden');
    document.getElementById(id).classList.add('flex');
}
function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
    document.getElementById(id).classList.remove('flex');
}
function openEditModal(product) {
    const setIf = (id, value) => {
        const el = document.getElementById(id);
        if (el) el.value = value;
    };

    setIf('edit_id', product.id);
    setIf('edit_sku', product.sku);
    setIf('edit_name', product.name || '');
    setIf('edit_category', product.category || '');
    setIf('edit_deskripsi', product.description || '');
    setIf('edit_harga_beli', product.buy_price || 0);
    setIf('edit_price', product.price || 0);
    setIf('edit_stock', product.stock || 0);
    setIf('edit_min_stok', product.min_stock || 5);
    openModal('editModal');
}
function closeSuccessModal() {
    const modal = document.getElementById('successModal');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
}
function clampNonNegative(input) {
    if (!input) return;
    const value = Number(input.value);
    if (Number.isNaN(value) || value < 0) {
        input.value = 0;
    }
}
window.addEventListener('DOMContentLoaded', function () {
    const successModal = document.getElementById('successModal');
    if (successModal) {
        successModal.classList.remove('hidden');
        successModal.classList.add('flex');
    }
});
</script>
@endpush