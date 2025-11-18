<div id="package-modal" class="modal-overlay" style="display: none;" onclick="closeModal()">
    <div class="modal-content" onclick="event.stopPropagation()">
        <button class="close-btn" onclick="closeModal()">&times;</button>
        
        <h2 class="package-title" id="modal-title"></h2>
        
        <div class="package-image">
            <img id="modal-img" src="" alt="Package Image" />
        </div>
        
        <div class="package-description">
            <p id="modal-desc"></p>
        </div>
        
        <div class="package-details">
            <div class="essential-info">
                <h3>ESSENTIAL</h3>
                <div class="info-box">
                    <p><strong>Location:</strong> Surigao City</p>
                    <p><strong>Venue:</strong> Almont Hotel, Lipata Hills</p>
                </div>
                <div class="package-summary">
                    <p id="modal-package-summary"></p>
                </div>
            </div>
            
            <hr class="divider">
            
            <div class="inclusions">
                <h3 id="modal-inclusions-title"></h3>
                <ul class="inclusions-list">
                    <li>Venue for 3 hours (small function room or garden)</li>
                    <li>Basic décor (balloons, table covers, simple backdrop)</li>
                    <li>Light music / sound system</li>
                    <li>Food for ~30 guests (buffet or plated, simple menu)</li>
                    <li>Birthday cake</li>
                    <li>Host / emcee</li>
                    <li>Basic photo coverage (1 photographer, 2 hrs)</li>
                </ul>
            </div>
            
            <div class="cta-section">
                <h3>INTERESTED IN THIS PACKAGE?</h3>
                <h3>REQUEST QUOTE!</h3>
            </div>
            
            <div class="quote-form">
                @guest
                    <div class="login-prompt">
                        <h3>🔒 Login Required</h3>
                        <p>Please log in to request a quote for this package.</p>
                        <a href="{{ route('login') }}" class="login-btn">LOG IN</a>
                    </div>
                @endguest

                @auth
                    <form method="POST" action="{{ route('quotes.store') }}">
                        @csrf
                        <input type="hidden" name="package_title" id="form-package-title">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Package</label>
                                <input type="text" class="form-input" name="package_summary" id="form-package-summary" readonly>
                            </div>
                            <div class="form-group">
                                <label>Preferred Date*</label>
                                @php
    $unavailableDates = \App\Models\Quote::pluck('preferred_date')->toArray();
@endphp
<input type="date" class="form-input" name="preferred_date" id="preferred_date_picker" required data-unavailable-dates='@json($unavailableDates)' />
<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('preferred_date_picker');
    if (!input) return;
    const unavailable = JSON.parse(input.getAttribute('data-unavailable-dates'));
    input.addEventListener('input', function() {
        if (unavailable.includes(this.value)) {
            alert('This date is already booked. Please choose another date.');
            this.value = '';
        }
    });
    input.addEventListener('keydown', function(e) {
        // Prevent manual entry for unavailable dates
        setTimeout(() => {
            if (unavailable.includes(this.value)) {
                alert('This date is already booked. Please choose another date.');
                this.value = '';
            }
        }, 1);
    });
});
</script>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>First Name*</label>
                                <input type="text" class="form-input" name="first_name" value="{{ Auth::user()->first_name }}" required />
                            </div>
                            <div class="form-group">
                                <label>Last Name*</label>
                                <input type="text" class="form-input" name="last_name" value="{{ Auth::user()->last_name }}" required />
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Phone Number*</label>
                                <input type="tel" class="form-input" name="phone" value="{{ Auth::user()->phone }}" required />
                            </div>
                            <div class="form-group">
                                <label>Email Address*</label>
                                <input type="email" class="form-input" name="email" value="{{ Auth::user()->email }}" required />
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Special Request</label>
                            <textarea class="form-textarea" name="special_request" maxlength="180" placeholder="0/180"></textarea>
                        </div>
                        
                        <button type="submit" class="request-quote-btn">Book Now</button>
                        
                        <div class="confirmation-message">
                            <p>Thank you for entrusting us with your event planning.</p>
                            <p>A member of our dedicated team will be in touch to respond to your inquiry within 48 hours</p>
                        </div>
                    </form>
                @endauth
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: flex; justify-content: center; align-items: center; z-index: 1000; overflow-y: auto; padding: 20px; }
.modal-content { background: white; border-radius: 12px; max-width: 800px; width: 100%; max-height: 90vh; overflow-y: auto; position: relative; padding: 2rem; }
.close-btn { position: absolute; top: 15px; right: 15px; background: none; border: none; font-size: 24px; cursor: pointer; color: #666; }
.package-title { text-align: center; font-size: 2.5rem; font-weight: bold; color: #295459; margin-bottom: 2rem; }
.package-image img { max-width: 100%; height: auto; border-radius: 8px; }
.package-description { margin-bottom: 2rem; text-align: center; }
.essential-info { text-align: center; margin-bottom: 2rem; }
.essential-info h3 { font-size: 1.5rem; color: #295459; margin-bottom: 1rem; }
.info-box, .package-summary { background: #f8f8f8; border: 1px solid #ddd; border-radius: 8px; padding: 1rem; margin-bottom: 1rem; }
.package-summary { font-weight: bold; font-size: 1.2rem; }
.divider { border: none; height: 1px; background: #ddd; margin: 2rem 0; }
.inclusions h3 { font-size: 1.5rem; color: #295459; margin-bottom: 1rem; text-align: center; }
.inclusions-list { list-style: none; padding: 0; }
.inclusions-list li { padding: 0.5rem 0; border-bottom: 1px solid #eee; }
.inclusions-list li:before { content: "•"; color: #295459; font-weight: bold; margin-right: 0.5rem; }
.cta-section { text-align: center; margin: 2rem 0; }
.cta-section h3 { font-size: 1.5rem; color: #295459; margin: 0.5rem 0; }
.quote-form { margin-top: 2rem; }
.form-row { display: flex; gap: 1rem; margin-bottom: 1rem; }
.form-group { flex: 1; }
.form-group label { display: block; margin-bottom: 0.5rem; font-weight: bold; }
.form-input, .form-textarea { width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem; box-sizing: border-box; }
.form-textarea { height: 100px; resize: vertical; }
.request-quote-btn { width: 100%; background: #295459; color: white; border: none; padding: 1rem; border-radius: 8px; font-size: 1.2rem; font-weight: bold; cursor: pointer; margin: 2rem 0; }
.confirmation-message { text-align: center; color: #666; font-style: italic; margin-top: 1rem; }
.login-prompt { text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 8px; }
.login-btn { background: #295459; color: white; border: none; padding: 1rem 2rem; border-radius: 8px; font-size: 1.1rem; font-weight: bold; cursor: pointer; text-decoration: none; }
@media (max-width: 768px) { .form-row { flex-direction: column; } }
</style>
@endpush
