<x-admin.layouts.app title="Estimasi SHU">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-extrabold uppercase text-[#b7192b]">Laporan</p>
            <h2 class="mt-1 text-2xl font-extrabold">Estimasi Sisa Hasil Usaha (SHU)</h2>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.reports.shu.pdf') }}" class="rounded-lg border border-black/15 bg-white px-3 py-2 text-sm font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">PDF</a>
            <a href="{{ route('admin.reports.shu.excel') }}" class="rounded-lg border border-black/15 bg-white px-3 py-2 text-sm font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Excel</a>
        </div>
    </div>

    <section class="mt-6 grid gap-4 md:grid-cols-3">
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Total Simpanan</p>
            <p class="mt-3 text-2xl font-extrabold">Rp {{ number_format($totalSavings, 0, ',', '.') }}</p>
        </article>
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Pinjaman Disetujui</p>
            <p class="mt-3 text-2xl font-extrabold text-[#b7192b]">Rp {{ number_format($totalLoans, 0, ',', '.') }}</p>
        </article>
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Bunga Pinjaman</p>
            <p class="mt-3 text-2xl font-extrabold text-[#157f58]">Rp {{ number_format($loanInterest, 0, ',', '.') }}</p>
        </article>
    </section>

    <section class="mt-6 grid gap-4 md:grid-cols-3">
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Total Pendapatan</p>
            <p class="mt-3 text-2xl font-extrabold text-[#157f58]">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
        </article>
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Total Pengeluaran</p>
            <p class="mt-3 text-2xl font-extrabold text-[#b7192b]">Rp {{ number_format($totalExpense, 0, ',', '.') }}</p>
        </article>
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Estimasi SHU</p>
            <p class="mt-3 text-3xl font-extrabold text-[#b7192b]">Rp {{ number_format($shu, 0, ',', '.') }}</p>
        </article>
    </section>

    <section class="mt-6 rounded-lg border border-black/10 bg-[#241f1c] p-6 text-white">
        <p class="text-sm font-extrabold uppercase text-[#ffccd2]">Perhitungan</p>
        <div class="mt-4 space-y-2 text-white/80">
            <p>SHU = Total Pendapatan + Bunga Pinjaman - Total Pengeluaran</p>
            <p>SHU = Rp {{ number_format($totalIncome, 0, ',', '.') }} + Rp {{ number_format($loanInterest, 0, ',', '.') }} - Rp {{ number_format($totalExpense, 0, ',', '.') }}</p>
            <p class="text-xl font-extrabold text-white">SHU = Rp {{ number_format($shu, 0, ',', '.') }}</p>
        </div>
        <div class="mt-6 rounded-lg bg-white/[0.08] p-4">
            <p class="text-sm font-bold text-white/60">Anggota Aktif: <span class="text-white font-extrabold">{{ $memberCount }}</span></p>
            @if($memberCount > 0)
                <p class="mt-2 text-sm font-bold text-white/60">Estimasi SHU per Anggota: <span class="text-white font-extrabold">Rp {{ number_format($shu / $memberCount, 0, ',', '.') }}</span></p>
            @endif
        </div>
    </section>

    @if($shu > 0 && $memberCount > 0)
    <section class="mt-6 rounded-lg border border-black/10 bg-white p-6 shadow-sm">
        <p class="text-xs font-extrabold uppercase text-[#b7192b]">Aksi Distribusi</p>
        <h3 class="mt-1 text-lg font-extrabold">Pembagian SHU ke Anggota Aktif</h3>
        <p class="mt-2 text-xs text-[#766d66] leading-relaxed">
            Fitur ini akan mendistribusikan nominal SHU secara proporsional kepada semua anggota aktif berdasarkan persentase jumlah simpanan mereka. Hasil pembagian akan dimasukkan ke dalam saldo <strong>Simpanan Sukarela</strong> masing-masing anggota.
        </p>

        <form action="{{ route('admin.reports.shu.distribute') }}" method="POST" class="mt-6 flex flex-col gap-4 sm:flex-row sm:items-end">
            @csrf
            <div class="flex-1">
                <label for="amount" class="block text-xs font-bold uppercase text-[#766d66] mb-2">Jumlah SHU Yang Dibagikan (Rp)</label>
                <div class="relative max-w-md">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-bold text-[#766d66]">Rp</span>
                    <input type="number" id="amount" name="amount" value="{{ round($shu) }}" min="1" max="{{ round($shu * 10) }}" step="1" required class="w-full rounded-lg border border-black/15 bg-[#f8f6f1]/55 py-2.5 pl-9 pr-4 text-sm font-extrabold outline-none focus:border-[#b7192b] focus:bg-white" />
                </div>
            </div>
            <button type="submit" onclick="return confirm('Apakah Anda yakin ingin membagikan SHU secara proporsional kepada seluruh anggota aktif? Tindakan ini akan menambah saldo simpanan sukarela anggota dan mencatat transaksi pengeluaran penyeimbang.')" class="rounded-lg bg-[#b7192b] px-6 py-2.5 text-sm font-extrabold text-white shadow-sm transition hover:bg-[#941424] h-fit">Proses Distribusi SHU</button>
        </form>
    </section>
    @endif
</x-admin.layouts.app>
