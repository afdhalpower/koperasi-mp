<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMeetingDecisionRequest;
use App\Models\Meeting;
use App\Models\MeetingDecision;
use Illuminate\Http\RedirectResponse;

class MeetingDecisionController extends Controller
{
    public function store(StoreMeetingDecisionRequest $request, Meeting $meeting): RedirectResponse
    {
        MeetingDecision::create($request->validated());

        return redirect()->route('admin.meetings.show', $meeting)
            ->with('success', 'Keputusan berhasil ditambahkan.');
    }

    public function update(StoreMeetingDecisionRequest $request, Meeting $meeting, MeetingDecision $decision): RedirectResponse
    {
        $decision->update($request->validated());

        return redirect()->route('admin.meetings.show', $meeting)
            ->with('success', 'Keputusan berhasil diperbarui.');
    }

    public function destroy(Meeting $meeting, MeetingDecision $decision): RedirectResponse
    {
        $decision->delete();

        return redirect()->route('admin.meetings.show', $meeting)
            ->with('success', 'Keputusan berhasil dihapus.');
    }
}
