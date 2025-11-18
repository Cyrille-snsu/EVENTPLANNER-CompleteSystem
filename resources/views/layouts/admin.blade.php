<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - Admin</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        <style>
            .admin-dashboard { display: flex; min-height: 100vh; background: #f8f9fa; }
            .sidebar { width: 250px; background: #295459; color: white; display: flex; flex-direction: column; }
            .sidebar-header { padding: 2rem 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.1); }
            .sidebar-header h2 { margin: 0 0 0.5rem 0; font-size: 1.5rem; font-weight: 300; }
            .sidebar-header p { margin: 0; opacity: 0.8; font-size: 0.9rem; }
            .sidebar-nav { flex: 1; padding: 1rem 0; }
            .nav-item { display: flex; align-items: center; gap: 1rem; padding: 1rem 1.5rem; color: rgba(255,255,255,0.8); text-decoration: none; border-left: 3px solid transparent; }
            .nav-item.active { background: rgba(255,255,255,0.15); color: white; border-left-color: white; }
            .nav-icon { font-size: 1.2rem; width: 20px; text-align: center; }
            .sidebar-footer { padding: 1rem 1.5rem; border-top: 1px solid rgba(255,255,255,0.1); }
            .logout-btn { display: flex; align-items: center; gap: 1rem; width: 100%; padding: 0.75rem; background: none; border: none; color: rgba(255,255,255,0.8); cursor: pointer; border-radius: 6px; }
            .main-content { flex: 1; display: flex; flex-direction: column; }
            .content-header { background: white; padding: 2rem; border-bottom: 1px solid #e0e0e0; display: flex; justify-content: space-between; align-items: center; }
            .content-header h1 { color: #295459; font-size: 2rem; font-weight: 300; margin: 0; }
            .admin-info { color: #666; font-weight: 500; }
            .content-body { flex: 1; padding: 2rem; overflow-y: auto; }
        </style>
        @stack('styles')
    </head>
    <body class="font-sans antialiased">
        <div class="admin-dashboard">
            <!-- Sidebar -->
            <div class="sidebar">
                <div class="sidebar-header">
                    <h2>Admin Panel</h2>
                    <p>Anyssa's Events</p>
                </div>
                
                <nav class="sidebar-nav">
                    <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <span class="nav-icon">📊</span>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.clients.index') }}" class="nav-item {{ request()->routeIs('admin.clients.index') ? 'active' : '' }}">
                        <span class="nav-icon">👥</span>
                        <span>Manage Clients</span>
                    </a>
                    <a href="{{ route('admin.bookings.index') }}" class="nav-item {{ request()->routeIs('admin.bookings.index') ? 'active' : '' }}">
                        <span class="nav-icon">📅</span>
                        <span>Bookings</span>
                    </a>
                    <a href="{{ route('admin.packages.index') }}" class="nav-item {{ request()->routeIs('admin.packages.index') ? 'active' : '' }}">
                        <span class="nav-icon">📦</span>
                        <span>Packages</span>
                    </a>
                    <a href="{{ route('admin.calendar.index') }}" class="nav-item {{ request()->routeIs('admin.calendar.index') ? 'active' : '' }}">
                        <span class="nav-icon">📅</span>
                        <span>Calendar</span>
                    </a>
                    <a href="{{ route('admin.settings.index') }}" class="nav-item {{ request()->routeIs('admin.settings.index') ? 'active' : '' }}">
                        <span class="nav-icon">⚙️</span>
                        <span>Settings</span>
                    </a>
                </nav>
                
                <div class="sidebar-footer">
                    <form method="POST" action="#">
                        @csrf
                        <button type="submit" class="logout-btn">
                            <span class="nav-icon">🚪</span>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Main Content -->
            <div class="main-content">
                <div class="content-header">
                    <h1>@yield('title')</h1>
                    <div class="header-actions">
                        <span class="admin-info">Welcome, Admin</span>
                    </div>
                </div>
                
                <div class="content-body">
                    @yield('content')
                </div>
            </div>
        </div>
        @stack('scripts')
    </body>
</html>
