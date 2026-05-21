<x-admin.layouts.app title="Laporan Simpanan">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-extrabold uppercase text-[#b7192b]">Laporan</p>
            <h2 class="mt-1 text-2xl font-extrabold">Rekap Simpanan</h2>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.reports.savings.pdf', request()->only(['date_from', 'date_to', 'type'])) }}" class="rounded-lg border border-black/15 bg-white px-3 py-2 text-sm font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">PDF</a>
            <a href="{{ route('admin.reports.savings.excel', request()->only(['date_from', 'date_to', 'type'])) }}" class="rounded-lg border border-black/15 bg-white px-3 py-2 text-sm font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Excel</a>
        </div>
    </div>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('admin.reports.savings') }}" class="mt-6 rounded-lg border border-black/10 bg-white p-4 shadow-sm flex flex-wrap items-end gap-3">
        <div class="w-48 min-w-[150px]">
            <label for="date_from" class="text-xs font-extrabold uppercase text-[#766d66]">Dari Tanggal</label>
            <input type="date" id="date_from" name="date_from" value="{{ request('date_from') }}" class="mt-1.5 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-3 py-2 text-xs font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
        </div>
        <div class="w-48 min-w-[150px]">
            <label for="date_to" class="text-xs font-extrabold uppercase text-[#766d66]">Sampai Tanggal</label>
            <input type="date" id="date_to" name="date_to" value="{{ request('date_to') }}" class="mt-1.5 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-3 py-2 text-xs font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
        </div>
        <div class="w-48 min-w-[150px]">
            <label for="type" class="text-xs font-extrabold uppercase text-[#766d66]">Jenis Simpanan</label>
            <select id="type" name="type" class="mt-1.5 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-3 py-2 text-xs font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                <option value="">Semua Jenis</option>
                <option value="pokok" {{ request('type') === 'pokok' ? 'selected' : '' }}>Pokok</option>
                <option value="wajib" {{ request('type') === 'wajib' ? 'selected' : '' }}>Wajib</option>
                <option value="sukarela" {{ request('type') === 'sukarela' ? 'selected' : '' }}>Sukarela</option>
            </select>
        </div>
        <button type="submit" class="rounded-lg bg-[#241f1c] text-white hover:bg-[#b7192b] px-5 py-2.5 text-xs font-extrabold transition">Filter</button>
        @if(request()->anyFilled(['date_from', 'date_to', 'type']))
            <a href="{{ route('admin.reports.savings') }}" class="rounded-lg border border-black/15 hover:border-red-500 hover:text-red-500 bg-white px-5 py-2.5 text-xs font-extrabold transition">Reset</a>
        @endif
    </form>

    <section class="mt-6 grid gap-4 md:grid-cols-4">
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Pokok</p>
            <p class="mt-3 text-2xl font-extrabold">Rp {{ number_format($summary['pokok'], 0, ',', '.') }}</p>
        </article>
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Wajib</p>
            <p class="mt-3 text-2xl font-extrabold">Rp {{ number_format($summary['wajib'], 0, ',', '.') }}</p>
        </article>
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Sukarela</p>
            <p class="mt-3 text-2xl font-extrabold">Rp {{ number_format($summary['sukarela'], 0, ',', '.') }}</p>
        </article>
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Total</p>
            <p class="mt-3 text-2xl font-extrabold text-[#b7192b]">Rp {{ number_format($summary['total'], 0, ',', '.') }}</p>
        </article>
    </section>

    <section class="mt-6 rounded-lg border border-black/10 bg-white shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#f8f6f1]">
                    <tr>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Tanggal</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Anggota</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Jenis</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Jumlah</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/10">
                    @forelse($savings as $saving)
                        <tr class="hover:bg-[#f8f6f1]/50">
                            <td class="px-5 py-3">{{ $saving->date->format('d/m/Y') }}</td>
                            <td class="px-5 py-3">{{ $saving->member->name ?? '-' }}</td>
                            <td class="px-5 py-3">
                                <span class="rounded-lg px-2 py-1 text-xs font-extrabold {{ $saving->type === 'pokok' ? 'bg-[#e9f7ef] text-[#157f58]' : ($saving->type === 'wajib' ? 'bg-[#fff8e1] text-[#b78103]' : 'bg-[#e3f2fd] text-[#1565c0]') }}">
                                    {{ ucfirst($saving->type) }}
                                </span>
                            </td>
                            <td class="px-5 py-3 font-extrabold">Rp {{ number_format($saving->amount, 0, ',', '.') }}</td>
                            <td class="px-5 py-3 text-[#766d66]">{{ $saving->notes ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-[#766d66]">Belum ada data simpanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-admin.layouts.app>
