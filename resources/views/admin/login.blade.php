@extends('layouts.app')

@section('content')
<div class="admin-login">
    <div class="login-container">
        <div class="login-header">
            <h1>Admin Login</h1>
            <p>Anyssa's Events Management</p>
        </div>
        
        <form action="#" method="POST" class="login-form">
            @csrf
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required />
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required />
            </div>
            
            <button type="submit" class="login-btn">LOG IN</button>
        </form>
        
        <div class="demo-credentials">
            <p><strong>Demo Credentials:</strong></p>
            <p>Username: admin</p>
            <p>Password: admin123</p>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.admin-login { min-height: 100vh; background: linear-gradient(135deg, #295459 0%, #1e3a3d 100%); display: flex; justify-content: center; align-items: center; padding: 2rem; }
.login-container { background: white; border-radius: 16px; box-shadow: 0 20px 40px rgba(0,0,0,0.2); padding: 3rem; width: 100%; max-width: 400px; }
.login-header { text-align: center; margin-bottom: 2rem; }
.login-header h1 { color: #295459; font-size: 2rem; font-weight: 300; margin: 0 0 0.5rem 0; }
.login-header p { color: #666; margin: 0; }
.login-form { margin-bottom: 2rem; }
.form-group { margin-bottom: 1.5rem; }
.form-group label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333; }
.form-group input { width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 1rem; box-sizing: border-box; }
.login-btn { width: 100%; background: #295459; color: white; border: none; padding: 1rem; border-radius: 8px; font-size: 1.1rem; font-weight: bold; cursor: pointer; }
.demo-credentials { background: #f8f9fa; border-radius: 8px; padding: 1rem; text-align: center; }
.demo-credentials p { margin: 0.25rem 0; color: #666; font-size: 0.9rem; }
.demo-credentials strong { color: #295459; }
</style>
@endpush
