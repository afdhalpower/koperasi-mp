<x-admin.layouts.app title="Simpanan">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-extrabold uppercase text-[#b7192b]">Simpanan Anggota</p>
            <h2 class="mt-1 text-2xl font-extrabold">Daftar Simpanan</h2>
        </div>
        <a href="{{ route('admin.savings.create') }}" class="inline-flex items-center justify-center rounded-lg bg-[#b7192b] px-5 py-3 text-sm font-extrabold text-white shadow-sm transition hover:bg-[#941424]">+ Catat Simpanan</a>
    </div>

    <section class="mt-6 grid gap-4 md:grid-cols-4">
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Simpanan Pokok</p>
            <p class="mt-3 text-2xl font-extrabold">Rp {{ number_format($summary['pokok'], 0, ',', '.') }}</p>
        </article>
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Simpanan Wajib</p>
            <p class="mt-3 text-2xl font-extrabold">Rp {{ number_format($summary['wajib'], 0, ',', '.') }}</p>
        </article>
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Simpanan Sukarela</p>
            <p class="mt-3 text-2xl font-extrabold">Rp {{ number_format($summary['sukarela'], 0, ',', '.') }}</p>
        </article>
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Total Keseluruhan</p>
            <p class="mt-3 text-2xl font-extrabold text-[#b7192b]">Rp {{ number_format($summary['total'], 0, ',', '.') }}</p>
        </article>
    </section>

    <section class="mt-6 rounded-lg border border-black/10 bg-white p-5 shadow-sm">
        <form method="GET" class="flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[200px]">
                <label class="text-xs font-extrabold uppercase text-[#766d66]">Cari anggota</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama atau nomor anggota..." class="mt-1 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-2 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
            </div>
            <div>
                <label class="text-xs font-extrabold uppercase text-[#766d66]">Jenis</label>
                <select name="type" class="mt-1 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-2 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                    <option value="">Semua</option>
                    <option value="pokok" {{ request('type') === 'pokok' ? 'selected' : '' }}>Pokok</option>
                    <option value="wajib" {{ request('type') === 'wajib' ? 'selected' : '' }}>Wajib</option>
                    <option value="sukarela" {{ request('type') === 'sukarela' ? 'selected' : '' }}>Sukarela</option>
                </select>
            </div>
            <div>
                <label class="text-xs font-extrabold uppercase text-[#766d66]">Dari</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="mt-1 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-2 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
            </div>
            <div>
                <label class="text-xs font-extrabold uppercase text-[#766d66]">Sampai</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="mt-1 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-2 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
            </div>
            <button type="submit" class="rounded-lg border border-black/15 bg-white px-4 py-2 text-sm font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Filter</button>
        </form>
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
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/10">
                    @forelse($savings as $saving)
                        <tr class="hover:bg-[#f8f6f1]/50">
                            <td class="px-5 py-3">{{ $saving->date->format('d/m/Y') }}</td>
                            <td class="px-5 py-3 font-extrabold">{{ $saving->member->name ?? '-' }}</td>
                            <td class="px-5 py-3">
                                <span class="rounded-lg px-2 py-1 text-xs font-extrabold {{ $saving->type === 'pokok' ? 'bg-[#e9f7ef] text-[#157f58]' : ($saving->type === 'wajib' ? 'bg-[#fff8e1] text-[#b78103]' : 'bg-[#e3f2fd] text-[#1565c0]') }}">
                                    {{ ucfirst($saving->type) }}
                                </span>
                            </td>
                            <td class="px-5 py-3 font-extrabold">Rp {{ number_format($saving->amount, 0, ',', '.') }}</td>
                            <td class="px-5 py-3">
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.savings.edit', $saving) }}" class="rounded-lg border border-black/15 px-3 py-1 text-xs font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Edit</a>
                                    <form method="POST" action="{{ route('admin.savings.destroy', $saving) }}" onsubmit="return confirm('Yakin hapus?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-black/15 px-3 py-1 text-xs font-extrabold text-[#b7192b] transition hover:bg-[#fff0f0]">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-[#766d66]">Belum ada data simpanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t border-black/10">{{ $savings->links() }}</div>
    </section>
</x-admin.layouts.app>
