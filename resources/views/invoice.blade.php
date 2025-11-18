@extends('layouts.app')

@section('content')
<div class="invoice-page">
    <!-- Header -->
    <div class="invoice-header">
        <a href="{{ route('home') }}" class="back-btn">← Back</a>
        <h1>Quote Invoice</h1>
    </div>

    <div class="invoice-content">
        <div class="invoice-card">
            <div class="invoice-header-info">
                <div class="company-info">
                    <h2>Anyssa's Events</h2>
                    <p>Event Planning Services</p>
                    <p>Lopez Jaena Street, Barangay Washington, Surigao City</p>
                    <p>+6390 213 1921 | anyssapartypackages@gmail.com</p>
                </div>
                <div class="invoice-details">
                    <h3>Quote Invoice</h3>
                    <p><strong>Quote ID:</strong> QT-{{ $quote->id }}</p>
                    <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($quote->created_at)->format('F d, Y') }}</p>
                    <p><strong>Status:</strong> 
    @if(strtolower($quote->status) == 'confirmed')
        <span class="status confirmed">CONFIRMED</span>
    @else
        <span class="status {{ strtolower($quote->status) }}">{{ strtoupper($quote->status) }}</span>
    @endif
</p>
                </div>
            </div>

            <div class="client-info">
                <h3>Client Information</h3>
                <div class="client-details">
                    <p><strong>{{ $quote->first_name }} {{ $quote->last_name }}</strong></p>
                    <p>{{ $quote->email }}</p>
                    <p>{{ $quote->phone }}</p>
                </div>
            </div>

            <div class="package-details">
                <h3>Package Details</h3>
                <div class="package-info">
                    <div class="package-item">
                        <div class="package-name">
                            <h4>{{ $quote->package_title }}</h4>
                        </div>
                        <div class="package-meta">
                            <p><strong>Event Date:</strong> {{ \Carbon\Carbon::parse($quote->preferred_date)->format('F d, Y') }}</p>
                            <p><strong>Venue:</strong> Almont Hotel, Lipata Hills</p>
                            <p><strong>Special Requests:</strong> {{ $quote->special_request ?? 'None' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pricing-breakdown">
                <h3>Pricing Breakdown</h3>
                <div class="pricing-table">
                    <div class="pricing-row">
                        <span>Package Fee</span>
                        <span>₱{{ number_format($packageFee) }}</span>
                    </div>
                    <div class="pricing-row">
                        <span>Service Fee (5%)</span>
                        <span>₱{{ number_format($serviceFee) }}</span>
                    </div>
                    <div class="pricing-row">
                        <span>Tax (12%)</span>
                        <span>₱{{ number_format($taxAmount) }}</span>
                    </div>
                    <div class="pricing-divider"></div>
                    <div class="pricing-row total">
                        <span><strong>Total Amount</strong></span>
                        <span><strong>₱{{ number_format($totalAmount) }}</strong></span>
                    </div>
                    <div class="pricing-row initial-payment">
                        <span><strong>Initial Payment (50%)</strong></span>
                        <span><strong>₱{{ number_format($initialPayment) }}</strong></span>
                    </div>
                </div>
            </div>

            <div class="payment-info">
                <h3>Payment Information</h3>
                <div class="payment-details">
                    <p><strong>Initial Payment Required:</strong> ₱{{ number_format($initialPayment) }}</p>
                    <p><strong>Remaining Balance:</strong> ₱{{ number_format($remainingBalance) }}</p>
                    <p><strong>Payment Due:</strong> {{ \Carbon\Carbon::parse($quote->created_at)->addDays(7)->format('F d, Y') }}</p>
                    <p class="payment-note">
                        <em>Note: Initial payment is required to secure your booking and avoid double booking.</em>
                    </p>
                </div>
            </div>

            <div class="invoice-actions">
                @if($quote->status == 'paid')
                    <a href="{{ route('receipts.show', ['id' => $quote->id]) }}" class="download-btn">Generate Receipt</a>
                @else
                    <a href="{{ route('payment.show', ['id' => $quote->id]) }}" class="pay-btn">Proceed to Payment</a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.invoice-page { min-height: 100vh; background: #f8f9fa; padding: 2rem; }
.invoice-header { display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem; }
.back-btn { background: #295459; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; cursor: pointer; text-decoration: none; }
.invoice-header h1 { color: #295459; font-size: 2.5rem; font-weight: 300; margin: 0; }
.invoice-content { max-width: 1000px; margin: 0 auto; }
.invoice-card { background: white; border-radius: 12px; padding: 2rem; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
.invoice-header-info { display: flex; justify-content: space-between; margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 2px solid #f0f0f0; }
.company-info h2 { color: #295459; font-size: 1.8rem; margin: 0 0 0.5rem 0; }
.company-info p { margin: 0.25rem 0; color: #666; }
.invoice-details h3 { color: #295459; font-size: 1.5rem; margin: 0 0 1rem 0; }
.invoice-details p { margin: 0.5rem 0; color: #333; }
.status { padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.85rem; font-weight: 600; }
.status.pending { background: #fff3cd; color: #856404; }
.client-info, .package-details, .pricing-breakdown, .payment-info { margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 1px solid #f0f0f0; }
.client-info h3, .package-details h3, .pricing-breakdown h3, .payment-info h3 { color: #295459; font-size: 1.3rem; margin-bottom: 1rem; }
.client-details p { margin: 0.5rem 0; color: #333; }
.package-item { display: flex; justify-content: space-between; }
.package-name h4 { color: #295459; font-size: 1.2rem; margin: 0 0 0.5rem 0; }
.package-name p { color: #666; margin: 0.5rem 0; }
.package-meta p { margin: 0.5rem 0; color: #333; }
.pricing-table { background: #f8f9fa; border-radius: 8px; padding: 1rem; }
.pricing-row { display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid #e0e0e0; }
.pricing-row:last-child { border-bottom: none; }
.pricing-row.total { font-size: 1.2rem; color: #295459; }
.pricing-row.initial-payment { background: #e8f5e8; margin-top: 1rem; padding: 1rem; border-radius: 8px; font-size: 1.1rem; color: #295459; }
.pricing-divider { height: 2px; background: #295459; margin: 1rem 0; }
.payment-details p { margin: 0.75rem 0; color: #333; }
.payment-note { background: #fff3cd; padding: 1rem; border-radius: 8px; border-left: 4px solid #ffc107; margin-top: 1rem; }
.invoice-actions { display: flex; gap: 1rem; justify-content: center; margin-top: 2rem; }
.pay-btn, .download-btn { padding: 1rem 2rem; border: none; border-radius: 8px; font-size: 1.1rem; font-weight: bold; cursor: pointer; text-decoration: none; }
.pay-btn { background: #295459; color: white; }
.download-btn { background: transparent; color: #295459; border: 2px solid #295459; }
@media (max-width: 768px) { .invoice-header-info, .package-item, .invoice-actions { flex-direction: column; } }
</style>
@endpush
