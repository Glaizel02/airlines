document.addEventListener('DOMContentLoaded', function () {
 var CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
 var avatarColors = ['#e11d48','#2563eb','#9333ea','#059669','#d97706','#0891b2'];
 function loadProfile() {
 fetch('/admin/profile/data', { headers: { 'Accept': 'application/json' } })
 .then(function (r) { return r.json(); })
 .then(function (data) {
 var u = data.user;
 if (!u) return;
 var initials = ((u.first_name || '')[0] || '') + ((u.last_name || '')[0] || '');
 var color = avatarColors[u.id % avatarColors.length];
 document.getElementById('profileAvatar').textContent = initials.toUpperCase();
 document.getElementById('profileAvatar').style.background = color;
 document.getElementById('profileName').textContent = u.first_name + ' ' + u.last_name;
 document.getElementById('profileRole').textContent = capitalize(u.role);
 document.getElementById('profileEmail').textContent = u.email;
 document.getElementById('profilePhone').textContent = u.phone || 'Not set';
 document.getElementById('profileNationality').textContent = u.nationality || 'Not set';
 document.getElementById('profileJoined').textContent = 'Joined ' + formatDate(u.created_at);
 // Fill form
 document.getElementById('firstName').value = u.first_name;
 document.getElementById('lastName').value = u.last_name;
 document.getElementById('email').value = u.email;
 document.getElementById('phone').value = u.phone || '';
 document.getElementById('nationality').value = u.nationality || '';
 })
 .catch(function () {
 toast('Failed to load profile', 'error');
 });
 }
 function capitalize(str) { if (!str) return ''; return str.charAt(0).toUpperCase() + str.slice(1); }
 function formatDate(dt) {
 if (!dt) return '—';
 var d = new Date(dt);
 var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
 return months[d.getMonth()] + ' ' + d.getDate() + ', ' + d.getFullYear();
 }
 // Update Profile
 document.getElementById('profileForm').addEventListener('submit', function (e) {
 e.preventDefault();
 var payload = {
 first_name: document.getElementById('firstName').value,
 last_name: document.getElementById('lastName').value,
 email: document.getElementById('email').value,
 phone: document.getElementById('phone').value,
 nationality: document.getElementById('nationality').value
 };
 var btn = document.getElementById('saveProfileBtn');
 btn.disabled = true;
 btn.innerHTML = '<div class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div> Saving...';
 fetch('/admin/profile/update', {
 method: 'POST',
 headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
 body: JSON.stringify(payload)
 })
 .then(function (r) {
 btn.disabled = false;
 btn.innerHTML = '<i class="ph ph-floppy-disk text-lg"></i> Save Changes';
 if (r.ok) {
 toast('Profile updated successfully', 'success');
 loadProfile();
 } else {
 r.json().then(function (err) { toast(err.message || 'Failed', 'error'); });
 }
 })
 .catch(function () {
 btn.disabled = false;
 btn.innerHTML = '<i class="ph ph-floppy-disk text-lg"></i> Save Changes';
 toast('Network error', 'error');
 });
 });
 // Change Password
 document.getElementById('passwordForm').addEventListener('submit', function (e) {
 e.preventDefault();
 var currentPw = document.getElementById('currentPassword').value;
 var newPw = document.getElementById('newPassword').value;
 var confirmPw = document.getElementById('confirmPassword').value;
 if (newPw.length < 6) {
 toast('New password must be at least 6 characters', 'error');
 return;
 }
 if (newPw !== confirmPw) {
 toast('Passwords do not match', 'error');
 return;
 }
 var payload = {
 current_password: currentPw,
 new_password: newPw,
 new_password_confirmation: confirmPw
 };
 var btn = document.getElementById('savePasswordBtn');
 btn.disabled = true;
 btn.innerHTML = '<div class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div> Updating...';
 fetch('/admin/profile/password', {
 method: 'POST',
 headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
 body: JSON.stringify(payload)
 })
 .then(function (r) {
 btn.disabled = false;
 btn.innerHTML = '<i class="ph ph-key text-lg"></i> Update Password';
 if (r.ok) {
 toast('Password updated successfully', 'success');
 document.getElementById('passwordForm').reset();
 } else {
 r.json().then(function (err) { toast(err.message || 'Failed', 'error'); });
 }
 })
 .catch(function () {
 btn.disabled = false;
 btn.innerHTML = '<i class="ph ph-key text-lg"></i> Update Password';
 toast('Network error', 'error');
 });
 });
 // Toggle Password Visibility
 document.querySelectorAll('.toggle-pw').forEach(function (btn) {
 btn.addEventListener('click', function () {
 var targetId = this.getAttribute('data-target');
 var input = document.getElementById(targetId);
 var icon = this.querySelector('i');
 if (input.type === 'password') {
 input.type = 'text';
 icon.className = 'ph ph-eye-slash text-lg';
 } else {
 input.type = 'password';
 icon.className = 'ph ph-eye text-lg';
 }
 });
 });
 // Toast
 function toast(msg, type) {
 var t = document.getElementById('toastNotif');
 var icon = type === 'success' ? '<i class="ph-fill ph-check-circle text-lg text-emerald-500"></i>' : '<i class="ph-fill ph-warning-circle text-lg text-red-500"></i>';
 document.getElementById('toastIcon').innerHTML = icon;
 document.getElementById('toastIcon').className = 'w-8 h-8 rounded-full flex items-center justify-center ' + (type === 'success' ? 'bg-emerald-50' : 'bg-red-50');
 document.getElementById('toastMsg').textContent = msg;
 t.classList.remove('hidden');
 setTimeout(function () { t.classList.add('hidden'); }, 4000);
 }
 // Init
 loadProfile();
});