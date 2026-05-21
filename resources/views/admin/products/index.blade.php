<x-admin.layouts.app title="Produk UMKM">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-extrabold uppercase text-[#b7192b]">Produk Warga</p>
            <h2 class="mt-1 text-2xl font-extrabold">Daftar Produk UMKM</h2>
        </div>
        <a href="{{ route('admin.products.create') }}" class="inline-flex items-center justify-center rounded-lg bg-[#b7192b] px-5 py-3 text-sm font-extrabold text-white shadow-sm transition hover:bg-[#941424]">+ Tambah Produk</a>
    </div>

    <section class="mt-6 rounded-lg border border-black/10 bg-white p-5 shadow-sm">
        <form method="GET" class="flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[200px]">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk..." class="w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-2 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
            </div>
            <div>
                <select name="category" class="w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-2 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <label class="flex items-center gap-2 text-sm font-bold text-[#655c55]">
                <input type="checkbox" name="low_stock" value="1" {{ request('low_stock') ? 'checked' : '' }} class="accent-[#b7192b]"> Stok rendah
            </label>
            <button type="submit" class="rounded-lg border border-black/15 bg-white px-4 py-2 text-sm font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Filter</button>
        </form>
    </section>

    <section class="mt-6 rounded-lg border border-black/10 bg-white shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#f8f6f1]">
                    <tr>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Nama</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Kategori</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Harga</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Stok</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Mitra</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/10">
                    @forelse($products as $p)
                        <tr class="hover:bg-[#f8f6f1]/50">
                            <td class="px-5 py-3 font-extrabold">{{ $p->name }}</td>
                            <td class="px-5 py-3">{{ $p->category?->name ?? '-' }}</td>
                            <td class="px-5 py-3">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                            <td class="px-5 py-3">
                                <span class="rounded-lg px-2 py-1 text-xs font-extrabold {{ $p->is_low_stock ? 'bg-[#fff0f0] text-[#b7192b]' : 'bg-[#e9f7ef] text-[#157f58]' }}">
                                    {{ $p->stock }} {{ $p->unit }}
                                </span>
                            </td>
                            <td class="px-5 py-3">{{ $p->member?->name ?? '-' }}</td>
                            <td class="px-5 py-3">
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.products.edit', $p) }}" class="rounded-lg border border-black/15 px-3 py-1 text-xs font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Edit</a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $p) }}" onsubmit="return confirm('Yakin hapus?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-black/15 px-3 py-1 text-xs font-extrabold text-[#b7192b] transition hover:bg-[#fff0f0]">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-[#766d66]">Belum ada produk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t border-black/10">{{ $products->links() }}</div>
    </section>
</x-admin.layouts.app>
