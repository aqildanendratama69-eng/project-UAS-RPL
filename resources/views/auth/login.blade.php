<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Admin Toko Kelontong</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f3f4f6] text-gray-900">
    <div class="mx-auto flex min-h-screen max-w-6xl items-center justify-center px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid w-full gap-8 rounded-[2rem] bg-white p-8 shadow-[0_20px_80px_rgba(15,23,42,0.08)] md:grid-cols-[1.3fr_1fr] lg:p-12">
            <div class="flex flex-col justify-center gap-6 px-4 py-6 sm:px-8">
                <div class="inline-flex h-12 w-12 items-center justify-center rounded-3xl bg-blue-600 text-white shadow-lg shadow-blue-600/20">
                    <span class="text-lg font-bold">Σ</span>
                </div>
                <div class="space-y-4">
                    <p class="text-sm font-semibold uppercase tracking-[0.32em] text-blue-600">POS System</p>
                    <h1 class="text-4xl font-bold tracking-tight text-slate-950">Selamat datang kembali</h1>
                    <p class="max-w-xl text-base leading-7 text-slate-600">Masuk untuk mengelola produk, stok, dan transaksi toko Anda dengan cepat dan mudah.</p>
                </div>
                <div class="grid gap-4 rounded-3xl border border-gray-100 bg-slate-50 p-6 text-sm text-slate-600">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-blue-600 shadow-sm">A</div>
                        <div>
                            <p class="font-semibold text-slate-900">Admin Kelontong</p>
                            <p class="text-xs">Akses penuh halaman dashboard dan inventaris.</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-blue-600 shadow-sm">P</div>
                        <div>
                            <p class="font-semibold text-slate-900">Portfolio</p>
                            <p class="text-xs">Pantau penjualan dan laporan dengan mudah.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-[2rem] bg-slate-950 p-8 text-white shadow-xl shadow-slate-950/10 sm:p-10">
                <div class="mb-8">
                    <p class="text-sm uppercase tracking-[0.3em] text-blue-300">Login</p>
                    <h2 class="mt-4 text-3xl font-semibold text-white">Masuk ke akun Anda</h2>
                    <p class="mt-2 text-sm text-slate-300">Masukkan email dan kata sandi untuk melanjutkan.</p>
                </div>

                @if(session('success'))
                    <div class="mb-4 rounded-2xl border border-green-500/20 bg-green-50 p-4 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}" class="space-y-6">
                    @csrf
                    <div>
                        <label for="email" class="mb-2 block text-sm font-medium text-slate-200">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="w-full rounded-3xl border border-slate-700 bg-slate-950/90 px-4 py-3 text-sm text-white outline-none placeholder:text-slate-500 focus:border-blue-400 focus:ring-2 focus:ring-blue-400/20" placeholder="name@example.com">
                        @error('email')
                            <p class="mt-2 text-sm text-red-300">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="password" class="mb-2 block text-sm font-medium text-slate-200">Kata Sandi</label>
                        <input id="password" name="password" type="password" required class="w-full rounded-3xl border border-slate-700 bg-slate-950/90 px-4 py-3 text-sm text-white outline-none placeholder:text-slate-500 focus:border-blue-400 focus:ring-2 focus:ring-blue-400/20" placeholder="••••••••">
                        @error('password')
                            <p class="mt-2 text-sm text-red-300">{{ $message }}</p>
                        @enderror
                    </div>
                    @if($errors->has('email'))
                        <div class="rounded-2xl bg-red-500/10 px-4 py-3 text-sm text-red-200">{{ $errors->first('email') }}</div>
                    @endif
                    <button type="submit" class="inline-flex w-full items-center justify-center rounded-3xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-500">Masuk</button>
                </form>
                <div class="mt-6 text-center text-sm text-slate-400">
                    Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-white hover:text-blue-300">Daftar sekarang</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
