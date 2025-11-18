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
            <a href="{{ route('login') }}" class="tab-btn active">LOG IN</a>
            <a href="{{ route('register') }}" class="tab-btn">REGISTER</a>
        </div>

        <!-- Login Form -->
        <div class="auth-form">
            <h2>Welcome Back!</h2>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus />
                    @error('email')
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
                <button type="submit" class="auth-btn">LOG IN</button>
            </form>
            <p class="auth-switch">
                Don't have an account? 
                <a href="{{ route('register') }}" class="switch-link">Register here</a>
            </p>
        </div>
    </div>
</div>
@endsection
