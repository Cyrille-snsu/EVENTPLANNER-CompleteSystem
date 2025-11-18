@extends('layouts.app')

@section('content')
<div class="home-container">
    <!-- Top bar -->
    <div class="top-bar">
        <span>+6390 213 1921</span>
        <img class="small-logo" src="{{ asset('images/landing-logo.jpg') }}" alt="Logo" />
        @include('components.user-profile')
    </div>

    <!-- Navigation -->
    <nav class="nav-bar">
        <a href="#services">SERVICES</a>
        <a href="#contact">CONTACT US</a>
        <a href="#testimonials">TESTIMONIALS</a>
        <a href="#about">ABOUT US</a>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <h1>ANYSSA’S EVENTS</h1>
        <p>
            We specialize in planning and coordinating a variety of events, from weddings and birthdays to corporate gatherings and life’s most memorable celebrations. Our team is dedicated to providing exceptional, personalized service designed to fit your needs, all at affordable and flexible rates.
        </p>
        <a href="#services" class="book-event-btn">BOOK YOUR EVENT NOW</a>
    </section>

    <!-- Tagline -->
    <section class="tagline">
        <p>Make every moment sparkle with us, your partner in creating beautiful celebrations.</p>
    </section>

    <!-- Event Packages Section -->
    <section class="packages-section" id="services">
    <h3>EVENT PACKAGES</h3>
    <div class="package-cards">
        @php
        $eventPackages = \App\Models\Package::where('status', 'active')->get();
        @endphp
        @foreach($eventPackages as $package)
    <div class="package-card">
        <img src="{{ $package->image ?: asset('images/packages/default.jpg') }}" alt="{{ $package->name }}" class="package-img" />
        <div class="package-meta">
            <strong>{{ $package->name }}</strong>
            <div class="package-desc">{{ $package->description }}</div>
            <div class="package-more">More Details</div>
        </div>
    </div>
@endforeach
            @php
            $packages = [
                ['title' => 'WEDDING A', 'img' => asset('images/packages/wedding-a.jpg'), 'desc' => 'Nestled in the lush, verdant valleys of Ubud, this venue provides a breathtaking backdrop for an intimate ceremony. Picture yourselves...'],
                ['title' => 'WEDDING B', 'img' => asset('images/packages/wedding-b.jpg'), 'desc' => 'For couples dreaming of a classic anyssa\'s event\'s wedding steeped in traditional charm and beachfront elegance, this venue offers an idyllic sanctuary...'],
                ['title' => 'WEDDING C', 'img' => asset('images/packages/wedding-c.jpg'), 'desc' => 'For couples dreaming of an incredibly intimate elopement fused with Lipata\'s legendary fresh seafood and stunning sunsets...'],
                ['title' => 'BIRTHDAY A', 'img' => asset('images/packages/birthday-a.jpg'), 'desc' => 'Tiny hands, big milestones, and the sweetest memories to treasure forever. At Anyssa\'s Events, we believe every child\'s first celebration...'],
                ['title' => 'BIRTHDAY B', 'img' => asset('images/packages/birthday-b.jpg'), 'desc' => 'Age is just a number when the heart stays young and the spirit shines bright. At Anyssa\'s Events, we honor life\'s golden years with...'],
                ['title' => 'BIRTHDAY C', 'img' => asset('images/packages/birthday-c.jpg'), 'desc' => 'For the dreamers, trendsetters, and young hearts ready to shine, this one\'s for you. At Anyssa\'s Events, we bring your birthday vision to life with vibrant themes...'],
                ['title' => 'CORPORATE A', 'img' => asset('images/packages/corporate-a.jpg'), 'desc' => 'Step into a night of elegance and connection with Anyssa\'s Events. From gala nights to acquaintance parties, we create sophisticated...'],
                ['title' => 'CORPORATE B', 'img' => asset('images/packages/corporate-b.jpg'), 'desc' => 'End the year on a high note with Anyssa\'s Events. Whether it\'s a company Christmas party, recognition night, or year-end celebration...'],
                ['title' => 'CORPORATE C', 'img' => asset('images/packages/corporate-c.jpg'), 'desc' => 'Professional, seamless, and tailored for your business needs, that\'s Anyssa\'s Events. We offer a range of corporate event services...'],
            ];
            @endphp
            @foreach($packages as $package)
            <div class="package-card" onclick='openModal(@json($package))'>
                <img src="{{ $package['img'] }}" alt="{{ $package['title'] }}" />
                <div class="package-meta">
                    <strong>{{ $package['title'] }}</strong>
                    <div class="package-desc">{{ $package['desc'] }}</div>
                    <div class="package-more">More Details</div>
                </div>
            </div>
            @endforeach
    </div>
