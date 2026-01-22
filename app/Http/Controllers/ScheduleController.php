<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schedule;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    public function index() {
        $today = now()->format('Y-m-d');
        
        $schedules = Schedule::where('user_id', Auth::id())
                ->where('date', '>=', $today)
                ->orderBy('date')
                ->orderBy('time')
                ->get();
        // Group by date string (Y-m-d) for easier access in calendar view
        $mappedSchedules = $schedules->map(function($schedule) {
            $schedule->google_link = $this->generateGoogleCalendarLink($schedule);
            return $schedule;
        });
        $schedulesByDate = $mappedSchedules->groupBy('date');
        
        return view('dashboard', compact('schedules', 'schedulesByDate'));
    }

    private function generateGoogleCalendarLink($schedule) {
        $start = \Carbon\Carbon::parse($schedule->date . ' ' . $schedule->time);
        $end = $start->copy()->addHour(); // Default to 1 hour duration
        
        $params = [
            'action' => 'TEMPLATE',
            'text' => $schedule->activity,
            'details' => $schedule->activity . ' at ' . $schedule->location,
            'location' => $schedule->location,
            'dates' => $start->format('Ymd\THis') . '/' . $end->format('Ymd\THis'),
            // 'ctz' => 'Asia/Jakarta', // Optional: set specific timezone
        ];
        
        return 'https://calendar.google.com/calendar/render?' . http_build_query($params);
    }

    public function store(Request $request) {
        $data = $request->validate([
            'activity' => 'required|string',
            'location' => 'required|string',
            'date' => 'required|date',
            'time' => 'required',
        ]);

        $request->user()->schedules()->create($data);

        return redirect()->back()->with('success', 'Schedule added successfully.');
    }

    public function edit(Schedule $schedule) {
        if ($schedule->user_id != Auth::id()) {
            abort(403);
        }
        return view('schedules.edit', compact('schedule'));
    }

    public function update(Request $request, Schedule $schedule) {
        if ($schedule->user_id != Auth::id()) {
            abort(403);
        }
        $data = $request->validate([
            'activity' => 'required|string',
            'location' => 'required|string',
            'date' => 'required|date',
            'time' => 'required',
        ]);

        $schedule->update($data);

        return redirect()->route('dashboard')->with('success', 'Schedule updated.');
    }

    public function destroy(Schedule $schedule) {
         if ($schedule->user_id != Auth::id()) {
            abort(403);
        }
        $schedule->delete();
        return redirect()->back()->with('success', 'Schedule deleted.');
    }

    public function history() {
        $today = now()->format('Y-m-d');
        $schedules = Schedule::where('user_id', Auth::id())
                ->where('date', '<', $today)
                ->orderBy('date', 'desc')
                ->orderBy('time', 'desc')
                ->get();
        
        return view('schedules.history', compact('schedules'));
    }
}
