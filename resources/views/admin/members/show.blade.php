<x-admin.layouts.app title="Detail Anggota">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-extrabold uppercase text-[#b7192b]">Detail Anggota</p>
            <h2 class="mt-1 text-2xl font-extrabold">{{ $member->name }}</h2>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.members.edit', $member) }}" class="rounded-lg border border-black/15 bg-white px-4 py-2 text-sm font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Edit Profil</a>
            <a href="{{ route('admin.members.index') }}" class="rounded-lg bg-[#241f1c] px-4 py-2 text-sm font-extrabold text-white transition hover:bg-[#b7192b]">Kembali</a>
        </div>
    </div>

    <!-- Profil & Statistik Ringkas -->
    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <!-- Kartu Profil -->
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm lg:col-span-1">
            <h3 class="text-sm font-extrabold uppercase text-[#766d66] border-b border-black/5 pb-2">Informasi Pribadi</h3>
            <div class="mt-4 space-y-3.5 text-xs">
                <div>
                    <span class="block text-[#766d66] font-bold">Nomor Anggota</span>
                    <span class="mt-0.5 block font-extrabold text-sm text-[#b7192b]">{{ $member->member_number }}</span>
                </div>
                <div>
                    <span class="block text-[#766d66] font-bold">NIK</span>
                    <span class="mt-0.5 block font-semibold">{{ $member->nik }}</span>
                </div>
                <div>
                    <span class="block text-[#766d66] font-bold">Status Keaktifan</span>
                    <span class="mt-1 inline-block rounded-lg px-2.5 py-0.5 text-[11px] font-extrabold {{ $member->status === 'active' ? 'bg-[#e9f7ef] text-[#157f58]' : 'bg-[#fff0f0] text-[#b7192b]' }}">
                        {{ $member->status === 'active' ? 'Aktif' : 'Non-aktif' }}
                    </span>
                </div>
                <div>
                    <span class="block text-[#766d66] font-bold">Telepon / Email</span>
                    <span class="mt-0.5 block font-semibold">{{ $member->phone ?? '-' }} / {{ $member->email ?? '-' }}</span>
                </div>
                <div>
                    <span class="block text-[#766d66] font-bold">Jenis Kelamin</span>
                    <span class="mt-0.5 block font-semibold">{{ $member->gender === 'male' ? 'Laki-laki' : ($member->gender === 'female' ? 'Perempuan' : '-') }}</span>
                </div>
                <div>
                    <span class="block text-[#766d66] font-bold">Tempat, Tanggal Lahir</span>
                    <span class="mt-0.5 block font-semibold">{{ $member->birth_place ?? '-' }}, {{ $member->birth_date ? $member->birth_date->format('d/m/Y') : '-' }}</span>
                </div>
                <div>
                    <span class="block text-[#766d66] font-bold">Pekerjaan</span>
                    <span class="mt-0.5 block font-semibold">{{ $member->occupation ?? '-' }}</span>
                </div>
                <div>
                    <span class="block text-[#766d66] font-bold">Alamat</span>
                    <span class="mt-0.5 block font-semibold">{{ $member->address ?? '-' }}</span>
                </div>
                <div>
                    <span class="block text-[#766d66] font-bold">Tanggal Bergabung</span>
                    <span class="mt-0.5 block font-semibold">{{ $member->join_date->format('d F Y') }}</span>
                </div>
            </div>
        </article>

        <!-- Ringkasan Finansial -->
        <div class="lg:col-span-2 space-y-6">
            <div class="grid gap-4 sm:grid-cols-2">
                <!-- Total Tabungan -->
                <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
                    <p class="text-xs font-bold text-[#766d66] uppercase">Total Saldo Simpanan</p>
                    <p class="mt-2 text-3xl font-extrabold text-[#157f58]">Rp {{ number_format($member->savings->sum('amount'), 0, ',', '.') }}</p>
                    <div class="mt-4 grid grid-cols-3 gap-2 border-t border-black/5 pt-3 text-[11px]">
                        <div>
                            <span class="block text-[#766d66] font-bold">Pokok</span>
                            <span class="font-extrabold">Rp {{ number_format($member->savings->where('type', 'pokok')->sum('amount'), 0, ',', '.') }}</span>
                        </div>
                        <div>
                            <span class="block text-[#766d66] font-bold">Wajib</span>
                            <span class="font-extrabold">Rp {{ number_format($member->savings->where('type', 'wajib')->sum('amount'), 0, ',', '.') }}</span>
                        </div>
                        <div>
                            <span class="block text-[#766d66] font-bold">Sukarela</span>
                            <span class="font-extrabold">Rp {{ number_format($member->savings->where('type', 'sukarela')->sum('amount'), 0, ',', '.') }}</span>
                        </div>
                    </div>
                </article>

                <!-- Status Pinjaman -->
                @php
                    $activeLoans = $member->loans->where('status', 'approved');
                    $paidLoans = $member->loans->where('status', 'paid');
                    $totalBorrowed = $activeLoans->sum('amount');
                    $totalRepay = $activeLoans->sum('total_repayment');
                    $totalPaid = $activeLoans->flatMap->installments->sum('paid_amount');
                    $outstanding = $totalRepay - $totalPaid;
                @endphp
                <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
                    <p class="text-xs font-bold text-[#766d66] uppercase">Sisa Pinjaman Aktif</p>
                    <p class="mt-2 text-3xl font-extrabold text-[#b7192b]">Rp {{ number_format($outstanding, 0, ',', '.') }}</p>
                    <div class="mt-4 grid grid-cols-2 gap-2 border-t border-black/5 pt-3 text-[11px]">
                        <div>
                            <span class="block text-[#766d66] font-bold">Total Pinjaman</span>
                            <span class="font-extrabold text-black">Rp {{ number_format($totalBorrowed, 0, ',', '.') }}</span>
                        </div>
                        <div>
                            <span class="block text-[#766d66] font-bold">Telah Dibayar</span>
                            <span class="font-extrabold text-black">Rp {{ number_format($totalPaid, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </article>
            </div>

            <!-- Tab Detail Riwayat Simpanan -->
            <div class="rounded-lg border border-black/10 bg-white shadow-sm overflow-hidden">
                <div class="bg-[#f8f6f1] px-5 py-3 border-b border-black/10 flex items-center justify-between">
                    <h4 class="font-extrabold text-sm">Riwayat Simpanan</h4>
                    <span class="rounded-full bg-white px-2.5 py-0.5 text-xs font-extrabold text-[#655c55]">{{ $member->savings->count() }} Transaksi</span>
                </div>
                <div class="max-h-64 overflow-y-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#f8f6f1]/55 sticky top-0 border-b border-black/5">
                            <tr>
                                <th class="px-5 py-2.5 font-extrabold text-[#766d66]">Tanggal</th>
                                <th class="px-5 py-2.5 font-extrabold text-[#766d66]">Jenis</th>
                                <th class="px-5 py-2.5 font-extrabold text-[#766d66]">Jumlah</th>
                                <th class="px-5 py-2.5 font-extrabold text-[#766d66]">Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-black/10">
                            @forelse($member->savings->sortByDesc('date') as $saving)
                                <tr class="hover:bg-[#f8f6f1]/30">
                                    <td class="px-5 py-2.5">{{ $saving->date->format('d/m/Y') }}</td>
                                    <td class="px-5 py-2.5">
                                        <span class="rounded px-1.5 py-0.5 text-[10px] font-extrabold {{ $saving->type === 'pokok' ? 'bg-[#e9f7ef] text-[#157f58]' : ($saving->type === 'wajib' ? 'bg-[#fff8e1] text-[#b78103]' : 'bg-[#e3f2fd] text-[#1565c0]') }}">
                                            {{ ucfirst($saving->type) }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-2.5 font-extrabold text-black">Rp {{ number_format($saving->amount, 0, ',', '.') }}</td>
                                    <td class="px-5 py-2.5 text-[#766d66] truncate max-w-[200px]" title="{{ $saving->notes }}">{{ $saving->notes ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-6 text-center text-[#766d66]">Belum ada riwayat simpanan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab Detail Pinjaman -->
            <div class="rounded-lg border border-black/10 bg-white shadow-sm overflow-hidden">
                <div class="bg-[#f8f6f1] px-5 py-3 border-b border-black/10 flex items-center justify-between">
                    <h4 class="font-extrabold text-sm">Riwayat & Daftar Pinjaman</h4>
                    <span class="rounded-full bg-white px-2.5 py-0.5 text-xs font-extrabold text-[#655c55]">{{ $member->loans->count() }} Pengajuan</span>
                </div>
                <div class="max-h-64 overflow-y-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#f8f6f1]/55 sticky top-0 border-b border-black/5">
                            <tr>
                                <th class="px-5 py-2.5 font-extrabold text-[#766d66]">Kode</th>
                                <th class="px-5 py-2.5 font-extrabold text-[#766d66]">Jumlah</th>
                                <th class="px-5 py-2.5 font-extrabold text-[#766d66]">Tenor</th>
                                <th class="px-5 py-2.5 font-extrabold text-[#766d66]">Sisa Saldo</th>
                                <th class="px-5 py-2.5 font-extrabold text-[#766d66]">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-black/10">
                            @forelse($member->loans->sortByDesc('created_at') as $loan)
                                @php
                                    $paid = $loan->installments->sum('paid_amount');
                                    $loanOutstanding = $loan->status === 'approved' ? ($loan->total_repayment - $paid) : 0;
                                @endphp
                                <tr class="hover:bg-[#f8f6f1]/30">
                                    <td class="px-5 py-2.5 font-bold">{{ $loan->loan_code }}</td>
                                    <td class="px-5 py-2.5">Rp {{ number_format($loan->amount, 0, ',', '.') }}</td>
                                    <td class="px-5 py-2.5">{{ $loan->tenor_months }} bln</td>
                                    <td class="px-5 py-2.5 font-extrabold {{ $loanOutstanding > 0 ? 'text-[#b7192b]' : 'text-black' }}">
                                        {{ $loan->status === 'approved' ? 'Rp '.number_format($loanOutstanding, 0, ',', '.') : '-' }}
                                    </td>
                                    <td class="px-5 py-2.5">
                                        @php
                                            $colors = ['pending' => 'bg-[#fff8e1] text-[#b78103]', 'approved' => 'bg-[#e9f7ef] text-[#157f58]', 'rejected' => 'bg-[#fff0f0] text-[#b7192b]', 'paid' => 'bg-[#e3f2fd] text-[#1565c0]'];
                                            $labels = ['pending' => 'Menunggu', 'approved' => 'Aktif', 'rejected' => 'Ditolak', 'paid' => 'Lunas'];
                                        @endphp
                                        <span class="rounded px-1.5 py-0.5 text-[10px] font-extrabold {{ $colors[$loan->status] }}">{{ $labels[$loan->status] }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-6 text-center text-[#766d66]">Belum ada data pinjaman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-admin.layouts.app>
