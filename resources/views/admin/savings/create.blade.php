<x-admin.layouts.app title="Catat Simpanan">
    <div class="max-w-xl">
        <p class="text-sm font-extrabold uppercase text-[#b7192b]">Simpanan Anggota</p>
        <h2 class="mt-1 text-2xl font-extrabold">Catat Simpanan Baru</h2>

        <form method="POST" action="{{ route('admin.savings.store') }}" class="mt-6 space-y-5 rounded-lg border border-black/10 bg-white p-6 shadow-sm">
            @csrf
            <div>
                <label class="text-sm font-extrabold">Anggota <span class="text-[#b7192b]">*</span></label>
                <select name="member_id" required class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                    <option value="">Pilih anggota</option>
                    @foreach($members as $m)
                        <option value="{{ $m->id }}" {{ old('member_id') == $m->id ? 'selected' : '' }}>{{ $m->member_number }} — {{ $m->name }}</option>
                    @endforeach
                </select>
                @error('member_id')<p class="mt-1 text-xs font-semibold text-[#b7192b]">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="text-sm font-extrabold">Jenis Simpanan <span class="text-[#b7192b]">*</span></label>
                <select name="type" required class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                    <option value="">Pilih jenis</option>
                    <option value="pokok" {{ old('type') === 'pokok' ? 'selected' : '' }}>Pokok</option>
                    <option value="wajib" {{ old('type') === 'wajib' ? 'selected' : '' }}>Wajib</option>
                    <option value="sukarela" {{ old('type') === 'sukarela' ? 'selected' : '' }}>Sukarela</option>
                </select>
                @error('type')<p class="mt-1 text-xs font-semibold text-[#b7192b]">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="text-sm font-extrabold">Jumlah (Rp) <span class="text-[#b7192b]">*</span></label>
                <input type="number" name="amount" value="{{ old('amount') }}" required min="0" class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                @error('amount')<p class="mt-1 text-xs font-semibold text-[#b7192b]">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="text-sm font-extrabold">Tanggal <span class="text-[#b7192b]">*</span></label>
                <input type="date" name="date" value="{{ old('date', now()->format('Y-m-d')) }}" required class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
            </div>
            <div>
                <label class="text-sm font-extrabold">Catatan</label>
                <textarea name="notes" rows="2" class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">{{ old('notes') }}</textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="rounded-lg bg-[#b7192b] px-5 py-3 text-sm font-extrabold text-white transition hover:bg-[#941424]">Simpan</button>
                <a href="{{ route('admin.savings.index') }}" class="rounded-lg border border-black/15 bg-white px-5 py-3 text-sm font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Batal</a>
            </div>
        </form>
    </div>
</x-admin.layouts.app>
