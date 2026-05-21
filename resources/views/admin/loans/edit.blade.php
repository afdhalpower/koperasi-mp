<x-admin.layouts.app title="Edit Pinjaman">
    <div>
        <p class="text-sm font-extrabold uppercase text-[#b7192b]">Pinjaman {{ $loan->loan_code }}</p>
        <h2 class="mt-1 text-2xl font-extrabold">Edit Data Pinjaman</h2>
    </div>

    <form method="POST" action="{{ route('admin.loans.update', $loan) }}" class="mt-6 max-w-3xl space-y-5 rounded-lg border border-black/10 bg-white p-6 shadow-sm">
        @csrf @method('PUT')
        <div>
            <label class="text-sm font-extrabold">Anggota <span class="text-[#b7192b]">*</span></label>
            <select name="member_id" required class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                <option value="">Pilih anggota</option>
                @foreach($members as $m)
                    <option value="{{ $m->id }}" {{ old('member_id', $loan->member_id) == $m->id ? 'selected' : '' }}>{{ $m->name }} ({{ $m->member_number }})</option>
                @endforeach
            </select>
            @error('member_id')<p class="mt-1 text-xs font-bold text-[#b7192b]">{{ $message }}</p>@enderror
        </div>
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="text-sm font-extrabold">Jumlah Pinjaman (Rp) <span class="text-[#b7192b]">*</span></label>
                <input type="number" name="amount" value="{{ old('amount', $loan->amount) }}" required min="100000" class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                @error('amount')<p class="mt-1 text-xs font-bold text-[#b7192b]">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="text-sm font-extrabold">Bunga (%) <span class="text-[#b7192b]">*</span></label>
                <input type="number" name="interest_rate" value="{{ old('interest_rate', $loan->interest_rate) }}" required min="0" max="100" step="0.01" class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                @error('interest_rate')<p class="mt-1 text-xs font-bold text-[#b7192b]">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="text-sm font-extrabold">Tenor (bulan) <span class="text-[#b7192b]">*</span></label>
                <input type="number" name="tenor_months" value="{{ old('tenor_months', $loan->tenor_months) }}" required min="1" max="60" class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                @error('tenor_months')<p class="mt-1 text-xs font-bold text-[#b7192b]">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="text-sm font-extrabold">Status <span class="text-[#b7192b]">*</span></label>
                <select name="status" required class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                    <option value="pending" {{ old('status', $loan->status) === 'pending' ? 'selected' : '' }}>Menunggu</option>
                    <option value="approved" {{ old('status', $loan->status) === 'approved' ? 'selected' : '' }}>Disetujui</option>
                    <option value="rejected" {{ old('status', $loan->status) === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    <option value="paid" {{ old('status', $loan->status) === 'paid' ? 'selected' : '' }}>Lunas</option>
                </select>
                @error('status')<p class="mt-1 text-xs font-bold text-[#b7192b]">{{ $message }}</p>@enderror
            </div>
        </div>
        <div>
            <label class="text-sm font-extrabold">Tujuan Pinjaman</label>
            <textarea name="purpose" rows="2" class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">{{ old('purpose', $loan->purpose) }}</textarea>
        </div>
        <div class="flex gap-3 pt-2">
            <a href="{{ route('admin.loans.show', $loan) }}" class="rounded-lg border border-black/15 bg-white px-5 py-3 text-sm font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Batal</a>
            <button type="submit" class="rounded-lg bg-[#b7192b] px-5 py-3 text-sm font-extrabold text-white transition hover:bg-[#941424]">Simpan Perubahan</button>
        </div>
    </form>
</x-admin.layouts.app>
