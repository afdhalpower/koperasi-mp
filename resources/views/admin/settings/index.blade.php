<x-admin.layouts.app title="Pengaturan">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-extrabold uppercase text-[#b7192b]">Sistem</p>
            <h2 class="mt-1 text-2xl font-extrabold">Pengaturan Koperasi</h2>
        </div>
    </div>

    <!-- Container Tab Navigation -->
    <div class="mt-6 flex border-b border-black/10 text-sm font-bold">
        <button id="tab-btn-profile" onclick="switchTab('profile')" class="tab-btn border-b-2 border-[#b7192b] px-5 py-3 text-[#b7192b] transition hover:text-[#b7192b] focus:outline-none">
            🏢 Profil Koperasi
        </button>
        <button id="tab-btn-savings" onclick="switchTab('savings')" class="tab-btn border-b-2 border-transparent px-5 py-3 text-[#766d66] transition hover:text-[#241f1c] focus:outline-none">
            💰 Skema Simpanan
        </button>
        <button id="tab-btn-loans" onclick="switchTab('loans')" class="tab-btn border-b-2 border-transparent px-5 py-3 text-[#766d66] transition hover:text-[#241f1c] focus:outline-none">
            📉 Aturan Pinjaman & SHU
        </button>
    </div>

    <!-- Main Settings Form -->
    <form method="POST" action="{{ route('admin.settings.update') }}" class="mt-6 max-w-2xl space-y-6 rounded-lg border border-black/10 bg-white p-6 shadow-sm">
        @csrf @method('PUT')

        <!-- TAB CONTENT: PROFIL KOPERASI -->
        <div id="tab-content-profile" class="tab-content space-y-5">
            <div>
                <label for="name" class="block text-xs font-extrabold uppercase text-[#766d66] mb-2">Nama Resmi Koperasi</label>
                <input type="text" id="name" name="settings[0][value]" value="{{ $settings['cooperative_name'] }}" class="w-full rounded-lg border border-black/15 bg-[#f8f6f1]/55 px-4 py-3 text-sm font-extrabold outline-none transition focus:border-[#b7192b] focus:bg-white" required>
                <input type="hidden" name="settings[0][key]" value="cooperative_name">
                <span class="mt-1 block text-[11px] font-medium text-[#766d66]">Nama legal yang akan tercantum pada kop surat laporan resmi dan cetak PDF.</span>
            </div>

            <div>
                <label for="address" class="block text-xs font-extrabold uppercase text-[#766d66] mb-2">Alamat Kantor Utama</label>
                <textarea id="address" name="settings[1][value]" rows="3" class="w-full rounded-lg border border-black/15 bg-[#f8f6f1]/55 px-4 py-3 text-sm font-extrabold outline-none transition focus:border-[#b7192b] focus:bg-white" required>{{ $settings['cooperative_address'] }}</textarea>
                <input type="hidden" name="settings[1][key]" value="cooperative_address">
                <span class="mt-1 block text-[11px] font-medium text-[#766d66]">Alamat fisik lengkap kantor sekretariat koperasi.</span>
            </div>

            <div>
                <label for="phone" class="block text-xs font-extrabold uppercase text-[#766d66] mb-2">Nomor Telepon Resmi</label>
                <input type="text" id="phone" name="settings[2][value]" value="{{ $settings['cooperative_phone'] }}" class="w-full rounded-lg border border-black/15 bg-[#f8f6f1]/55 px-4 py-3 text-sm font-extrabold outline-none transition focus:border-[#b7192b] focus:bg-white" required>
                <input type="hidden" name="settings[2][key]" value="cooperative_phone">
                <span class="mt-1 block text-[11px] font-medium text-[#766d66]">Nomor telepon/kontak WA kantor koperasi untuk keperluan komunikasi luar.</span>
            </div>
        </div>

        <!-- TAB CONTENT: SKEMA SIMPANAN -->
        <div id="tab-content-savings" class="tab-content hidden space-y-5">
            <div>
                <label for="saving_pokok" class="block text-xs font-extrabold uppercase text-[#766d66] mb-2">Default Simpanan Pokok</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-bold text-[#766d66]">Rp</span>
                    <input type="number" id="saving_pokok" name="settings[3][value]" value="{{ $settings['saving_pokok_amount'] }}" class="w-full rounded-lg border border-black/15 bg-[#f8f6f1]/55 py-3 pl-9 pr-4 text-sm font-extrabold outline-none transition focus:border-[#b7192b] focus:bg-white" required min="0">
                </div>
                <input type="hidden" name="settings[3][key]" value="saving_pokok_amount">
                <span class="mt-1 block text-[11px] font-medium text-[#766d66]">Iuran awal pendaftaran anggota baru. Wajib dibayar sekali selama keanggotaan.</span>
            </div>

            <div>
                <label for="saving_wajib" class="block text-xs font-extrabold uppercase text-[#766d66] mb-2">Default Simpanan Wajib Bulanan</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-bold text-[#766d66]">Rp</span>
                    <input type="number" id="saving_wajib" name="settings[4][value]" value="{{ $settings['saving_wajib_amount'] }}" class="w-full rounded-lg border border-black/15 bg-[#f8f6f1]/55 py-3 pl-9 pr-4 text-sm font-extrabold outline-none transition focus:border-[#b7192b] focus:bg-white" required min="0">
                </div>
                <input type="hidden" name="settings[4][key]" value="saving_wajib_amount">
                <span class="mt-1 block text-[11px] font-medium text-[#766d66]">Iuran rutin berkala bulanan yang wajib disetorkan oleh setiap anggota koperasi.</span>
            </div>
        </div>

        <!-- TAB CONTENT: ATURAN PINJAMAN & SHU -->
        <div id="tab-content-loans" class="tab-content hidden space-y-5">
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="loan_tenor" class="block text-xs font-extrabold uppercase text-[#766d66] mb-2">Maksimal Tenor Pinjaman</label>
                    <div class="relative">
                        <input type="number" id="loan_tenor" name="settings[5][value]" value="{{ $settings['loan_max_tenor'] }}" class="w-full rounded-lg border border-black/15 bg-[#f8f6f1]/55 py-3 px-4 text-sm font-extrabold outline-none transition focus:border-[#b7192b] focus:bg-white" required min="1">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-[#766d66]">Bulan</span>
                    </div>
                    <input type="hidden" name="settings[5][key]" value="loan_max_tenor">
                    <span class="mt-1 block text-[11px] font-medium text-[#766d66]">Durasi angsuran terlama yang diizinkan untuk diajukan anggota.</span>
                </div>

                <div>
                    <label for="loan_interest" class="block text-xs font-extrabold uppercase text-[#766d66] mb-2">Maksimal Bunga Pinjaman</label>
                    <div class="relative">
                        <input type="number" id="loan_interest" name="settings[6][value]" value="{{ $settings['loan_max_interest'] }}" class="w-full rounded-lg border border-black/15 bg-[#f8f6f1]/55 py-3 px-4 text-sm font-extrabold outline-none transition focus:border-[#b7192b] focus:bg-white" required min="0" step="0.1">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-[#766d66]">% / thn</span>
                    </div>
                    <input type="hidden" name="settings[6][key]" value="loan_max_interest">
                    <span class="mt-1 block text-[11px] font-medium text-[#766d66]">Suku bunga maksimal tahunan flat koperasi untuk pengajuan pinjaman.</span>
                </div>
            </div>

            <div>
                <label for="shu_rate" class="block text-xs font-extrabold uppercase text-[#766d66] mb-2">Proyeksi Margin SHU Tahunan</label>
                <div class="relative">
                    <input type="text" id="shu_rate" name="settings[7][value]" value="{{ $settings['shu_rate'] }}" class="w-full rounded-lg border border-black/15 bg-[#f8f6f1]/55 py-3 px-4 text-sm font-extrabold outline-none transition focus:border-[#b7192b] focus:bg-white" required>
                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-[#766d66]">%</span>
                </div>
                <input type="hidden" name="settings[7][key]" value="shu_rate">
                <span class="mt-1 block text-[11px] font-medium text-[#766d66]">Estimasi persentase pembagian Sisa Hasil Usaha (SHU) tahunan yang ditampilkan di simulator halaman utama.</span>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="border-t border-black/5 pt-4 flex items-center justify-between">
            <button type="submit" class="rounded-lg bg-[#b7192b] px-6 py-3 text-sm font-extrabold text-white transition hover:bg-[#941424]">Simpan Pengaturan</button>
            <span class="text-xs font-bold text-[#766d66]">Semua parameter disimpan otomatis ke database SQLite.</span>
        </div>
    </form>

    <!-- JS Tab Switcher Script -->
    <script>
        function switchTab(tabId) {
            // Hide all contents
            const contents = document.querySelectorAll('.tab-content');
            contents.forEach(content => content.classList.add('hidden'));

            // Show active content
            document.getElementById('tab-content-' + tabId).classList.remove('hidden');

            // Reset all buttons styling
            const buttons = document.querySelectorAll('.tab-btn');
            buttons.forEach(btn => {
                btn.classList.remove('border-[#b7192b]', 'text-[#b7192b]');
                btn.classList.add('border-transparent', 'text-[#766d66]');
            });

            // Highlight active button
            const activeBtn = document.getElementById('tab-btn-' + tabId);
            activeBtn.classList.remove('border-transparent', 'text-[#766d66]');
            activeBtn.classList.add('border-[#b7192b]', 'text-[#b7192b]');
        }
    </script>
</x-admin.layouts.app>
