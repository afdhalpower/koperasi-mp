<x-admin.layouts.app title="Detail Pinjaman">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-extrabold uppercase text-[#b7192b]">Pinjaman {{ $loan->loan_code }}</p>
            <h2 class="mt-1 text-2xl font-extrabold">{{ $loan->member->name ?? '-' }}</h2>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.loans.edit', $loan) }}" class="rounded-lg border border-black/15 bg-white px-4 py-2 text-sm font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Edit</a>
            <form method="POST" action="{{ route('admin.loans.destroy', $loan) }}" onsubmit="return confirm('Yakin hapus pinjaman ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="rounded-lg border border-black/15 px-4 py-2 text-sm font-extrabold text-[#b7192b] transition hover:bg-[#fff0f0]">Hapus</button>
            </form>
        </div>
    </div>

    <section class="mt-6 grid gap-4 md:grid-cols-3">
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Jumlah Pinjaman</p>
            <p class="mt-3 text-2xl font-extrabold">Rp {{ number_format($loan->amount, 0, ',', '.') }}</p>
        </article>
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Total Pengembalian</p>
            <p class="mt-3 text-2xl font-extrabold text-[#b7192b]">Rp {{ number_format($loan->total_repayment, 0, ',', '.') }}</p>
        </article>
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Angsuran / Bulan</p>
            <p class="mt-3 text-2xl font-extrabold">Rp {{ number_format($loan->installment_amount, 0, ',', '.') }}</p>
        </article>
    </section>

    <section class="mt-6 rounded-lg border border-black/10 bg-white p-6 shadow-sm">
        <h3 class="text-lg font-extrabold">Informasi Pinjaman</h3>
        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <div><span class="text-sm font-bold text-[#766d66]">Bunga:</span> {{ $loan->interest_rate }}%</div>
            <div><span class="text-sm font-bold text-[#766d66]">Tenor:</span> {{ $loan->tenor_months }} bulan</div>
            <div><span class="text-sm font-bold text-[#766d66]">Status:</span> {{ ucfirst($loan->status) }}</div>
            <div><span class="text-sm font-bold text-[#766d66]">Tujuan:</span> {{ $loan->purpose ?? '-' }}</div>
            <div><span class="text-sm font-bold text-[#766d66]">Disetujui:</span> {{ $loan->approved_at?->format('d/m/Y') ?? '-' }}</div>
            <div><span class="text-sm font-bold text-[#766d66]">Progress:</span> {{ number_format($loan->progress_percentage, 1) }}%</div>
        </div>
    </section>

    @if($loan->installments->count() > 0)
        <section class="mt-6 rounded-lg border border-black/10 bg-white shadow-sm overflow-hidden">
            <div class="p-5 border-b border-black/10">
                <h3 class="text-lg font-extrabold">Jadwal Angsuran</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#f8f6f1]">
                        <tr>
                            <th class="px-5 py-3 font-extrabold text-[#766d66]">No</th>
                            <th class="px-5 py-3 font-extrabold text-[#766d66]">Jatuh Tempo</th>
                            <th class="px-5 py-3 font-extrabold text-[#766d66]">Jumlah</th>
                            <th class="px-5 py-3 font-extrabold text-[#766d66]">Dibayar</th>
                            <th class="px-5 py-3 font-extrabold text-[#766d66]">Status</th>
                            <th class="px-5 py-3 font-extrabold text-[#766d66]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/10">
                        @foreach($loan->installments as $inst)
                            <tr class="hover:bg-[#f8f6f1]/50">
                                <td class="px-5 py-3">{{ $inst->installment_number }}</td>
                                <td class="px-5 py-3">{{ $inst->due_date->format('d/m/Y') }}</td>
                                <td class="px-5 py-3">Rp {{ number_format($inst->amount, 0, ',', '.') }}</td>
                                <td class="px-5 py-3">Rp {{ number_format($inst->paid_amount, 0, ',', '.') }}</td>
                                <td class="px-5 py-3">
                                    <span class="rounded-lg px-2 py-1 text-xs font-extrabold {{ $inst->status === 'paid' ? 'bg-[#e9f7ef] text-[#157f58]' : ($inst->status === 'late' ? 'bg-[#fff0f0] text-[#b7192b]' : 'bg-[#fff8e1] text-[#b78103]') }}">
                                        {{ $inst->status === 'paid' ? 'Lunas' : ($inst->status === 'late' ? 'Terlambat' : 'Menunggu') }}
                                    </span>
                                </td>
                                <td class="px-5 py-3">
                                    @if($inst->status !== 'paid')
                                        <form method="POST" action="{{ route('admin.loans.installments.pay', [$loan, $inst]) }}" class="flex gap-2">
                                            @csrf
                                            <input type="number" name="amount" value="{{ $inst->amount }}" required class="w-28 rounded-lg border border-black/15 bg-[#f8f6f1] px-2 py-1 text-xs font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                                            <input type="date" name="paid_at" value="{{ now()->format('Y-m-d') }}" required class="w-32 rounded-lg border border-black/15 bg-[#f8f6f1] px-2 py-1 text-xs font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                                            <button type="submit" class="rounded-lg bg-[#157f58] px-3 py-1 text-xs font-extrabold text-white transition hover:bg-[#0f5c3f]">Bayar</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-[#766d66]">{{ $inst->paid_at?->format('d/m/Y') }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif
</x-admin.layouts.app>
