@auth
<div class="profile-dropdown">
    <button class="profile-btn" onclick="toggleDropdown()">
        <div class="profile-avatar">
            {{ strtoupper(substr(Auth::user()->first_name, 0, 1)) }}{{ strtoupper(substr(Auth::user()->last_name, 0, 1)) }}
        </div>
        <span class="profile-name">{{ Auth::user()->first_name }}</span>
        <span class="dropdown-arrow">▼</span>
    </button>
    
    <div id="profile-dropdown-menu" class="dropdown-menu" style="display: none;">
        <div class="user-info">
            <div class="user-details">
                <h4>{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</h4>
                <p>{{ Auth::user()->email }}</p>
                <p>{{ Auth::user()->phone }}</p>
            </div>
        </div>
        <div class="dropdown-divider"></div>
        <div class="dropdown-actions">
            <a href="{{ route('profile.edit') }}" class="dropdown-item"><span>👤</span> View Profile</a>
            <a href="{{ route('bookings.index') }}" class="dropdown-item"><span>📅</span> View Bookings</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item logout"><span>🚪</span> Logout</button>
            </form>
        </div>
    </div>
</div>
@endauth

@guest
<div class="auth-buttons">
    <a href="{{ route('login') }}" class="auth-btn">LOG IN</a>
    <a href="{{ route('register') }}" class="auth-btn register">REGISTER</a>
</div>
@endguest

@push('styles')
<style>
.profile-dropdown { position: relative; display: inline-block; }
.profile-btn { display: flex; align-items: center; gap: 0.5rem; background: none; border: none; cursor: pointer; padding: 0.5rem; border-radius: 8px; }
.profile-avatar { width: 32px; height: 32px; border-radius: 50%; background: #295459; color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 0.9rem; }
.profile-name { font-weight: 500; color: #295459; font-size: 0.95rem; }
.dropdown-arrow { font-size: 0.8rem; color: #666; }
.dropdown-menu { position: absolute; top: 100%; right: 0; background: white; border-radius: 12px; box-shadow: 0 8px 32px rgba(0,0,0,0.12); min-width: 280px; z-index: 1000; overflow: hidden; margin-top: 0.5rem; }
.user-info { padding: 1.5rem; background: linear-gradient(135deg, #295459, #1e3a3d); color: white; }
.user-details h4 { margin: 0 0 0.5rem 0; font-size: 1.1rem; }
.user-details p { margin: 0.25rem 0; font-size: 0.9rem; opacity: 0.9; }
.dropdown-divider { height: 1px; background: #f0f0f0; }
.dropdown-actions { padding: 0.5rem 0; }
.dropdown-item { width: 100%; display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1.5rem; border: none; background: none; cursor: pointer; font-size: 0.95rem; color: #333; text-decoration: none; }
.dropdown-item.logout { color: #e74c3c; }
.auth-buttons { display: flex; gap: 0.75rem; align-items: center; }
.auth-btn { padding: 0.5rem 1rem; border: 2px solid #295459; background: transparent; color: #295459; border-radius: 6px; font-weight: 600; font-size: 0.9rem; cursor: pointer; text-decoration: none; }
.auth-btn.register { background: #295459; color: white; }
</style>
@endpush

@push('scripts')
<script>
function toggleDropdown() {
    const menu = document.getElementById('profile-dropdown-menu');
    menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
}

document.addEventListener('click', function(event) {
    const dropdown = document.querySelector('.profile-dropdown');
    if (dropdown && !dropdown.contains(event.target)) {
        document.getElementById('profile-dropdown-menu').style.display = 'none';
    }
});
</script>
@endpush
