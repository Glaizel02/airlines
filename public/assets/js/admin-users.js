document.addEventListener('DOMContentLoaded', function () {
 var CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
 var allData = [];
 var filteredData = [];
 var deleteId = null;
 var currentPage = 1;
 var perPage = 8;
 var avatarColors = ['#e11d48','#2563eb','#9333ea','#059669','#d97706','#0891b2','#7c3aed','#dc2626'];
 function getAvatarColor(id) { return avatarColors[id % avatarColors.length]; }
 function getInitials(first, last) {
 return ((first || '')[0] || '') + ((last || '')[0] || '');
 }
 function loadUsers() {
 fetch('/admin/users/data', { headers: { 'Accept': 'application/json' } })
 .then(function (r) { return r.json(); })
 .then(function (data) {
 allData = data.users || [];
 filterData();
 })
 .catch(function () {
 document.getElementById('usersTable').innerHTML = '<tr><td colspan="8" class="px-6 py-12 text-center text-sm text-red-400">Failed to load</td></tr>';
 document.getElementById('userCards').innerHTML = '<p class="text-center text-sm text-red-400 py-8">Failed to load</p>';
 });
 }
 function filterData() {
 var search = document.getElementById('searchInput').value.toLowerCase();
 var role = document.getElementById('roleFilter').value;
 var status = document.getElementById('statusFilter').value;
 filteredData = allData.filter(function (u) {
 var fullName = (u.first_name + ' ' + u.last_name).toLowerCase();
 var matchSearch = fullName.includes(search) || u.email.toLowerCase().includes(search) || (u.phone || '').toLowerCase().includes(search);
 var matchRole = !role || u.role === role;
 var matchStatus = status === '' || u.is_active == status;
 return matchSearch && matchRole && matchStatus;
 });
 currentPage = 1;
 renderPaginated();
 }
 function renderPaginated() {
 var totalPages = Math.ceil(filteredData.length / perPage) || 1;
 if (currentPage > totalPages) currentPage = totalPages;
 var start = (currentPage - 1) * perPage;
 var end = start + perPage;
 var pageData = filteredData.slice(start, end);
 document.getElementById('totalCount').textContent = filteredData.length + ' users';
 document.getElementById('paginationInfo').textContent = 'Showing ' + (filteredData.length === 0 ? 0 : start + 1) + '–' + Math.min(end, filteredData.length) + ' of ' + filteredData.length;
 renderTable(pageData);
 renderCards(pageData);
 renderPagination(totalPages);
 }
 function capitalize(str) { return str.charAt(0).toUpperCase() + str.slice(1); }
 function renderTable(list) {
 var tbody = document.getElementById('usersTable');
 if (list.length === 0) {
 tbody.innerHTML = '<tr><td colspan="8" class="px-6 py-12 text-center text-sm text-slate-400">No users found</td></tr>';
 return;
 }
 var html = '';
 list.forEach(function (u) {
 var statusClass = u.is_active == 1 ? 'status-active' : 'status-inactive';
 var statusLabel = u.is_active == 1 ? 'Active' : 'Inactive';
 var initials = getInitials(u.first_name, u.last_name);
 var color = getAvatarColor(u.id);
 html += '<tr class="border-b border-slate-50 hover:bg-slate-50/50">';
 html += '<td class="px-5 py-3.5 text-xs font-semibold text-slate-500">#' + u.id + '</td>';
 html += '<td class="px-5 py-3.5"><div class="flex items-center gap-3">';
 html += '<div class="user-avatar" style="background:' + color + '">' + initials.toUpperCase() + '</div>';
 html += '<div><p class="text-sm font-semibold text-slate-800">' + u.first_name + ' ' + u.last_name + '</p></div>';
 html += '</div></td>';
 html += '<td class="px-5 py-3.5 text-xs text-slate-600">' + u.email + '</td>';
 html += '<td class="px-5 py-3.5 text-xs text-slate-600">' + (u.phone || '—') + '</td>';
 html += '<td class="px-5 py-3.5 text-xs text-slate-600">' + (u.nationality || '—') + '</td>';
 html += '<td class="px-5 py-3.5"><span class="role-' + u.role + '"><i class="ph ph-' + (u.role === 'admin' ? 'shield-check' : u.role === 'staff' ? 'identification-badge' : 'user') + ' text-xs"></i> ' + capitalize(u.role) + '</span></td>';
 html += '<td class="px-5 py-3.5"><span class="' + statusClass + '">' + statusLabel + '</span></td>';
 html += '<td class="px-5 py-3.5"><div class="flex items-center gap-1.5">';
 html += '<button class="action-btn edit" data-id="' + u.id + '"><i class="ph ph-pencil-simple text-sm"></i></button>';
 html += '<button class="action-btn delete" data-id="' + u.id + '"><i class="ph ph-trash text-sm"></i></button>';
 html += '</div></td>';
 html += '</tr>';
 });
 tbody.innerHTML = html;
 bindActions();
 }
 function renderCards(list) {
 var container = document.getElementById('userCards');
 if (list.length === 0) {
 container.innerHTML = '<p class="text-center text-sm text-slate-400 py-8">No users found</p>';
 return;
 }
 var html = '';
 list.forEach(function (u) {
 var statusClass = u.is_active == 1 ? 'status-active' : 'status-inactive';
 var statusLabel = u.is_active == 1 ? 'Active' : 'Inactive';
 var initials = getInitials(u.first_name, u.last_name);
 var color = getAvatarColor(u.id);
 html += '<div class="mobile-card">';
 html += '<div class="flex items-center gap-3 mb-3">';
 html += '<div class="user-avatar" style="background:' + color + '">' + initials.toUpperCase() + '</div>';
 html += '<div class="flex-1">';
 html += '<p class="text-sm font-bold text-slate-800">' + u.first_name + ' ' + u.last_name + '</p>';
 html += '<p class="text-[11px] text-slate-400">' + u.email + '</p>';
 html += '</div>';
 html += '<span class="' + statusClass + '">' + statusLabel + '</span>';
 html += '</div>';
 html += '<div class="grid grid-cols-3 gap-2 mb-3">';
 html += '<div><p class="text-[10px] text-slate-400">Role</p><span class="role-' + u.role + '">' + capitalize(u.role) + '</span></div>';
 html += '<div><p class="text-[10px] text-slate-400">Phone</p><p class="text-[11px] font-medium text-slate-700">' + (u.phone || '—') + '</p></div>';
 html += '<div><p class="text-[10px] text-slate-400">Nationality</p><p class="text-[11px] font-medium text-slate-700">' + (u.nationality || '—') + '</p></div>';
 html += '</div>';
 html += '<div class="flex items-center gap-2 pt-3 border-t border-slate-100">';
 html += '<button class="action-btn edit flex-1 !w-auto !rounded-lg" data-id="' + u.id + '"><i class="ph ph-pencil-simple text-sm"></i> Edit</button>';
 html += '<button class="action-btn delete flex-1 !w-auto !rounded-lg" data-id="' + u.id + '"><i class="ph ph-trash text-sm"></i> Delete</button>';
 html += '</div>';
 html += '</div>';
 });
 container.innerHTML = html;
 bindActions();
 }
 function renderPagination(totalPages) {
 var prevBtn = document.getElementById('prevPage');
 var nextBtn = document.getElementById('nextPage');
 var pageNumsDiv = document.getElementById('pageNumbers');
 prevBtn.disabled = currentPage <= 1;
 nextBtn.disabled = currentPage >= totalPages;
 var html = '';
 var startPage = Math.max(1, currentPage - 2);
 var endPage = Math.min(totalPages, currentPage + 2);
 if (startPage > 1) {
 html += '<button class="page-btn" data-page="1">1</button>';
 if (startPage > 2) html += '<span class="text-xs text-slate-400 px-1">...</span>';
 }
 for (var i = startPage; i <= endPage; i++) {
 html += '<button class="page-btn ' + (i === currentPage ? 'active' : '') + '" data-page="' + i + '">' + i + '</button>';
 }
 if (endPage < totalPages) {
 if (endPage < totalPages - 1) html += '<span class="text-xs text-slate-400 px-1">...</span>';
 html += '<button class="page-btn" data-page="' + totalPages + '">' + totalPages + '</button>';
 }
 pageNumsDiv.innerHTML = html;
 pageNumsDiv.querySelectorAll('.page-btn').forEach(function (btn) {
 btn.addEventListener('click', function () {
 currentPage = parseInt(this.getAttribute('data-page'));
 renderPaginated();
 });
 });
 }
 document.getElementById('prevPage').addEventListener('click', function () {
 if (currentPage > 1) { currentPage--; renderPaginated(); }
 });
 document.getElementById('nextPage').addEventListener('click', function () {
 var totalPages = Math.ceil(filteredData.length / perPage) || 1;
 if (currentPage < totalPages) { currentPage++; renderPaginated(); }
 });
 function bindActions() {
 document.querySelectorAll('.action-btn.edit').forEach(function (btn) {
 btn.addEventListener('click', function () {
 editUser(parseInt(this.getAttribute('data-id')));
 });
 });
 document.querySelectorAll('.action-btn.delete').forEach(function (btn) {
 btn.addEventListener('click', function () {
 openDelete(parseInt(this.getAttribute('data-id')));
 });
 });
 }
 // Filters
 document.getElementById('searchInput').addEventListener('input', filterData);
 document.getElementById('roleFilter').addEventListener('change', filterData);
 document.getElementById('statusFilter').addEventListener('change', filterData);
 // Modal
 var modal = document.getElementById('userModal');
 document.getElementById('addBtn').addEventListener('click', function () {
 document.getElementById('modalTitle').textContent = 'Add User';
 document.getElementById('userForm').reset();
 document.getElementById('userId').value = '';
 document.getElementById('password').setAttribute('required', 'required');
 document.getElementById('passwordHint').style.display = 'none';
 modal.classList.remove('hidden');
 });
 document.getElementById('closeModal').addEventListener('click', function () { modal.classList.add('hidden'); });
 document.getElementById('cancelBtn').addEventListener('click', function () { modal.classList.add('hidden'); });
 document.getElementById('modalOverlay').addEventListener('click', function () { modal.classList.add('hidden'); });
 // Edit
 function editUser(id) {
 var user = allData.find(function (u) { return u.id === id; });
 if (!user) return;
 document.getElementById('modalTitle').textContent = 'Edit User';
 document.getElementById('userId').value = user.id;
 document.getElementById('firstName').value = user.first_name;
 document.getElementById('lastName').value = user.last_name;
 document.getElementById('email').value = user.email;
 document.getElementById('password').value = '';
 document.getElementById('password').removeAttribute('required');
 document.getElementById('passwordHint').style.display = 'block';
 document.getElementById('phone').value = user.phone || '';
 document.getElementById('nationality').value = user.nationality || '';
 document.getElementById('role').value = user.role;
 document.getElementById('isActive').value = user.is_active;
 modal.classList.remove('hidden');
 }
 // Delete
 var deleteModal = document.getElementById('deleteModal');
 function openDelete(id) {
 deleteId = id;
 deleteModal.classList.remove('hidden');
 }
 document.getElementById('cancelDelete').addEventListener('click', function () { deleteModal.classList.add('hidden'); });
 document.getElementById('deleteOverlay').addEventListener('click', function () { deleteModal.classList.add('hidden'); });
 document.getElementById('confirmDelete').addEventListener('click', function () {
 fetch('/admin/users/' + deleteId + '/delete', {
 method: 'POST',
 headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
 })
 .then(function (r) { return r.json(); })
 .then(function (res) {
 deleteModal.classList.add('hidden');
 if (res.message && !res.message.toLowerCase().includes('cannot')) {
 toast(res.message, 'success');
 loadUsers();
 } else {
 toast(res.message || 'Failed', 'error');
 }
 })
 .catch(function () { toast('Failed to delete', 'error'); });
 });
 // Submit
 document.getElementById('userForm').addEventListener('submit', function (e) {
 e.preventDefault();
 var id = document.getElementById('userId').value;
 var payload = {
 first_name: document.getElementById('firstName').value,
 last_name: document.getElementById('lastName').value,
 email: document.getElementById('email').value,
 phone: document.getElementById('phone').value,
 nationality: document.getElementById('nationality').value,
 role: document.getElementById('role').value,
 is_active: document.getElementById('isActive').value
 };
 var pw = document.getElementById('password').value;
 if (pw) payload.password = pw;
 var url = id ? '/admin/users/' + id + '/update' : '/admin/users/store';
 var btn = document.getElementById('submitBtn');
 btn.disabled = true;
 btn.innerHTML = '<div class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div> Saving...';
 fetch(url, {
 method: 'POST',
 headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
 body: JSON.stringify(payload)
 })
 .then(function (r) {
 btn.disabled = false;
 btn.innerHTML = '<i class="ph ph-floppy-disk text-lg"></i> Save';
 if (r.ok) {
 modal.classList.add('hidden');
 toast(id ? 'User updated' : 'User created', 'success');
 loadUsers();
 } else {
 r.json().then(function (err) { toast(err.message || 'Failed', 'error'); });
 }
 })
 .catch(function () {
 btn.disabled = false;
 btn.innerHTML = '<i class="ph ph-floppy-disk text-lg"></i> Save';
 toast('Network error', 'error');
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
 loadUsers();
});