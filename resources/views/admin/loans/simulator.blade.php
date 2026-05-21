<x-admin.layouts.app title="Simulasi Pinjaman">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-extrabold uppercase text-[#b7192b]">Pinjaman</p>
            <h2 class="mt-1 text-2xl font-extrabold">Kalkulator Simulasi Pinjaman</h2>
        </div>
        <div>
            <a href="{{ route('admin.loans.index') }}" class="rounded-lg border border-black/15 bg-white px-4 py-2 text-sm font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Kembali</a>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <!-- Input Form Parameter -->
        <article class="rounded-lg border border-black/10 bg-white p-6 shadow-sm lg:col-span-1 h-fit">
            <h3 class="text-sm font-extrabold uppercase text-[#766d66] border-b border-black/5 pb-3">Parameter Simulasi</h3>
            
            <div class="mt-6 space-y-6">
                <!-- Jumlah Pinjaman -->
                <div>
                    <label for="amount" class="block text-xs font-bold uppercase text-[#766d66] mb-2">Jumlah Pinjaman (Rupiah)</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-bold text-[#766d66]">Rp</span>
                        <input type="number" id="amount" value="5000000" min="500000" max="100000000" step="50000" class="w-full rounded-lg border border-black/10 bg-[#f8f6f1]/55 py-2.5 pl-9 pr-4 text-sm font-extrabold outline-none focus:border-[#b7192b] focus:bg-white" />
                    </div>
                    <input type="range" id="amount_range" min="500000" max="50000000" step="100000" value="5000000" class="w-full accent-[#b7192b] mt-3 cursor-pointer" />
                </div>

                <!-- Bunga Flat -->
                <div>
                    <label for="interest_rate" class="block text-xs font-bold uppercase text-[#766d66] mb-2">Suku Bunga flat (%)</label>
                    <div class="relative">
                        <input type="number" id="interest_rate" value="10" min="0" max="100" step="0.5" class="w-full rounded-lg border border-black/10 bg-[#f8f6f1]/55 py-2.5 px-4 text-sm font-extrabold outline-none focus:border-[#b7192b] focus:bg-white" />
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-[#766d66]">%</span>
                    </div>
                    <input type="range" id="interest_range" min="1" max="30" step="0.5" value="10" class="w-full accent-[#b7192b] mt-3 cursor-pointer" />
                </div>

                <!-- Tenor -->
                <div>
                    <label for="tenor" class="block text-xs font-bold uppercase text-[#766d66] mb-2">Tenor (Bulan)</label>
                    <select id="tenor" class="w-full rounded-lg border border-black/10 bg-[#f8f6f1]/55 py-2.5 px-4 text-sm font-extrabold outline-none focus:border-[#b7192b] focus:bg-white cursor-pointer">
                        <option value="3">3 Bulan</option>
                        <option value="6">6 Bulan</option>
                        <option value="12" selected>12 Bulan</option>
                        <option value="18">18 Bulan</option>
                        <option value="24">24 Bulan</option>
                        <option value="36">36 Bulan</option>
                    </select>
                </div>
            </div>
        </article>

        <!-- Hasil Simulasi -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Ringkasan Hasil Kalkulasi -->
            <div class="grid gap-4 sm:grid-cols-2">
                <!-- Angsuran Bulanan -->
                <article class="rounded-lg border border-black/10 bg-[#241f1c] p-6 shadow-sm text-white relative overflow-hidden">
                    <div class="absolute -right-6 -bottom-6 w-24 h-24 rounded-full bg-white/[0.03]"></div>
                    <p class="text-xs font-bold uppercase text-white/60">Angsuran Bulanan</p>
                    <p id="result_monthly_installment" class="mt-2 text-3xl font-extrabold text-[#ffccd2]">Rp 0</p>
                    <p class="text-[10px] mt-2 text-white/50">Diangsur setiap tanggal yang sama tiap bulan</p>
                </article>

                <!-- Total Pelunasan -->
                <article class="rounded-lg border border-black/10 bg-white p-6 shadow-sm">
                    <p class="text-xs font-bold uppercase text-[#766d66]">Total Pelunasan</p>
                    <p id="result_total_repayment" class="mt-2 text-3xl font-extrabold text-[#157f58]">Rp 0</p>
                    <div class="mt-4 grid grid-cols-2 gap-2 border-t border-black/5 pt-3 text-[11px]">
                        <div>
                            <span class="block text-[#766d66] font-bold">Pokok Pinjaman</span>
                            <span id="result_principal" class="font-extrabold text-black">Rp 0</span>
                        </div>
                        <div>
                            <span class="block text-[#766d66] font-bold">Total Jasa (Bunga)</span>
                            <span id="result_interest" class="font-extrabold text-[#b7192b]">Rp 0</span>
                        </div>
                    </div>
                </article>
            </div>

            <!-- Tabel Rencana Pembayaran Bulanan -->
            <div class="rounded-lg border border-black/10 bg-white shadow-sm overflow-hidden">
                <div class="bg-[#f8f6f1] px-5 py-4 border-b border-black/10 flex items-center justify-between">
                    <h4 class="font-extrabold text-sm text-[#241f1c]">Jadwal Rencana Angsuran</h4>
                    <span id="result_tenor_badge" class="rounded-full bg-white px-2.5 py-0.5 text-xs font-extrabold text-[#b7192b]">12 Bulan</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#f8f6f1]/55 border-b border-black/5">
                            <tr>
                                <th class="px-5 py-3 font-extrabold text-[#766d66] text-center w-16">Ke</th>
                                <th class="px-5 py-3 font-extrabold text-[#766d66]">Proyeksi Jatuh Tempo</th>
                                <th class="px-5 py-3 font-extrabold text-[#766d66]">Angsuran Pokok</th>
                                <th class="px-5 py-3 font-extrabold text-[#766d66]">Angsuran Jasa (Bunga)</th>
                                <th class="px-5 py-3 font-extrabold text-[#766d66]">Total Angsuran</th>
                            </tr>
                        </thead>
                        <tbody id="installment_table_body" class="divide-y divide-black/10">
                            <!-- JS populated rows -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Script Kalkulasi Dinamis -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Inputs
            const amountInput = document.getElementById('amount');
            const amountRange = document.getElementById('amount_range');
            const interestInput = document.getElementById('interest_rate');
            const interestRange = document.getElementById('interest_range');
            const tenorSelect = document.getElementById('tenor');

            // Outputs
            const monthlyInstallmentEl = document.getElementById('result_monthly_installment');
            const totalRepaymentEl = document.getElementById('result_total_repayment');
            const principalEl = document.getElementById('result_principal');
            const interestEl = document.getElementById('result_interest');
            const tenorBadgeEl = document.getElementById('result_tenor_badge');
            const tableBodyEl = document.getElementById('installment_table_body');

            // Synchronize inputs & range sliders
            amountInput.addEventListener('input', function() {
                amountRange.value = this.value;
                calculateSim();
            });

            amountRange.addEventListener('input', function() {
                amountInput.value = this.value;
                calculateSim();
            });

            interestInput.addEventListener('input', function() {
                interestRange.value = this.value;
                calculateSim();
            });

            interestRange.addEventListener('input', function() {
                interestInput.value = this.value;
                calculateSim();
            });

            tenorSelect.addEventListener('change', calculateSim);

            // Format Currency
            function formatRupiah(value) {
                return 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(value);
            }

            // Perform calculation
            function calculateSim() {
                const amount = parseFloat(amountInput.value) || 0;
                const interestRate = parseFloat(interestInput.value) || 0;
                const tenor = parseInt(tenorSelect.value) || 3;

                // Flat rate formula used in system
                const totalInterest = amount * (interestRate / 100);
                const totalRepayment = amount + totalInterest;
                const monthlyInstallment = totalRepayment / tenor;

                // Set summary numbers
                monthlyInstallmentEl.textContent = formatRupiah(monthlyInstallment);
                totalRepaymentEl.textContent = formatRupiah(totalRepayment);
                principalEl.textContent = formatRupiah(amount);
                interestEl.textContent = formatRupiah(totalInterest);
                tenorBadgeEl.textContent = tenor + ' Bulan';

                // Clear table
                tableBodyEl.innerHTML = '';

                // Calculate portions per month
                const monthlyPrincipal = amount / tenor;
                const monthlyInterest = totalInterest / tenor;

                // Generate table rows
                let currentDate = new Date();

                for (let i = 1; i <= tenor; i++) {
                    // Next month
                    currentDate.setMonth(currentDate.getMonth() + 1);
                    const formattedDate = currentDate.toLocaleDateString('id-ID', {
                        day: 'numeric',
                        month: 'long',
                        year: 'numeric'
                    });

                    const row = document.createElement('tr');
                    row.className = 'hover:bg-[#f8f6f1]/30';

                    row.innerHTML = `
                        <td class="px-5 py-3 text-center font-bold text-[#766d66]">${i}</td>
                        <td class="px-5 py-3 font-semibold text-black">${formattedDate}</td>
                        <td class="px-5 py-3 text-black">${formatRupiah(monthlyPrincipal)}</td>
                        <td class="px-5 py-3 text-[#b7192b] font-medium">${formatRupiah(monthlyInterest)}</td>
                        <td class="px-5 py-3 font-extrabold text-[#157f58]">${formatRupiah(monthlyInstallment)}</td>
                    `;

                    tableBodyEl.appendChild(row);
                }
            }

            // Initial calculation
            calculateSim();
        });
    </script>
</x-admin.layouts.app>
