@extends('layouts.app')

@section('content')
<div class="payment-page">
    <!-- Header -->
    <div class="payment-header">
        <a href="{{ route('invoice.show', ['id' => $quote->id]) }}" class="back-btn">← Back</a>
        <h1>Payment</h1>
    </div>

    <div class="payment-content">
        <!-- Payment Summary -->
        <div class="payment-summary">
            <div class="summary-card">
                <h2>Payment Summary</h2>
                <div class="summary-details">
                    <div class="summary-row">
                        <span>Package:</span>
                        <span>{{ $quote->package_title }}</span>
                    </div>
                    <div class="summary-row">
                        <span>Event Date:</span>
                        <span>{{ \Carbon\Carbon::parse($quote->preferred_date)->format('F d, Y') }}</span>
                    </div>
                    <div class="summary-row">
                        <span>Venue:</span>
                        <span>Almont Hotel, Lipata Hills</span>
                    </div>
                    <div class="summary-divider"></div>
                    <div class="summary-row total">
                        <span><strong>Initial Payment (50%)</strong></span>
                        <span><strong>₱{{ number_format($initialPayment) }}</strong></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Methods -->
        <div class="payment-methods">
            <h2>Select Payment Method</h2>
            <div class="methods-grid">
                <div class="method-card" onclick="selectMethod('credit')">
                    <div class="method-icon">💳</div>
                    <div class="method-info">
                        <h3>Credit Card</h3>
                        <p>Visa, Mastercard, American Express</p>
                    </div>
                    <div class="method-radio">
                        <input type="radio" name="payment_method" value="credit" id="credit">
                    </div>
                </div>
                <div class="method-card" onclick="selectMethod('bank')">
                    <div class="method-icon">🏦</div>
                    <div class="method-info">
                        <h3>Bank Transfer</h3>
                        <p>Direct bank transfer to BDO</p>
                    </div>
                    <div class="method-radio">
                        <input type="radio" name="payment_method" value="bank" id="bank">
                    </div>
                </div>
                <div class="method-card" onclick="selectMethod('gcash')">
                    <div class="method-icon">📱</div>
                    <div class="method-info">
                        <h3>GCash</h3>
                        <p>Mobile payment via GCash</p>
                    </div>
                    <div class="method-radio">
                        <input type="radio" name="payment_method" value="gcash" id="gcash">
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Form -->
        <form method="POST" action="{{ route('payment.store', ['id' => $quote->id]) }}" class="payment-form" id="payment-form" style="display: none;">
                @csrf
            <h2>Payment Details</h2>
            
            <!-- Credit Card Form -->
            <div id="credit-form" style="display: none;">
                <div class="form-group">
                    <label>Card Number</label>
                    <input type="text" placeholder="1234 5678 9012 3456" maxlength="19" />
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Expiry Date</label>
                        <input type="text" placeholder="MM/YY" maxlength="5" />
                    </div>
                    <div class="form-group">
                        <label>CVV</label>
                        <input type="text" placeholder="123" maxlength="3" />
                    </div>
                </div>
                <div class="form-group">
                    <label>Cardholder Name</label>
                    <input type="text" placeholder="{{ $quote->first_name }} {{ $quote->last_name }}" />
                </div>
            </div>

            <!-- Bank Transfer Form -->
            <div id="bank-form" style="display: none;">
                <div class="bank-info">
                    <h3>Bank Transfer Details</h3>
                    <div class="bank-details">
                        <p><strong>Bank:</strong> BDO (Banco de Oro)</p>
                        <p><strong>Account Name:</strong> Anyssa's Events</p>
                        <p><strong>Account Number:</strong> 1234567890</p>
                        <p><strong>Amount:</strong> ₱{{ number_format($initialPayment) }}</p>
                        <p><strong>Reference:</strong> QT-{{ $quote->id }}</p>
                    </div>
                    <div class="upload-section">
                        <label>Upload Proof of Payment</label>
                        <input type="file" accept="image/*" />
                        <p class="upload-note">Please upload a screenshot or photo of your bank transfer receipt.</p>
                    </div>
                </div>
            </div>

            <!-- GCash Form -->
            <div id="gcash-form" style="display: none;">
                <div class="gcash-info">
                    <h3>GCash Payment</h3>
                    <div class="gcash-details">
                        <p><strong>GCash Number:</strong> +6390 213 1921</p>
                        <p><strong>Amount:</strong> ₱{{ number_format($initialPayment) }}</p>
                        <p><strong>Reference:</strong> QT-{{ $quote->id }}</p>
                    </div>
                    <div class="upload-section">
                        <label>Upload Proof of Payment</label>
                        <input type="file" accept="image/*" />
                        <p class="upload-note">Please upload a screenshot of your GCash payment confirmation.</p>
                    </div>
                </div>
            </div>

            <!-- Terms and Conditions -->
            <div class="terms-section">
                <label class="terms-checkbox">
                    <input type="checkbox" id="accept-terms" />
                    <span>I agree to the <a href="#" onclick="showTerms()">Terms and Conditions</a> and understand that this is an initial payment to secure my booking.</span>
                </label>
            </div>

            <!-- Payment Button -->
            <div class="payment-actions">
                <button type="submit" class="process-payment-btn" disabled>Pay ₱{{ number_format($initialPayment) }}</button>
            </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.payment-page { min-height: 100vh; background: #f8f9fa; padding: 2rem; }
.payment-header { display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem; }
.back-btn { background: #295459; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; cursor: pointer; text-decoration: none; }
.payment-header h1 { color: #295459; font-size: 2.5rem; font-weight: 300; margin: 0; }
.payment-content { max-width: 1000px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; }
.payment-summary { grid-column: 1; }
.summary-card { background: white; border-radius: 12px; padding: 2rem; box-shadow: 0 4px 20px rgba(0,0,0,0.08); position: sticky; top: 2rem; }
.summary-card h2 { color: #295459; font-size: 1.5rem; margin-bottom: 1.5rem; }
.summary-row { display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid #f0f0f0; }
.summary-row:last-child { border-bottom: none; }
.summary-row.total { font-size: 1.2rem; color: #295459; font-weight: bold; }
.summary-divider { height: 2px; background: #295459; margin: 1rem 0; }
.payment-methods { grid-column: 2; }
.payment-methods h2 { color: #295459; font-size: 1.5rem; margin-bottom: 1.5rem; }
.methods-grid { display: flex; flex-direction: column; gap: 1rem; margin-bottom: 2rem; }
.method-card { background: white; border: 2px solid #e0e0e0; border-radius: 12px; padding: 1.5rem; cursor: pointer; display: flex; align-items: center; gap: 1rem; }
.method-card.active { border-color: #295459; background: #f8f9fa; }
.method-icon { font-size: 2rem; }
.method-info { flex: 1; }
.method-info h3 { color: #295459; margin: 0 0 0.5rem 0; font-size: 1.1rem; }
.method-info p { color: #666; margin: 0; font-size: 0.9rem; }
.method-radio input { width: 20px; height: 20px; }
.payment-form { grid-column: 1 / -1; background: white; border-radius: 12px; padding: 2rem; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
.payment-form h2 { color: #295459; font-size: 1.5rem; margin-bottom: 1.5rem; }
.form-group { margin-bottom: 1.5rem; }
.form-group label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333; }
.form-group input { width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 1rem; box-sizing: border-box; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
.bank-info, .gcash-info { background: #f8f9fa; border-radius: 8px; padding: 1.5rem; }
.bank-info h3, .gcash-info h3 { color: #295459; margin-bottom: 1rem; }
.bank-details p, .gcash-details p { margin: 0.5rem 0; color: #333; }
.upload-section { margin-top: 1.5rem; }
.upload-section label { display: block; margin-bottom: 0.5rem; font-weight: 600; }
.upload-note { font-size: 0.9rem; color: #666; margin-top: 0.5rem; }
.terms-section { margin: 2rem 0; }
.terms-checkbox { display: flex; align-items: flex-start; gap: 0.75rem; cursor: pointer; }
.terms-checkbox input { margin-top: 0.25rem; }
.terms-checkbox a { color: #295459; text-decoration: underline; }
.payment-actions { text-align: center; }
.process-payment-btn { background: #295459; color: white; border: none; padding: 1rem 3rem; border-radius: 8px; font-size: 1.2rem; font-weight: bold; cursor: pointer; }
.process-payment-btn:disabled { background: #ccc; cursor: not-allowed; }
@media (max-width: 768px) { .payment-content { grid-template-columns: 1fr; } .form-row { grid-template-columns: 1fr; } }
</style>
@endpush

@push('scripts')
<script>
function selectMethod(methodId) {
    document.querySelectorAll('.method-card').forEach(card => card.classList.remove('active'));
    document.querySelector(`[onclick="selectMethod('${methodId}')"]`).classList.add('active');
    document.getElementById(methodId).checked = true;

    document.getElementById('payment-form').style.display = 'block';
    document.getElementById('credit-form').style.display = methodId === 'credit' ? 'block' : 'none';
    document.getElementById('bank-form').style.display = methodId === 'bank' ? 'block' : 'none';
    document.getElementById('gcash-form').style.display = methodId === 'gcash' ? 'block' : 'none';
    
    checkPaymentButtonState();
}

function showTerms() {
    alert('Terms and Conditions:\n\n1. Initial payment of 50% is required to secure your booking.\n2. Remaining balance is due 7 days before the event.\n3. All payments are non-refundable unless otherwise specified.');
}

function checkPaymentButtonState() {
    const acceptTerms = document.getElementById('accept-terms').checked;
    const paymentButton = document.querySelector('.process-payment-btn');
    paymentButton.disabled = !acceptTerms;
}

document.getElementById('accept-terms').addEventListener('change', checkPaymentButtonState);
</script>
@endpush
