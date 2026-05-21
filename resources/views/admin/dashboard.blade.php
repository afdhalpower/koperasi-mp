<x-admin.layouts.app title="Dashboard">
    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $stat)
            <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
                <p class="text-sm font-bold text-[#766d66]">{{ $stat['label'] }}</p>
                <p class="mt-3 text-3xl font-extrabold">{{ $stat['value'] }}</p>
                <p class="mt-2 text-sm font-bold text-[#157f58]">{{ $stat['trend'] }}</p>
            </article>
        @endforeach
    </section>

    <section class="mt-8 grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
        <div class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-sm font-extrabold uppercase text-[#b7192b]">Arus kas koperasi</p>
                    <h2 class="mt-1 text-2xl font-extrabold">Bulan {{ now()->translatedFormat('F Y') }}</h2>
                </div>
                <span class="rounded-lg bg-[#e9f7ef] px-3 py-2 text-sm font-extrabold text-[#157f58]">
                    Saldo: Rp {{ number_format($cashFlow['income'] - $cashFlow['expense'], 0, ',', '.') }}
                </span>
            </div>
            <div class="mt-6 grid grid-cols-2 gap-4">
                <div class="rounded-lg border border-black/10 bg-[#f8f6f1] p-4">
                    <p class="text-xs font-bold uppercase text-[#766d66]">Kas Masuk</p>
                    <p class="mt-2 text-2xl font-extrabold text-[#157f58]">Rp {{ number_format($cashFlow['income'], 0, ',', '.') }}</p>
                </div>
                <div class="rounded-lg border border-black/10 bg-[#f8f6f1] p-4">
                    <p class="text-xs font-bold uppercase text-[#766d66]">Kas Keluar</p>
                    <p class="mt-2 text-2xl font-extrabold text-[#b7192b]">Rp {{ number_format($cashFlow['expense'], 0, ',', '.') }}</p>
                </div>
            </div>

            <!-- ApexCharts Area -->
            <div class="mt-6 border-t border-black/10 pt-6">
                <p class="text-xs font-extrabold uppercase tracking-wider text-[#766d66] mb-4">Tren Arus Kas 15 Hari Terakhir</p>
                <div id="cashflow-chart" class="w-full"></div>
            </div>
        </div>

        <div class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <p class="text-sm font-extrabold uppercase text-[#b7192b]">Aktivitas terbaru</p>
            <div class="mt-5 space-y-4">
                @forelse ($activities as $activity)
                    <div class="rounded-lg bg-[#f8f6f1] p-4">
                        <p class="text-sm font-extrabold text-[#b7192b]">{{ $activity['time'] }}</p>
                        <p class="mt-2 text-sm font-semibold leading-6 text-[#4f4741]">{{ $activity['text'] }}</p>
                    </div>
                @empty
                    <p class="text-sm text-[#766d66]">Belum ada aktivitas.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Pemantau Tagihan Pinjaman & WhatsApp Reminder -->
    <section class="mt-8 grid gap-6 md:grid-cols-2">
        <!-- Kolom 1: Tunggakan (Late) -->
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between border-b border-black/5 pb-3">
                <div>
                    <p class="text-xs font-extrabold uppercase text-[#b7192b]">Tagihan Menunggak</p>
                    <h3 class="mt-1 text-lg font-extrabold">Lewat Jatuh Tempo</h3>
                </div>
                <span class="rounded-full bg-[#fff0f0] px-2.5 py-0.5 text-xs font-extrabold text-[#b7192b]">{{ $lateInstallments->count() }} Tunggakan</span>
            </div>

            <div class="mt-4 space-y-3 max-h-[350px] overflow-y-auto pr-1">
                @forelse ($lateInstallments as $installment)
                    @php
                        $member = $installment->loan->member;
                        $cleanedPhone = preg_replace('/[^0-9]/', '', $member->phone ?? '');
                        if (str_starts_with($cleanedPhone, '0')) {
                            $cleanedPhone = '62' . substr($cleanedPhone, 1);
                        }
                        
                        $daysOverdue = now()->diffInDays($installment->due_date);
                        
                        $waText = "Halo {$member->name}, kami dari Koperasi Merah Putih menginfokan bahwa angsuran pinjaman ke-{$installment->installment_number} dengan kode {$installment->loan->loan_code} sebesar Rp " . number_format($installment->amount, 0, ',', '.') . " telah melewati jatuh tempo pada tanggal " . $installment->due_date->format('d/m/Y') . " (terlambat {$daysOverdue} hari). Mohon segera melakukan penyelesaian pembayaran. Terima kasih!";
                        $waUrl = "https://api.whatsapp.com/send?phone={$cleanedPhone}&text=" . urlencode($waText);
                    @endphp
                    <div class="rounded-lg border border-[#fff0f0] bg-[#fff8f8] p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs">
                        <div>
                            <p class="font-extrabold text-black text-sm">{{ $member->name }}</p>
                            <p class="mt-1 text-[#766d66] font-medium">{{ $installment->loan->loan_code }} — Cicilan #{{ $installment->installment_number }}</p>
                            <p class="mt-1 font-bold text-[#b7192b]">Rp {{ number_format($installment->amount, 0, ',', '.') }} <span class="text-[10px] font-normal text-red-600 bg-red-100 rounded px-1.5 py-0.5 ml-1">Terlambat {{ $daysOverdue }} hari</span></p>
                        </div>
                        @if($member->phone)
                            <a href="{{ $waUrl }}" target="_blank" class="shrink-0 inline-flex items-center justify-center gap-1.5 rounded-lg bg-[#157f58] hover:bg-[#0e5c3e] text-white px-3.5 py-2 font-extrabold transition">
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.457L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.42 9.863-9.864.001-2.637-1.03-5.116-2.905-6.993-1.876-1.878-4.355-2.909-6.99-2.91-5.447 0-9.875 4.422-9.877 9.866-.001 1.77.476 3.498 1.38 5.048L1.765 22.2l4.882-1.281-.001-1.01-.001.245z"/></svg>
                                Remind WA
                            </a>
                        @else
                            <span class="text-[10px] text-[#766d66] italic shrink-0">No WA kosong</span>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-[#766d66] text-center py-6">Tidak ada tunggakan pembayaran.</p>
                @endforelse
            </div>
        </article>

        <!-- Kolom 2: Jatuh Tempo Segera (Due Soon) -->
        <article class="rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between border-b border-black/5 pb-3">
                <div>
                    <p class="text-xs font-extrabold uppercase text-[#b78103]">Tagihan Akan Datang</p>
                    <h3 class="mt-1 text-lg font-extrabold">Jatuh Tempo (7 Hari Ke Depan)</h3>
                </div>
                <span class="rounded-full bg-[#fff8e1] px-2.5 py-0.5 text-xs font-extrabold text-[#b78103]">{{ $dueInstallments->count() }} Tagihan</span>
            </div>

            <div class="mt-4 space-y-3 max-h-[350px] overflow-y-auto pr-1">
                @forelse ($dueInstallments as $installment)
                    @php
                        $member = $installment->loan->member;
                        $cleanedPhone = preg_replace('/[^0-9]/', '', $member->phone ?? '');
                        if (str_starts_with($cleanedPhone, '0')) {
                            $cleanedPhone = '62' . substr($cleanedPhone, 1);
                        }
                        
                        $waText = "Halo {$member->name}, kami dari Koperasi Merah Putih mengingatkan bahwa angsuran pinjaman ke-{$installment->installment_number} dengan kode {$installment->loan->loan_code} sebesar Rp " . number_format($installment->amount, 0, ',', '.') . " akan jatuh tempo pada tanggal " . $installment->due_date->format('d/m/Y') . ". Silakan lakukan pembayaran sebelum tanggal tersebut. Terima kasih!";
                        $waUrl = "https://api.whatsapp.com/send?phone={$cleanedPhone}&text=" . urlencode($waText);
                    @endphp
                    <div class="rounded-lg border border-[#fff8e1] bg-[#fffdf5] p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs">
                        <div>
                            <p class="font-extrabold text-black text-sm">{{ $member->name }}</p>
                            <p class="mt-1 text-[#766d66] font-medium">{{ $installment->loan->loan_code }} — Cicilan #{{ $installment->installment_number }}</p>
                            <p class="mt-1 font-bold text-[#b78103]">Rp {{ number_format($installment->amount, 0, ',', '.') }} <span class="text-[10px] font-normal text-amber-700 bg-amber-100 rounded px-1.5 py-0.5 ml-1">Jatuh Tempo {{ $installment->due_date->format('d/m/Y') }}</span></p>
                        </div>
                        @if($member->phone)
                            <a href="{{ $waUrl }}" target="_blank" class="shrink-0 inline-flex items-center justify-center gap-1.5 rounded-lg bg-[#157f58] hover:bg-[#0e5c3e] text-white px-3.5 py-2 font-extrabold transition">
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.457L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.42 9.863-9.864.001-2.637-1.03-5.116-2.905-6.993-1.876-1.878-4.355-2.909-6.99-2.91-5.447 0-9.875 4.422-9.877 9.866-.001 1.77.476 3.498 1.38 5.048L1.765 22.2l4.882-1.281-.001-1.01-.001.245z"/></svg>
                                Remind WA
                            </a>
                        @else
                            <span class="text-[10px] text-[#766d66] italic shrink-0">No WA kosong</span>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-[#766d66] text-center py-6">Tidak ada tagihan jatuh tempo terdekat.</p>
                @endforelse
            </div>
        </article>
    </section>

    @if ($recentLoans->count() > 0)
        <section class="mt-8 rounded-lg border border-black/10 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-extrabold uppercase text-[#b7192b]">Pengajuan pinjaman menunggu</p>
                    <h2 class="mt-1 text-2xl font-extrabold">{{ $recentLoans->count() }} pengajuan perlu ditinjau</h2>
                </div>
                <a href="{{ route('admin.loans.index', ['status' => 'pending']) }}" class="rounded-lg border border-black/15 bg-white px-4 py-2 text-sm font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Lihat Semua</a>
            </div>
            <div class="mt-5 space-y-3">
                @foreach ($recentLoans as $loan)
                    <div class="flex items-center justify-between rounded-lg bg-[#f8f6f1] p-4">
                        <div>
                            <p class="font-extrabold">{{ $loan->member->name }}</p>
                            <p class="text-sm text-[#766d66]">{{ $loan->loan_code }} — Rp {{ number_format($loan->amount, 0, ',', '.') }}</p>
                        </div>
                        <a href="{{ route('admin.loans.show', $loan) }}" class="rounded-lg bg-[#b7192b] px-3 py-2 text-xs font-extrabold text-white">Review</a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var options = {
                series: [{
                    name: 'Kas Masuk (Income)',
                    data: @json($chartIncome)
                }, {
                    name: 'Kas Keluar (Expense)',
                    data: @json($chartExpense)
                }],
                chart: {
                    type: 'area',
                    height: 280,
                    toolbar: { show: false },
                    zoom: { enabled: false },
                    fontFamily: 'Instrument Sans, sans-serif'
                },
                colors: ['#157f58', '#b7192b'],
                dataLabels: { enabled: false },
                stroke: { curve: 'smooth', width: 2.5 },
                xaxis: {
                    categories: @json($chartLabels),
                    labels: { style: { colors: '#766d66', fontWeight: 600 } }
                },
                yaxis: {
                    labels: {
                        formatter: function (value) {
                            return "Rp " + new Intl.NumberFormat('id-ID').format(value);
                        },
                        style: { colors: '#766d66', fontWeight: 600 }
                    }
                },
                tooltip: {
                    y: {
                        formatter: function (value) {
                            return "Rp " + new Intl.NumberFormat('id-ID').format(value);
                        }
                    }
                },
                grid: { borderColor: 'rgba(0, 0, 0, 0.05)' },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.2,
                        opacityTo: 0.02,
                        stops: [0, 90, 100]
                    }
                }
            };

            var chart = new ApexCharts(document.querySelector("#cashflow-chart"), options);
            chart.render();
        });
    </script>
</x-admin.layouts.app>
