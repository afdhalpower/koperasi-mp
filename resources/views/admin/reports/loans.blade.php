<x-admin.layouts.app title="Laporan Pinjaman">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-extrabold uppercase text-[#b7192b]">Laporan</p>
            <h2 class="mt-1 text-2xl font-extrabold">Rekap Pinjaman</h2>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.reports.loans.pdf', request()->only(['status', 'tenor'])) }}" class="rounded-lg border border-black/15 bg-white px-3 py-2 text-sm font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">PDF</a>
            <a href="{{ route('admin.reports.loans.excel', request()->only(['status', 'tenor'])) }}" class="rounded-lg border border-black/15 bg-white px-3 py-2 text-sm font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Excel</a>
        </div>
    </div>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('admin.reports.loans') }}" class="mt-6 rounded-lg border border-black/10 bg-white p-4 shadow-sm flex flex-wrap items-end gap-3">
        <div class="w-48 min-w-[150px]">
            <label for="status" class="text-xs font-extrabold uppercase text-[#766d66]">Status Pinjaman</label>
            <select id="status" name="status" class="mt-1.5 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-3 py-2 text-xs font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Lunas</option>
            </select>
        </div>
        <div class="w-48 min-w-[150px]">
            <label for="tenor" class="text-xs font-extrabold uppercase text-[#766d66]">Tenor (Bulan)</label>
            <select id="tenor" name="tenor" class="mt-1.5 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-3 py-2 text-xs font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                <option value="">Semua Tenor</option>
                <option value="3" {{ request('tenor') === '3' ? 'selected' : '' }}>3 Bulan</option>
                <option value="6" {{ request('tenor') === '6' ? 'selected' : '' }}>6 Bulan</option>
                <option value="12" {{ request('tenor') === '12' ? 'selected' : '' }}>12 Bulan</option>
                <option value="18" {{ request('tenor') === '18' ? 'selected' : '' }}>18 Bulan</option>
                <option value="24" {{ request('tenor') === '24' ? 'selected' : '' }}>24 Bulan</option>
            </select>
        </div>
        <button type="submit" class="rounded-lg bg-[#241f1c] text-white hover:bg-[#b7192b] px-5 py-2.5 text-xs font-extrabold transition">Filter</button>
        @if(request()->anyFilled(['status', 'tenor']))
            <a href="{{ route('admin.reports.loans') }}" class="rounded-lg border border-black/15 hover:border-red-500 hover:text-red-500 bg-white px-5 py-2.5 text-xs font-extrabold transition">Reset</a>
        @endif
    </form>

    <section class="mt-6 rounded-lg border border-black/10 bg-white shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#f8f6f1]">
                    <tr>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Kode</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Anggota</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Jumlah</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Bunga</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Total</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Tenor</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Dibayar</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/10">
                    @forelse($loans as $loan)
                        <tr class="hover:bg-[#f8f6f1]/50">
                            <td class="px-5 py-3 font-extrabold">{{ $loan->loan_code }}</td>
                            <td class="px-5 py-3">{{ $loan->member->name ?? '-' }}</td>
                            <td class="px-5 py-3">Rp {{ number_format($loan->amount, 0, ',', '.') }}</td>
                            <td class="px-5 py-3">{{ $loan->interest_rate }}%</td>
                            <td class="px-5 py-3">Rp {{ number_format($loan->total_repayment, 0, ',', '.') }}</td>
                            <td class="px-5 py-3">{{ $loan->tenor_months }} bln</td>
                            <td class="px-5 py-3">Rp {{ number_format($loan->installments->sum('paid_amount'), 0, ',', '.') }}</td>
                            <td class="px-5 py-3">
                                @php
                                    $colors = ['pending' => 'bg-[#fff8e1] text-[#b78103]', 'approved' => 'bg-[#e9f7ef] text-[#157f58]', 'rejected' => 'bg-[#fff0f0] text-[#b7192b]', 'paid' => 'bg-[#e3f2fd] text-[#1565c0]'];
                                    $labels = ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'paid' => 'Lunas'];
                                @endphp
                                <span class="rounded-lg px-2 py-1 text-xs font-extrabold {{ $colors[$loan->status] }}">{{ $labels[$loan->status] }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-5 py-8 text-center text-[#766d66]">Belum ada data pinjaman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-admin.layouts.app>
