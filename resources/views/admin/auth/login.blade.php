<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - Koperasi Merah Putih</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f8f6f1] text-[#241f1c] antialiased">
    <main class="grid min-h-screen lg:grid-cols-[1fr_0.9fr]">
        <section class="hidden border-r border-black/10 bg-[#241f1c] p-10 text-white lg:flex lg:flex-col lg:justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <span class="grid h-12 w-12 place-items-center rounded-lg bg-[#b7192b] text-lg font-extrabold">MP</span>
                <span>
                    <span class="block text-sm font-extrabold uppercase leading-tight">Koperasi</span>
                    <span class="block text-sm font-extrabold uppercase leading-tight text-[#ffccd2]">Merah Putih</span>
                </span>
            </a>

            <div>
                <p class="text-sm font-extrabold uppercase text-[#ffccd2]">Akses terbatas</p>
                <h1 class="mt-3 max-w-xl text-5xl font-extrabold leading-tight">Panel kerja khusus admin koperasi.</h1>
                <p class="mt-5 max-w-lg leading-7 text-white/70">Masuk untuk mengelola anggota, simpanan, pinjaman, produk UMKM, transaksi, laporan, rapat, dan pengaturan sistem.</p>
            </div>

            <p class="text-sm font-semibold text-white/50">Koperasi Merah Putih</p>
        </section>

        <section class="flex items-center justify-center px-5 py-12 sm:px-8">
            <div class="w-full max-w-md">
                <a href="{{ url('/') }}" class="mb-8 flex items-center gap-3 lg:hidden">
                    <span class="grid h-11 w-11 place-items-center rounded-lg bg-[#b7192b] text-lg font-extrabold text-white">MP</span>
                    <span class="text-sm font-extrabold uppercase leading-tight">Koperasi Merah Putih</span>
                </a>

                <div class="rounded-lg border border-black/10 bg-white p-6 shadow-xl shadow-black/5">
                    <p class="text-sm font-extrabold uppercase text-[#b7192b]">Login admin</p>
                    <h2 class="mt-2 text-3xl font-extrabold">Masuk ke dashboard</h2>

                    <form method="POST" action="{{ route('admin.login.store') }}" class="mt-8 space-y-5">
                        @csrf

                        <div>
                            <label for="email" class="text-sm font-extrabold">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email', 'admin@koperasimerahputih.test') }}" required autofocus class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                            @error('email')
                                <p class="mt-2 text-sm font-semibold text-[#b7192b]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="text-sm font-extrabold">Password</label>
                            <input id="password" name="password" type="password" required class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                            @error('password')
                                <p class="mt-2 text-sm font-semibold text-[#b7192b]">{{ $message }}</p>
                            @enderror
                        </div>

                        <label class="flex items-center gap-3 text-sm font-bold text-[#655c55]">
                            <input name="remember" type="checkbox" class="h-4 w-4 accent-[#b7192b]">
                            Ingat sesi admin
                        </label>

                        <button class="w-full rounded-lg bg-[#b7192b] px-5 py-3 text-sm font-extrabold text-white transition hover:bg-[#941424]">Masuk</button>
                    </form>

                    <!-- Development Mode Helper -->
                    <div class="mt-6 rounded-xl border border-amber-500/25 bg-amber-50/60 p-5 backdrop-blur-sm">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="relative flex h-2 w-2">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-500"></span>
                                </span>
                                <span class="text-xs font-extrabold uppercase tracking-wider text-amber-800">Mode Development</span>
                            </div>
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-amber-700 bg-amber-100 px-2 py-0.5 rounded">Default Admin</span>
                        </div>

                        <div class="mt-4 space-y-2.5">
                            <div class="flex items-center justify-between rounded-lg bg-white border border-black/5 px-3 py-2.5 text-xs font-semibold shadow-sm">
                                <span class="text-[#766d66]">Email</span>
                                <div class="flex items-center gap-2 font-mono text-[#241f1c]">
                                    <span>admin@koperasimerahputih.test</span>
                                    <button type="button" onclick="const btn = this; navigator.clipboard.writeText('admin@koperasimerahputih.test').then(() => { const orig = btn.innerHTML; btn.innerHTML = '<span class=\'text-emerald-600 font-bold\'>✓</span>'; setTimeout(() => btn.innerHTML = orig, 1500); })" class="text-black/40 hover:text-[#b7192b] transition p-0.5" title="Salin Email">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" /></svg>
                                    </button>
                                </div>
                            </div>
                            <div class="flex items-center justify-between rounded-lg bg-white border border-black/5 px-3 py-2.5 text-xs font-semibold shadow-sm">
                                <span class="text-[#766d66]">Password</span>
                                <div class="flex items-center gap-2 font-mono text-[#241f1c]">
                                    <span>password</span>
                                    <button type="button" onclick="const btn = this; navigator.clipboard.writeText('password').then(() => { const orig = btn.innerHTML; btn.innerHTML = '<span class=\'text-emerald-600 font-bold\'>✓</span>'; setTimeout(() => btn.innerHTML = orig, 1500); })" class="text-black/40 hover:text-[#b7192b] transition p-0.5" title="Salin Password">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" /></svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="button" onclick="document.getElementById('email').value = 'admin@koperasimerahputih.test'; document.getElementById('password').value = 'password';" class="flex w-full items-center justify-center gap-2 rounded-lg bg-[#b7192b] hover:bg-[#941424] py-2.5 text-xs font-extrabold text-white shadow-sm transition active:scale-[0.98]">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                                Isi Kredensial Otomatis
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
