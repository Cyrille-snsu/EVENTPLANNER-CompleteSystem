@extends('layouts.admin')

@section('title', 'Calendar')

@section('content')
@php
    use Carbon\Carbon;
    $bookings = \App\Models\Quote::all();
    $today = Carbon::today();
    $currentMonth = request('month', $today->month);
    $currentYear = request('year', $today->year);
    $firstOfMonth = Carbon::create($currentYear, $currentMonth, 1);
    $startOfCalendar = $firstOfMonth->copy()->startOfWeek();
    $endOfMonth = $firstOfMonth->copy()->endOfMonth();
    $endOfCalendar = $endOfMonth->copy()->endOfWeek();
    $calendarDays = [];
    $date = $startOfCalendar->copy();
    while ($date <= $endOfCalendar) {
        $calendarDays[] = $date->copy();
        $date->addDay();
    }
    $bookedDates = $bookings->pluck('preferred_date')->map(fn($d) => Carbon::parse($d)->format('Y-m-d'))->toArray();
@endphp
<div class="calendar-management">
    <div class="page-header">
        <h2>Calendar</h2>
        <div class="calendar-controls">
            <a href="?month={{ $firstOfMonth->copy()->subMonth()->month }}&year={{ $firstOfMonth->copy()->subMonth()->year }}" class="nav-btn">&larr;</a>
            <span class="current-month">{{ $firstOfMonth->format('F Y') }}</span>
            <a href="?month={{ $firstOfMonth->copy()->addMonth()->month }}&year={{ $firstOfMonth->copy()->addMonth()->year }}" class="nav-btn">&rarr;</a>
        </div>
    </div>
    <div class="calendar-content">
        <div class="mini-calendar-section">
            <div class="mini-calendar">
                <div class="calendar-header">
                    <a href="?month={{ $firstOfMonth->copy()->subMonth()->month }}&year={{ $firstOfMonth->copy()->subMonth()->year }}" class="nav-btn">&larr;</a>
                    <h3>{{ $firstOfMonth->format('F Y') }}</h3>
                    <a href="?month={{ $firstOfMonth->copy()->addMonth()->month }}&year={{ $firstOfMonth->copy()->addMonth()->year }}" class="nav-btn">&rarr;</a>
                </div>
                <div class="calendar-grid">
                    @foreach(['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $day)
                        <div class="day-header">{{ $day }}</div>
                    @endforeach
                    @foreach($calendarDays as $day)
                        @php
                            $isToday = $day->isToday();
                            $isCurrentMonth = $day->month == $firstOfMonth->month;
                            $isBooked = in_array($day->format('Y-m-d'), $bookedDates);
                        @endphp
                        <div class="calendar-day {{ $isToday ? 'today' : '' }} {{ !$isCurrentMonth ? 'other-month' : '' }} {{ $isBooked ? 'has-events' : '' }}" onclick="showBookingDetails('{{ $day->format('Y-m-d') }}')">
    <span class="day-number">{{ $day->day }}</span>
    @if($isBooked)
        <span class="event-dot event-booked" title="Booked"></span>
    @endif
</div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('styles')
<style>
.booking-modal-overlay { position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(0,0,0,0.4); display: none; justify-content: center; align-items: center; z-index: 2000; }
.booking-modal { background: white; border-radius: 12px; padding: 2rem; min-width: 300px; max-width: 90vw; box-shadow: 0 8px 32px rgba(0,0,0,0.18); }
.booking-modal .close-btn { float: right; background: none; border: none; font-size: 1.5rem; color: #666; cursor: pointer; }
.booking-modal h4 { margin-top: 0; color: #295459; }
.booking-modal .booking-detail { margin-bottom: 1rem; }

.calendar-management { display: flex; flex-direction: column; gap: 2rem; }
.page-header { display: flex; justify-content: space-between; align-items: center; }
.page-header h2 { color: #295459; font-size: 1.8rem; font-weight: 400; margin: 0; }
.calendar-controls { display: flex; align-items: center; gap: 1rem; }
.nav-btn { background: #295459; color: white; border: none; padding: 0.5rem; border-radius: 6px; cursor: pointer; font-size: 1rem; text-decoration: none; }
.nav-btn:hover { background: #1e3a3d; }
.current-month { font-size: 1.2rem; font-weight: 600; color: #295459; min-width: 200px; text-align: center; }
.calendar-content { display: flex; gap: 2rem; }
.mini-calendar-section { display: flex; flex-direction: column; gap: 2rem; }
.mini-calendar { background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
.calendar-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
.calendar-header h3 { color: #295459; font-size: 1.2rem; font-weight: 400; margin: 0; }
.calendar-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 0.25rem; }
.day-header { text-align: center; font-weight: 600; color: #666; padding: 0.5rem; font-size: 0.9rem; }
.calendar-day { aspect-ratio: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; border-radius: 6px; cursor: pointer; transition: background 0.3s ease; position: relative; }
.calendar-day.today { background: #295459; color: white; }
.calendar-day.other-month { color: #ccc; }
.day-number { font-size: 0.9rem; font-weight: 500; }
.event-dot { width: 8px; height: 8px; border-radius: 50%; background: #e74c3c; margin-top: 4px; display: inline-block; }
.event-booked { background: #3498db; }
.has-events .day-number { font-weight: bold; color: #3498db; }
.booking-modal-overlay { position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(0,0,0,0.4); display: none; justify-content: center; align-items: center; z-index: 2000; }
.booking-modal { background: white; border-radius: 12px; padding: 2rem; min-width: 300px; max-width: 90vw; box-shadow: 0 8px 32px rgba(0,0,0,0.18); }
.booking-modal .close-btn { float: right; background: none; border: none; font-size: 1.5rem; color: #666; cursor: pointer; }
.booking-modal h4 { margin-top: 0; color: #295459; }
.booking-modal .booking-detail { margin-bottom: 1rem; }
</style>
<script>
const bookings = @json($bookings->groupBy('preferred_date'));
function showBookingDetails(date) {
    const modal = document.getElementById('booking-modal-overlay');
    const content = document.getElementById('booking-modal-content');
    let html = '';
    if (bookings[date] && bookings[date].length > 0) {
        html += `<h4>Bookings for ${date}</h4>`;
        bookings[date].forEach(function(b) {
            html += `<div class='booking-detail'><b>Client:</b> ${b.first_name} ${b.last_name}<br><b>Email:</b> ${b.email}<br><b>Phone:</b> ${b.phone}<br><b>Package:</b> ${b.package_title}<br><b>Status:</b> ${b.status}</div>`;
        });
    } else {
        html = '<p>No bookings for this day.</p>';
    }
    content.innerHTML = `<button class='close-btn' onclick='closeBookingModal()'>&times;</button>` + html;
    modal.style.display = 'flex';
}
function closeBookingModal() {
    document.getElementById('booking-modal-overlay').style.display = 'none';
}
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('booking-modal-overlay').addEventListener('click', function(e) {
        if (e.target === this) closeBookingModal();
    });
});
</script>
<div id="booking-modal-overlay" class="booking-modal-overlay">
    <div class="booking-modal" id="booking-modal-content"></div>
</div>
@endpush
