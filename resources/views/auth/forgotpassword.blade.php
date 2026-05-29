@extends('layouts.auth')
@section('title', 'Forgot Password | SkyNest Airlines')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/customer-forgotpassword.css') }}">
@endpush
@section('content')
<div class="forgot-page">
 <div class="container">
 <a href="{{ route('login') }}" class="back-link">← Back to Login</a>
 <div class="forgot-card">
 <h1>Forgot Password?</h1>
 <p class="subtitle">No worries, we'll send you reset instructions.</p>
 <div id="errorMessage" class="error-message"><span></span></div>
 <div id="successMessage" class="success-message"><span></span></div>
 <form id="forgotForm">
 @csrf
 <div class="form-group">
 <label>Email Address</label>
 <input type="email" id="forgotEmail" name="email" placeholder="Enter your registered email" required>
 <p id="forgotEmailError" class="field-error"></p>
 </div>
 <button type="submit" class="btn-submit">Send Reset Link</button>
 </form>
 <p class="signup-text">Remember your password? <a href="{{ route('login') }}">Sign In</a></p>
 </div>
 </div>
</div>
@endsection
@push('scripts')
<script src="{{ asset('assets/js/customer-forgotpassword.js') }}"></script>
@endpush