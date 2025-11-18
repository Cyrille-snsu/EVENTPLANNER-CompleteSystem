@extends('layouts.app')

@section('content')
<div class="bookings-page">
    <div class="bookings-header">
        <a href="{{ route('home') }}" class="back-btn">← Back to Home</a>
        <h1>My Bookings</h1>
    </div>

    <div class="bookings-content">
        <div class="booking-list">
            @forelse($bookings as $booking)
                <div class="booking-card">
                    <div class="booking-details">
                        <h3 class="package-title">{{ $booking->package_title }}</h3>
                        <p class="event-date"><strong>Event Date:</strong> {{ \Carbon\Carbon::parse($booking->preferred_date)->format('F d, Y') }}</p>
                        <p class="booking-status"><strong>Status:</strong> <span class="status {{ $booking->status }}">{{ ucfirst($booking->status) }}</span></p>
                    </div>
                    <div class="booking-actions">
                        <a href="{{ route('invoice.show', ['id' => $booking->id]) }}" class="view-invoice-btn">View Invoice</a>
                    </div>
                </div>
            @empty
                <div class="no-bookings">
                    <p>You have no bookings yet.</p>
                    <a href="{{ route('home') }}" class="browse-packages-btn">Browse Packages</a>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.bookings-page { min-height: 100vh; background: #f8f9fa; padding: 2rem; }
.bookings-header { display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem; }
.back-btn { background: #295459; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; cursor: pointer; text-decoration: none; }
.bookings-header h1 { color: #295459; font-size: 2.5rem; font-weight: 300; margin: 0; }
.bookings-content { max-width: 1000px; margin: 0 auto; }
.booking-list { display: flex; flex-direction: column; gap: 1.5rem; }
.booking-card { background: white; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); padding: 2rem; display: flex; justify-content: space-between; align-items: center; }
.package-title { color: #295459; font-size: 1.5rem; margin: 0 0 0.5rem 0; }
.event-date, .booking-status { color: #666; margin: 0.25rem 0; }
.status { padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.85rem; font-weight: 600; }
.status.pending { background: #fff3cd; color: #856404; }
.status.paid { background: #d4edda; color: #155724; }
.view-invoice-btn { background: #295459; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; cursor: pointer; text-decoration: none; }
.no-bookings { text-align: center; padding: 4rem 2rem; background: white; border-radius: 12px; }
.browse-packages-btn { background: #295459; color: white; border: none; padding: 1rem 2rem; border-radius: 8px; font-size: 1.1rem; font-weight: bold; cursor: pointer; text-decoration: none; }
</style>
@endpush
