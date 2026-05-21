<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreLoanRequest;
use App\Http\Requests\Admin\UpdateLoanRequest;
use App\Models\Loan;
use App\Models\LoanInstallment;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function simulator(): View
    {
        return view('admin.loans.simulator');
    }

    public function index(Request $request): View
    {
        $query = Loan::query()->with('member');

        if ($search = $request->input('search')) {
            $query->whereHas('member', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('member_number', 'like', "%{$search}%");
            })->orWhere('loan_code', 'like', "%{$search}%");
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $loans = $query->latest()->paginate(20)->withQueryString();

        $summary = [
            'pending' => Loan::pending()->count(),
            'approved' => Loan::approved()->count(),
            'paid' => Loan::paid()->count(),
            'total_amount' => Loan::sum('amount'),
        ];

        return view('admin.loans.index', compact('loans', 'summary'));
    }

    public function create(): View
    {
        $members = Member::active()->orderBy('name')->get();

        return view('admin.loans.create', compact('members'));
    }

    public function store(StoreLoanRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $amount = (float) $data['amount'];
        $interestRate = (float) $data['interest_rate'];
        $tenor = (int) $data['tenor_months'];

        $interest = $amount * ($interestRate / 100);
        $totalRepayment = $amount + $interest;
        $installmentAmount = $totalRepayment / $tenor;

        $loanCode = 'PJ-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        $loan = Loan::create([
            ...$data,
            'loan_code' => $loanCode,
            'installment_amount' => $installmentAmount,
            'total_repayment' => $totalRepayment,
            'status' => 'pending',
        ]);

        return redirect()->route('admin.loans.show', $loan)
            ->with('success', 'Pengajuan pinjaman berhasil dicatat.');
    }

    public function show(Loan $loan): View
    {
        $loan->load(['member', 'installments']);

        return view('admin.loans.show', compact('loan'));
    }

    public function edit(Loan $loan): View
    {
        $members = Member::active()->orderBy('name')->get();

        return view('admin.loans.edit', compact('loan', 'members'));
    }

    public function update(UpdateLoanRequest $request, Loan $loan): RedirectResponse
    {
        $data = $request->validated();

        if ($loan->status !== 'approved' && $data['status'] === 'approved') {
            $data['approved_at'] = now();
            $data['approved_by'] = auth()->id();

            $this->generateInstallments($loan);
        }

        $loan->update($data);

        return redirect()->route('admin.loans.show', $loan)
            ->with('success', 'Data pinjaman berhasil diperbarui.');
    }

    public function destroy(Loan $loan): RedirectResponse
    {
        $loan->delete();

        return redirect()->route('admin.loans.index')
            ->with('success', 'Data pinjaman berhasil dihapus.');
    }

    private function generateInstallments(Loan $loan): void
    {
        $loan->installments()->delete();

        $startDate = Carbon::parse($loan->approved_at ?? now())->addMonth();

        for ($i = 1; $i <= $loan->tenor_months; $i++) {
            LoanInstallment::create([
                'loan_id' => $loan->id,
                'installment_number' => $i,
                'due_date' => $startDate->copy()->addMonths($i - 1),
                'amount' => $loan->installment_amount,
                'status' => 'pending',
            ]);
        }
    }
}
