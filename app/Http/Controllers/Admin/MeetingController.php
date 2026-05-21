<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMeetingRequest;
use App\Http\Requests\Admin\UpdateMeetingRequest;
use App\Models\Meeting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MeetingController extends Controller
{
    public function index(Request $request): View
    {
        $query = Meeting::query()->withCount('decisions');

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $meetings = $query->latest('date')->paginate(20)->withQueryString();

        return view('admin.meetings.index', compact('meetings'));
    }

    public function create(): View
    {
        return view('admin.meetings.create');
    }

    public function store(StoreMeetingRequest $request): RedirectResponse
    {
        Meeting::create($request->validated());

        return redirect()->route('admin.meetings.index')
            ->with('success', 'Rapat berhasil ditambahkan.');
    }

    public function show(Meeting $meeting): View
    {
        $meeting->load('decisions');

        return view('admin.meetings.show', compact('meeting'));
    }

    public function edit(Meeting $meeting): View
    {
        return view('admin.meetings.edit', compact('meeting'));
    }

    public function update(UpdateMeetingRequest $request, Meeting $meeting): RedirectResponse
    {
        $meeting->update($request->validated());

        return redirect()->route('admin.meetings.show', $meeting)
            ->with('success', 'Rapat berhasil diperbarui.');
    }

    public function destroy(Meeting $meeting): RedirectResponse
    {
        $meeting->delete();

        return redirect()->route('admin.meetings.index')
            ->with('success', 'Rapat berhasil dihapus.');
    }
}
