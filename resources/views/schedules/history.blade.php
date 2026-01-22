@extends('layout')

@section('content')
<div style="margin-top: 2rem;">
    <div class="flex justify-between items-center" style="margin-bottom: 2rem;">
        <h2 style="margin: 0;">Riwayat Jadwal (Selesai/Kadaluarsa)</h2>
        <a href="{{ route('dashboard') }}" class="btn btn-sm" style="background: #e5e7eb; color: #374151;">&larr; Kembali ke Dashboard</a>
    </div>

    <div class="glass-card">
        @if($schedules->isEmpty())
            <p class="text-muted text-center">Tidak ada riwayat jadwal lama.</p>
        @else
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="border-bottom: 1px solid var(--border-color);">
                            <th>Tanggal & Waktu</th>
                            <th>Kegiatan</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($schedules as $schedule)
                        <tr>
                            <td>
                                <div style="font-weight: 600;">{{ \Carbon\Carbon::parse($schedule->date)->format('d M Y') }}</div>
                                <div class="text-muted" style="font-size: 0.875rem;">{{ \Carbon\Carbon::parse($schedule->time)->format('H:i') }}</div>
                            </td>
                            <td>{{ $schedule->activity }}</td>
                            <td>{{ $schedule->location }}</td>
                            <td><span style="color: var(--text-muted); font-size: 0.8rem; background: #f3f4f6; padding: 2px 8px; border-radius: 10px;">Selesai</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
