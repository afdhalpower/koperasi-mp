<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\Member;
use App\Models\Saving;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ReportExport;

class ReportController extends Controller
{
    public function members(Request $request): View
    {
        $query = Member::with(['savings', 'loans']);

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->input('search')) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('nik', 'like', "%{$search}%"));
        }

        $members = $query->orderBy('name')->get();

        return view('admin.reports.members', compact('members'));
    }

    public function exportMembersPdf(Request $request)
    {
        $query = Member::with(['savings', 'loans']);

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->input('search')) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('nik', 'like', "%{$search}%"));
        }

        $members = $query->orderBy('name')->get();

        $pdf = Pdf::loadView('admin.reports.exports.members', compact('members'));

        return $pdf->download('laporan-anggota.pdf');
    }

    public function exportMembersExcel(Request $request)
    {
        $query = Member::with(['savings', 'loans']);

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->input('search')) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('nik', 'like', "%{$search}%"));
        }

        $members = $query->orderBy('name')->get();

        return Excel::download(new ReportExport('members', $members), 'laporan-anggota.xlsx');
    }

    public function savings(Request $request): View
    {
        $query = Saving::with('member');

        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('date', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('date', '<=', $dateTo);
        }

        $savings = $query->latest('date')->get();

        $summary = [
            'pokok' => $savings->where('type', 'pokok')->sum('amount'),
            'wajib' => $savings->where('type', 'wajib')->sum('amount'),
            'sukarela' => $savings->where('type', 'sukarela')->sum('amount'),
            'total' => $savings->sum('amount'),
        ];

        return view('admin.reports.savings', compact('savings', 'summary'));
    }

    public function exportSavingsPdf(Request $request)
    {
        $query = Saving::with('member');

        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('date', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('date', '<=', $dateTo);
        }

        $savings = $query->latest('date')->get();

        $summary = [
            'pokok' => $savings->where('type', 'pokok')->sum('amount'),
            'wajib' => $savings->where('type', 'wajib')->sum('amount'),
            'sukarela' => $savings->where('type', 'sukarela')->sum('amount'),
            'total' => $savings->sum('amount'),
        ];

        $pdf = Pdf::loadView('admin.reports.exports.savings', compact('savings', 'summary'));

        return $pdf->download('laporan-simpanan.pdf');
    }

    public function exportSavingsExcel(Request $request)
    {
        $query = Saving::with('member');

        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('date', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('date', '<=', $dateTo);
        }

        $savings = $query->latest('date')->get();

        return Excel::download(new ReportExport('savings', $savings), 'laporan-simpanan.xlsx');
    }

    public function loans(Request $request): View
    {
        $query = Loan::with(['member', 'installments']);

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($tenor = $request->input('tenor')) {
            $query->where('tenor_months', $tenor);
        }

        $loans = $query->latest()->get();

        return view('admin.reports.loans', compact('loans'));
    }

    public function exportLoansPdf(Request $request)
    {
        $query = Loan::with(['member', 'installments']);

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($tenor = $request->input('tenor')) {
            $query->where('tenor_months', $tenor);
        }

        $loans = $query->latest()->get();

        $pdf = Pdf::loadView('admin.reports.exports.loans', compact('loans'));

        return $pdf->download('laporan-pinjaman.pdf');
    }

    public function exportLoansExcel(Request $request)
    {
        $query = Loan::with(['member', 'installments']);

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($tenor = $request->input('tenor')) {
            $query->where('tenor_months', $tenor);
        }

        $loans = $query->latest()->get();

        return Excel::download(new ReportExport('loans', $loans), 'laporan-pinjaman.xlsx');
    }

    public function transactions(Request $request): View
    {
        $query = Transaction::with('member');

        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('date', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('date', '<=', $dateTo);
        }

        $transactions = $query->latest('date')->get();

        $summary = [
            'income' => $transactions->where('type', 'income')->sum('amount'),
            'expense' => $transactions->where('type', 'expense')->sum('amount'),
            'balance' => $transactions->where('type', 'income')->sum('amount') - $transactions->where('type', 'expense')->sum('amount'),
        ];

        return view('admin.reports.transactions', compact('transactions', 'summary'));
    }

    public function exportTransactionsPdf(Request $request)
    {
        $query = Transaction::with('member');

        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('date', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('date', '<=', $dateTo);
        }

        $transactions = $query->latest('date')->get();

        $summary = [
            'income' => $transactions->where('type', 'income')->sum('amount'),
            'expense' => $transactions->where('type', 'expense')->sum('amount'),
            'balance' => $transactions->where('type', 'income')->sum('amount') - $transactions->where('type', 'expense')->sum('amount'),
        ];

        $pdf = Pdf::loadView('admin.reports.exports.transactions', compact('transactions', 'summary'));

        return $pdf->download('laporan-transaksi.pdf');
    }

    public function exportTransactionsExcel(Request $request)
    {
        $query = Transaction::with('member');

        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('date', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('date', '<=', $dateTo);
        }

        $transactions = $query->latest('date')->get();

        return Excel::download(new ReportExport('transactions', $transactions), 'laporan-transaksi.xlsx');
    }

    public function shu(): View
    {
        $totalSavings = Saving::sum('amount');
        $totalLoans = Loan::approved()->sum('amount');
        $loanInterest = Loan::approved()->sum('total_repayment') - Loan::approved()->sum('amount');
        $totalIncome = Transaction::income()->sum('amount');
        $totalExpense = Transaction::expense()->sum('amount');

        $shu = $totalIncome + $loanInterest - $totalExpense;

        $memberCount = Member::active()->count();

        return view('admin.reports.shu', compact(
            'totalSavings',
            'totalLoans',
            'loanInterest',
            'totalIncome',
            'totalExpense',
            'shu',
            'memberCount'
        ));
    }

    public function distributeShu(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        $amountToDistribute = (float) $request->input('amount');

        $activeMembers = Member::active()->with('savings')->get();

        if ($activeMembers->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada anggota aktif untuk menerima pembagian SHU.');
        }

        $totalSavingsAllMembers = Saving::whereIn('member_id', $activeMembers->pluck('id'))->sum('amount');

        if ($totalSavingsAllMembers <= 0) {
            return redirect()->back()->with('error', 'Total simpanan anggota aktif bernilai nol, pembagian proporsional tidak dapat dilakukan.');
        }

        \DB::transaction(function () use ($activeMembers, $totalSavingsAllMembers, $amountToDistribute) {
            foreach ($activeMembers as $member) {
                $memberSavingsSum = $member->savings->sum('amount');
                
                if ($memberSavingsSum > 0) {
                    $proportion = $memberSavingsSum / $totalSavingsAllMembers;
                    $memberShare = round($proportion * $amountToDistribute, 0);

                    if ($memberShare > 0) {
                        Saving::create([
                            'member_id' => $member->id,
                            'type' => 'sukarela',
                            'amount' => $memberShare,
                            'date' => now()->toDateString(),
                            'notes' => 'Pembagian SHU Tahun ' . now()->format('Y') . ' (Proporsional Simpanan)',
                        ]);
                    }
                }
            }

            Transaction::create([
                'type' => 'expense',
                'category' => 'lainnya',
                'amount' => $amountToDistribute,
                'date' => now()->toDateString(),
                'description' => 'Pembagian SHU Tahun ' . now()->format('Y') . ' kepada ' . $activeMembers->count() . ' anggota aktif',
            ]);
        });

        return redirect()->route('admin.reports.shu')
            ->with('success', 'SHU sebesar Rp ' . number_format($amountToDistribute, 0, ',', '.') . ' berhasil didistribusikan secara proporsional kepada semua anggota aktif.');
    }

    public function exportShuPdf()
    {
        $totalSavings = Saving::sum('amount');
        $totalLoans = Loan::approved()->sum('amount');
        $loanInterest = Loan::approved()->sum('total_repayment') - Loan::approved()->sum('amount');
        $totalIncome = Transaction::income()->sum('amount');
        $totalExpense = Transaction::expense()->sum('amount');

        $shu = $totalIncome + $loanInterest - $totalExpense;

        $memberCount = Member::active()->count();

        $pdf = Pdf::loadView('admin.reports.exports.shu', compact(
            'totalSavings',
            'totalLoans',
            'loanInterest',
            'totalIncome',
            'totalExpense',
            'shu',
            'memberCount'
        ));

        return $pdf->download('estimasi-shu.pdf');
    }

    public function exportShuExcel()
    {
        $totalSavings = Saving::sum('amount');
        $totalLoans = Loan::approved()->sum('amount');
        $loanInterest = Loan::approved()->sum('total_repayment') - Loan::approved()->sum('amount');
        $totalIncome = Transaction::income()->sum('amount');
        $totalExpense = Transaction::expense()->sum('amount');

        $shu = $totalIncome + $loanInterest - $totalExpense;

        $memberCount = Member::active()->count();

        return Excel::download(new ReportExport('shu', compact(
            'totalSavings',
            'totalLoans',
            'loanInterest',
            'totalIncome',
            'totalExpense',
            'shu',
            'memberCount'
        )), 'estimasi-shu.xlsx');
    }
}
