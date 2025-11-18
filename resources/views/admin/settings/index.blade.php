@extends('layouts.admin')

@section('title', 'Settings')

@section('content')
<div class="settings-management">
    <div class="page-header">
        <h2>Settings</h2>
        <div class="header-actions">
            <input type="text" placeholder="Search" class="search-input" />
        </div>
    </div>
    <div class="settings-content">
        <!-- Security Settings -->
        <div class="settings-section">
            <div class="section-header">
                <h3>Security Settings</h3>
                <button onclick="openSecurityModal()" class="edit-btn">Edit</button>
            </div>
            <div class="settings-grid">
                <div class="setting-item">
                    <div class="setting-icon">🔒</div>
                    <div class="setting-info">
                        <h4>Admin Password</h4>
                        <p>Change your admin login password</p>
                    </div>
                    <div class="setting-value">
                        <span class="password-display">••••••••</span>
                    </div>
                </div>
                <div class="setting-item">
                    <div class="setting-icon">👤</div>
                    <div class="setting-info">
                        <h4>Admin Username</h4>
                        <p>Change your admin username</p>
                    </div>
                    <div class="setting-value">
                        <span>admin</span>
                    </div>
                </div>
                <div class="setting-item">
                    <div class="setting-icon">📧</div>
                    <div class="setting-info">
                        <h4>Admin Email</h4>
                        <p>Change your admin email address</p>
                    </div>
                    <div class="setting-value">
                        <span>admin@anyssasevents.com</span>
                    </div>
                </div>
                <div class="setting-item">
                    <div class="setting-icon">🔐</div>
                    <div class="setting-info">
                        <h4>Two-Factor Authentication</h4>
                        <p>Enable 2FA for additional security</p>
                    </div>
                    <div class="setting-value">
                        <label class="toggle-switch">
                            <input type="checkbox" />
                            <span class="slider"></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
        <!-- System Settings -->
        <div class="settings-section">
            <div class="section-header">
                <h3>System Settings</h3>
            </div>
            <div class="settings-grid">
                <div class="setting-item">
                    <div class="setting-icon">🌐</div>
                    <div class="setting-info">
                        <h4>Site Name</h4>
                        <p>Change the site name</p>
                    </div>
                    <div class="setting-value">
                        <span>Anyssa's Events</span>
                    </div>
                </div>
                <div class="setting-item">
                    <div class="setting-icon">📧</div>
                    <div class="setting-info">
                        <h4>Contact Email</h4>
                        <p>Main contact email for the site</p>
                    </div>
                    <div class="setting-value">
                        <span>info@anyssasevents.com</span>
                    </div>
                </div>
                <div class="setting-item">
                    <div class="setting-icon">📱</div>
                    <div class="setting-info">
                        <h4>Contact Phone</h4>
                        <p>Main contact phone number</p>
                    </div>
                    <div class="setting-value">
                        <span>+639012345678</span>
                    </div>
                </div>
                <div class="setting-item">
                    <div class="setting-icon">💾</div>
                    <div class="setting-info">
                        <h4>Auto Backup</h4>
                        <p>Automatically backup data daily</p>
                    </div>
                    <div class="setting-value">
                        <label class="toggle-switch">
                            <input type="checkbox" checked />
                            <span class="slider"></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
        <!-- Notification Settings -->
        <div class="settings-section">
            <div class="section-header">
                <h3>Notification Settings</h3>
            </div>
            <div class="settings-grid">
                <div class="setting-item">
                    <div class="setting-icon">📬</div>
                    <div class="setting-info">
                        <h4>Email Notifications</h4>
                        <p>Receive email notifications for new bookings</p>
                    </div>
                    <div class="setting-value">
                        <label class="toggle-switch">
                            <input type="checkbox" checked />
                            <span class="slider"></span>
                        </label>
                    </div>
                </div>
                <div class="setting-item">
                    <div class="setting-icon">🔔</div>
                    <div class="setting-info">
                        <h4>Push Notifications</h4>
                        <p>Receive push notifications in browser</p>
                    </div>
                    <div class="setting-value">
                        <label class="toggle-switch">
                            <input type="checkbox" />
                            <span class="slider"></span>
                        </label>
                    </div>
                </div>
                <div class="setting-item">
                    <div class="setting-icon">📅</div>
                    <div class="setting-info">
                        <h4>Booking Reminders</h4>
                        <p>Send reminders before events</p>
                    </div>
                    <div class="setting-value">
                        <label class="toggle-switch">
                            <input type="checkbox" checked />
                            <span class="slider"></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Security Settings Modal -->
    <div id="securityModal" class="modal-overlay" style="display:none;" onclick="closeSecurityModal()">
        <div class="modal-content" onclick="event.stopPropagation();">
            <div class="modal-header">
                <h3>Security Settings</h3>
                <button onclick="closeSecurityModal()" class="close-btn">×</button>
            </div>
            <form class="security-form" onsubmit="closeSecurityModal(); return false;">
                <div class="form-group">
                    <label>Current Password*</label>
                    <input type="password" required />
                </div>
                <div class="form-group">
                    <label>New Username*</label>
                    <input type="text" required />
                </div>
                <div class="form-group">
                    <label>New Email*</label>
                    <input type="email" required />
                </div>
                <div class="form-group">
                    <label>New Password*</label>
                    <input type="password" required />
                </div>
                <div class="form-group">
                    <label>Confirm New Password*</label>
                    <input type="password" required />
                </div>
                <div class="form-actions">
                    <button type="button" onclick="closeSecurityModal()" class="cancel-btn">Cancel</button>
                    <button type="submit" class="save-btn">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@push('styles')
