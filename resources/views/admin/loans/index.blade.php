<x-admin.layouts.app title="Pinjaman">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-extrabold uppercase text-[#b7192b]">Pinjaman Anggota</p>
            <h2 class="mt-1 text-2xl font-extrabold">Daftar Pinjaman</h2>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.loans.simulator') }}" class="inline-flex items-center justify-center rounded-lg border border-black/15 bg-white px-5 py-3 text-sm font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Kalkulator Simulasi</a>
            <a href="{{ route('admin.loans.create') }}" class="inline-flex items-center justify-center rounded-lg bg-[#b7192b] px-5 py-3 text-sm font-extrabold text-white shadow-sm transition hover:bg-[#941424]">+ Ajukan Pinjaman</a>
        </div>
    </div>

    <section class="mt-6 grid gap-4 md:grid-cols-4">
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Menunggu</p>
            <p class="mt-3 text-2xl font-extrabold text-[#b78103]">{{ $summary['pending'] }}</p>
        </article>
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Disetujui</p>
            <p class="mt-3 text-2xl font-extrabold text-[#157f58]">{{ $summary['approved'] }}</p>
        </article>
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Lunas</p>
            <p class="mt-3 text-2xl font-extrabold">{{ $summary['paid'] }}</p>
        </article>
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Total Pinjaman</p>
            <p class="mt-3 text-2xl font-extrabold text-[#b7192b]">Rp {{ number_format($summary['total_amount'], 0, ',', '.') }}</p>
        </article>
    </section>

    <section class="mt-6 rounded-lg border border-black/10 bg-white p-5 shadow-sm">
        <form method="GET" class="flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[200px]">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, kode pinjaman..." class="w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-2 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
            </div>
            <div>
                <select name="status" class="w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-2 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Lunas</option>
                </select>
            </div>
            <button type="submit" class="rounded-lg border border-black/15 bg-white px-4 py-2 text-sm font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Filter</button>
        </form>
    </section>

    <section class="mt-6 rounded-lg border border-black/10 bg-white shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#f8f6f1]">
                    <tr>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Kode</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Anggota</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Jumlah</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Tenor</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Status</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/10">
                    @forelse($loans as $loan)
                        <tr class="hover:bg-[#f8f6f1]/50">
                            <td class="px-5 py-3 font-extrabold">{{ $loan->loan_code }}</td>
                            <td class="px-5 py-3">{{ $loan->member->name ?? '-' }}</td>
                            <td class="px-5 py-3">Rp {{ number_format($loan->amount, 0, ',', '.') }}</td>
                            <td class="px-5 py-3">{{ $loan->tenor_months }} bln</td>
                            <td class="px-5 py-3">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-[#fff8e1] text-[#b78103]',
                                        'approved' => 'bg-[#e9f7ef] text-[#157f58]',
                                        'rejected' => 'bg-[#fff0f0] text-[#b7192b]',
                                        'paid' => 'bg-[#e3f2fd] text-[#1565c0]',
                                    ];
                                    $statusLabels = [
                                        'pending' => 'Menunggu',
                                        'approved' => 'Disetujui',
                                        'rejected' => 'Ditolak',
                                        'paid' => 'Lunas',
                                    ];
                                @endphp
                                <span class="rounded-lg px-2 py-1 text-xs font-extrabold {{ $statusColors[$loan->status] }}">
                                    {{ $statusLabels[$loan->status] }}
                                </span>
                            </td>
                            <td class="px-5 py-3">
                                <a href="{{ route('admin.loans.show', $loan) }}" class="rounded-lg border border-black/15 px-3 py-1 text-xs font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-[#766d66]">Belum ada data pinjaman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t border-black/10">{{ $loans->links() }}</div>
    </section>
</x-admin.layouts.app>
