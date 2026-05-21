<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\Member;
use App\Models\Product;
use App\Models\Saving;
use App\Models\Transaction;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            [
                'label' => 'Anggota aktif',
                'value' => number_format(Member::active()->count()),
                'trend' => Member::whereMonth('created_at', now()->month)->count().' bulan ini',
            ],
            [
                'label' => 'Total simpanan',
                'value' => 'Rp '.number_format(Saving::sum('amount') / 1000000, 1).' jt',
                'trend' => number_format(Saving::whereMonth('date', now()->month)->sum('amount') / 1000000, 1).' jt bulan ini',
            ],
            [
                'label' => 'Pinjaman berjalan',
                'value' => 'Rp '.number_format(Loan::approved()->sum('amount') / 1000000, 1).' jt',
                'trend' => Loan::pending()->count().' pengajuan menunggu',
            ],
            [
                'label' => 'Produk UMKM',
                'value' => Product::count(),
                'trend' => Product::lowStock()->count().' perlu restock',
            ],
        ];

        $activities = Transaction::with('member')
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn ($t) => [
                'time' => $t->created_at->format('H.i'),
                'text' => ($t->member ? $t->member->name.' — ' : '').$t->description,
            ])
            ->toArray();

        if (empty($activities)) {
            $activities = [
                ['time' => now()->format('H.i'), 'text' => 'Dashboard aktif. Mulai catat transaksi untuk melihat aktivitas terbaru.'],
            ];
        }

        $recentLoans = Loan::with('member')
            ->pending()
            ->latest()
            ->limit(3)
            ->get();

        $cashFlow = [
            'income' => Transaction::income()->whereMonth('date', now()->month)->sum('amount'),
            'expense' => Transaction::expense()->whereMonth('date', now()->month)->sum('amount'),
        ];

        // Hitung riwayat arus kas harian selama 15 hari terakhir
        $dailyCashFlow = Transaction::selectRaw('date, sum(case when type = "income" then amount else 0 end) as income, sum(case when type = "expense" then amount else 0 end) as expense')
            ->whereDate('date', '>=', now()->subDays(14))
            ->groupBy('date')
            ->get()
            ->keyBy(fn ($t) => $t->date->format('Y-m-d'));

        $chartLabels = [];
        $chartIncome = [];
        $chartExpense = [];

        for ($i = 14; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dateStr = $date->format('Y-m-d');
            $chartLabels[] = $date->translatedFormat('d M');
            
            if ($dailyCashFlow->has($dateStr)) {
                $chartIncome[] = (int) $dailyCashFlow[$dateStr]->income;
                $chartExpense[] = (int) $dailyCashFlow[$dateStr]->expense;
            } else {
                $chartIncome[] = 0;
                $chartExpense[] = 0;
            }
        }

        // Query angsuran jatuh tempo segera (7 hari ke depan) atau terlambat (tunggakan)
        $dueInstallments = \App\Models\LoanInstallment::with(['loan.member'])
            ->where('status', 'pending')
            ->whereBetween('due_date', [now()->toDateString(), now()->addDays(7)->toDateString()])
            ->orderBy('due_date')
            ->get();

        $lateInstallments = \App\Models\LoanInstallment::with(['loan.member'])
            ->where('status', 'pending')
            ->where('due_date', '<', now()->toDateString())
            ->orderBy('due_date')
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'activities',
            'recentLoans',
            'cashFlow',
            'chartLabels',
            'chartIncome',
            'chartExpense',
            'dueInstallments',
            'lateInstallments'
        ));
    }
}
