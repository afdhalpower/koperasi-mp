<x-admin.layouts.app title="Anggota">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-extrabold uppercase text-[#b7192b]">Manajemen Anggota</p>
            <h2 class="mt-1 text-2xl font-extrabold">Daftar Anggota</h2>
        </div>
        <a href="{{ route('admin.members.create') }}" class="inline-flex items-center justify-center rounded-lg bg-[#b7192b] px-5 py-3 text-sm font-extrabold text-white shadow-sm transition hover:bg-[#941424]">+ Tambah Anggota</a>
    </div>

    <section class="mt-6 rounded-lg border border-black/10 bg-white p-5 shadow-sm">
        <form method="GET" class="flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[200px]">
                <label class="text-xs font-extrabold uppercase text-[#766d66]">Cari</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama, NIK, No. Anggota..." class="mt-1 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-2 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
            </div>
            <div>
                <label class="text-xs font-extrabold uppercase text-[#766d66]">Status</label>
                <select name="status" class="mt-1 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-2 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                    <option value="">Semua</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Non-aktif</option>
                </select>
            </div>
            <button type="submit" class="rounded-lg border border-black/15 bg-white px-4 py-2 text-sm font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Filter</button>
            @if(request()->hasAny(['search','status']))
                <a href="{{ route('admin.members.index') }}" class="rounded-lg border border-black/15 px-4 py-2 text-sm font-extrabold text-[#b7192b]">Reset</a>
            @endif
        </form>
    </section>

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
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Simpanan</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Pinjaman</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/10">
                    @forelse($members as $member)
                        <tr class="hover:bg-[#f8f6f1]/50">
                            <td class="px-5 py-3 font-extrabold">{{ $member->member_number }}</td>
                            <td class="px-5 py-3">{{ $member->name }}</td>
                            <td class="px-5 py-3 text-[#766d66]">{{ $member->nik }}</td>
                            <td class="px-5 py-3 text-[#766d66]">{{ $member->phone ?? '-' }}</td>
                            <td class="px-5 py-3">
                                <span class="rounded-lg px-2 py-1 text-xs font-extrabold {{ $member->status === 'active' ? 'bg-[#e9f7ef] text-[#157f58]' : 'bg-[#fff0f0] text-[#b7192b]' }}">
                                    {{ $member->status === 'active' ? 'Aktif' : 'Non-aktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-3">{{ $member->savings_count }}</td>
                            <td class="px-5 py-3">{{ $member->loans_count }}</td>
                            <td class="px-5 py-3">
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.members.show', $member) }}" class="rounded-lg bg-[#241f1c] text-white px-3 py-1 text-xs font-extrabold transition hover:bg-[#b7192b]">Detail</a>
                                    <a href="{{ route('admin.members.edit', $member) }}" class="rounded-lg border border-black/15 px-3 py-1 text-xs font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Edit</a>
                                    <form method="POST" action="{{ route('admin.members.destroy', $member) }}" onsubmit="return confirm('Yakin hapus anggota ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-black/15 px-3 py-1 text-xs font-extrabold text-[#b7192b] transition hover:bg-[#fff0f0]">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-8 text-center text-[#766d66]">Belum ada data anggota.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t border-black/10">{{ $members->links() }}</div>
    </section>
</x-admin.layouts.app>
