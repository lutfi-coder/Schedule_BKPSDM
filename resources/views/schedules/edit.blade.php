@extends('layout')

@section('content')
<div style="margin-top: 2rem; max-width: 600px; margin: 2rem auto;">
    <div class="glass-card">
        <h3 style="margin-bottom: 1.5rem;">Edit Schedule</h3>
        <form method="POST" action="{{ route('schedules.update', $schedule) }}">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label for="activity">Activity (Kegiatan)</label>
                <input type="text" id="activity" name="activity" required value="{{ old('activity', $schedule->activity) }}">
            </div>
            <div class="mb-4">
                <label for="location">Location (Tempat)</label>
                <input type="text" id="location" name="location" required value="{{ old('location', $schedule->location) }}">
            </div>
            <div class="mb-4">
                <label for="date">Date (Tanggal)</label>
                <input type="date" id="date" name="date" required value="{{ old('date', $schedule->date) }}">
            </div>
            <div class="mb-4">
                <label for="time">Time (Waktu)</label>
                <!-- Usually time input expects H:i, might need parsing/formatting if database has seconds -->
                <input type="time" id="time" name="time" required value="{{ \Carbon\Carbon::parse($schedule->time)->format('H:i') }}">
            </div>

            <div class="flex gap-4">
                <button type="submit" class="btn btn-primary w-full">Update Schedule</button>
                <a href="{{ route('dashboard') }}" class="btn w-full" style="background: #e5e7eb; color: #374151;">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
