document.addEventListener('DOMContentLoaded', function () {
 var CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
 var allData = [];
 var filteredData = [];
 var deleteId = null;
 var currentPage = 1;
 var perPage = 8;

 function loadAirplanes() {
 fetch('/admin/airplanes/data', { headers: { 'Accept': 'application/json' } })
 .then(function (r) { return r.json(); })
 .then(function (data) {
 allData = data.airplanes || [];
 filterData();
 })
 .catch(function () {
 document.getElementById('airplanesTable').innerHTML = '<tr><td colspan="7" class="px-6 py-12 text-center text-sm text-red-400">Failed to load data</td></tr>';
 document.getElementById('airplaneCards').innerHTML = '<p class="text-center text-sm text-red-400 py-8">Failed to load</p>';
 });
 }

 function filterData() {
 var search = document.getElementById('searchInput').value.toLowerCase();
 var status = document.getElementById('statusFilter').value;
 filteredData = allData.filter(function (a) {
 var matchSearch = a.registration_number.toLowerCase().includes(search) || (a.model || '').toLowerCase().includes(search) || (a.manufacturer || '').toLowerCase().includes(search);
 var matchStatus = !status || a.status === status;
 return matchSearch && matchStatus;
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

 document.getElementById('totalCount').textContent = filteredData.length + ' airplanes';
 document.getElementById('paginationInfo').textContent = 'Showing ' + (filteredData.length === 0 ? 0 : start + 1) + '–' + Math.min(end, filteredData.length) + ' of ' + filteredData.length;

 renderTable(pageData);
 renderCards(pageData);
 renderPagination(totalPages);
 }

 function renderTable(list) {
 var tbody = document.getElementById('airplanesTable');
 if (list.length === 0) {
 tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-12 text-center text-sm text-slate-400">No airplanes found</td></tr>';
 return;
 }
 var html = '';
 list.forEach(function (a) {
 var statusClass = 'status-' + a.status;
 html += '<tr class="border-b border-slate-50 hover:bg-slate-50/50">';
 html += '<td class="px-6 py-3.5 text-xs font-semibold text-slate-500">#' + a.id + '</td>';
 html += '<td class="px-6 py-3.5 text-sm font-semibold text-slate-800">' + a.registration_number + '</td>';
 html += '<td class="px-6 py-3.5 text-xs text-slate-600">' + (a.model || '—') + '</td>';
 html += '<td class="px-6 py-3.5 text-xs text-slate-600">' + (a.manufacturer || '—') + '</td>';
 html += '<td class="px-6 py-3.5 text-xs text-slate-600">' + a.total_seats + '</td>';
 html += '<td class="px-6 py-3.5"><span class="' + statusClass + '">' + a.status + '</span></td>';
 html += '<td class="px-6 py-3.5"><div class="flex items-center gap-2">';
 html += '<button class="action-btn edit" data-id="' + a.id + '"><i class="ph ph-pencil-simple text-sm"></i></button>';
 html += '<button class="action-btn delete" data-id="' + a.id + '"><i class="ph ph-trash text-sm"></i></button>';
 html += '</div></td>';
 html += '</tr>';
 });
 tbody.innerHTML = html;
 bindActions();
 }

 function renderCards(list) {
 var container = document.getElementById('airplaneCards');
 if (list.length === 0) {
 container.innerHTML = '<p class="text-center text-sm text-slate-400 py-8">No airplanes found</p>';
 return;
 }
 var html = '';
 list.forEach(function (a) {
 var statusClass = 'status-' + a.status;
 html += '<div class="mobile-card">';
 html += '<div class="flex items-center justify-between mb-3">';
 html += '<span class="text-sm font-bold text-slate-800">' + a.registration_number + '</span>';
 html += '<span class="' + statusClass + '">' + a.status + '</span>';
 html += '</div>';
 html += '<div class="grid grid-cols-2 gap-2 mb-3">';
 html += '<div><p class="text-[10px] text-slate-400">Model</p><p class="text-xs font-medium text-slate-700">' + (a.model || '—') + '</p></div>';
 html += '<div><p class="text-[10px] text-slate-400">Manufacturer</p><p class="text-xs font-medium text-slate-700">' + (a.manufacturer || '—') + '</p></div>';
 html += '<div><p class="text-[10px] text-slate-400">Total Seats</p><p class="text-xs font-medium text-slate-700">' + a.total_seats + '</p></div>';
 html += '</div>';
 html += '<div class="flex items-center gap-2 pt-3 border-t border-slate-100">';
 html += '<button class="action-btn edit flex-1 !w-auto !rounded-lg" data-id="' + a.id + '"><i class="ph ph-pencil-simple text-sm"></i> Edit</button>';
 html += '<button class="action-btn delete flex-1 !w-auto !rounded-lg" data-id="' + a.id + '"><i class="ph ph-trash text-sm"></i> Delete</button>';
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

 // Pagination controls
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
 editAirplane(parseInt(this.getAttribute('data-id')));
 });
 });
 document.querySelectorAll('.action-btn.delete').forEach(function (btn) {
 btn.addEventListener('click', function () {
 openDelete(parseInt(this.getAttribute('data-id')));
 });
 });
 }

 // Search & Filter
 document.getElementById('searchInput').addEventListener('input', filterData);
 document.getElementById('statusFilter').addEventListener('change', filterData);

 // Modal
 var modal = document.getElementById('airplaneModal');
 document.getElementById('addBtn').addEventListener('click', function () {
 document.getElementById('modalTitle').textContent = 'Add Airplane';
 document.getElementById('airplaneForm').reset();
 document.getElementById('airplaneId').value = '';
 modal.classList.remove('hidden');
 });
 document.getElementById('closeModal').addEventListener('click', function () { modal.classList.add('hidden'); });
 document.getElementById('cancelBtn').addEventListener('click', function () { modal.classList.add('hidden'); });
 document.getElementById('modalOverlay').addEventListener('click', function () { modal.classList.add('hidden'); });

 // Edit
 function editAirplane(id) {
 var airplane = allData.find(function (a) { return a.id === id; });
 if (!airplane) return;
 document.getElementById('modalTitle').textContent = 'Edit Airplane';
 document.getElementById('airplaneId').value = airplane.id;
 document.getElementById('registrationNumber').value = airplane.registration_number;
 document.getElementById('model').value = airplane.model || '';
 document.getElementById('manufacturer').value = airplane.manufacturer || '';
 document.getElementById('totalSeats').value = airplane.total_seats;
 document.getElementById('status').value = airplane.status;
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
 fetch('/admin/airplanes/' + deleteId + '/delete', {
 method: 'POST',
 headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
 })
 .then(function (r) { return r.json(); })
 .then(function (res) {
 deleteModal.classList.add('hidden');
 if (res.message && !res.message.toLowerCase().includes('cannot')) {
 toast(res.message, 'success');
 loadAirplanes();
 } else {
 toast(res.message || 'Failed to delete', 'error');
 }
 })
 .catch(function () { toast('Failed to delete', 'error'); });
 });

 // Submit form
 document.getElementById('airplaneForm').addEventListener('submit', function (e) {
 e.preventDefault();
 var id = document.getElementById('airplaneId').value;
 var payload = {
 registration_number: document.getElementById('registrationNumber').value,
 model: document.getElementById('model').value,
 manufacturer: document.getElementById('manufacturer').value,
 total_seats: document.getElementById('totalSeats').value,
 status: document.getElementById('status').value
 };
 var url = id ? '/admin/airplanes/' + id + '/update' : '/admin/airplanes/store';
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
 toast(id ? 'Airplane updated' : 'Airplane added', 'success');
 loadAirplanes();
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
 loadAirplanes();
});