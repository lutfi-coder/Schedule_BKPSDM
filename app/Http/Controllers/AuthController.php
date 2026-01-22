<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Schedule;
use App\Models\User;

class AuthController extends Controller
{
    public function welcome() {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        
        // For demo purposes, we show all schedules on the landing page
        // In a real app, you might only show public events or none at all
        $schedules = Schedule::orderBy('date')->orderBy('time')->get();
        
        $mappedSchedules = $schedules->map(function($schedule) {
            $schedule->google_link = $this->generateGoogleCalendarLink($schedule);
            return $schedule;
        });
        $schedulesByDate = $mappedSchedules->groupBy('date');

        return view('welcome', compact('schedulesByDate'));
    }

    private function generateGoogleCalendarLink($schedule) {
        $start = \Carbon\Carbon::parse($schedule->date . ' ' . $schedule->time);
        $end = $start->copy()->addHour();
        
        $params = [
            'action' => 'TEMPLATE',
            'text' => $schedule->activity,
            'details' => $schedule->activity . ' at ' . $schedule->location,
            'location' => $schedule->location,
            'dates' => $start->format('Ymd\THis') . '/' . $end->format('Ymd\THis'),
        ];
        
        return 'https://calendar.google.com/calendar/render?' . http_build_query($params);
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function registerForm() {
        return view('auth.register');
    }

    public function register(Request $request) {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
        ]);

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
