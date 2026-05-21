<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PayInstallmentRequest;
use App\Models\Loan;
use App\Models\LoanInstallment;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;

class LoanInstallmentController extends Controller
{
    public function pay(PayInstallmentRequest $request, Loan $loan, LoanInstallment $installment): RedirectResponse
    {
        $data = $request->validated();

        $installment->update([
            'paid_amount' => $data['amount'],
            'paid_at' => $data['paid_at'],
            'status' => 'paid',
        ]);

        Transaction::create([
            'type' => 'income',
            'category' => 'Angsuran Pinjaman',
            'amount' => $data['amount'],
            'date' => $data['paid_at'],
            'description' => "Angsuran ke-{$installment->installment_number} pinjaman {$loan->loan_code} - {$loan->member->name}",
            'member_id' => $loan->member_id,
            'reference_type' => LoanInstallment::class,
            'reference_id' => $installment->id,
        ]);

        $allPaid = $loan->installments()->where('status', '!=', 'paid')->count() === 0;
        if ($allPaid) {
            $loan->update(['status' => 'paid']);
        }

        return redirect()->route('admin.loans.show', $loan)
            ->with('success', 'Angsuran berhasil dicatat.');
    }
}
