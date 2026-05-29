document.addEventListener('DOMContentLoaded', function () {
 var CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
 var allData = [];
 var filteredData = [];
 var deleteId = null;
 var currentPage = 1;
 var perPage = 8;
 function loadBookingOptions() {
 fetch('/admin/boarding-passes/bookings', { headers: { 'Accept': 'application/json' } })
 .then(function (r) { return r.json(); })
 .then(function (data) {
 var sel = document.getElementById('bookingId');
 sel.innerHTML = '<option value="">Select confirmed booking</option>';
 (data.bookings || []).forEach(function (b) {
 sel.innerHTML += '<option value="' + b.id + '">' + b.booking_reference + ' — ' + b.passenger_name + '</option>';
 });
 });
 }
 function loadPasses() {
 fetch('/admin/boarding-passes/data', { headers: { 'Accept': 'application/json' } })
 .then(function (r) { return r.json(); })
 .then(function (data) {
 allData = data.passes || [];
 filterData();
 })
 .catch(function () {
 document.getElementById('passesTable').innerHTML = '<tr><td colspan="9" class="px-6 py-12 text-center text-sm text-red-400">Failed to load</td></tr>';
 document.getElementById('passCards').innerHTML = '<p class="text-center text-sm text-red-400 py-8">Failed to load</p>';
 });
 }
 function filterData() {
 var search = document.getElementById('searchInput').value.toLowerCase();
 filteredData = allData.filter(function (p) {
 return p.barcode.toLowerCase().includes(search) || (p.passenger_name || '').toLowerCase().includes(search) || (p.gate || '').toLowerCase().includes(search) || (p.flight_number || '').toLowerCase().includes(search);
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
 document.getElementById('totalCount').textContent = filteredData.length + ' passes';
 document.getElementById('paginationInfo').textContent = 'Showing ' + (filteredData.length === 0 ? 0 : start + 1) + '–' + Math.min(end, filteredData.length) + ' of ' + filteredData.length;
 renderTable(pageData);
 renderCards(pageData);
 renderPagination(totalPages);
 }
 function formatDateTime(dt) {
 if (!dt) return '—';
 var d = new Date(dt);
 var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
 var h = d.getHours(); var m = d.getMinutes();
 var ampm = h >= 12 ? 'PM' : 'AM';
 h = h % 12; if (h === 0) h = 12;
 return months[d.getMonth()] + ' ' + d.getDate() + ', ' + d.getFullYear() + ' ' + h + ':' + (m < 10 ? '0' : '') + m + ' ' + ampm;
 }
 function toLocalInput(dt) {
 if (!dt) return '';
 var d = new Date(dt);
 var y = d.getFullYear();
 var mo = ('0' + (d.getMonth() + 1)).slice(-2);
 var day = ('0' + d.getDate()).slice(-2);
 var h = ('0' + d.getHours()).slice(-2);
 var min = ('0' + d.getMinutes()).slice(-2);
 return y + '-' + mo + '-' + day + 'T' + h + ':' + min;
 }
 function renderTable(list) {
 var tbody = document.getElementById('passesTable');
 if (list.length === 0) {
 tbody.innerHTML = '<tr><td colspan="9" class="px-6 py-12 text-center text-sm text-slate-400">No boarding passes found</td></tr>';
 return;
 }
 var html = '';
 list.forEach(function (p) {
 html += '<tr class="border-b border-slate-50 hover:bg-slate-50/50">';
 html += '<td class="px-5 py-3.5 text-xs font-semibold text-slate-500">#' + p.id + '</td>';
 html += '<td class="px-5 py-3.5"><span class="barcode-badge">' + p.barcode + '</span></td>';
 html += '<td class="px-5 py-3.5 text-sm font-medium text-slate-800">' + (p.passenger_name || '—') + '</td>';
 html += '<td class="px-5 py-3.5 text-xs font-semibold text-slate-600">' + (p.flight_number || '—') + '</td>';
 html += '<td class="px-5 py-3.5"><span class="route-arrow"><span class="code">' + (p.origin_code || '?') + '</span><span class="arrow">→</span><span class="code">' + (p.dest_code || '?') + '</span></span></td>';
 html += '<td class="px-5 py-3.5 text-xs font-mono font-bold text-slate-700">' + (p.seat_number || '—') + '</td>';
 html += '<td class="px-5 py-3.5">' + (p.gate ? '<span class="gate-badge">' + p.gate + '</span>' : '<span class="text-xs text-slate-400">—</span>') + '</td>';
 html += '<td class="px-5 py-3.5 text-xs text-slate-600">' + formatDateTime(p.boarding_time) + '</td>';
 html += '<td class="px-5 py-3.5"><div class="flex items-center gap-1.5">';
 html += '<button class="action-btn edit" data-id="' + p.id + '"><i class="ph ph-pencil-simple text-sm"></i></button>';
 html += '<button class="action-btn delete" data-id="' + p.id + '"><i class="ph ph-trash text-sm"></i></button>';
 html += '</div></td>';
 html += '</tr>';
 });
 tbody.innerHTML = html;
 bindActions();
 }
 function renderCards(list) {
 var container = document.getElementById('passCards');
 if (list.length === 0) {
 container.innerHTML = '<p class="text-center text-sm text-slate-400 py-8">No boarding passes found</p>';
 return;
 }
 var html = '';
 list.forEach(function (p) {
 html += '<div class="mobile-card">';
 html += '<div class="flex items-center justify-between mb-3">';
 html += '<span class="barcode-badge">' + p.barcode + '</span>';
 html += (p.gate ? '<span class="gate-badge">Gate ' + p.gate + '</span>' : '');
 html += '</div>';
 html += '<p class="text-sm font-bold text-slate-800 mb-2">' + (p.passenger_name || '—') + '</p>';
 html += '<div class="flex items-center justify-center gap-3 mb-3 py-2 bg-slate-50 rounded-lg">';
 html += '<span class="text-xs font-bold text-slate-800">' + (p.origin_code || '?') + '</span>';
 html += '<i class="ph ph-airplane-takeoff text-primary text-base"></i>';
 html += '<span class="text-xs font-bold text-slate-800">' + (p.dest_code || '?') + '</span>';
 html += '</div>';
 html += '<div class="grid grid-cols-3 gap-2 mb-3">';
 html += '<div><p class="text-[10px] text-slate-400">Flight</p><p class="text-[11px] font-semibold text-slate-700">' + (p.flight_number || '—') + '</p></div>';
 html += '<div><p class="text-[10px] text-slate-400">Seat</p><p class="text-[11px] font-semibold text-slate-700">' + (p.seat_number || '—') + '</p></div>';
 html += '<div><p class="text-[10px] text-slate-400">Boarding</p><p class="text-[11px] font-semibold text-slate-700">' + formatDateTime(p.boarding_time) + '</p></div>';
 html += '</div>';
 html += '<div class="flex items-center gap-2 pt-3 border-t border-slate-100">';
 html += '<button class="action-btn edit flex-1 !w-auto !rounded-lg" data-id="' + p.id + '"><i class="ph ph-pencil-simple text-sm"></i> Edit</button>';
 html += '<button class="action-btn delete flex-1 !w-auto !rounded-lg" data-id="' + p.id + '"><i class="ph ph-trash text-sm"></i> Delete</button>';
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
 editPass(parseInt(this.getAttribute('data-id')));
 });
 });
 document.querySelectorAll('.action-btn.delete').forEach(function (btn) {
 btn.addEventListener('click', function () {
 openDelete(parseInt(this.getAttribute('data-id')));
 });
 });
 }
 // Search
 document.getElementById('searchInput').addEventListener('input', filterData);
 // Modal
 var modal = document.getElementById('passModal');
 document.getElementById('addBtn').addEventListener('click', function () {
 document.getElementById('modalTitle').textContent = 'Issue Boarding Pass';
 document.getElementById('passForm').reset();
 document.getElementById('passId').value = '';
 document.getElementById('bookingSelectGroup').style.display = 'block';
 document.getElementById('bookingId').required = true;
 loadBookingOptions();
 modal.classList.remove('hidden');
 });
 document.getElementById('closeModal').addEventListener('click', function () { modal.classList.add('hidden'); });
 document.getElementById('cancelBtn').addEventListener('click', function () { modal.classList.add('hidden'); });
 document.getElementById('modalOverlay').addEventListener('click', function () { modal.classList.add('hidden'); });
 // Edit
 function editPass(id) {
 var pass = allData.find(function (p) { return p.id === id; });
 if (!pass) return;
 document.getElementById('modalTitle').textContent = 'Edit Boarding Pass';
 document.getElementById('passId').value = pass.id;
 document.getElementById('bookingSelectGroup').style.display = 'none';
 document.getElementById('bookingId').required = false;
 document.getElementById('gate').value = pass.gate || '';
 document.getElementById('boardingTime').value = toLocalInput(pass.boarding_time);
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
 fetch('/admin/boarding-passes/' + deleteId + '/delete', {
 method: 'POST',
 headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
 })
 .then(function (r) { return r.json(); })
 .then(function (res) {
 deleteModal.classList.add('hidden');
 toast(res.message || 'Deleted', 'success');
 loadPasses();
 })
 .catch(function () { toast('Failed to delete', 'error'); });
 });
 // Submit
 document.getElementById('passForm').addEventListener('submit', function (e) {
 e.preventDefault();
 var id = document.getElementById('passId').value;
 var payload = {
 gate: document.getElementById('gate').value,
 boarding_time: document.getElementById('boardingTime').value
 };
 if (!id) {
 payload.booking_id = document.getElementById('bookingId').value;
 }
 var url = id ? '/admin/boarding-passes/' + id + '/update' : '/admin/boarding-passes/store';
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
 toast(id ? 'Boarding pass updated' : 'Boarding pass issued', 'success');
 loadPasses();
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
 loadPasses();
});