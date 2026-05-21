<x-admin.layouts.app title="Laporan Anggota">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-extrabold uppercase text-[#b7192b]">Laporan</p>
            <h2 class="mt-1 text-2xl font-extrabold">Daftar Anggota</h2>
        </div>
        <div class="flex items-center gap-2">
            <span class="w-fit rounded-lg bg-[#f8f6f1] px-3 py-2 text-sm font-extrabold text-[#655c55]">{{ $members->count() }} anggota</span>
            <a href="{{ route('admin.reports.members.pdf', request()->only(['search', 'status'])) }}" class="rounded-lg border border-black/15 bg-white px-3 py-2 text-sm font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">PDF</a>
            <a href="{{ route('admin.reports.members.excel', request()->only(['search', 'status'])) }}" class="rounded-lg border border-black/15 bg-white px-3 py-2 text-sm font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Excel</a>
        </div>
    </div>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('admin.reports.members') }}" class="mt-6 rounded-lg border border-black/10 bg-white p-4 shadow-sm flex flex-wrap items-end gap-3">
        <div class="flex-1 min-w-[200px]">
            <label for="search" class="text-xs font-extrabold uppercase text-[#766d66]">Cari Nama / NIK</label>
            <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Cari nama atau NIK..." class="mt-1.5 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-3 py-2 text-xs font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
        </div>
        <div class="w-48 min-w-[150px]">
            <label for="status" class="text-xs font-extrabold uppercase text-[#766d66]">Status Anggota</label>
            <select id="status" name="status" class="mt-1.5 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-3 py-2 text-xs font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                <option value="">Semua Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Non-aktif</option>
            </select>
        </div>
        <button type="submit" class="rounded-lg bg-[#241f1c] text-white hover:bg-[#b7192b] px-5 py-2.5 text-xs font-extrabold transition">Filter</button>
        @if(request()->anyFilled(['search', 'status']))
            <a href="{{ route('admin.reports.members') }}" class="rounded-lg border border-black/15 hover:border-red-500 hover:text-red-500 bg-white px-5 py-2.5 text-xs font-extrabold transition">Reset</a>
        @endif
    </form>

    <section class="mt-6 rounded-lg border border-black/10 bg-white shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#f8f6f1]">
                    <tr>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">No. Anggota</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Nama</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">NIK</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Telepon</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Status</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Total Simpanan</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Pinjaman Aktif</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/10">
                    @forelse($members as $member)
                        <tr class="hover:bg-[#f8f6f1]/50">
                            <td class="px-5 py-3 font-extrabold">{{ $member->member_number }}</td>
                            <td class="px-5 py-3">{{ $member->name }}</td>
                            <td class="px-5 py-3">{{ $member->nik }}</td>
                            <td class="px-5 py-3">{{ $member->phone ?? '-' }}</td>
                            <td class="px-5 py-3">
                                <span class="rounded-lg px-2 py-1 text-xs font-extrabold {{ $member->status === 'active' ? 'bg-[#e9f7ef] text-[#157f58]' : 'bg-[#fff0f0] text-[#b7192b]' }}">
                                    {{ $member->status === 'active' ? 'Aktif' : 'Non-aktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-3">Rp {{ number_format($member->savings->sum('amount'), 0, ',', '.') }}</td>
                            <td class="px-5 py-3">{{ $member->loans->where('status', 'approved')->count() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-8 text-center text-[#766d66]">Belum ada anggota.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-admin.layouts.app>
