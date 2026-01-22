@extends('layout')

@section('content')
<div style="margin-top: 2rem;">
    <div class="flex justify-between items-center" style="margin-bottom: 2rem;">
        <h2 style="margin: 0;">My Daily Schedule</h2>
        <a href="{{ route('schedules.history') }}" class="btn btn-sm flex items-center gap-2" style="background: #e5e7eb; color: #374151;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span>Lihat Riwayat</span>
        </a>
    </div>

    <div class="dashboard-grid">
        <!-- Input Form -->
        <div class="glass-card" style="height: fit-content;">
            <h3 style="margin-bottom: 1.5rem;">Add New Schedule</h3>
            <form method="POST" action="{{ route('schedules.store') }}">
                @csrf
                <div class="mb-4">
                    <label for="activity">Activity (Kegiatan)</label>
                    <input type="text" id="activity" name="activity" required placeholder="Meeting with Client">
                </div>
                <div class="mb-4">
                    <label for="location">Location (Tempat)</label>
                    <input type="text" id="location" name="location" required placeholder="Zoom / Office">
                </div>
                <div class="mb-4">
                    <label for="date">Date (Tanggal)</label>
                    <input type="date" id="date" name="date" required>
                </div>
                <div class="mb-4">
                    <label for="time">Time (Waktu)</label>
                    <input type="time" id="time" name="time" required>
                </div>
                <button type="submit" class="btn btn-primary w-full">Add Schedule</button>
            </form>
        </div>

        <div class="glass-card">
            <h3 style="margin-bottom: 1.5rem;">Upcoming Schedules</h3>
            @if($schedules->isEmpty())
                <p class="text-muted text-center">No schedules found. Start by adding one!</p>
            @else
                <div style="overflow-y: auto; max-height: 400px; border: 1px solid var(--border-color); border-radius: 0.5rem;">
                    <table style="width: 100%; border-collapse: collapse; text-align: left;">
                        <thead>
                            <tr style="border-bottom: 1px solid var(--border-color); position: sticky; top: 0; background: var(--card-bg); z-index: 10;">
                                <th>Date & Time</th>
                                <th>Activity</th>
                                <th>Location</th>

                                <th>Aksi</th>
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

                                <td>
                                    <div class="flex items-center gap-1" style="flex-wrap: nowrap;">
                                        <a href="{{ $schedule->google_link }}" target="_blank" class="btn btn-pill btn-detail-yellow" style="padding: 4px 10px; font-size: 11px; min-width: 60px;" title="Detail">Detail</a>
                                        <a href="{{ route('schedules.edit', $schedule) }}" class="btn btn-pill btn-edit-purple" style="padding: 4px 10px; font-size: 11px; min-width: 60px;">Edit</a>
                                        <form action="{{ route('schedules.destroy', $schedule) }}" method="POST" onsubmit="return confirm('Are you sure?')" style="display: contents;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-pill btn-delete-red" style="padding: 4px 10px; font-size: 11px; min-width: 60px;">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- Dynamic Calendar Section -->
    <div style="margin-top: 4rem; margin-bottom: 4rem;">
        <h2 class="text-center" style="margin-bottom: 2rem; color: #374151;">Jadwal Calendar</h2>
        <div class="white-card">
            <div class="flex justify-between items-center mb-4 calendar-header-mobile">
                <button class="btn btn-sm" style="background: #e5e7eb; color: #374151;"><</button>
                <h3 style="margin:0; font-size: 1.5rem;">{{ now()->format('F Y') }}</h3>
                <button class="btn btn-sm" style="background: #e5e7eb; color: #374151;">></button>
            </div>
            <div class="calendar-wrapper">
                <div class="calendar-grid">
                <div class="calendar-day-header">Sen</div>
                <div class="calendar-day-header">Sel</div>
                <div class="calendar-day-header">Rab</div>
                <div class="calendar-day-header">Kam</div>
                <div class="calendar-day-header">Jum</div>
                <div class="calendar-day-header">Sab</div>
                <div class="calendar-day-header">Min</div>
                
                @php
                    $startOfMonth = now()->startOfMonth();
                    $endOfMonth = now()->endOfMonth();
                    $startDayOfWeek = $startOfMonth->dayOfWeek; 
                    $startDayOfWeek = $startDayOfWeek == 0 ? 7 : $startDayOfWeek;
                    $daysInMonth = $startOfMonth->daysInMonth;
                    $currentDay = 1;
                @endphp
                
                @for($i = 1; $i < $startDayOfWeek; $i++)
                    <div class="calendar-day" style="opacity: 0.3;"></div>
                @endfor

                @for($day = 1; $day <= $daysInMonth; $day++)
                    @php
                        $dateString = now()->setDay($day)->format('Y-m-d');
                        $daySchedules = $schedulesByDate->get($dateString);
                    @endphp
                    <div class="calendar-day">
                        <span class="calendar-date-label">{{ $day }}</span>
                        @if($daySchedules)
                            @foreach($daySchedules as $sch)
                                <div class="calendar-event" 
                                     title="{{ $sch->activity }} @ {{ $sch->time }}" 
                                     onclick="openModal('{{ addslashes($sch->activity) }}', '{{ addslashes($sch->location) }}', '{{ $sch->date }}', '{{ $sch->time }}', '{{ $sch->google_link }}')"
                                     style="cursor: pointer;">
                                    {{ $sch->activity }}
                                </div>
                            @endforeach
                        @endif
                    </div>
                @endfor
            </div>
        </div>
        </div>
    </div>
