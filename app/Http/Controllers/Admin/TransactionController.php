<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTransactionRequest;
use App\Models\Member;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $query = Transaction::query()->with('member');

        if ($search = $request->input('search')) {
            $query->where('description', 'like', "%{$search}%")
                ->orWhereHas('member', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
        }

        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('date', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('date', '<=', $dateTo);
        }

        $transactions = $query->latest()->paginate(20)->withQueryString();

        $summary = [
            'income' => Transaction::income()->sum('amount'),
            'expense' => Transaction::expense()->sum('amount'),
            'balance' => Transaction::income()->sum('amount') - Transaction::expense()->sum('amount'),
        ];

        return view('admin.transactions.index', compact('transactions', 'summary'));
    }

    public function create(): View
    {
        $members = Member::active()->orderBy('name')->get();

        return view('admin.transactions.create', compact('members'));
    }

    public function store(StoreTransactionRequest $request): RedirectResponse
    {
        Transaction::create($request->validated());

        return redirect()->route('admin.transactions.index')
            ->with('success', 'Transaksi berhasil dicatat.');
    }

    public function show(Transaction $transaction): View
    {
        $transaction->load('member');

        return view('admin.transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction): View
    {
        $members = Member::active()->orderBy('name')->get();

        return view('admin.transactions.edit', compact('transaction', 'members'));
    }

    public function update(StoreTransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        $transaction->update($request->validated());

        return redirect()->route('admin.transactions.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        $transaction->delete();

        return redirect()->route('admin.transactions.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }
}
