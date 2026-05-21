<x-admin.layouts.app title="Kategori Produk">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-extrabold uppercase text-[#b7192b]">Produk UMKM</p>
            <h2 class="mt-1 text-2xl font-extrabold">Kategori Produk</h2>
        </div>
        <a href="{{ route('admin.product-categories.create') }}" class="inline-flex items-center justify-center rounded-lg bg-[#b7192b] px-5 py-3 text-sm font-extrabold text-white shadow-sm transition hover:bg-[#941424]">+ Tambah Kategori</a>
    </div>

    <section class="mt-6 rounded-lg border border-black/10 bg-white shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#f8f6f1]">
                    <tr>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Nama</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Deskripsi</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Jumlah Produk</th>
                        <th class="px-5 py-3 font-extrabold text-[#766d66]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/10">
                    @forelse($categories as $cat)
                        <tr class="hover:bg-[#f8f6f1]/50">
                            <td class="px-5 py-3 font-extrabold">{{ $cat->name }}</td>
                            <td class="px-5 py-3 text-[#766d66]">{{ $cat->description ?? '-' }}</td>
                            <td class="px-5 py-3">{{ $cat->products_count }}</td>
                            <td class="px-5 py-3">
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.product-categories.edit', $cat) }}" class="rounded-lg border border-black/15 px-3 py-1 text-xs font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Edit</a>
                                    <form method="POST" action="{{ route('admin.product-categories.destroy', $cat) }}" onsubmit="return confirm('Yakin hapus kategori ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-black/15 px-3 py-1 text-xs font-extrabold text-[#b7192b] transition hover:bg-[#fff0f0]">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-8 text-center text-[#766d66]">Belum ada kategori produk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-admin.layouts.app>