</div>
@endsection

<!-- Event Detail Modal -->
<div id="eventModal" class="modal-backdrop">
    <div class="modal-content">
        <!-- Header / Close Button -->
        <div style="padding: 1rem 1.5rem; display: flex; justify-content: flex-end;">
            <span class="close-btn" onclick="closeModal()" style="font-size: 1.5rem; cursor: pointer; color: #999;">&times;</span>
        </div>
        
        <div class="modal-padding-container">
            <!-- Title -->
            <h3 id="modalTitle" style="margin-top: 0; margin-bottom: 1.5rem; font-size: 1.25rem; color: #1f2937; line-height: 1.4;">
                Activity Title
            </h3>
            
            <!-- Details List -->
            <div class="modal-body" style="font-size: 0.95rem; color: #4b5563;">
                     <div class="detail-row">
                         <span class="detail-label">Penyelenggara</span>
                         <span class="detail-value">: Pemerintah Kota Pekalongan</span>
                     </div>
                 <div class="detail-row">
                     <span class="detail-label">Tanggal</span>
                     <span class="detail-value" id="modalStart">: -</span>
                 </div>
                 <div class="detail-row">
                     <span class="detail-label">Waktu</span>
                     <span class="detail-value" id="modalTime">: -</span>
                 </div>
                 <div class="detail-row">
                     <span class="detail-label">Lokasi</span>
                     <span class="detail-value" id="modalLocation">: -</span>
                 </div>
            </div>

            <!-- Footer / Action Button -->
            <div class="modal-footer" style="margin-top: 2rem; display: flex; justify-content: flex-end;">
                <a id="modalGcalBtn" href="#" target="_blank" class="btn btn-primary" style="background-color: #3b82f6; border: none; padding: 0.6rem 1.2rem; font-size: 0.9rem; border-radius: 6px;">Detail Agenda</a>
            </div>
        </div>
    </div>
</div>

<!-- Change Password Modal -->
<div id="passwordModal" class="modal-backdrop">
    <div class="modal-content" style="max-width: 450px;">
        <div style="padding: 1.5rem; position: relative;">
            <span class="close-btn" onclick="closePasswordModal()">&times;</span>
            <h3 style="margin-bottom: 0.5rem; color: #111827;">Profil Admin</h3>
            <div style="background: #f9fafb; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; font-size: 0.9rem; color: #4b5563;">
                <div style="margin-bottom: 0.25rem;"><strong>Nama:</strong> {{ Auth::user()->name }}</div>
                <div><strong>Email:</strong> {{ Auth::user()->email }}</div>
            </div>
            
            <hr style="border: 0; border-top: 1px solid #e5e7eb; margin-bottom: 1.5rem;">
            
            <h4 style="margin-bottom: 1rem; color: #374151;">Ganti Kata Sandi</h4>
            <form method="POST" action="{{ route('profile.password.update') }}">
                @csrf
                <div class="mb-4">
                    <label for="current_password">Sandi Lama</label>
                    <input type="password" id="current_password" name="current_password" required placeholder="Masukkan sandi lama">
                </div>
                <div class="mb-4">
                    <label for="new_password">Sandi Baru</label>
                    <input type="password" id="new_password" name="new_password" required placeholder="Minimal 8 karakter">
                </div>
                <div class="mb-4">
                    <label for="new_password_confirmation">Konfirmasi Sandi Baru</label>
                    <input type="password" id="new_password_confirmation" name="new_password_confirmation" required placeholder="Ulangi sandi baru">
                </div>
                <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                    <button type="button" onclick="closePasswordModal()" class="btn w-full" style="background: #e5e7eb; color: #374151;">Batal</button>
                    <button type="submit" class="btn btn-primary w-full">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openPasswordModal() {
        document.getElementById('passwordModal').style.display = 'flex';
    }

    function closePasswordModal() {
        document.getElementById('passwordModal').style.display = 'none';
    }

    function openModal(title, location, date, time, gcalLink) {
        document.getElementById('modalTitle').textContent = title;
        document.getElementById('modalLocation').textContent = ': ' + location;
        
        // Format date
        const dateObj = new Date(date + 'T' + time);
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        const dateFormatted = dateObj.toLocaleDateString('id-ID', options);
        
        document.getElementById('modalStart').textContent = ': ' + dateFormatted;
        
        // Format time (HH:mm WIB)
        const timeFormatted = time.substring(0, 5) + ' WIB';
        document.getElementById('modalTime').textContent = ': ' + timeFormatted;

        document.getElementById('modalGcalBtn').href = gcalLink;
        
        document.getElementById('eventModal').style.display = 'flex';
    }

    function closeModal() {
        document.getElementById('eventModal').style.display = 'none';
    }

    // Close when clicking outside
    window.onclick = function(event) {
        const eventModal = document.getElementById('eventModal');
        const passwordModal = document.getElementById('passwordModal');
        if (event.target == eventModal) {
            closeModal();
        }
        if (event.target == passwordModal) {
            closePasswordModal();
        }
    }
</script>
