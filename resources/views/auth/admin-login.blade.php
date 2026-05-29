@extends('layouts.auth')
@section('title', 'Admin Login | SkyNest Airlines')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/admin-login.css') }}">
@endpush
@section('content')
<div class="admin-card">
 <h2>Admin Panel</h2>
 <span class="system-name">SkyNest Airlines Management System</span>
 <div id="errorMessage" class="error-message"><i class="fa-solid fa-circle-exclamation"></i><span></span></div>
 <div id="successMessage" class="success-message"><i class="fa-solid fa-circle-check"></i><span></span></div>
 <form id="adminLoginForm">
 @csrf
 <div class="form-group">
 <label>Email Address</label>
 <input type="email" id="adminEmail" name="email" required>
 <p id="adminEmailError" class="field-error"></p>
 </div>
 <div class="form-group">
 <label>Password</label>
 <input type="password" id="adminPassword" name="password" required>
 <p id="adminPasswordError" class="field-error"></p>
 </div>
 <div class="form-footer">
 <label class="remember-me">
 <input type="checkbox" id="adminRememberMe" name="remember"> Remember me
 </label>
 </div>
 <button type="submit" class="login-btn">Login to Dashboard</button>
 </form>
 <a href="{{ route('home') }}" class="back-website">← Back to Website</a>
</div>
@endsection
@push('scripts')
<script src="{{ asset('assets/js/admin-login.js') }}"></script>
@endpush