<style>
.settings-management {
  display: flex;
  flex-direction: column;
  gap: 2rem;
}

.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.page-header h2 {
  color: #295459;
  font-size: 1.8rem;
  font-weight: 400;
  margin: 0;
}

.search-input {
  padding: 0.75rem 1rem;
  border: 2px solid #e0e0e0;
  border-radius: 8px;
  font-size: 1rem;
  min-width: 200px;
}

.search-input:focus {
  outline: none;
  border-color: #295459;
}

.settings-content {
  display: flex;
  flex-direction: column;
  gap: 2rem;
}

.settings-section {
  background: white;
  border-radius: 12px;
  padding: 2rem;
  box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}

.section-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 2rem;
  padding-bottom: 1rem;
  border-bottom: 2px solid #f0f0f0;
}

.section-header h3 {
  color: #295459;
  font-size: 1.5rem;
  font-weight: 400;
  margin: 0;
}

.edit-btn {
  background: #295459;
  color: white;
  border: none;
  padding: 0.5rem 1rem;
  border-radius: 6px;
  cursor: pointer;
  font-weight: 500;
  transition: background 0.3s ease;
}

.edit-btn:hover {
  background: #1e3a3d;
}

.settings-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 1.5rem;
}

.setting-item {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 1.5rem;
  background: #f8f9fa;
  border-radius: 8px;
  transition: background 0.3s ease;
}

.setting-item:hover {
  background: #e9ecef;
}

.setting-icon {
  font-size: 2rem;
  width: 60px;
  height: 60px;
  background: white;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.setting-info {
  flex: 1;
}

.setting-info h4 {
  color: #333;
  font-size: 1.1rem;
  font-weight: 600;
  margin: 0 0 0.5rem 0;
}

.setting-info p {
  color: #666;
  font-size: 0.9rem;
  margin: 0;
}

.setting-value {
  display: flex;
  align-items: center;
}

.password-display {
  font-family: monospace;
  font-size: 1.2rem;
  color: #666;
}

.toggle-switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 24px;
}

.toggle-switch input {
  opacity: 0;
  width: 0;
  height: 0;
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  transition: .4s;
  border-radius: 24px;
}

.slider:before {
  position: absolute;
  content: "";
  height: 18px;
  width: 18px;
  left: 3px;
  bottom: 3px;
  background-color: white;
  transition: .4s;
  border-radius: 50%;
}

input:checked + .slider {
  background-color: #295459;
}

input:checked + .slider:before {
  transform: translateX(26px);
}

.logout-section {
  display: flex;
  justify-content: center;
  margin-top: 2rem;
}

.logout-btn {
  background: #dc3545;
  color: white;
  border: none;
  padding: 1rem 2rem;
  border-radius: 8px;
  font-size: 1.1rem;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.3s ease;
}

.logout-btn:hover {
  background: #c82333;
}

.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}

.modal-content {
  background: white;
  border-radius: 12px;
  width: 90%;
  max-width: 500px;
  max-height: 90vh;
  overflow-y: auto;
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 2rem 2rem 1rem 2rem;
  border-bottom: 1px solid #f0f0f0;
}

.modal-header h3 {
  color: #295459;
  font-size: 1.5rem;
  font-weight: 400;
  margin: 0;
}

.close-btn {
  background: none;
  border: none;
  font-size: 1.5rem;
  cursor: pointer;
  color: #666;
}

.security-form {
  padding: 2rem;
}

.form-group {
  margin-bottom: 1.5rem;
}

.form-group label {
  display: block;
  margin-bottom: 0.5rem;
  font-weight: 600;
  color: #333;
}

.form-group input {
  width: 100%;
  padding: 0.75rem;
  border: 2px solid #e0e0e0;
  border-radius: 8px;
  font-size: 1rem;
}

.form-group input:focus {
  outline: none;
  border-color: #295459;
}

.form-actions {
  display: flex;
  gap: 1rem;
  justify-content: flex-end;
  margin-top: 2rem;
}

.cancel-btn, .save-btn {
  padding: 0.75rem 1.5rem;
  border: none;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
}

.cancel-btn {
  background: #6c757d;
  color: white;
}

.cancel-btn:hover {
  background: #5a6268;
}

.save-btn {
  background: #295459;
  color: white;
}

.save-btn:hover {
  background: #1e3a3d;
}

@media (max-width: 768px) {
  .settings-grid {
    grid-template-columns: 1fr;
  }
  
  .form-actions {
    flex-direction: column;
  }
  
  .setting-item {
    flex-direction: column;
    text-align: center;
  }
}
</style>
@endpush
@push('scripts')
<script>
function openSecurityModal() {
    document.getElementById('securityModal').style.display = 'flex';
}
function closeSecurityModal() {
    document.getElementById('securityModal').style.display = 'none';
}
</script>
@endpush
