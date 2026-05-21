<x-admin.layouts.app title="Transaksi">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-extrabold uppercase text-[#b7192b]">Transaksi Kas</p>
            <h2 class="mt-1 text-2xl font-extrabold">Daftar Transaksi</h2>
        </div>
        <a href="{{ route('admin.transactions.create') }}" class="inline-flex items-center justify-center rounded-lg bg-[#b7192b] px-5 py-3 text-sm font-extrabold text-white shadow-sm transition hover:bg-[#941424]">+ Catat Transaksi</a>
    </div>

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
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Aksi</th>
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
                            <td class="px-5 py-3 text-[#766d66]">{{ Str::limit($t->description, 40) }}</td>
                            <td class="px-5 py-3">
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.transactions.edit', $t) }}" class="rounded-lg border border-black/15 px-3 py-1 text-xs font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Edit</a>
                                    <form method="POST" action="{{ route('admin.transactions.destroy', $t) }}" onsubmit="return confirm('Yakin hapus?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-black/15 px-3 py-1 text-xs font-extrabold text-[#b7192b] transition hover:bg-[#fff0f0]">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-[#766d66]">Belum ada transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t border-black/10">{{ $transactions->links() }}</div>
    </section>
</x-admin.layouts.app>
