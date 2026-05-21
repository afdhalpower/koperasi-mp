<x-admin.layouts.app title="Tambah Produk">
    <div>
        <p class="text-sm font-extrabold uppercase text-[#b7192b]">Produk UMKM</p>
        <h2 class="mt-1 text-2xl font-extrabold">Tambah Produk Baru</h2>
    </div>

    <form method="POST" action="{{ route('admin.products.store') }}" class="mt-6 max-w-3xl space-y-5 rounded-lg border border-black/10 bg-white p-6 shadow-sm">
        @csrf
        <div>
            <label class="text-sm font-extrabold">Nama Produk <span class="text-[#b7192b]">*</span></label>
            <input type="text" name="name" value="{{ old('name') }}" required class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
            @error('name')<p class="mt-1 text-xs font-bold text-[#b7192b]">{{ $message }}</p>@enderror
        </div>
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <div class="flex items-center justify-between">
                    <label class="text-sm font-extrabold">Kategori <span class="text-[#b7192b]">*</span></label>
                    <a href="{{ route('admin.product-categories.create') }}" target="_blank" class="text-xs font-extrabold text-[#b7192b] hover:underline">+ Tambah Kategori</a>
                </div>
                <select name="category_id" required class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                    <option value="">Pilih kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<p class="mt-1 text-xs font-bold text-[#b7192b]">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="text-sm font-extrabold">Mitra / Anggota <span class="text-[#b7192b]">*</span></label>
                <select name="member_id" required class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                    <option value="">Pilih anggota</option>
                    @foreach($members as $m)
                        <option value="{{ $m->id }}" {{ old('member_id') == $m->id ? 'selected' : '' }}>{{ $m->name }} ({{ $m->member_number }})</option>
                    @endforeach
                </select>
                @error('member_id')<p class="mt-1 text-xs font-bold text-[#b7192b]">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="grid gap-5 sm:grid-cols-3">
            <div>
                <label class="text-sm font-extrabold">Harga (Rp) <span class="text-[#b7192b]">*</span></label>
                <input type="number" name="price" value="{{ old('price') }}" required min="0" class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                @error('price')<p class="mt-1 text-xs font-bold text-[#b7192b]">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="text-sm font-extrabold">Stok <span class="text-[#b7192b]">*</span></label>
                <input type="number" name="stock" value="{{ old('stock', 0) }}" required min="0" class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                @error('stock')<p class="mt-1 text-xs font-bold text-[#b7192b]">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="text-sm font-extrabold">Satuan <span class="text-[#b7192b]">*</span></label>
                <input type="text" name="unit" value="{{ old('unit', 'pcs') }}" required placeholder="pcs, kg, liter" class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                @error('unit')<p class="mt-1 text-xs font-bold text-[#b7192b]">{{ $message }}</p>@enderror
            </div>
        </div>
        <div>
            <label class="text-sm font-extrabold">Stok Minimum</label>
            <input type="number" name="min_stock" value="{{ old('min_stock', 5) }}" min="0" class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
            @error('min_stock')<p class="mt-1 text-xs font-bold text-[#b7192b]">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="text-sm font-extrabold">Deskripsi</label>
            <textarea name="description" rows="3" class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">{{ old('description') }}</textarea>
            @error('description')<p class="mt-1 text-xs font-bold text-[#b7192b]">{{ $message }}</p>@enderror
        </div>
        <div class="flex gap-3 pt-2">
            <a href="{{ route('admin.products.index') }}" class="rounded-lg border border-black/15 bg-white px-5 py-3 text-sm font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Batal</a>
            <button type="submit" class="rounded-lg bg-[#b7192b] px-5 py-3 text-sm font-extrabold text-white transition hover:bg-[#941424]">Simpan Produk</button>
        </div>
    </form>
</x-admin.layouts.app>
