@extends('layouts.app')

@section('content')
<div class="profile-page">
    <!-- Header -->
    <div class="profile-header">
        <a href="{{ route('home') }}" class="back-btn">← Back</a>
        <h1>Profile Settings</h1>
    </div>

    <div class="profile-content">
        <!-- Profile Info Section -->
        <div class="profile-section">
            <div class="section-header">
                <h2>👤 Personal Information</h2>
            </div>
            <div class="profile-card">
                <div class="profile-avatar-large">
                    {{ strtoupper(substr(Auth::user()->first_name, 0, 1)) }}{{ strtoupper(substr(Auth::user()->last_name, 0, 1)) }}
                </div>
                <div class="profile-info">
                    <h3>{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</h3>
                    <p>{{ Auth::user()->email }}</p>
                    <p>{{ Auth::user()->phone }}</p>
                </div>
            </div>
        </div>

        <!-- Profile Settings -->
        <div class="profile-section">
            <div class="section-header">
                <h2>⚙️ Profile Settings</h2>
            </div>
            <div class="settings-card">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('patch')
                    <div class="setting-item">
                        <label>First Name</label>
                        <div class="setting-input-group">
                            <input name="first_name" type="text" value="{{ Auth::user()->first_name }}" />
                            <button type="submit" class="update-btn">Update</button>
                        </div>
                    </div>
                    <div class="setting-item">
                        <label>Last Name</label>
                        <div class="setting-input-group">
                            <input name="last_name" type="text" value="{{ Auth::user()->last_name }}" />
                            <button type="submit" class="update-btn">Update</button>
                        </div>
                    </div>
                    <div class="setting-item">
                        <label>Email Address</label>
                        <div class="setting-input-group">
                            <input name="email" type="email" value="{{ Auth::user()->email }}" />
                            <button type="submit" class="update-btn">Update</button>
                        </div>
                    </div>
                    <div class="setting-item">
                        <label>Phone Number</label>
                        <div class="setting-input-group">
                            <input name="phone" type="tel" value="{{ Auth::user()->phone }}" />
                            <button type="submit" class="update-btn">Update</button>
                        </div>
                    </div>
                </form>
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')
                    <div class="setting-item">
                        <label>Change Password</label>
                        <div class="password-group">
                            <input name="current_password" type="password" placeholder="Current Password" />
                            <input name="password" type="password" placeholder="New Password" />
                            <input name="password_confirmation" type="password" placeholder="Confirm New Password" />
                            <button type="submit" class="update-btn">Change Password</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

            </div>
</div>
@endsection

@push('styles')
<style>
.profile-page { min-height: 100vh; background: #f8f9fa; padding: 2rem; }
.profile-header { display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem; }
.back-btn { background: #295459; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; cursor: pointer; text-decoration: none; }
.profile-header h1 { color: #295459; font-size: 2.5rem; font-weight: 300; margin: 0; }
.profile-content { max-width: 1000px; margin: 0 auto; }
.profile-section { margin-bottom: 3rem; }
.section-header h2 { color: #295459; font-size: 1.8rem; font-weight: 400; margin-bottom: 1rem; }
.profile-card, .settings-card, .booking-card, .payment-card { background: white; border-radius: 12px; padding: 2rem; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
.profile-card { display: flex; align-items: center; gap: 2rem; }
.profile-avatar-large { width: 80px; height: 80px; border-radius: 50%; background: #295459; color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 2rem; }
.profile-info h3 { color: #295459; font-size: 1.5rem; margin: 0 0 0.5rem 0; }
.profile-info p { color: #666; margin: 0.25rem 0; }
.setting-item { margin-bottom: 2rem; }
.setting-item label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333; }
.setting-input-group { display: flex; gap: 1rem; align-items: center; }
.setting-input-group input { flex: 1; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 1rem; }
.update-btn { background: #295459; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; cursor: pointer; }
.password-group { display: flex; flex-direction: column; gap: 1rem; }
.password-group input { padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 1rem; }
.booking-item { display: flex; justify-content: space-between; align-items: center; padding: 1.5rem 0; border-bottom: 1px solid #f0f0f0; }
.booking-item:last-child { border-bottom: none; }
.booking-info h4 { color: #295459; margin: 0 0 0.5rem 0; font-size: 1.2rem; }
.booking-info p { margin: 0.25rem 0; color: #666; }
.status { padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.85rem; font-weight: 600; }
.status.completed { background: #d4edda; color: #155724; }
.status.pending { background: #fff3cd; color: #856404; }
.amount { font-size: 1.5rem; font-weight: bold; color: #295459; }
</style>
@endpush
