<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Admin Toko Kelontong</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <div class="mx-auto flex min-h-screen max-w-7xl items-center justify-center px-4 py-10 sm:px-6 lg:px-8">
        <div class="grid w-full overflow-hidden rounded-[2rem] bg-white shadow-[0_25px_80px_rgba(15,23,42,0.08)] md:grid-cols-2">
            <div class="relative flex flex-col justify-between bg-gradient-to-br from-slate-900 via-cyan-700 to-emerald-500 px-8 py-10 text-white sm:px-12 sm:py-14">
                <div>
                    <div class="inline-flex h-14 w-14 items-center justify-center rounded-3xl bg-white/15 text-2xl font-bold text-white shadow-lg shadow-slate-950/20">
                        Σ
                    </div>
                    <div class="mt-10 space-y-6">
                        <p class="text-sm uppercase tracking-[0.3em] text-slate-100/80">Kasir Online POS</p>
                        <h1 class="max-w-xl text-4xl font-semibold leading-tight sm:text-5xl">Kasir Online POS</h1>
                        <p class="max-w-lg text-base leading-7 text-slate-100/85">Proses Transaksi Serba Digital dan Otomatis untuk HP, Tablet, & Desktop</p>
                    </div>
                </div>

                <div class="relative mx-auto my-4 w-full max-w-[440px] h-[300px] flex items-center justify-center">
                    <!-- 1. Monitor PC Desktop (Paling Belakang Kiri - Paling Tinggi) -->
                    <div class="absolute left-[-20px] -top-[65px] w-[400px] z-10 drop-shadow-2xl">
                        <img src="{{ asset('pos-mockup1.png') }}" alt="Desktop POS" class="w-full h-auto object-contain">
                    </div>

                    <!-- 2. Tablet (Di Depan Layar Kanan PC - Geser Kanan Agak Turun) -->
                    <div class="absolute -right-[75px] top-[135px] w-[230px] z-20 drop-shadow-2xl">
                        <img src="{{ asset('pos-mockup2.png') }}" alt="Tablet POS" class="w-full h-auto object-contain">
                    </div>

                    <!-- 3. Smartphone HP (Paling Depan - Tegak Lurus di Antara PC & Tablet) -->
                    <div class="absolute left-[210px] bottom-[-70px] w-[100px] z-30 drop-shadow-2xl">
                        <img src="{{ asset('pos-mockup3.png') }}" alt="Mobile POS" class="w-full h-auto object-contain">
                    </div>
                </div>
            </div>

            <div class="flex flex-col justify-center px-8 py-10 sm:px-12 sm:py-14">
                <div class="mx-auto w-full max-w-md">
                    <div class="mb-8">
                        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Masuk</p>
                        <h2 class="mt-3 text-3xl font-semibold text-slate-950">Selamat datang kembali</h2>
                        <p class="mt-2 text-sm leading-6 text-slate-500">Masukkan email dan kata sandi Anda untuk mengakses dashboard toko.</p>
                    </div>

                    @if(session('success'))
                        <div class="mb-4 rounded-3xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.submit') }}" class="space-y-6">
                        @csrf
                        <div>
                            <label for="email" class="mb-2 block text-sm font-medium text-slate-700">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus placeholder="name@example.com" class="w-full rounded-3xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100" />
                            @error('email')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="mb-2 block text-sm font-medium text-slate-700">Kata Sandi</label>
                            <div class="relative">
                                <input id="password" name="password" type="password" required placeholder="••••••••" class="w-full rounded-3xl border border-slate-200 bg-white px-4 py-3 pr-12 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100" />
                                <button type="button" id="togglePassword" class="absolute right-3 top-1/2 -translate-y-1/2 rounded-full bg-slate-100 px-3 py-2 text-slate-500 transition hover:bg-slate-200">
                                    <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between gap-4 text-sm text-slate-600">
                            <label class="inline-flex items-center gap-3">
                                <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
                                Ingat Saya
                            </label>
                            @if(Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="font-semibold text-blue-600 transition hover:text-blue-500">Lupa Kata Sandi?</a>
                            @endif
                        </div>

                        <button type="submit" class="inline-flex w-full items-center justify-center rounded-3xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-500">Masuk</button>
                    </form>

                    <p class="mt-6 text-center text-sm text-slate-500">Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-500">Daftar sekarang</a></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const passwordInput = document.getElementById('password');
            const togglePassword = document.getElementById('togglePassword');
            const eyeIcon = document.getElementById('eyeIcon');

            togglePassword.addEventListener('click', function () {
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';
                eyeIcon.innerHTML = isPassword
                    ? '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>'
                    : '<path d="M17.94 17.94A10.05 10.05 0 0 1 12 20c-7 0-11-8-11-8 .99-1.96 2.4-3.68 4.18-4.94M9.88 9.88A3 3 0 0 1 14.12 14.12"/><path d="M1 1l22 22"/>';
            });
        });
    </script>
</body>
</html>
