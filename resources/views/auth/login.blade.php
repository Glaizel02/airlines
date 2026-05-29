@extends('layouts.auth')
@section('title', 'Login | SkyNest Airlines')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/customer-login.css') }}?v=3">
@endpush

@section('content')
<div class="login-page">
    <div class="container">
        <a href="{{ route('home') }}" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> Back to Home
        </a>
        <div class="login-card">
            <h1>Welcome Back</h1>
            <p class="subtitle">Sign in to your SkyNest account</p>
            
            <div id="errorMessage" class="error-message"><i class="fa-solid fa-circle-exclamation"></i><span></span></div>
            <div id="successMessage" class="success-message"><i class="fa-solid fa-circle-check"></i><span></span></div>
            
            <form id="loginForm">
                @csrf
                <div class="form-group">
                    <label>Email Address</label>
                    <div class="input-container">
                        <i class="fa-regular fa-envelope input-icon"></i>
                        <input type="email" id="loginEmail" name="email" placeholder="john.doe@example.com" required>
                    </div>
                    <p id="loginEmailError" class="field-error"></p>
                </div>
                
                <div class="form-group">
                    <label>Password</label>
                    <div class="pass-wrap">
                        <input type="password" id="loginPassword" name="password" placeholder="Enter your password" required>
                        <!-- ADDED 'toggle-password' class so JS can find it -->
                        <span class="fa-solid fa-eye-slash eye-btn toggle-password" id="togglePassword"></span>
                    </div>
                    <p id="loginPasswordError" class="field-error"></p>
                </div>
                
                <div class="form-options">
                    <label class="remember-me">
                        <!-- ADDED 'id="rememberMe"' so JS doesn't crash -->
                        <input type="checkbox" name="remember" id="rememberMe">
                        <span>Remember me</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
                </div>
                
                <button type="submit" class="btn-submit">
                    Sign In <i class="fa-solid fa-arrow-right-to-bracket"></i>
                </button>
            </form>
            
            <p class="signup-text">Don't have an account? <a href="{{ route('register') }}">Sign Up</a></p>
        </div>
        <a href="{{ route('admin.login') }}" class="admin-login-link">Login as Admin</a>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/customer-login.js') }}?v=3"></script>
@endpush