<x-admin.layouts.app :title="$module['title']">
    <section class="rounded-lg border border-black/10 bg-white p-6 shadow-sm">
        <p class="text-sm font-extrabold uppercase text-[#b7192b]">Modul operasional</p>
        <h2 class="mt-2 text-3xl font-extrabold">{{ $module['title'] }}</h2>
        <p class="mt-4 max-w-3xl leading-7 text-[#655c55]">{{ $module['description'] }}</p>
    </section>

    <section class="mt-6 grid gap-4 md:grid-cols-3">
        @foreach ($module['metrics'] as $metric)
            <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
                <p class="text-2xl font-extrabold">{{ $metric }}</p>
                <p class="mt-2 text-sm font-bold text-[#766d66]">Indikator awal</p>
            </article>
        @endforeach
    </section>

    <section class="mt-6 rounded-lg border border-black/10 bg-white p-6 shadow-sm">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm font-extrabold uppercase text-[#b7192b]">Aksi cepat</p>
                <h3 class="mt-2 text-2xl font-extrabold">Workflow yang akan dibangun</h3>
            </div>
            <span class="w-fit rounded-lg bg-[#f8f6f1] px-3 py-2 text-sm font-extrabold text-[#655c55]">Tahap fondasi</span>
        </div>

        <div class="mt-6 grid gap-3 lg:grid-cols-3">
            @foreach ($module['actions'] as $action)
                <button class="rounded-lg border border-black/10 bg-[#f8f6f1] px-4 py-4 text-left text-sm font-extrabold transition hover:border-[#b7192b]/40 hover:bg-white hover:text-[#b7192b]">{{ $action }}</button>
            @endforeach
        </div>
    </section>

    <section class="mt-6 rounded-lg border border-dashed border-black/20 p-6">
        <p class="text-sm font-bold leading-7 text-[#655c55]">Area ini siap dilanjutkan menjadi CRUD lengkap dengan tabel, form validasi, pencarian, filter, pagination, dan export sesuai kebutuhan modul.</p>
    </section>
</x-admin.layouts.app>
