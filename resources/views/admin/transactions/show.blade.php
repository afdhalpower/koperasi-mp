<x-admin.layouts.app title="Detail Transaksi">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-extrabold uppercase text-[#b7192b]">Transaksi Kas</p>
            <h2 class="mt-1 text-2xl font-extrabold">{{ $transaction->category }}</h2>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.transactions.edit', $transaction) }}" class="rounded-lg border border-black/15 bg-white px-4 py-2 text-sm font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Edit</a>
            <form method="POST" action="{{ route('admin.transactions.destroy', $transaction) }}" onsubmit="return confirm('Yakin hapus transaksi ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="rounded-lg border border-black/15 px-4 py-2 text-sm font-extrabold text-[#b7192b] transition hover:bg-[#fff0f0]">Hapus</button>
            </form>
        </div>
    </div>

    <section class="mt-6 grid gap-4 md:grid-cols-3">
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Jenis</p>
            <p class="mt-3 text-xl font-extrabold {{ $transaction->type === 'income' ? 'text-[#157f58]' : 'text-[#b7192b]' }}">
                {{ $transaction->type === 'income' ? 'Kas Masuk' : 'Kas Keluar' }}
            </p>
        </article>
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Jumlah</p>
            <p class="mt-3 text-xl font-extrabold {{ $transaction->type === 'income' ? 'text-[#157f58]' : 'text-[#b7192b]' }}">
                Rp {{ number_format($transaction->amount, 0, ',', '.') }}
            </p>
        </article>
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold text-[#766d66]">Tanggal</p>
            <p class="mt-3 text-xl font-extrabold">{{ $transaction->date->format('d/m/Y') }}</p>
        </article>
    </section>

    <section class="mt-6 rounded-lg border border-black/10 bg-white p-6 shadow-sm">
        <h3 class="text-lg font-extrabold">Informasi Transaksi</h3>
        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <div><span class="text-sm font-bold text-[#766d66]">Kategori:</span> {{ $transaction->category }}</div>
            <div><span class="text-sm font-bold text-[#766d66]">Anggota:</span> {{ $transaction->member->name ?? 'Umum' }}</div>
            <div><span class="text-sm font-bold text-[#766d66]">Dibuat:</span> {{ $transaction->created_at->format('d/m/Y H:i') }}</div>
            <div><span class="text-sm font-bold text-[#766d66]">Diperbarui:</span> {{ $transaction->updated_at->format('d/m/Y H:i') }}</div>
        </div>
        @if($transaction->description)
            <div class="mt-4">
                <span class="text-sm font-bold text-[#766d66]">Deskripsi:</span>
                <p class="mt-1 text-sm">{{ $transaction->description }}</p>
            </div>
        @endif
    </section>
</x-admin.layouts.app>
