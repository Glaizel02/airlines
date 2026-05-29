document.addEventListener('DOMContentLoaded', function () {
 var CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
 var originalData = {};
 // Load profile
 fetch('/customer/profile/data', { headers: { 'Accept': 'application/json' } })
 .then(function (r) { return r.json(); })
 .then(function (data) {
 var u = data.user;
 document.getElementById('firstName').value = u.first_name || '';
 document.getElementById('lastName').value = u.last_name || '';
 document.getElementById('email').value = u.email || '';
 document.getElementById('phone').value = u.phone || '';
 document.getElementById('address').value = u.address || '';
 document.getElementById('city').value = u.city || '';
 document.getElementById('country').value = u.country || '';
 document.getElementById('gender').value = u.gender || '';
 var fullName = ((u.first_name || '') + ' ' + (u.last_name || '')).trim();
 document.getElementById('displayName').textContent = fullName || '—';
 document.getElementById('displayEmail').textContent = u.email || '—';
 document.getElementById('memberSince').textContent = u.member_since || '—';
 document.getElementById('totalFlights').textContent = u.total_flights || 0;
 document.getElementById('accountStatus').textContent = u.status || 'Active';
 originalData = {
 first_name: u.first_name || '',
 last_name: u.last_name || '',
 phone: u.phone || '',
 address: u.address || '',
 city: u.city || '',
 country: u.country || '',
 gender: u.gender || ''
 };
 }).catch(function () {});
 // Save profile
 document.getElementById('profileForm').addEventListener('submit', function (e) {
 e.preventDefault();
 var btn = document.getElementById('saveBtn');
 btn.disabled = true;
 btn.innerHTML = '<div class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div> Saving...';
 var payload = {
 first_name: document.getElementById('firstName').value,
 last_name: document.getElementById('lastName').value,
 phone: document.getElementById('phone').value,
 address: document.getElementById('address').value,
 city: document.getElementById('city').value,
 country: document.getElementById('country').value,
 gender: document.getElementById('gender').value
 };
 fetch('/customer/profile/update', {
 method: 'POST',
 headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
 body: JSON.stringify(payload)
 })
 .then(function (res) {
 btn.disabled = false;
 btn.innerHTML = '<i class="ph ph-floppy-disk text-lg"></i> Save Changes';
 if (res.ok) {
 var fullName = (payload.first_name + ' ' + payload.last_name).trim();
 document.getElementById('displayName').textContent = fullName;
 document.getElementById('navUserName').textContent = fullName;
 localStorage.setItem('skynest_user_name', fullName);
 toast('Profile updated successfully', 'success');
 originalData = payload;
 } else {
 res.json().then(function (err) { toast(err.message || 'Failed', 'error'); });
 }
 })
 .catch(function () {
 btn.disabled = false;
 btn.innerHTML = '<i class="ph ph-floppy-disk text-lg"></i> Save Changes';
 toast('Network error', 'error');
 });
 });
 // Reset
 document.getElementById('resetBtn').addEventListener('click', function () {
 document.getElementById('firstName').value = originalData.first_name;
 document.getElementById('lastName').value = originalData.last_name;
 document.getElementById('phone').value = originalData.phone;
 document.getElementById('address').value = originalData.address;
 document.getElementById('city').value = originalData.city;
 document.getElementById('country').value = originalData.country;
 document.getElementById('gender').value = originalData.gender;
 });
 // Password
 document.getElementById('passwordForm').addEventListener('submit', function (e) {
 e.preventDefault();
 var current = document.getElementById('currentPassword').value;
 var newPass = document.getElementById('newPassword').value;
 var confirm = document.getElementById('confirmPassword').value;
 if (!current || !newPass || !confirm) { toast('Fill all fields', 'error'); return; }
 if (newPass.length < 8) { toast('Min 8 characters', 'error'); return; }
 if (newPass !== confirm) { toast('Passwords do not match', 'error'); return; }
 var btn = document.getElementById('passBtn');
 btn.disabled = true;
 btn.innerHTML = '<div class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div> Updating...';
 fetch('/customer/profile/password', {
 method: 'POST',
 headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
 body: JSON.stringify({ current_password: current, new_password: newPass, confirm_password: confirm })
 })
 .then(function (res) {
 btn.disabled = false;
 btn.innerHTML = '<i class="ph ph-lock text-lg"></i> Update Password';
 if (res.ok) {
 toast('Password updated', 'success');
 document.getElementById('currentPassword').value = '';
 document.getElementById('newPassword').value = '';
 document.getElementById('confirmPassword').value = '';
 } else {
 res.json().then(function (err) { toast(err.message || 'Failed', 'error'); });
 }
 })
 .catch(function () {
 btn.disabled = false;
 btn.innerHTML = '<i class="ph ph-lock text-lg"></i> Update Password';
 toast('Network error', 'error');
 });
 });
 function toast(msg, type) {
 var t = document.getElementById('toastNotif');
 var icon = type === 'success' ? '<i class="ph-fill ph-check-circle text-lg text-emerald-500"></i>' : '<i class="ph-fill ph-warning-circle text-lg text-red-500"></i>';
 document.getElementById('toastIcon').innerHTML = icon;
 document.getElementById('toastIcon').className = 'w-8 h-8 rounded-full flex items-center justify-center ' + (type === 'success' ? 'bg-emerald-50' : 'bg-red-50');
 document.getElementById('toastMsg').textContent = msg;
 t.classList.remove('hidden');
 setTimeout(function () { t.classList.add('hidden'); }, 4000);
 }
});