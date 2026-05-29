@extends('layouts.auth')
@section('title', 'Register | SkyNest Airlines')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/customer-register.css') }}?v=3">
@endpush
@section('content')
<div class="register-page">
 <div class="container">
 <a href="{{ route('home') }}" class="back-link">
 <i class="fa-solid fa-arrow-left"></i> Back to Home
 </a>
 <div class="login-card">
 <h1>Create Account</h1>
 <p class="subtitle">Join SkyNest Airlines today</p>
 <div id="errorMessage" class="error-message"><i class="fa-solid fa-circle-exclamation"></i><span></span></div>
 <div id="successMessage" class="success-message"><i class="fa-solid fa-circle-check"></i><span></span></div>
 <form id="registerForm">
 @csrf
 <div class="form-row">
 <div class="form-group">
 <label>First Name</label>
 <div class="input-container">
 <i class="fa-regular fa-user input-icon"></i>
 <input type="text" id="regFirstName" name="first_name" placeholder="John" required>
 </div>
 <p id="regFirstNameError" class="field-error"></p>
 </div>
 <div class="form-group">
 <label>Last Name</label>
 <div class="input-container">
 <i class="fa-regular fa-user input-icon"></i>
 <input type="text" id="regLastName" name="last_name" placeholder="Doe" required>
 </div>
 <p id="regLastNameError" class="field-error"></p>
 </div>
 </div>
 <div class="form-group">
 <label>Email Address</label>
 <div class="input-container">
 <i class="fa-regular fa-envelope input-icon"></i>
 <input type="email" id="regEmail" name="email" placeholder="john.doe@example.com" required>
 </div>
 <p id="regEmailError" class="field-error"></p>
 </div>
 <div class="form-row">
 <div class="form-group">
 <label>Phone Number</label>
 <div class="input-container">
 <i class="fa-solid fa-phone input-icon"></i>
 <input type="text" id="regPhoneNumber" name="phone_number" placeholder="+63 912 345 6789" required>
 </div>
 <p id="regPhoneNumberError" class="field-error"></p>
 </div>
 <div class="form-group">
 <label>Nationality</label>
 <div class="input-container">
 <i class="fa-solid fa-globe input-icon"></i>
 <input type="text" id="regNationality" name="nationality" placeholder="Filipino" required>
 </div>
 <p id="regNationalityError" class="field-error"></p>
 </div>
 </div>
 <div class="form-group">
 <label>Password</label>
 <div class="pass-wrap">
 <input type="password" id="regPassword" name="password" placeholder="Min. 8 characters" required>
 <span class="fa-solid fa-eye-slash eye-btn" id="togglePassword"></span>
 </div>
 <p id="regPasswordError" class="field-error"></p>
 </div>
 <div class="form-group">
 <label>Confirm Password</label>
 <div class="pass-wrap">
 <input type="password" id="regConfirmPassword" name="password_confirmation" placeholder="Repeat password" required>
 <span class="fa-solid fa-eye-slash eye-btn" id="toggleConfirmPassword"></span>
 </div>
 <p id="regConfirmPasswordError" class="field-error"></p>
 </div>
 <label class="terms-text">
 <input type="checkbox" id="regTerms" name="terms" required>
 <span>I agree to the <a href="{{ route('terms') }}">Terms of Service</a> and <a href="#">Privacy Policy</a>.</span>
 </label>
 <button type="submit" class="btn-submit">
 Create Account <i class="fa-solid fa-user-plus"></i>
 </button>
 </form>
 <p class="signup-text">Already have an account? <a href="{{ route('login') }}">Sign In</a></p>
 </div>
 </div>
</div>
@endsection
@push('scripts')
<script src="{{ asset('assets/js/customer-register.js') }}?v=3"></script>
@endpush