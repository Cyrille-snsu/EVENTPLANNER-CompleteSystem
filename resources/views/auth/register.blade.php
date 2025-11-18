@extends('layouts.app')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <!-- Logo -->
        <div class="logo-section">
            <img src="{{ asset('images/landing-logo.jpg') }}" alt="Logo" class="auth-logo" />
            <h1>Anyssa's Events</h1>
        </div>

        <!-- Auth Tabs -->
        <div class="auth-tabs">
            <a href="{{ route('login') }}" class="tab-btn">LOG IN</a>
            <a href="{{ route('register') }}" class="tab-btn active">REGISTER</a>
        </div>

        <!-- Register Form -->
        <div class="auth-form">
            <h2>Create Account</h2>
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" name="first_name" value="{{ old('first_name') }}" required autofocus />
                        @error('first_name')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="last_name" value="{{ old('last_name') }}" required />
                        @error('last_name')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required />
                    @error('email')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" required />
                    @error('phone')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required />
                    @error('password')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation" required />
                </div>
                <button type="submit" class="auth-btn">REGISTER</button>
            </form>
            <p class="auth-switch">
                Already have an account? 
                <a href="{{ route('login') }}" class="switch-link">Log in here</a>
            </p>
        </div>
    </div>
</div>
@endsection
