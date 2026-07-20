@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="grid gap-8 lg:grid-cols-[1.3fr_0.9fr]">
        <div class="rounded-[2rem] bg-white p-8 shadow-lg shadow-slate-200/40 border border-slate-200">
            <div class="flex flex-col gap-4">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-sky-600">Dukungan Pelanggan</p>
                    <h2 class="mt-3 text-3xl font-semibold text-slate-900">Hubungi Toko Kelontong Sepakat</h2>
                </div>
                <p class="text-slate-600">Jika Anda butuh bantuan, ingin menanyakan stok, atau ingin memesan barang khusus, tim kami siap membantu.</p>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-[1.75rem] bg-slate-50 p-6">
                        <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Alamat</p>
                        <p class="mt-2 text-slate-900">Jl. Contoh No. 12, Kota Anda</p>
                    </div>
                    <div class="rounded-[1.75rem] bg-slate-50 p-6">
                        <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Telepon</p>
                        <p class="mt-2 text-slate-900">0812-3456-7890</p>
                    </div>
                    <div class="rounded-[1.75rem] bg-slate-50 p-6">
                        <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Jam buka</p>
                        <p class="mt-2 text-slate-900">08:00 - 20:00 setiap hari</p>
                    </div>
                    <div class="rounded-[1.75rem] bg-slate-50 p-6">
                        <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Layanan</p>
                        <p class="mt-2 text-slate-900">Pesan antar dan layanan pelanggan cepat.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="rounded-[2rem] bg-sky-600 p-8 text-white shadow-lg shadow-sky-500/20">
            <div class="space-y-6">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-cyan-200">Kirim Pesan</p>
                    <h3 class="mt-3 text-2xl font-semibold">Butuh bantuan atau special order?</h3>
                </div>

                @if(session('success'))
                    <div class="rounded-3xl bg-white/10 p-4 text-sm text-white/90">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ url('/contact/send') }}" method="POST" class="space-y-4">
                    @csrf
                    <label class="block text-sm font-semibold text-white/90">Nama</label>
                    <input name="name" type="text" placeholder="Nama Anda" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-sm text-white outline-none transition focus:border-white focus:bg-white/20" required />
                    <label class="block text-sm font-semibold text-white/90">No. HP</label>
                    <input name="phone" type="text" placeholder="0812xxxxxx" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-sm text-white outline-none transition focus:border-white focus:bg-white/20" required />
                    <label class="block text-sm font-semibold text-white/90">Pesan</label>
                    <textarea name="message" rows="5" placeholder="Tulis pesan Anda di sini" class="w-full rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-sm text-white outline-none transition focus:border-white focus:bg-white/20" required></textarea>
                    <button type="submit" class="w-full rounded-full bg-white px-5 py-3 text-sm font-semibold text-sky-700 transition hover:bg-slate-100">Kirim Pesan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
