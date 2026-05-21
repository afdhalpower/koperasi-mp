<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSavingRequest;
use App\Models\Member;
use App\Models\Saving;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SavingController extends Controller
{
    public function index(Request $request): View
    {
        $query = Saving::query()->with('member');

        if ($search = $request->input('search')) {
            $query->whereHas('member', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('member_number', 'like', "%{$search}%");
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

        $savings = $query->latest()->paginate(20)->withQueryString();

        $summary = [
            'pokok' => Saving::pokok()->sum('amount'),
            'wajib' => Saving::wajib()->sum('amount'),
            'sukarela' => Saving::sukarela()->sum('amount'),
            'total' => Saving::sum('amount'),
        ];

        return view('admin.savings.index', compact('savings', 'summary'));
    }

    public function create(): View
    {
        $members = Member::active()->orderBy('name')->get();

        return view('admin.savings.create', compact('members'));
    }

    public function store(StoreSavingRequest $request): RedirectResponse
    {
        Saving::create($request->validated());

        return redirect()->route('admin.savings.index')
            ->with('success', 'Simpanan berhasil dicatat.');
    }

    public function show(Saving $saving): View
    {
        $saving->load('member');

        return view('admin.savings.show', compact('saving'));
    }

    public function edit(Saving $saving): View
    {
        $members = Member::active()->orderBy('name')->get();

        return view('admin.savings.edit', compact('saving', 'members'));
    }

    public function update(StoreSavingRequest $request, Saving $saving): RedirectResponse
    {
        $saving->update($request->validated());

        return redirect()->route('admin.savings.index')
            ->with('success', 'Data simpanan berhasil diperbarui.');
    }

    public function destroy(Saving $saving): RedirectResponse
    {
        $saving->delete();

        return redirect()->route('admin.savings.index')
            ->with('success', 'Data simpanan berhasil dihapus.');
    }
}
