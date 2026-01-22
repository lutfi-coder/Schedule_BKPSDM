@extends('layout')

@section('content')
<div style="margin-top: 5vh;">
    <div class="welcome-grid">
        <!-- Left Side: Logo and Title -->
        <div style="text-align: center;">
            <div style="margin-bottom: 2rem;">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Pekalongan" style="height: 110px; width: auto; display: block; margin: 0 auto;">
            </div>
            <h1 style="line-height: 1.3; margin-top: 1rem;">
                Jadwal agenda harian<br>
                kepala badan BKPSDM
                Kota Pekalongan
            </h1>
        </div>

        <!-- Vertical Divider (Invisible or purely for spacing if needed, using grid gap mainly) -->
        <div></div>

        <!-- Right Side: Login Form -->
        <div class="white-card" style="width: 100%; max-width: 380px; margin: 0 auto; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); border-radius: 0.75rem;">
            <div style="margin-bottom: 2rem;">
                <!-- Optional Header if needed, but image shows clean card -->
            </div>
            
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-4">
                    <label for="email" style="font-weight: 600; color: #4b5563; margin-bottom: 0.5rem; display: block;">Email</label>
                    <input type="email" id="email" name="email" required placeholder="Email" style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem; background: #fafafa;">
                </div>
                <div class="mb-4">
                    <label for="password" style="font-weight: 600; color: #4b5563; margin-bottom: 0.5rem; display: block;">Password</label>
                    <div style="position: relative;">
                        <input type="password" id="password" name="password" required placeholder="Password" style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem; background: #fafafa;">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-full" style="padding: 0.75rem; font-weight: 600; margin-top: 1rem;">Log In</button>
            </form>
            

        </div>
    </div>
</div>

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

<script>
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
        if (event.target == document.getElementById('eventModal')) {
            closeModal();
        }
    }
</script>
