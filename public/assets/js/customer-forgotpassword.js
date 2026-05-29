// CSRF Token
var csrfMeta = document.querySelector('meta[name="csrf-token"]');
var CSRF_TOKEN = csrfMeta ? csrfMeta.getAttribute('content') : '';
// Forgot Password Form AJAX
document.addEventListener('DOMContentLoaded', function () {
 var f = document.getElementById('forgotForm');
 if (!f) return;
 f.addEventListener('submit', function (e) {
 e.preventDefault();
 clearErrors();
 var email = document.getElementById('forgotEmail').value.trim();
 var valid = true;
 if (!email) {
 showFieldError('forgotEmail', 'Email is required');
 valid = false;
 } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
 showFieldError('forgotEmail', 'Invalid email');
 valid = false;
 }
 if (!valid) return;
 var btn = f.querySelector('.btn-submit');
 btn.disabled = true;
 btn.innerHTML = '<div class="spinner"></div> Sending...';
 var xhr = new XMLHttpRequest();
 xhr.open('POST', '/forgot-password', true);
 xhr.setRequestHeader('Content-Type', 'application/json');
 xhr.setRequestHeader('X-CSRF-TOKEN', CSRF_TOKEN);
 xhr.setRequestHeader('Accept', 'application/json');
 xhr.onload = function () {
 btn.disabled = false;
 btn.textContent = 'Send Reset Link';
 if (xhr.status === 200) {
 var r = JSON.parse(xhr.responseText);
 showSuccess(r.message);
 document.getElementById('forgotEmail').value = '';
 } else if (xhr.status === 404) {
 showError(JSON.parse(xhr.responseText).message);
 } else if (xhr.status === 422) {
 var er = JSON.parse(xhr.responseText);
 if (er.errors) {
 Object.keys(er.errors).forEach(function (k) {
 showFieldError('forgotEmail', er.errors[k][0]);
 });
 }
 if (er.message) {
 showError(er.message);
 }
 } else {
 showError('Something went wrong.');
 }
 };
 xhr.onerror = function () {
 btn.disabled = false;
 btn.textContent = 'Send Reset Link';
 showError('Network error.');
 };
 xhr.send(JSON.stringify({
 email: email
 }));
 });
});
// Show Error
function showError(m) {
 var el = document.getElementById('errorMessage');
 if (el) {
 el.querySelector('span').textContent = m;
 el.classList.add('show');
 }
}
// Show Success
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
// Clear Errors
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