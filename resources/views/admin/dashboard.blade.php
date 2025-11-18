@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="dashboard-overview">
    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">👥</div>
            <div class="stat-info">
                <h3>{{ $totalClients }}</h3>
                <p>Total Clients</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">📅</div>
            <div class="stat-info">
                <h3>{{ $totalBookings }}</h3>
                <p>Total Bookings</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">💰</div>
            <div class="stat-info">
                <h3>₱{{ number_format($totalRevenue) }}</h3>
                <p>Total Revenue</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">⏳</div>
            <div class="stat-info">
                <h3>{{ $pendingBookings }}</h3>
                <p>Pending Bookings</p>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions">
        <h2>Quick Actions</h2>
        <div class="actions-grid">
            <a href="{{ route('admin.clients.index') }}" class="action-btn">
                <span class="action-icon">👥</span>
                <span>Manage Clients</span>
            </a>
            
            <a href="{{ route('admin.bookings.index') }}" class="action-btn">
                <span class="action-icon">📅</span>
                <span>View Bookings</span>
            </a>
            
            <a href="{{ route('admin.packages.index') }}" class="action-btn">
                <span class="action-icon">📦</span>
                <span>Manage Packages</span>
            </a>
            
            <a href="{{ route('admin.settings.index') }}" class="action-btn">
                <span class="action-icon">⚙️</span>
                <span>Settings</span>
            </a>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.dashboard-overview { display: flex; flex-direction: column; gap: 2rem; }
.stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; }
.stat-card { background: white; border-radius: 12px; padding: 2rem; box-shadow: 0 4px 20px rgba(0,0,0,0.08); display: flex; align-items: center; gap: 1.5rem; }
.stat-icon { font-size: 3rem; width: 80px; height: 80px; background: #f8f9fa; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
.stat-info h3 { color: #295459; font-size: 2rem; font-weight: bold; margin: 0 0 0.5rem 0; }
.stat-info p { color: #666; margin: 0; font-size: 1rem; }
.quick-actions { background: white; border-radius: 12px; padding: 2rem; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
.quick-actions h2 { color: #295459; font-size: 1.5rem; font-weight: 400; margin: 0 0 1.5rem 0; }
.actions-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; }
.action-btn { display: flex; flex-direction: column; align-items: center; gap: 0.75rem; padding: 2rem 1rem; background: #f8f9fa; border: 2px solid #e0e0e0; border-radius: 12px; cursor: pointer; text-decoration: none; font-size: 1rem; color: #333; }
.action-icon { font-size: 2rem; }
</style>
@endpush
