<x-admin.layouts.app title="Detail Rapat">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-extrabold uppercase text-[#b7192b]">Rapat & Keputusan</p>
            <h2 class="mt-1 text-2xl font-extrabold">{{ $meeting->title }}</h2>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.meetings.edit', $meeting) }}" class="rounded-lg border border-black/15 bg-white px-4 py-2 text-sm font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Edit</a>
            <form method="POST" action="{{ route('admin.meetings.destroy', $meeting) }}" onsubmit="return confirm('Yakin hapus rapat ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="rounded-lg border border-black/15 px-4 py-2 text-sm font-extrabold text-[#b7192b] transition hover:bg-[#fff0f0]">Hapus</button>
            </form>
        </div>
    </div>

    <section class="mt-6 grid gap-4 md:grid-cols-3">
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Tanggal</p>
            <p class="mt-3 text-2xl font-extrabold">{{ $meeting->date->format('d/m/Y') }}</p>
        </article>
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Lokasi</p>
            <p class="mt-3 text-2xl font-extrabold">{{ $meeting->location ?? '-' }}</p>
        </article>
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Status</p>
            <p class="mt-3 text-2xl font-extrabold">
                @php
                    $sColors = ['scheduled' => 'text-[#b78103]', 'completed' => 'text-[#157f58]', 'cancelled' => 'text-[#b7192b]'];
                    $sLabels = ['scheduled' => 'Terjadwal', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'];
                @endphp
                <span class="{{ $sColors[$meeting->status] }}">{{ $sLabels[$meeting->status] }}</span>
            </p>
        </article>
    </section>

    @if($meeting->notes)
        <section class="mt-6 rounded-lg border border-black/10 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-extrabold">Notulen</h3>
            <p class="mt-3 text-sm whitespace-pre-line">{{ $meeting->notes }}</p>
        </section>
    @endif

    <section class="mt-6 rounded-lg border border-black/10 bg-white shadow-sm overflow-hidden">
        <div class="p-5 border-b border-black/10 flex justify-between items-center">
            <h3 class="text-lg font-extrabold">Keputusan Rapat</h3>
            <form method="POST" action="{{ route('admin.meetings.decisions.store', $meeting) }}" class="flex gap-2">
                @csrf
                <input type="text" name="decision" placeholder="Tambah keputusan..." required class="w-64 rounded-lg border border-black/15 bg-[#f8f6f1] px-3 py-2 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                <button type="submit" class="rounded-lg bg-[#b7192b] px-4 py-2 text-sm font-extrabold text-white transition hover:bg-[#941424]">+ Tambah</button>
            </form>
        </div>
        @if($meeting->decisions->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#f8f6f1]">
                        <tr>
                            <th class="px-5 py-3 font-extrabold text-[#766d66]">No</th>
                            <th class="px-5 py-3 font-extrabold text-[#766d66]">Keputusan</th>
                            <th class="px-5 py-3 font-extrabold text-[#766d66]">Status</th>
                            <th class="px-5 py-3 font-extrabold text-[#766d66]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/10">
                        @foreach($meeting->decisions as $i => $dec)
                            <tr class="hover:bg-[#f8f6f1]/50">
                                <td class="px-5 py-3">{{ $i + 1 }}</td>
                                <td class="px-5 py-3">{{ $dec->decision }}</td>
                                <td class="px-5 py-3">
                                    <span class="rounded-lg px-2 py-1 text-xs font-extrabold {{ $dec->status === 'completed' ? 'bg-[#e9f7ef] text-[#157f58]' : 'bg-[#fff8e1] text-[#b78103]' }}">
                                        {{ $dec->status === 'completed' ? 'Selesai' : 'Proses' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3">
                                    <div class="flex gap-2">
                                        <form method="POST" action="{{ route('admin.decisions.update', $dec) }}">
                                            @csrf @method('PUT')
                                            <input type="hidden" name="status" value="{{ $dec->status === 'completed' ? 'pending' : 'completed' }}">
                                            <button type="submit" class="rounded-lg border border-black/15 px-3 py-1 text-xs font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">
                                                {{ $dec->status === 'completed' ? 'Batal' : 'Selesai' }}
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.decisions.destroy', $dec) }}" onsubmit="return confirm('Yakin hapus?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="rounded-lg border border-black/15 px-3 py-1 text-xs font-extrabold text-[#b7192b] transition hover:bg-[#fff0f0]">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="px-5 py-8 text-center text-[#766d66]">Belum ada keputusan rapat.</div>
        @endif
    </section>
</x-admin.layouts.app>