</section>

    <!-- Center logo -->
    <div class="center-logo">
        <img src="{{ asset('images/landing-logo.jpg') }}" alt="Logo" />
    </div>

    <!-- Connect With Us -->
    <section class="connect-section" id="contact">
        <h2>CONNECT WITH US</h2>
        <div class="connect-details">
            <div>
                <strong>Anyssa’s Events</strong>
                <p>Address:<br />Lopez Jaena Street,<br />Barangay Washington, Surigao City</p>
                <p>Email Address:<br /><span class="contact-email">anyssapartypackages@gmail.com</span></p>
                <p>Social Media Accounts:<br />
                    <span>🟦 Anyssa’s Events</span><br />
                    <span>🟪 anyssa2019</span>
                </p>
                <p>Phone number:<br />+6390 213 1921<br />+6393 444 1123</p>
            </div>
            <div class="map-container">
                <iframe src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d7863.603876373058!2d125.48881724124423!3d9.782819951225312!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1sLopez%20Jaena%20Street%2C%20Barangay%20Washington%2C%20Surigao%20City!5e0!3m2!1sen!2sph!4v1761057254730!5m2!1sen!2sph" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </section>
</div>

@include('components.package-modal')

@push('styles')
<style>
.home-container { font-family: 'Arial', sans-serif; }
.top-bar { padding: 10px 20px; font-size: 1rem; background: #f8f8f8; display: flex; justify-content: space-between; align-items: center; }
.small-logo { height: 36px; }
.user-profile { display: flex; align-items: center; gap: 10px; }
.logout-btn { background: none; border: none; color: #295459; cursor: pointer; text-decoration: underline; font-size: 1rem; }
.nav-bar { display: flex; justify-content: center; gap: 4rem; padding: 2rem 0; background: #fff; font-size: 1.2rem; border-bottom: 1px solid #ededed; }
.nav-bar a { color: #295459; text-decoration: none; font-weight: bold; }
.hero { margin: 4rem auto 2rem auto; text-align: center; }
.hero h1 { font-size: 3rem; letter-spacing: 4px; color: #456664; margin-bottom: 2rem; }
.hero p { font-size: 1.28rem; color: #444; max-width: 900px; margin: 0 auto; margin-bottom: 2rem; }
.book-event-btn { background-color: #295459; color: white; padding: 1rem 2rem; border-radius: 30px; text-decoration: none; font-weight: bold; }
.tagline { text-align: center; font-size: 1.4rem; color: #295459; margin: 4rem 0; letter-spacing: 2px; }
.packages-section { text-align: center; padding: 2rem 0 0 0; }
.packages-section .emphasis { font-weight: bold; display: block; font-size: 2.3rem; margin-top: 0.5rem; color: #295459; }
.packages-section h3 { font-weight: 300; font-size: 2.1rem; color: #295459; margin: 2rem 0; }
.package-cards { display: flex; flex-wrap: wrap; justify-content: center; gap: 2rem; margin-bottom: 2rem; }
.package-card { background: #fff; border-radius: 10px; box-shadow: 0 6px 19px rgba(0,0,0,0.09); width: 330px; padding: 0 0 1rem 0; overflow: hidden; cursor: pointer; }
.package-card img { width: 100%; height: 220px; object-fit: cover; }
.package-meta { text-align: left; padding: 1rem; }
.package-meta strong { font-size: 1.18rem; letter-spacing: 1.5px; color: #295459; }
.package-desc { color: #444; font-size: 0.98rem; margin-bottom: 1.1rem; }
.package-more { color: #444; font-size: 0.92rem; text-decoration: underline; }
.center-logo { display: flex; justify-content: center; margin: 2rem 0; }
.center-logo img { height: 110px; }
.connect-section { background: #f8f8f8; padding: 2.5rem 0 2rem 0; }
.connect-section h2 { margin: 0 0 1rem 10%; font-size: 2rem; letter-spacing: 1.5px; color: #222; }
.connect-details { display: flex; justify-content: space-between; max-width: 1100px; margin: 0 auto; gap: 3rem; }
.map-container { border-radius: 9px; overflow: hidden; }
@media (max-width: 1000px) {
  .package-cards { flex-direction: column; align-items: center; }
  .connect-details { flex-direction: column; }
  .connect-section h2 { margin-left: 0; text-align: center; }
}
</style>
@endpush

@push('scripts')
<script>
function openModal(packageData) {
    document.getElementById('modal-title').innerText = packageData.title;
    document.getElementById('modal-desc').innerText = packageData.desc;
    document.getElementById('modal-img').src = packageData.img;
    document.getElementById('modal-package-summary').innerText = packageData.title + ' | ₱80,000.00 (80PAX)';
    document.getElementById('modal-inclusions-title').innerText = packageData.title + ' INCLUSIONS';
    document.getElementById('form-package-title').value = packageData.title;
    document.getElementById('form-package-summary').value = packageData.title + ' | ₱80,000.00 (80PAX)';
    document.getElementById('package-modal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('package-modal').style.display = 'none';
}
</script>
@endpush
@endsection
