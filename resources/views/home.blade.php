@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="grid gap-8 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
        <div class="rounded-[2rem] bg-white p-10 shadow-lg shadow-slate-200/40 border border-slate-200">
            <span class="inline-flex rounded-full bg-sky-100 px-4 py-2 text-sm font-semibold text-sky-700">Toko Sepakat</span>
            <h1 class="mt-8 text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl">Belanja kebutuhan harian lebih mudah dan cepat</h1>
            <p class="mt-6 max-w-2xl text-base leading-8 text-slate-600">Akses katalog lengkap, tambahkan ke keranjang, dan lanjutkan pemesanan langsung ke transaksi.</p>
            <div class="mt-8 flex flex-col gap-4 sm:flex-row sm:items-center">
                <a href="{{ url('/products') }}" class="inline-flex items-center justify-center rounded-full bg-sky-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-sky-500/20 transition hover:bg-sky-700">Lihat Produk</a>
                <a href="{{ url('/cart') }}" class="inline-flex items-center justify-center rounded-full border border-sky-200 bg-sky-50 px-6 py-3 text-sm font-semibold text-sky-700 transition hover:bg-sky-100">Buka Keranjang</a>
            </div>
            <div class="mt-10 grid gap-4 sm:grid-cols-3">
                <div class="rounded-3xl bg-sky-50 p-6 shadow-sm border border-slate-200">
                    <p class="text-sm uppercase tracking-[0.25em] text-slate-500">Cari Produk</p>
                    <p class="mt-4 text-3xl font-semibold text-slate-900">Mudah</p>
                </div>
                <div class="rounded-3xl bg-sky-50 p-6 shadow-sm border border-slate-200">
                    <p class="text-sm uppercase tracking-[0.25em] text-slate-500">Transaksi</p>
                    <p class="mt-4 text-3xl font-semibold text-slate-900">Langsung</p>
                </div>
                <div class="rounded-3xl bg-sky-50 p-6 shadow-sm border border-slate-200">
                    <p class="text-sm uppercase tracking-[0.25em] text-slate-500">Dukungan</p>
                    <p class="mt-4 text-3xl font-semibold text-slate-900">Siap</p>
                </div>
            </div>
        </div>
        <div class="rounded-[2rem] bg-slate-900 px-8 py-10 shadow-2xl shadow-slate-950/30">
            <div class="rounded-[2rem] bg-slate-950/90 p-8 text-white shadow-xl">
                <p class="text-sm uppercase tracking-[0.35em] text-cyan-200">Fitur Utama</p>
                <h2 class="mt-4 text-3xl font-bold">Desain kembali jadi sederhana</h2>
                <p class="mt-4 text-slate-300">Semua fitur belanja, inventori, dan transaksi tetap bekerja tanpa perubahan rumit.</p>
                <div class="mt-8 space-y-4">
                    <div class="rounded-[1.75rem] bg-slate-900/90 p-5 border border-white/10">
                        <p class="font-semibold text-white">Produk Lengkap</p>
                        <p class="mt-2 text-sm text-slate-300">Lihat daftar barang dan tambahkan langsung ke keranjang.</p>
                    </div>
                    <div class="rounded-[1.75rem] bg-slate-900/90 p-5 border border-white/10">
                        <p class="font-semibold text-white">Keranjang Aktif</p>
                        <p class="mt-2 text-sm text-slate-300">Kelola jumlah produk tanpa kesulitan.</p>
                    </div>
                    <div class="rounded-[1.75rem] bg-slate-900/90 p-5 border border-white/10">
                        <p class="font-semibold text-white">Transaksi Cepat</p>
                        <p class="mt-2 text-sm text-slate-300">Lanjutkan ke struk transaksi dengan mudah.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <section class="mt-10">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.35em] text-sky-600">Ringkasan</p>
                <h2 class="mt-3 text-3xl font-bold text-slate-900">Kinerja toko</h2>
            </div>
            <div class="inline-flex items-center rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700">{{ $summary['products'] }} Produk</div>
        </div>
        <div class="mt-6 grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-[2rem] bg-white p-6 shadow-sm border border-slate-200">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Penjualan</p>
                <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $summary['revenue'] }}</p>
            </div>
            <div class="rounded-[2rem] bg-white p-6 shadow-sm border border-slate-200">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Pesanan</p>
                <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $summary['orders'] }}</p>
            </div>
            <div class="rounded-[2rem] bg-white p-6 shadow-sm border border-slate-200">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Pelanggan</p>
                <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $summary['customers'] }}</p>
            </div>
            <div class="rounded-[2rem] bg-white p-6 shadow-sm border border-slate-200">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Produk</p>
                <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $summary['products'] }}</p>
            </div>
        </div>
    </section>
</div>
@endsection
