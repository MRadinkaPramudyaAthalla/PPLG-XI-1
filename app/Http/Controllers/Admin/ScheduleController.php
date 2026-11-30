<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(): View
    {
        $groupedSchedules = Schedule::orderBy('start_time')->get()->groupBy('day');
        $days = Schedule::DAYS;
        return view('admin.schedules.index', compact('groupedSchedules', 'days'));
    }

    public function create(): View
    {
        $days = Schedule::DAYS;
        return view('admin.schedules.form', ['schedule' => new Schedule(), 'days' => $days]);
    }

    public function store(Request $request): RedirectResponse
    {
        Schedule::create($this->validateSchedule($request));
        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil ditambahkan!');
    }

    public function edit(Schedule $schedule): View
    {
        $days = Schedule::DAYS;
        return view('admin.schedules.form', compact('schedule', 'days'));
    }

    public function update(Request $request, Schedule $schedule): RedirectResponse
    {
        $schedule->update($this->validateSchedule($request));
        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil diperbarui!');
    }

    public function destroy(Schedule $schedule): RedirectResponse
    {
        $schedule->delete();
        return back()->with('success', 'Jadwal berhasil dihapus.');
    }

    private function validateSchedule(Request $request): array
    {
        return $request->validate([
            'day'        => ['required', 'in:' . implode(',', Schedule::DAYS)],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time'   => ['required', 'date_format:H:i', 'after:start_time'],
            'subject'    => ['required', 'string', 'max:255'],
            'lecturer'   => ['nullable', 'string', 'max:255'],
            'room'       => ['nullable', 'string', 'max:100'],
        ]);
    }
}
