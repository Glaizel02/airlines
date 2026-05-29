document.addEventListener('DOMContentLoaded', function () {
 var CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
 var allData = [];
 var filteredData = [];
 var deleteId = null;
 var currentPage = 1;
 var perPage = 8;
 function loadAirports() {
 fetch('/admin/airports/data', { headers: { 'Accept': 'application/json' } })
 .then(function (r) { return r.json(); })
 .then(function (data) {
 allData = data.airports || [];
 buildCountryFilter();
 filterData();
 })
 .catch(function () {
 document.getElementById('airportsTable').innerHTML = '<tr><td colspan="7" class="px-6 py-12 text-center text-sm text-red-400">Failed to load data</td></tr>';
 document.getElementById('airportCards').innerHTML = '<p class="text-center text-sm text-red-400 py-8">Failed to load</p>';
 });
 }
 function buildCountryFilter() {
 var countries = [];
 allData.forEach(function (a) {
 if (a.country && countries.indexOf(a.country) === -1) {
 countries.push(a.country);
 }
 });
 countries.sort();
 var select = document.getElementById('countryFilter');
 select.innerHTML = '<option value="">All Countries</option>';
 countries.forEach(function (c) {
 select.innerHTML += '<option value="' + c + '">' + c + '</option>';
 });
 }
 function filterData() {
 var search = document.getElementById('searchInput').value.toLowerCase();
 var country = document.getElementById('countryFilter').value;
 filteredData = allData.filter(function (a) {
 var matchSearch = a.iata_code.toLowerCase().includes(search) || a.name.toLowerCase().includes(search) || (a.city || '').toLowerCase().includes(search) || (a.country || '').toLowerCase().includes(search);
 var matchCountry = !country || a.country === country;
 return matchSearch && matchCountry;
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
 document.getElementById('totalCount').textContent = filteredData.length + ' airports';
 document.getElementById('paginationInfo').textContent = 'Showing ' + (filteredData.length === 0 ? 0 : start + 1) + '–' + Math.min(end, filteredData.length) + ' of ' + filteredData.length;
 renderTable(pageData, start);
 renderCards(pageData, start);
 renderPagination(totalPages);
 }
 function renderTable(list, start) {
 var tbody = document.getElementById('airportsTable');
 if (list.length === 0) {
 tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-12 text-center text-sm text-slate-400">No airports found</td></tr>';
 return;
 }
 var html = '';
 list.forEach(function (a, idx) {
 html += '<tr class="border-b border-slate-50 hover:bg-slate-50/50">';
 html += '<td class="px-6 py-3.5 text-xs font-semibold text-slate-500">#' + (start + idx + 1) + '</td>';
 html += '<td class="px-6 py-3.5"><span class="iata-badge">' + a.iata_code + '</span></td>';
 html += '<td class="px-6 py-3.5 text-sm font-semibold text-slate-800">' + a.name + '</td>';
 html += '<td class="px-6 py-3.5 text-xs text-slate-600">' + (a.city || '—') + '</td>';
 html += '<td class="px-6 py-3.5 text-xs text-slate-600">' + (a.country || '—') + '</td>';
 html += '<td class="px-6 py-3.5 text-xs text-slate-500">' + (a.timezone || '—') + '</td>';
 html += '<td class="px-6 py-3.5"><div class="flex items-center gap-2">';
 html += '<button class="action-btn edit" data-id="' + a.id + '"><i class="ph ph-pencil-simple text-sm"></i></button>';
 html += '<button class="action-btn delete" data-id="' + a.id + '"><i class="ph ph-trash text-sm"></i></button>';
 html += '</div></td>';
 html += '</tr>';
 });
 tbody.innerHTML = html;
 bindActions();
 }
 function renderCards(list, start) {
 var container = document.getElementById('airportCards');
 if (list.length === 0) {
 container.innerHTML = '<p class="text-center text-sm text-slate-400 py-8">No airports found</p>';
 return;
 }
 var html = '';
 list.forEach(function (a, idx) {
 html += '<div class="mobile-card">';
 html += '<div class="flex items-center justify-between mb-3">';
 html += '<div class="flex items-center gap-2">';
 html += '<span class="iata-badge">' + a.iata_code + '</span>';
 html += '<span class="text-sm font-bold text-slate-800">' + a.name + '</span>';
 html += '</div>';
 html += '</div>';
 html += '<div class="grid grid-cols-2 gap-2 mb-3">';
 html += '<div><p class="text-[10px] text-slate-400">City</p><p class="text-xs font-medium text-slate-700">' + (a.city || '—') + '</p></div>';
 html += '<div><p class="text-[10px] text-slate-400">Country</p><p class="text-xs font-medium text-slate-700">' + (a.country || '—') + '</p></div>';
 html += '<div><p class="text-[10px] text-slate-400">Timezone</p><p class="text-xs font-medium text-slate-700">' + (a.timezone || '—') + '</p></div>';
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
 editAirport(parseInt(this.getAttribute('data-id')));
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
 document.getElementById('countryFilter').addEventListener('change', filterData);
 // Modal
 var modal = document.getElementById('airportModal');
 document.getElementById('addBtn').addEventListener('click', function () {
 document.getElementById('modalTitle').textContent = 'Add Airport';
 document.getElementById('airportForm').reset();
 document.getElementById('airportId').value = '';
 modal.classList.remove('hidden');
 });
 document.getElementById('closeModal').addEventListener('click', function () { modal.classList.add('hidden'); });
 document.getElementById('cancelBtn').addEventListener('click', function () { modal.classList.add('hidden'); });
 document.getElementById('modalOverlay').addEventListener('click', function () { modal.classList.add('hidden'); });
 // Edit
 function editAirport(id) {
 var airport = allData.find(function (a) { return a.id === id; });
 if (!airport) return;
 document.getElementById('modalTitle').textContent = 'Edit Airport';
 document.getElementById('airportId').value = airport.id;
 document.getElementById('iataCode').value = airport.iata_code;
 document.getElementById('name').value = airport.name;
 document.getElementById('city').value = airport.city || '';
 document.getElementById('country').value = airport.country || '';
 document.getElementById('timezone').value = airport.timezone || '';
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
 fetch('/admin/airports/' + deleteId + '/delete', {
 method: 'POST',
 headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
 })
 .then(function (r) { return r.json(); })
 .then(function (res) {
 deleteModal.classList.add('hidden');
 if (res.message && !res.message.toLowerCase().includes('cannot')) {
 toast(res.message, 'success');
 loadAirports();
 } else {
 toast(res.message || 'Failed to delete', 'error');
 }
 })
 .catch(function () { toast('Failed to delete', 'error'); });
 });
 // Submit form
 document.getElementById('airportForm').addEventListener('submit', function (e) {
 e.preventDefault();
 var id = document.getElementById('airportId').value;
 var iataCode = document.getElementById('iataCode').value.trim();
 var name = document.getElementById('name').value.trim();
 var city = document.getElementById('city').value.trim();
 var country = document.getElementById('country').value.trim();
 var timezone = document.getElementById('timezone').value.trim();
 if (!iataCode || !name) {
 toast('IATA code and name are required.', 'error');
 return;
 }
 var payload = {
 iata_code: iataCode.toUpperCase(),
 name: name,
 city: city,
 country: country,
 timezone: timezone
 };
 var url = id ? '/admin/airports/' + id + '/update' : '/admin/airports/store';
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
 toast(id ? 'Airport updated' : 'Airport added', 'success');
 loadAirports();
 } else {
 r.json().then(function (err) { toast(err.message || 'Failed to save', 'error'); });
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
 loadAirports();
});