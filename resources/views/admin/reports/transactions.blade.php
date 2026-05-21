<x-admin.layouts.app title="Laporan Transaksi">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-extrabold uppercase text-[#b7192b]">Laporan</p>
            <h2 class="mt-1 text-2xl font-extrabold">Rekap Transaksi Kas</h2>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.reports.transactions.pdf', request()->only(['date_from', 'date_to', 'type'])) }}" class="rounded-lg border border-black/15 bg-white px-3 py-2 text-sm font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">PDF</a>
            <a href="{{ route('admin.reports.transactions.excel', request()->only(['date_from', 'date_to', 'type'])) }}" class="rounded-lg border border-black/15 bg-white px-3 py-2 text-sm font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Excel</a>
        </div>
    </div>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('admin.reports.transactions') }}" class="mt-6 rounded-lg border border-black/10 bg-white p-4 shadow-sm flex flex-wrap items-end gap-3">
        <div class="w-48 min-w-[150px]">
            <label for="date_from" class="text-xs font-extrabold uppercase text-[#766d66]">Dari Tanggal</label>
            <input type="date" id="date_from" name="date_from" value="{{ request('date_from') }}" class="mt-1.5 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-3 py-2 text-xs font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
        </div>
        <div class="w-48 min-w-[150px]">
            <label for="date_to" class="text-xs font-extrabold uppercase text-[#766d66]">Sampai Tanggal</label>
            <input type="date" id="date_to" name="date_to" value="{{ request('date_to') }}" class="mt-1.5 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-3 py-2 text-xs font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
        </div>
        <div class="w-48 min-w-[150px]">
            <label for="type" class="text-xs font-extrabold uppercase text-[#766d66]">Tipe Transaksi</label>
            <select id="type" name="type" class="mt-1.5 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-3 py-2 text-xs font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                <option value="">Semua Tipe</option>
                <option value="income" {{ request('type') === 'income' ? 'selected' : '' }}>Masuk</option>
                <option value="expense" {{ request('type') === 'expense' ? 'selected' : '' }}>Keluar</option>
            </select>
        </div>
        <button type="submit" class="rounded-lg bg-[#241f1c] text-white hover:bg-[#b7192b] px-5 py-2.5 text-xs font-extrabold transition">Filter</button>
        @if(request()->anyFilled(['date_from', 'date_to', 'type']))
            <a href="{{ route('admin.reports.transactions') }}" class="rounded-lg border border-black/15 hover:border-red-500 hover:text-red-500 bg-white px-5 py-2.5 text-xs font-extrabold transition">Reset</a>
        @endif
    </form>

    <section class="mt-6 grid gap-4 md:grid-cols-3">
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Kas Masuk</p>
            <p class="mt-3 text-2xl font-extrabold text-[#157f58]">Rp {{ number_format($summary['income'], 0, ',', '.') }}</p>
        </article>
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Kas Keluar</p>
            <p class="mt-3 text-2xl font-extrabold text-[#b7192b]">Rp {{ number_format($summary['expense'], 0, ',', '.') }}</p>
        </article>
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Saldo</p>
            <p class="mt-3 text-2xl font-extrabold">Rp {{ number_format($summary['balance'], 0, ',', '.') }}</p>
        </article>
    </section>

    <section class="mt-6 rounded-lg border border-black/10 bg-white shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#f8f6f1]">
                    <tr>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Tanggal</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Jenis</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Kategori</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Jumlah</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Deskripsi</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Anggota</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/10">
                    @forelse($transactions as $t)
                        <tr class="hover:bg-[#f8f6f1]/50">
                            <td class="px-5 py-3">{{ $t->date->format('d/m/Y') }}</td>
                            <td class="px-5 py-3">
                                <span class="rounded-lg px-2 py-1 text-xs font-extrabold {{ $t->type === 'income' ? 'bg-[#e9f7ef] text-[#157f58]' : 'bg-[#fff0f0] text-[#b7192b]' }}">
                                    {{ $t->type === 'income' ? 'Masuk' : 'Keluar' }}
                                </span>
                            </td>
                            <td class="px-5 py-3">{{ $t->category }}</td>
                            <td class="px-5 py-3 font-extrabold {{ $t->type === 'income' ? 'text-[#157f58]' : 'text-[#b7192b]' }}">Rp {{ number_format($t->amount, 0, ',', '.') }}</td>
                            <td class="px-5 py-3 text-[#766d66]">{{ $t->description ?? '-' }}</td>
                            <td class="px-5 py-3">{{ $t->member->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-[#766d66]">Belum ada transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-admin.layouts.app>
