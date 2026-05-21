<x-admin.layouts.app title="Edit Kategori">
    <div>
        <p class="text-sm font-extrabold uppercase text-[#b7192b]">Produk UMKM</p>
        <h2 class="mt-1 text-2xl font-extrabold">Edit Kategori {{ $category->name }}</h2>
    </div>

    <form method="POST" action="{{ route('admin.product-categories.update', $category) }}" class="mt-6 max-w-2xl space-y-5 rounded-lg border border-black/10 bg-white p-6 shadow-sm">
        @csrf @method('PUT')
        <div>
            <label class="text-sm font-extrabold">Nama Kategori <span class="text-[#b7192b]">*</span></label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
            @error('name')<p class="mt-1 text-xs font-bold text-[#b7192b]">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="text-sm font-extrabold">Deskripsi</label>
            <textarea name="description" rows="2" class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">{{ old('description', $category->description) }}</textarea>
            @error('description')<p class="mt-1 text-xs font-bold text-[#b7192b]">{{ $message }}</p>@enderror
        </div>
        <div class="flex gap-3 pt-2">
            <a href="{{ route('admin.product-categories.index') }}" class="rounded-lg border border-black/15 bg-white px-5 py-3 text-sm font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Batal</a>
            <button type="submit" class="rounded-lg bg-[#b7192b] px-5 py-3 text-sm font-extrabold text-white transition hover:bg-[#941424]">Simpan Perubahan</button>
        </div>
    </form>
</x-admin.layouts.app>
