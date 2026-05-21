<x-admin.layouts.app title="Rapat">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-extrabold uppercase text-[#b7192b]">Rapat & Keputusan</p>
            <h2 class="mt-1 text-2xl font-extrabold">Daftar Rapat</h2>
        </div>
        <a href="{{ route('admin.meetings.create') }}" class="inline-flex items-center justify-center rounded-lg bg-[#b7192b] px-5 py-3 text-sm font-extrabold text-white shadow-sm transition hover:bg-[#941424]">+ Jadwalkan Rapat</a>
    </div>

    <section class="mt-6 rounded-lg border border-black/10 bg-white p-5 shadow-sm">
        <form method="GET" class="flex flex-wrap items-end gap-3">
            <div>
                <select name="status" class="w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-2 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                    <option value="">Semua Status</option>
                    <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>Terjadwal</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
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
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Judul</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Tanggal</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Lokasi</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Keputusan</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Status</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/10">
                    @forelse($meetings as $m)
                        <tr class="hover:bg-[#f8f6f1]/50">
                            <td class="px-5 py-3 font-extrabold">{{ $m->title }}</td>
                            <td class="px-5 py-3">{{ $m->date->format('d/m/Y') }}</td>
                            <td class="px-5 py-3">{{ $m->location ?? '-' }}</td>
                            <td class="px-5 py-3">{{ $m->decisions_count }}</td>
                            <td class="px-5 py-3">
                                @php
                                    $sColors = ['scheduled' => 'bg-[#fff8e1] text-[#b78103]', 'completed' => 'bg-[#e9f7ef] text-[#157f58]', 'cancelled' => 'bg-[#fff0f0] text-[#b7192b]'];
                                    $sLabels = ['scheduled' => 'Terjadwal', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'];
                                @endphp
                                <span class="rounded-lg px-2 py-1 text-xs font-extrabold {{ $sColors[$m->status] }}">{{ $sLabels[$m->status] }}</span>
                            </td>
                            <td class="px-5 py-3">
                                <a href="{{ route('admin.meetings.show', $m) }}" class="rounded-lg border border-black/15 px-3 py-1 text-xs font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-[#766d66]">Belum ada rapat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t border-black/10">{{ $meetings->links() }}</div>
    </section>
</x-admin.layouts.app>
