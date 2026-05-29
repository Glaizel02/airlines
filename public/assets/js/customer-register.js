// CSRF Token
var csrfMeta = document.querySelector('meta[name="csrf-token"]');
var CSRF_TOKEN = csrfMeta ? csrfMeta.getAttribute('content') : '';
// Toggle Password Visibility
document.addEventListener('DOMContentLoaded', function () {
 var togglePass = document.getElementById('togglePassword');
 var toggleConfirm = document.getElementById('toggleConfirmPassword');
 var passInput = document.getElementById('regPassword');
 var confirmInput = document.getElementById('regConfirmPassword');
 if (togglePass && passInput) {
 togglePass.addEventListener('click', function () {
 if (passInput.type === 'password') {
 passInput.type = 'text';
 this.classList.remove('fa-eye-slash');
 this.classList.add('fa-eye');
 } else {
 passInput.type = 'password';
 this.classList.remove('fa-eye');
 this.classList.add('fa-eye-slash');
 }
 });
 }
 if (toggleConfirm && confirmInput) {
 toggleConfirm.addEventListener('click', function () {
 if (confirmInput.type === 'password') {
 confirmInput.type = 'text';
 this.classList.remove('fa-eye-slash');
 this.classList.add('fa-eye');
 } else {
 confirmInput.type = 'password';
 this.classList.remove('fa-eye');
 this.classList.add('fa-eye-slash');
 }
 });
 }
});
// Register Form AJAX
document.addEventListener('DOMContentLoaded', function () {
 var f = document.getElementById('registerForm');
 if (!f) return;
 f.addEventListener('submit', function (e) {
 e.preventDefault();
 clearErrors();
 var firstName = document.getElementById('regFirstName').value.trim();
 var lastName = document.getElementById('regLastName').value.trim();
 var email = document.getElementById('regEmail').value.trim();
 var phoneNumber = document.getElementById('regPhoneNumber').value.trim();
 var nationality = document.getElementById('regNationality').value.trim();
 var password = document.getElementById('regPassword').value.trim();
 var confirmPassword = document.getElementById('regConfirmPassword').value.trim();
 var terms = document.getElementById('regTerms').checked;
 var valid = true;
 if (!firstName) {
 showFieldError('regFirstName', 'First name is required');
 valid = false;
 }
 if (!lastName) {
 showFieldError('regLastName', 'Last name is required');
 valid = false;
 }
 if (!email) {
 showFieldError('regEmail', 'Email is required');
 valid = false;
 } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
 showFieldError('regEmail', 'Invalid email');
 valid = false;
 }
 if (!phoneNumber) {
 showFieldError('regPhoneNumber', 'Phone number is required');
 valid = false;
 }
 if (!nationality) {
 showFieldError('regNationality', 'Nationality is required');
 valid = false;
 }
 if (!password) {
 showFieldError('regPassword', 'Password is required');
 valid = false;
 } else if (password.length < 8) {
 showFieldError('regPassword', 'Min 8 characters');
 valid = false;
 }
 if (confirmPassword !== password) {
 showFieldError('regConfirmPassword', 'Passwords do not match');
 valid = false;
 }
 if (!terms) {
 showError('You must agree to the Terms of Service.');
 valid = false;
 }
 if (!valid) return;
 var btn = f.querySelector('.btn-submit');
 btn.disabled = true;
 btn.innerHTML = '<div class="spinner"></div> Creating account...';
 var xhr = new XMLHttpRequest();
 xhr.open('POST', '/register', true);
 xhr.setRequestHeader('Content-Type', 'application/json');
 xhr.setRequestHeader('X-CSRF-TOKEN', CSRF_TOKEN);
 xhr.setRequestHeader('Accept', 'application/json');
 xhr.onload = function () {
 btn.disabled = false;
 btn.innerHTML = 'Create Account <i class="fa-solid fa-user-plus"></i>';
 var r;
 try {
 r = JSON.parse(xhr.responseText);
 } catch (e) {
 showError('Something went wrong.');
 return;
 }
 if (xhr.status === 200 || xhr.status === 201) {
 showSuccess(r.message);
 setTimeout(function () {
 window.location.href = r.redirect;
 }, 1000);
 } else if (xhr.status === 422) {
 if (r.errors) {
 Object.keys(r.errors).forEach(function (k) {
 var id = 'reg' + k.split('_').map(function (w) {
 return w.charAt(0).toUpperCase() + w.slice(1);
 }).join('');
 showFieldError(id, r.errors[k][0]);
 });
 }
 if (r.message) {
 showError(r.message);
 }
 } else {
 showError(r.message || 'Something went wrong.');
 }
 };
 xhr.onerror = function () {
 btn.disabled = false;
 btn.innerHTML = 'Create Account <i class="fa-solid fa-user-plus"></i>';
 showError('Network error.');
 };
 xhr.send(JSON.stringify({
 first_name: firstName,
 last_name: lastName,
 email: email,
 phone_number: phoneNumber,
 nationality: nationality,
 password: password,
 password_confirmation: confirmPassword
 }));
 });
});
// Show Error Message
function showError(m) {
 var el = document.getElementById('errorMessage');
 if (el) {
 el.querySelector('span').textContent = m;
 el.classList.add('show');
 }
}
// Show Success Message
function showSuccess(m) {
 var el = document.getElementById('successMessage');
 if (el) {
 el.querySelector('span').textContent = m;
 el.classList.add('show');
 }
 var err = document.getElementById('errorMessage');
 if (err) {
 err.classList.remove('show');
 }
}
// Show Field Error
function showFieldError(id, m) {
 var inp = document.getElementById(id);
 if (inp) {
 inp.classList.add('input-error');
 }
 var er = document.getElementById(id + 'Error');
 if (er) {
 er.textContent = m;
 er.classList.add('show');
 }
}
// Clear All Errors
function clearErrors() {
 document.querySelectorAll('.input-error').forEach(function (e) {
 e.classList.remove('input-error');
 });
 document.querySelectorAll('.field-error').forEach(function (e) {
 e.classList.remove('show');
 });
 var err = document.getElementById('errorMessage');
 if (err) {
 err.classList.remove('show');
 }
 var suc = document.getElementById('successMessage');
 if (suc) {
 suc.classList.remove('show');
 }
}