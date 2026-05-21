<x-admin.layouts.app title="Detail Produk">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-extrabold uppercase text-[#b7192b]">Produk UMKM</p>
            <h2 class="mt-1 text-2xl font-extrabold">{{ $product->name }}</h2>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.products.edit', $product) }}" class="rounded-lg border border-black/15 bg-white px-4 py-2 text-sm font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Edit</a>
            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Yakin hapus produk ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="rounded-lg border border-black/15 px-4 py-2 text-sm font-extrabold text-[#b7192b] transition hover:bg-[#fff0f0]">Hapus</button>
            </form>
        </div>
    </div>

    <section class="mt-6 grid gap-4 md:grid-cols-3">
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Harga</p>
            <p class="mt-3 text-2xl font-extrabold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
        </article>
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Stok</p>
            <p class="mt-3 text-2xl font-extrabold {{ $product->is_low_stock ? 'text-[#b7192b]' : 'text-[#157f58]' }}">
                {{ $product->stock }} {{ $product->unit }}
            </p>
        </article>
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Stok Minimum</p>
            <p class="mt-3 text-2xl font-extrabold">{{ $product->min_stock }} {{ $product->unit }}</p>
        </article>
    </section>

    <section class="mt-6 rounded-lg border border-black/10 bg-white p-6 shadow-sm">
        <h3 class="text-lg font-extrabold">Informasi Produk</h3>
        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <div><span class="text-sm font-bold text-[#766d66]">Kategori:</span> {{ $product->category?->name ?? '-' }}</div>
            <div><span class="text-sm font-bold text-[#766d66]">Mitra:</span> {{ $product->member?->name ?? '-' }}</div>
            <div><span class="text-sm font-bold text-[#766d66]">Dibuat:</span> {{ $product->created_at->format('d/m/Y H:i') }}</div>
            <div><span class="text-sm font-bold text-[#766d66]">Diperbarui:</span> {{ $product->updated_at->format('d/m/Y H:i') }}</div>
        </div>
        @if($product->description)
            <div class="mt-4">
                <span class="text-sm font-bold text-[#766d66]">Deskripsi:</span>
                <p class="mt-1 text-sm">{{ $product->description }}</p>
            </div>
        @endif
    </section>
</x-admin.layouts.app>
