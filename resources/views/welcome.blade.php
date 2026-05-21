<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Koperasi Merah Putih</title>
    <meta name="description" content="Platform layanan digital Koperasi Merah Putih untuk anggota, simpan pinjam, UMKM, dan dashboard koperasi desa.">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f8f6f1] text-[#241f1c] antialiased">
    <header class="sticky top-0 z-50 border-b border-black/10 bg-[#f8f6f1]/92 backdrop-blur-xl">
        <nav class="mx-auto flex h-20 max-w-7xl items-center justify-between px-5 sm:px-8">
            <a href="#" class="flex items-center gap-3" aria-label="Koperasi Merah Putih">
                <span class="grid h-11 w-11 place-items-center rounded-lg bg-[#b7192b] text-lg font-extrabold text-white shadow-sm">MP</span>
                <span>
                    <span class="block text-sm font-extrabold uppercase leading-tight">Koperasi</span>
                    <span class="block text-sm font-extrabold uppercase leading-tight text-[#b7192b]">Merah Putih</span>
                </span>
            </a>

            <div class="hidden items-center gap-7 text-sm font-semibold text-[#5e5650] md:flex">
                <a href="#layanan" class="transition hover:text-[#b7192b]">Layanan</a>
                <a href="#dashboard" class="transition hover:text-[#b7192b]">Dashboard</a>
                <a href="#produk" class="transition hover:text-[#b7192b]">Produk</a>
                <a href="#aktivitas" class="transition hover:text-[#b7192b]">Aktivitas</a>
            </div>

            <div class="flex items-center gap-2">
                <a href="#simulasi" class="hidden rounded-lg border border-black/15 px-4 py-2 text-sm font-bold transition hover:border-[#b7192b] hover:text-[#b7192b] sm:inline-flex">Simulasi</a>
                <a href="{{ route('admin.login') }}" class="hidden rounded-lg border border-black/15 bg-white px-4 py-2 text-sm font-bold transition hover:border-[#b7192b] hover:text-[#b7192b] sm:inline-flex">Admin</a>
                <a href="#bergabung" class="rounded-lg bg-[#b7192b] px-4 py-2 text-sm font-bold text-white shadow-sm transition hover:bg-[#941424]">Daftar Anggota</a>
            </div>
        </nav>
    </header>

    <main>
        <section class="border-b border-black/10">
            <div class="mx-auto grid min-h-[calc(100vh-5rem)] max-w-7xl items-center gap-10 px-5 py-10 sm:px-8 lg:grid-cols-[0.92fr_1.08fr] lg:py-12">
                <div class="max-w-2xl">
                    <p class="mb-5 inline-flex rounded-lg border border-[#b7192b]/25 bg-white px-3 py-2 text-xs font-extrabold uppercase text-[#b7192b] shadow-sm">Layanan koperasi desa yang transparan</p>
                    <h1 class="text-4xl font-extrabold leading-[1.05] text-[#241f1c] sm:text-5xl lg:text-6xl">Koperasi Merah Putih</h1>
                    <p class="mt-5 max-w-xl text-lg leading-8 text-[#655c55]">Kelola anggota, simpanan, pinjaman, produk UMKM, dan laporan operasional koperasi dalam satu tampilan yang tenang, cepat dibaca, dan siap dipakai pengurus.</p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a href="#bergabung" class="inline-flex items-center justify-center rounded-lg bg-[#b7192b] px-5 py-3 text-sm font-extrabold text-white shadow-sm transition hover:bg-[#941424]">Buka Layanan Anggota</a>
                        <a href="#dashboard" class="inline-flex items-center justify-center rounded-lg border border-black/15 bg-white px-5 py-3 text-sm font-extrabold text-[#241f1c] transition hover:border-[#b7192b] hover:text-[#b7192b]">Lihat Dashboard</a>
                    </div>

                    <div class="mt-10 grid grid-cols-3 gap-3">
                        <div class="rounded-lg border border-black/10 bg-white p-4 shadow-sm">
                            <p class="text-2xl font-extrabold">1.284</p>
                            <p class="mt-1 text-xs font-bold uppercase text-[#766d66]">Anggota aktif</p>
                        </div>
                        <div class="rounded-lg border border-black/10 bg-white p-4 shadow-sm">
                            <p class="text-2xl font-extrabold">98%</p>
                            <p class="mt-1 text-xs font-bold uppercase text-[#766d66]">Bayar tepat</p>
                        </div>
                        <div class="rounded-lg border border-black/10 bg-white p-4 shadow-sm">
                            <p class="text-2xl font-extrabold">42</p>
                            <p class="mt-1 text-xs font-bold uppercase text-[#766d66]">Mitra UMKM</p>
                        </div>
                    </div>
                </div>

                <div class="relative">
                    <div class="overflow-hidden rounded-lg border border-black/10 bg-white shadow-2xl shadow-black/10">
                        <img src="{{ asset('images/koperasi-hero.png') }}" alt="Suasana layanan Koperasi Merah Putih" class="h-[360px] w-full object-cover sm:h-[500px]">
                    </div>
                    <div class="absolute bottom-5 left-5 right-5 grid gap-3 rounded-lg border border-white/50 bg-white/92 p-4 shadow-xl backdrop-blur md:left-auto md:w-80">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-xs font-extrabold uppercase text-[#b7192b]">Status kas hari ini</p>
                                <p class="mt-1 text-2xl font-extrabold">Rp 428,6 jt</p>
                            </div>
                            <span class="rounded-lg bg-[#157f58] px-3 py-1 text-xs font-extrabold text-white">Sehat</span>
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-sm">
                            <div class="rounded-md bg-[#f8f6f1] p-3">
                                <p class="font-extrabold">126</p>
                                <p class="text-xs font-semibold text-[#766d66]">Transaksi</p>
                            </div>
                            <div class="rounded-md bg-[#f8f6f1] p-3">
                                <p class="font-extrabold">18</p>
                                <p class="text-xs font-semibold text-[#766d66]">Pengajuan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="layanan" class="border-b border-black/10 bg-white">
            <div class="mx-auto max-w-7xl px-5 py-16 sm:px-8">
                <div class="flex flex-col justify-between gap-5 md:flex-row md:items-end">
                    <div>
                        <p class="text-sm font-extrabold uppercase text-[#b7192b]">Layanan utama</p>
                        <h2 class="mt-2 text-3xl font-extrabold">Ruang kerja koperasi yang ringkas</h2>
                    </div>
                    <p class="max-w-xl leading-7 text-[#655c55]">Setiap modul dirancang untuk aktivitas harian pengurus: mencatat, memeriksa, melayani, lalu membuat keputusan tanpa halaman yang berisik.</p>
                </div>

                <div class="mt-10 grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                    @foreach ([
                        ['Simpanan Anggota', 'Setoran pokok, wajib, sukarela, dan riwayat mutasi yang mudah ditelusuri.', '01'],
                        ['Pinjaman Produktif', 'Pengajuan, kelayakan, jadwal angsuran, dan status pembayaran dalam satu alur.', '02'],
                        ['Gerai UMKM', 'Inventori produk warga, pesanan, stok minimum, dan performa penjualan harian.', '03'],
                        ['Rapat & Laporan', 'Agenda, keputusan, berita acara, serta ringkasan keuangan siap cetak.', '04'],
                    ] as $service)
                        <article class="rounded-lg border border-black/10 bg-[#f8f6f1] p-5 transition hover:-translate-y-1 hover:border-[#b7192b]/40 hover:bg-white hover:shadow-lg hover:shadow-black/5">
                            <span class="grid h-10 w-10 place-items-center rounded-md bg-[#241f1c] text-sm font-extrabold text-white">{{ $service[2] }}</span>
                            <h3 class="mt-5 text-lg font-extrabold">{{ $service[0] }}</h3>
                            <p class="mt-3 text-sm leading-6 text-[#655c55]">{{ $service[1] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="dashboard" class="border-b border-black/10">
            <div class="mx-auto grid max-w-7xl gap-8 px-5 py-16 sm:px-8 lg:grid-cols-[0.85fr_1.15fr]">
                <div>
                    <p class="text-sm font-extrabold uppercase text-[#b7192b]">Dashboard pengurus</p>
                    <h2 class="mt-2 text-3xl font-extrabold">Prioritaskan keputusan yang butuh perhatian</h2>
                    <p class="mt-4 leading-7 text-[#655c55]">Komposisi dashboard dibuat padat dan dapat dipindai cepat: kas, risiko pinjaman, antrian layanan, dan produk warga ditampilkan dalam level informasi yang pas.</p>
                </div>

                <div class="grid gap-4">
                    <div class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="text-sm font-bold text-[#766d66]">Arus kas 30 hari</p>
                                <p class="mt-1 text-3xl font-extrabold">+ Rp 86,4 jt</p>
                            </div>
                            <span class="rounded-lg bg-[#e9f7ef] px-3 py-2 text-sm font-extrabold text-[#157f58]">Naik 12,8%</span>
                        </div>
                        <div class="mt-6 grid h-36 grid-cols-12 items-end gap-2">
                            @foreach ([42, 55, 38, 64, 71, 53, 76, 68, 82, 74, 88, 96] as $bar)
                                <span class="rounded-t-md bg-[#b7192b]" style="height: {{ $bar }}%"></span>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-3">
                        <div class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
                            <p class="text-sm font-bold text-[#766d66]">Pinjaman diproses</p>
                            <p class="mt-3 text-3xl font-extrabold">18</p>
                        </div>
                        <div class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
                            <p class="text-sm font-bold text-[#766d66]">Stok perlu isi</p>
                            <p class="mt-3 text-3xl font-extrabold">7</p>
                        </div>
                        <div class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
                            <p class="text-sm font-bold text-[#766d66]">SHU estimasi</p>
                            <p class="mt-3 text-3xl font-extrabold">8,2%</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="simulasi" class="border-b border-black/10 bg-white">
            <div class="mx-auto grid max-w-7xl gap-8 px-5 py-16 sm:px-8 lg:grid-cols-2">
                <div>
                    <p class="text-sm font-extrabold uppercase text-[#b7192b]">Simulasi anggota</p>
                    <h2 class="mt-2 text-3xl font-extrabold" id="simulasi-title">Kalkulasi Simpanan & Pinjaman</h2>
                    <p class="mt-4 leading-7 text-[#655c55]" id="simulasi-desc">Hitung perkiraan hasil bagi hasil SHU atas dana simpanan wajib, pokok, atau sukarela Anda secara akurat.</p>
                    
                    <!-- Tab Buttons -->
                    <div class="mt-8 flex gap-2 rounded-xl bg-[#f8f6f1] border border-black/5 p-1.5 w-fit">
                        <button type="button" onclick="switchSimulasiTab('simpanan')" id="tab-btn-simpanan" class="rounded-lg px-5 py-2.5 text-xs font-extrabold transition bg-[#241f1c] text-white shadow-md">Simulasi Simpanan</button>
                        <button type="button" onclick="switchSimulasiTab('pinjaman')" id="tab-btn-pinjaman" class="rounded-lg px-5 py-2.5 text-xs font-bold transition text-[#655c55] hover:text-[#241f1c]">Simulasi Pinjaman</button>
                    </div>
                </div>

                <div>
                    <!-- PANEL SIMPANAN -->
                    <div id="panel-simpanan" class="rounded-xl border border-black/10 bg-[#f8f6f1] p-6 shadow-sm space-y-6 transition-all duration-300">
                        <div>
                            <div class="flex items-center justify-between">
                                <label for="savingRange" class="text-sm font-extrabold">Simpanan Bulanan</label>
                                <span id="savingLabel" class="text-2xl font-extrabold text-[#b7192b]">Rp 250.000</span>
                            </div>
                            <input id="savingRange" class="mt-4 w-full accent-[#b7192b]" type="range" min="50000" max="5000000" step="50000" value="250000">
                        </div>

                        <div>
                            <div class="flex items-center justify-between">
                                <label for="savingMonthsRange" class="text-sm font-extrabold">Tenor Simpanan</label>
                                <span id="savingMonthsLabel" class="text-lg font-extrabold text-[#241f1c]">12 Bulan</span>
                            </div>
                            <input id="savingMonthsRange" class="mt-4 w-full accent-[#b7192b]" type="range" min="3" max="24" step="3" value="12">
                        </div>

                        <div class="grid gap-3 sm:grid-cols-3">
                            <div class="rounded-lg bg-white p-4 shadow-sm border border-black/5">
                                <p class="text-[10px] font-extrabold uppercase text-[#766d66] tracking-wider">Total Simpanan</p>
                                <p id="savingTotal" class="mt-2 text-lg font-extrabold text-[#241f1c]">Rp 3.000.000</p>
                            </div>
                            <div class="rounded-lg bg-white p-4 shadow-sm border border-black/5">
                                <p class="text-[10px] font-extrabold uppercase text-[#766d66] tracking-wider">Estimasi SHU (8.2%)</p>
                                <p id="savingReturn" class="mt-2 text-lg font-extrabold text-[#157f58]">Rp 246.000</p>
                            </div>
                            <div class="rounded-lg bg-white p-4 shadow-sm border border-black/5">
                                <p class="text-[10px] font-extrabold uppercase text-[#766d66] tracking-wider">Manfaat Total</p>
                                <p id="savingBenefit" class="mt-2 text-lg font-extrabold text-[#b7192b]">Rp 3.246.000</p>
                            </div>
                        </div>
                    </div>

                    <!-- PANEL PINJAMAN -->
                    <div id="panel-pinjaman" class="hidden rounded-xl border border-black/10 bg-[#f8f6f1] p-6 shadow-sm space-y-6 transition-all duration-300">
                        <div>
                            <div class="flex items-center justify-between">
                                <label for="loanAmountRange" class="text-sm font-extrabold">Jumlah Pinjaman</label>
                                <span id="loanAmountLabel" class="text-2xl font-extrabold text-[#b7192b]">Rp 5.000.000</span>
                            </div>
                            <input id="loanAmountRange" class="mt-4 w-full accent-[#b7192b]" type="range" min="1000000" max="50000000" step="500000" value="5000000">
                        </div>

                        <div>
                            <div class="flex items-center justify-between">
                                <label for="loanTenorRange" class="text-sm font-extrabold">Tenor Pinjaman</label>
                                <span id="loanTenorLabel" class="text-lg font-extrabold text-[#241f1c]">12 Bulan</span>
                            </div>
                            <input id="loanTenorRange" class="mt-4 w-full accent-[#b7192b]" type="range" min="3" max="24" step="3" value="12">
                        </div>

                        <div class="grid gap-3 sm:grid-cols-3">
                            <div class="rounded-lg bg-white p-4 shadow-sm border border-black/5">
                                <p class="text-[10px] font-extrabold uppercase text-[#766d66] tracking-wider">Angsuran / Bln</p>
                                <p id="loanInstallment" class="mt-2 text-lg font-extrabold text-[#b7192b]">Rp 466.667</p>
                            </div>
                            <div class="rounded-lg bg-white p-4 shadow-sm border border-black/5">
                                <p class="text-[10px] font-extrabold uppercase text-[#766d66] tracking-wider">Bunga Flat (1%/bln)</p>
                                <p id="loanInterestTotal" class="mt-2 text-lg font-extrabold text-[#655c55]">Rp 50.000</p>
                            </div>
                            <div class="rounded-lg bg-white p-4 shadow-sm border border-black/5">
                                <p class="text-[10px] font-extrabold uppercase text-[#766d66] tracking-wider">Total Pengembalian</p>
                                <p id="loanTotalRepayment" class="mt-2 text-lg font-extrabold text-[#241f1c]">Rp 5.600.000</p>
                            </div>
                        </div>

                        <!-- Amortization Table Collapsible Section -->
                        <div class="border-t border-black/10 pt-4">
                            <button type="button" onclick="toggleAmortization()" class="flex items-center justify-between w-full text-xs font-extrabold uppercase tracking-wider text-[#766d66] hover:text-[#241f1c] transition outline-none">
                                <span>Lihat Rincian Jadwal Angsuran</span>
                                <svg id="amort-chevron" class="h-4 w-4 transform transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
                            </button>
                            <div id="amort-table-wrapper" class="hidden mt-4 overflow-hidden rounded-lg border border-black/10 bg-white max-h-48 overflow-y-auto shadow-sm">
                                <table class="w-full text-left text-xs font-semibold">
                                    <thead class="bg-[#f8f6f1] text-[#766d66] sticky top-0">
                                        <tr>
                                            <th class="px-4 py-2 font-extrabold">Bulan</th>
                                            <th class="px-4 py-2 font-extrabold">Pokok</th>
                                            <th class="px-4 py-2 font-extrabold">Jasa (Bunga)</th>
                                            <th class="px-4 py-2 font-extrabold">Sisa Pinjaman</th>
                                        </tr>
                                    </thead>
                                    <tbody id="amort-table-body" class="divide-y divide-black/5">
                                        <!-- Rows dynamically added by JS -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="produk" class="border-b border-black/10">
            <div class="mx-auto max-w-7xl px-5 py-16 sm:px-8">
                <div class="grid gap-8 lg:grid-cols-[0.75fr_1.25fr]">
                    <div>
                        <p class="text-sm font-extrabold uppercase text-[#b7192b]">Produk warga</p>
                        <h2 class="mt-2 text-3xl font-extrabold">Etalase UMKM sebagai bagian dari layanan</h2>
                    </div>
                    <div class="grid gap-4 md:grid-cols-3">
                        @foreach ([
                            ['Beras Premium Desa', 'Stok 240 kg', 'Rp 14.500/kg'],
                            ['Kopi Robusta Lokal', 'Stok 86 pak', 'Rp 32.000'],
                            ['Paket Sembako Hemat', 'Stok 58 paket', 'Rp 96.000'],
                        ] as $product)
                            <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
                                <div class="mb-5 h-24 rounded-lg bg-[linear-gradient(135deg,#b7192b_0_48%,#ffffff_48%_54%,#157f58_54%)]"></div>
                                <h3 class="font-extrabold">{{ $product[0] }}</h3>
                                <p class="mt-2 text-sm font-semibold text-[#766d66]">{{ $product[1] }}</p>
                                <p class="mt-4 text-xl font-extrabold text-[#b7192b]">{{ $product[2] }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section id="aktivitas" class="bg-white">
            <div class="mx-auto max-w-7xl px-5 py-16 sm:px-8">
                <div class="grid gap-8 lg:grid-cols-[0.9fr_1.1fr]">
                    <div>
                        <p class="text-sm font-extrabold uppercase text-[#b7192b]">Aktivitas terbaru</p>
                        <h2 class="mt-2 text-3xl font-extrabold">Semua jejak layanan mudah diaudit</h2>
                        <p class="mt-4 leading-7 text-[#655c55]">Desain timeline menjaga pengurus tetap tahu apa yang baru terjadi tanpa membuka banyak modul.</p>
                    </div>
                    <div class="rounded-lg border border-black/10">
                        @foreach ([
                            ['09.30', 'Pengajuan pinjaman produktif diterima dari anggota A-1024.', 'Perlu verifikasi'],
                            ['10.15', 'Setoran simpanan wajib tercatat dari 36 anggota.', 'Selesai'],
                            ['11.40', 'Stok paket sembako melewati batas minimum.', 'Butuh restock'],
                            ['13.20', 'Laporan kas harian dibuat oleh bendahara.', 'Siap review'],
                        ] as $activity)
                            <div class="grid gap-3 border-b border-black/10 p-5 last:border-b-0 sm:grid-cols-[5rem_1fr_auto] sm:items-center">
                                <p class="font-extrabold text-[#b7192b]">{{ $activity[0] }}</p>
                                <p class="text-sm font-semibold text-[#4f4741]">{{ $activity[1] }}</p>
                                <span class="w-fit rounded-lg bg-[#f8f6f1] px-3 py-1 text-xs font-extrabold text-[#655c55]">{{ $activity[2] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section id="bergabung" class="bg-[#241f1c] text-white">
            <div class="mx-auto grid max-w-7xl gap-8 px-5 py-14 sm:px-8 lg:grid-cols-[1fr_auto] lg:items-center">
                <div>
                    <p class="text-sm font-extrabold uppercase text-[#ffccd2]">Siap dikembangkan</p>
                    <h2 class="mt-2 text-3xl font-extrabold">Fondasi UI untuk sistem koperasi modern.</h2>
                    <p class="mt-4 max-w-2xl leading-7 text-white/70">Tampilan ini siap dilanjutkan ke autentikasi anggota, CRUD produk, manajemen pinjaman, pembayaran, dan laporan PDF.</p>
                </div>
                <a href="mailto:admin@koperasimerahputih.test" class="inline-flex justify-center rounded-lg bg-white px-5 py-3 text-sm font-extrabold text-[#241f1c] transition hover:bg-[#ffccd2]">Hubungi Pengurus</a>
            </div>
        </section>
    </main>

    <script>
        // Simulasi Tabs Switcher
        function switchSimulasiTab(tab) {
            const btnSimpanan = document.getElementById('tab-btn-simpanan');
            const btnPinjaman = document.getElementById('tab-btn-pinjaman');
            const panelSimpanan = document.getElementById('panel-simpanan');
            const panelPinjaman = document.getElementById('panel-pinjaman');
            const title = document.getElementById('simulasi-title');
            const desc = document.getElementById('simulasi-desc');

            if (tab === 'simpanan') {
                btnSimpanan.className = "rounded-lg px-5 py-2.5 text-xs font-extrabold transition bg-[#241f1c] text-white shadow-md";
                btnPinjaman.className = "rounded-lg px-5 py-2.5 text-xs font-bold transition text-[#655c55] hover:text-[#241f1c]";
                panelSimpanan.classList.remove('hidden');
                panelPinjaman.classList.add('hidden');
                title.textContent = "Kalkulasi Manfaat Simpanan";
                desc.textContent = "Hitung perkiraan hasil bagi hasil SHU atas dana simpanan wajib, pokok, atau sukarela Anda secara akurat.";
            } else {
                btnPinjaman.className = "rounded-lg px-5 py-2.5 text-xs font-extrabold transition bg-[#241f1c] text-white shadow-md";
                btnSimpanan.className = "rounded-lg px-5 py-2.5 text-xs font-bold transition text-[#655c55] hover:text-[#241f1c]";
                panelPinjaman.classList.remove('hidden');
                panelSimpanan.classList.add('hidden');
                title.textContent = "Simulasi Pinjaman Produktif";
                desc.textContent = "Bandingkan nominal pinjaman dengan suku bunga jasa ringan dan periksa jadwal pelunasan bulanan yang transparan.";
                calculateLoan(); // Trigger calculation
            }
        }

        // Collapsible Amortization Table
        function toggleAmortization() {
            const wrapper = document.getElementById('amort-table-wrapper');
            const chevron = document.getElementById('amort-chevron');
            if (wrapper.classList.contains('hidden')) {
                wrapper.classList.remove('hidden');
                chevron.classList.add('rotate-180');
            } else {
                wrapper.classList.add('hidden');
                chevron.classList.remove('rotate-180');
            }
        }

        // Helper Format Rupiah
        function formatRupiah(value) {
            return "Rp " + new Intl.NumberFormat('id-ID').format(Math.round(value));
        }

        // Simulasi Simpanan
        const savingRange = document.getElementById('savingRange');
        const savingMonthsRange = document.getElementById('savingMonthsRange');
        const savingLabel = document.getElementById('savingLabel');
        const savingMonthsLabel = document.getElementById('savingMonthsLabel');
        const savingTotal = document.getElementById('savingTotal');
        const savingReturn = document.getElementById('savingReturn');
        const savingBenefit = document.getElementById('savingBenefit');

        function calculateSaving() {
            if (!savingRange) return;
            const amount = parseInt(savingRange.value);
            const months = parseInt(savingMonthsRange.value);

            savingLabel.textContent = formatRupiah(amount);
            savingMonthsLabel.textContent = months + " Bulan";

            const total = amount * months;
            // 8.2% estimasi pembagian SHU tahunan
            const returnShu = total * (0.082) * (months / 12);
            const benefit = total + returnShu;

            savingTotal.textContent = formatRupiah(total);
            savingReturn.textContent = formatRupiah(returnShu);
            savingBenefit.textContent = formatRupiah(benefit);
        }

        if (savingRange && savingMonthsRange) {
            savingRange.addEventListener('input', calculateSaving);
            savingMonthsRange.addEventListener('input', calculateSaving);
            calculateSaving(); // Initial load
        }

        // Simulasi Pinjaman
        const loanAmountRange = document.getElementById('loanAmountRange');
        const loanTenorRange = document.getElementById('loanTenorRange');
        const loanAmountLabel = document.getElementById('loanAmountLabel');
        const loanTenorLabel = document.getElementById('loanTenorLabel');
        const loanInstallment = document.getElementById('loanInstallment');
        const loanInterestTotal = document.getElementById('loanInterestTotal');
        const loanTotalRepayment = document.getElementById('loanTotalRepayment');
        const amortTableBody = document.getElementById('amort-table-body');

        function calculateLoan() {
            if (!loanAmountRange) return;
            const principal = parseInt(loanAmountRange.value);
            const months = parseInt(loanTenorRange.value);

            loanAmountLabel.textContent = formatRupiah(principal);
            loanTenorLabel.textContent = months + " Bulan";

            // Suku bunga flat 1% per bulan (12% per tahun)
            const monthlyInterestRate = 0.01;
            const interestPerMonth = principal * monthlyInterestRate;
            const principalPerMonth = principal / months;
            const installmentPerMonth = principalPerMonth + interestPerMonth;
            const totalRepayment = installmentPerMonth * months;

            loanInstallment.textContent = formatRupiah(installmentPerMonth);
            loanInterestTotal.textContent = formatRupiah(interestPerMonth);
            loanTotalRepayment.textContent = formatRupiah(totalRepayment);

            // Rebuild Amortization Table
            amortTableBody.innerHTML = '';
            let remaining = principal;
            for (let i = 1; i <= months; i++) {
                remaining -= principalPerMonth;
                const row = `
                    <tr class="hover:bg-[#f8f6f1]/50">
                        <td class="px-4 py-2 text-[#b7192b] font-bold">Bulan ${i}</td>
                        <td class="px-4 py-2">${formatRupiah(principalPerMonth)}</td>
                        <td class="px-4 py-2">${formatRupiah(interestPerMonth)}</td>
                        <td class="px-4 py-2 font-mono text-gray-500">${formatRupiah(Math.max(0, remaining))}</td>
                    </tr>
                `;
                amortTableBody.insertAdjacentHTML('beforeend', row);
            }
        }

        if (loanAmountRange && loanTenorRange) {
            loanAmountRange.addEventListener('input', calculateLoan);
            loanTenorRange.addEventListener('input', calculateLoan);
        }
    </script>
</body>
</html>
