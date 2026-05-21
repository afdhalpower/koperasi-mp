<x-admin.layouts.app title="Catat Transaksi">
    <div>
        <p class="text-sm font-extrabold uppercase text-[#b7192b]">Transaksi</p>
        <h2 class="mt-1 text-2xl font-extrabold">Catat Transaksi Kas</h2>
    </div>

    <form method="POST" action="{{ route('admin.transactions.store') }}" class="mt-6 max-w-3xl space-y-5 rounded-lg border border-black/10 bg-white p-6 shadow-sm">
        @csrf
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="text-sm font-extrabold">Jenis Transaksi <span class="text-[#b7192b]">*</span></label>
                <select name="type" required class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                    <option value="">Pilih jenis</option>
                    <option value="income" {{ old('type') === 'income' ? 'selected' : '' }}>Kas Masuk</option>
                    <option value="expense" {{ old('type') === 'expense' ? 'selected' : '' }}>Kas Keluar</option>
                </select>
                @error('type')<p class="mt-1 text-xs font-bold text-[#b7192b]">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="text-sm font-extrabold">Tanggal <span class="text-[#b7192b]">*</span></label>
                <input type="date" name="date" value="{{ old('date', now()->format('Y-m-d')) }}" required class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                @error('date')<p class="mt-1 text-xs font-bold text-[#b7192b]">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="text-sm font-extrabold">Kategori <span class="text-[#b7192b]">*</span></label>
                <input type="text" name="category" value="{{ old('category') }}" required placeholder="Contoh: SPP, Iuran, Operasional" class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                @error('category')<p class="mt-1 text-xs font-bold text-[#b7192b]">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="text-sm font-extrabold">Jumlah (Rp) <span class="text-[#b7192b]">*</span></label>
                <input type="number" name="amount" value="{{ old('amount') }}" required min="1" class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                @error('amount')<p class="mt-1 text-xs font-bold text-[#b7192b]">{{ $message }}</p>@enderror
            </div>
        </div>
        <div>
            <label class="text-sm font-extrabold">Anggota (opsional)</label>
            <select name="member_id" class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                <option value="">Umum / Tidak ada</option>
                @foreach($members as $m)
                    <option value="{{ $m->id }}" {{ old('member_id') == $m->id ? 'selected' : '' }}>{{ $m->name }} ({{ $m->member_number }})</option>
                @endforeach
            </select>
            @error('member_id')<p class="mt-1 text-xs font-bold text-[#b7192b]">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="text-sm font-extrabold">Deskripsi</label>
            <textarea name="description" rows="2" class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">{{ old('description') }}</textarea>
            @error('description')<p class="mt-1 text-xs font-bold text-[#b7192b]">{{ $message }}</p>@enderror
        </div>
        <div class="flex gap-3 pt-2">
            <a href="{{ route('admin.transactions.index') }}" class="rounded-lg border border-black/15 bg-white px-5 py-3 text-sm font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Batal</a>
            <button type="submit" class="rounded-lg bg-[#b7192b] px-5 py-3 text-sm font-extrabold text-white transition hover:bg-[#941424]">Simpan Transaksi</button>
        </div>
    </form>
</x-admin.layouts.app>
