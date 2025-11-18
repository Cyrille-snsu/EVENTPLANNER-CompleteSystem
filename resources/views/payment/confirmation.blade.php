@extends('layouts.app')

@section('content')
<div class="confirmation-page">
    <div class="confirmation-card">
        <div class="confirmation-icon pending">
            <span>⏳</span>
        </div>
        <h1 class="confirmation-title">Payment Pending</h1>
        <p class="confirmation-message">Your payment has been received and is currently being processed. You will receive a confirmation email once the payment is verified.</p>
        
        <div class="booking-summary">
            <h3>Booking Summary</h3>
            <div class="summary-details">
                <div class="summary-row">
                    <span>Quote ID:</span>
                    <span>QT-{{ $quote->id }}</span>
                </div>
                <div class="summary-row">
                    <span>Package:</span>
                    <span>{{ $quote->package_title }}</span>
                </div>
                <div class="summary-row">
                    <span>Event Date:</span>
                    <span>{{ \Carbon\Carbon::parse($quote->preferred_date)->format('F d, Y') }}</span>
                </div>
            </div>
        </div>
        
        <div class="confirmation-actions">
            <a href="#" class="download-receipt-btn">Download Receipt (PDF)</a>
            <a href="{{ route('home') }}" class="back-home-btn">Back to Home</a>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.confirmation-page { min-height: 100vh; background: #f8f9fa; display: flex; justify-content: center; align-items: center; padding: 2rem; }
.confirmation-card { background: white; border-radius: 16px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); padding: 3rem; width: 100%; max-width: 600px; text-align: center; }
.confirmation-icon { width: 80px; height: 80px; border-radius: 50%; display: flex; justify-content: center; align-items: center; margin: 0 auto 1.5rem auto; font-size: 2.5rem; }
.confirmation-icon.pending { background: #fff3cd; color: #856404; }
.confirmation-title { color: #295459; font-size: 2rem; margin-bottom: 1rem; }
.confirmation-message { color: #666; margin-bottom: 2rem; }
.booking-summary { background: #f8f9fa; border-radius: 8px; padding: 1.5rem; text-align: left; margin-bottom: 2rem; }
.booking-summary h3 { color: #295459; margin-bottom: 1rem; }
.summary-row { display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid #e0e0e0; }
.summary-row:last-child { border-bottom: none; }
.confirmation-actions { display: flex; flex-direction: column; gap: 1rem; }
.download-receipt-btn { background: #295459; color: white; border: none; padding: 1rem; border-radius: 8px; font-size: 1.1rem; font-weight: bold; cursor: pointer; text-decoration: none; }
.back-home-btn { background: transparent; color: #295459; border: 2px solid #295459; padding: 1rem; border-radius: 8px; font-size: 1.1rem; font-weight: bold; cursor: pointer; text-decoration: none; }
</style>
@endpush
