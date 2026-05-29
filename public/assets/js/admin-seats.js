document.addEventListener('DOMContentLoaded', function () {
 var CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
 var allData = [];
 var filteredData = [];
 var airplanes = [];
 var deleteId = null;
 var currentPage = 1;
 var perPage = 10;
 function loadDropdowns() {
 fetch('/admin/airplanes/data', { headers: { 'Accept': 'application/json' } })
 .then(function (r) { return r.json(); })
 .then(function (data) {
 airplanes = data.airplanes || [];
 var sel = document.getElementById('airplaneId');
 var filterSel = document.getElementById('airplaneFilter');
 sel.innerHTML = '<option value="">Select airplane</option>';
 filterSel.innerHTML = '<option value="">All Airplanes</option>';
 airplanes.forEach(function (a) {
 var label = a.registration_number + ' — ' + (a.model || '');
 sel.innerHTML += '<option value="' + a.id + '">' + label + '</option>';
 filterSel.innerHTML += '<option value="' + a.id + '">' + label + '</option>';
 });
 });
 }
 function loadSeats() {
 fetch('/admin/seats/data', { headers: { 'Accept': 'application/json' } })
 .then(function (r) { return r.json(); })
 .then(function (data) {
 allData = data.seats || [];
 filterData();
 })
 .catch(function () {
 document.getElementById('seatsTable').innerHTML = '<tr><td colspan="6" class="px-6 py-12 text-center text-sm text-red-400">Failed to load</td></tr>';
 document.getElementById('seatCards').innerHTML = '<p class="text-center text-sm text-red-400 py-8">Failed to load</p>';
 });
 }
 function filterData() {
 var search = document.getElementById('searchInput').value.toLowerCase();
 var airplane = document.getElementById('airplaneFilter').value;
 var seatClass = document.getElementById('classFilter').value;
 var position = document.getElementById('positionFilter').value;
 filteredData = allData.filter(function (s) {
 var matchSearch = s.seat_number.toLowerCase().includes(search) || (s.airplane_reg || '').toLowerCase().includes(search);
 var matchAirplane = !airplane || s.airplane_id == airplane;
 var matchClass = !seatClass || s.class === seatClass;
 var matchPosition = !position || s.position === position;
 return matchSearch && matchAirplane && matchClass && matchPosition;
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
 document.getElementById('totalCount').textContent = filteredData.length + ' seats';
 document.getElementById('paginationInfo').textContent = 'Showing ' + (filteredData.length === 0 ? 0 : start + 1) + '–' + Math.min(end, filteredData.length) + ' of ' + filteredData.length;
 renderTable(pageData);
 renderCards(pageData);
 renderPagination(totalPages);
 }
 function renderTable(list) {
 var tbody = document.getElementById('seatsTable');
 if (list.length === 0) {
 tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-12 text-center text-sm text-slate-400">No seats found</td></tr>';
 return;
 }
 var html = '';
 list.forEach(function (s) {
 html += '<tr class="border-b border-slate-50 hover:bg-slate-50/50">';
 html += '<td class="px-6 py-3.5 text-xs font-semibold text-slate-500">#' + s.id + '</td>';
 html += '<td class="px-6 py-3.5 text-xs text-slate-600">' + (s.airplane_reg || '—') + '</td>';
 html += '<td class="px-6 py-3.5"><span class="seat-badge">' + s.seat_number + '</span></td>';
 html += '<td class="px-6 py-3.5"><span class="class-' + s.class + '">' + capitalize(s.class) + '</span></td>';
 html += '<td class="px-6 py-3.5"><span class="pos-' + s.position + '">' + capitalize(s.position) + '</span></td>';
 html += '<td class="px-6 py-3.5"><div class="flex items-center gap-2">';
 html += '<button class="action-btn edit" data-id="' + s.id + '"><i class="ph ph-pencil-simple text-sm"></i></button>';
 html += '<button class="action-btn delete" data-id="' + s.id + '"><i class="ph ph-trash text-sm"></i></button>';
 html += '</div></td>';
 html += '</tr>';
 });
 tbody.innerHTML = html;
 bindActions();
 }
 function renderCards(list) {
 var container = document.getElementById('seatCards');
 if (list.length === 0) {
 container.innerHTML = '<p class="text-center text-sm text-slate-400 py-8">No seats found</p>';
 return;
 }
 var html = '';
 list.forEach(function (s) {
 html += '<div class="mobile-card">';
 html += '<div class="flex items-center justify-between mb-3">';
 html += '<div class="flex items-center gap-2">';
 html += '<span class="seat-badge">' + s.seat_number + '</span>';
 html += '<span class="class-' + s.class + '">' + capitalize(s.class) + '</span>';
 html += '</div>';
 html += '<span class="pos-' + s.position + '">' + capitalize(s.position) + '</span>';
 html += '</div>';
 html += '<div class="mb-3">';
 html += '<p class="text-[10px] text-slate-400">Airplane</p>';
 html += '<p class="text-xs font-medium text-slate-700">' + (s.airplane_reg || '—') + '</p>';
 html += '</div>';
 html += '<div class="flex items-center gap-2 pt-3 border-t border-slate-100">';
 html += '<button class="action-btn edit flex-1 !w-auto !rounded-lg" data-id="' + s.id + '"><i class="ph ph-pencil-simple text-sm"></i> Edit</button>';
 html += '<button class="action-btn delete flex-1 !w-auto !rounded-lg" data-id="' + s.id + '"><i class="ph ph-trash text-sm"></i> Delete</button>';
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
 editSeat(parseInt(this.getAttribute('data-id')));
 });
 });
 document.querySelectorAll('.action-btn.delete').forEach(function (btn) {
 btn.addEventListener('click', function () {
 openDelete(parseInt(this.getAttribute('data-id')));
 });
 });
 }
 function capitalize(str) {
 return str.charAt(0).toUpperCase() + str.slice(1);
 }
 // Search & Filters
 document.getElementById('searchInput').addEventListener('input', filterData);
 document.getElementById('airplaneFilter').addEventListener('change', filterData);
 document.getElementById('classFilter').addEventListener('change', filterData);
 document.getElementById('positionFilter').addEventListener('change', filterData);
 // Modal
 var modal = document.getElementById('seatModal');
 document.getElementById('addBtn').addEventListener('click', function () {
 document.getElementById('modalTitle').textContent = 'Add Seat';
 document.getElementById('seatForm').reset();
 document.getElementById('seatId').value = '';
 modal.classList.remove('hidden');
 });
 document.getElementById('closeModal').addEventListener('click', function () { modal.classList.add('hidden'); });
 document.getElementById('cancelBtn').addEventListener('click', function () { modal.classList.add('hidden'); });
 document.getElementById('modalOverlay').addEventListener('click', function () { modal.classList.add('hidden'); });
 // Edit
 function editSeat(id) {
 var seat = allData.find(function (s) { return s.id === id; });
 if (!seat) return;
 document.getElementById('modalTitle').textContent = 'Edit Seat';
 document.getElementById('seatId').value = seat.id;
 document.getElementById('airplaneId').value = seat.airplane_id;
 document.getElementById('seatNumber').value = seat.seat_number;
 document.getElementById('seatClass').value = seat.class;
 document.getElementById('position').value = seat.position;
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
 fetch('/admin/seats/' + deleteId + '/delete', {
 method: 'POST',
 headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
 })
 .then(function (r) { return r.json(); })
 .then(function (res) {
 deleteModal.classList.add('hidden');
 if (res.message && !res.message.toLowerCase().includes('cannot')) {
 toast(res.message, 'success');
 loadSeats();
 } else {
 toast(res.message || 'Failed', 'error');
 }
 })
 .catch(function () { toast('Failed to delete', 'error'); });
 });
 // Submit
 document.getElementById('seatForm').addEventListener('submit', function (e) {
 e.preventDefault();
 var id = document.getElementById('seatId').value;
 var payload = {
 airplane_id: document.getElementById('airplaneId').value,
 seat_number: document.getElementById('seatNumber').value.toUpperCase(),
 class: document.getElementById('seatClass').value,
 position: document.getElementById('position').value
 };
 var url = id ? '/admin/seats/' + id + '/update' : '/admin/seats/store';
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
 toast(id ? 'Seat updated' : 'Seat added', 'success');
 loadSeats();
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
 loadDropdowns();
 loadSeats();
});