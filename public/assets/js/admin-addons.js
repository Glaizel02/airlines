document.addEventListener('DOMContentLoaded', function () {
 var CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
 var allData = [];
 var filteredData = [];
 var deleteId = null;
 var currentPage = 1;
 var perPage = 8;
 var typeIcons = {
 meal: '<i class="ph ph-fork-knife text-xs"></i>',
 baggage: '<i class="ph ph-suitcase text-xs"></i>',
 wifi: '<i class="ph ph-wifi-high text-xs"></i>',
 insurance: '<i class="ph ph-shield-check text-xs"></i>',
 priority_boarding: '<i class="ph ph-star text-xs"></i>'
 };
 var typeLabels = {
 meal: 'Meal',
 baggage: 'Baggage',
 wifi: 'WiFi',
 insurance: 'Insurance',
 priority_boarding: 'Priority Boarding'
 };
 function loadAddons() {
 fetch('/admin/addons/data', { headers: { 'Accept': 'application/json' } })
 .then(function (r) { return r.json(); })
 .then(function (data) {
 allData = data.addons || [];
 filterData();
 })
 .catch(function () {
 document.getElementById('addonsTable').innerHTML = '<tr><td colspan="6" class="px-6 py-12 text-center text-sm text-red-400">Failed to load</td></tr>';
 document.getElementById('addonCards').innerHTML = '<p class="text-center text-sm text-red-400 py-8">Failed to load</p>';
 });
 }
 function filterData() {
 var search = document.getElementById('searchInput').value.toLowerCase();
 var type = document.getElementById('typeFilter').value;
 var status = document.getElementById('statusFilter').value;
 filteredData = allData.filter(function (a) {
 var matchSearch = a.name.toLowerCase().includes(search) || (a.description || '').toLowerCase().includes(search);
 var matchType = !type || a.type === type;
 var matchStatus = status === '' || a.is_active == status;
 return matchSearch && matchType && matchStatus;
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
 document.getElementById('totalCount').textContent = filteredData.length + ' add-ons';
 document.getElementById('paginationInfo').textContent = 'Showing ' + (filteredData.length === 0 ? 0 : start + 1) + '–' + Math.min(end, filteredData.length) + ' of ' + filteredData.length;
 renderTable(pageData);
 renderCards(pageData);
 renderPagination(totalPages);
 }
 function renderTable(list) {
 var tbody = document.getElementById('addonsTable');
 if (list.length === 0) {
 tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-12 text-center text-sm text-slate-400">No add-ons found</td></tr>';
 return;
 }
 var html = '';
 list.forEach(function (a) {
 var statusClass = a.is_active == 1 ? 'status-active' : 'status-inactive';
 var statusLabel = a.is_active == 1 ? 'Active' : 'Inactive';
 html += '<tr class="border-b border-slate-50 hover:bg-slate-50/50">';
 html += '<td class="px-6 py-3.5 text-xs font-semibold text-slate-500">#' + a.id + '</td>';
 html += '<td class="px-6 py-3.5"><div><p class="text-sm font-semibold text-slate-800">' + a.name + '</p>' + (a.description ? '<p class="text-[11px] text-slate-400 mt-0.5 line-clamp-1">' + a.description + '</p>' : '') + '</div></td>';
 html += '<td class="px-6 py-3.5"><span class="type-' + a.type + '">' + (typeIcons[a.type] || '') + ' ' + (typeLabels[a.type] || a.type) + '</span></td>';
 html += '<td class="px-6 py-3.5 text-sm font-bold text-slate-800">₱' + Number(a.price).toLocaleString() + '</td>';
 html += '<td class="px-6 py-3.5"><span class="' + statusClass + '">' + statusLabel + '</span></td>';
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
 var container = document.getElementById('addonCards');
 if (list.length === 0) {
 container.innerHTML = '<p class="text-center text-sm text-slate-400 py-8">No add-ons found</p>';
 return;
 }
 var html = '';
 list.forEach(function (a) {
 var statusClass = a.is_active == 1 ? 'status-active' : 'status-inactive';
 var statusLabel = a.is_active == 1 ? 'Active' : 'Inactive';
 html += '<div class="mobile-card">';
 html += '<div class="flex items-center justify-between mb-2">';
 html += '<span class="type-' + a.type + '">' + (typeIcons[a.type] || '') + ' ' + (typeLabels[a.type] || a.type) + '</span>';
 html += '<span class="' + statusClass + '">' + statusLabel + '</span>';
 html += '</div>';
 html += '<p class="text-sm font-bold text-slate-800 mb-1">' + a.name + '</p>';
 if (a.description) html += '<p class="text-[11px] text-slate-400 mb-3 line-clamp-2">' + a.description + '</p>';
 html += '<div class="flex items-center justify-between mb-3">';
 html += '<span class="text-[10px] text-slate-400">Price</span>';
 html += '<span class="text-sm font-bold text-slate-800">₱' + Number(a.price).toLocaleString() + '</span>';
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
 editAddon(parseInt(this.getAttribute('data-id')));
 });
 });
 document.querySelectorAll('.action-btn.delete').forEach(function (btn) {
 btn.addEventListener('click', function () {
 openDelete(parseInt(this.getAttribute('data-id')));
 });
 });
 }
 // Search & Filters
 document.getElementById('searchInput').addEventListener('input', filterData);
 document.getElementById('typeFilter').addEventListener('change', filterData);
 document.getElementById('statusFilter').addEventListener('change', filterData);
 // Modal
 var modal = document.getElementById('addonModal');
 document.getElementById('addBtn').addEventListener('click', function () {
 document.getElementById('modalTitle').textContent = 'Add Add-on';
 document.getElementById('addonForm').reset();
 document.getElementById('addonId').value = '';
 modal.classList.remove('hidden');
 });
 document.getElementById('closeModal').addEventListener('click', function () { modal.classList.add('hidden'); });
 document.getElementById('cancelBtn').addEventListener('click', function () { modal.classList.add('hidden'); });
 document.getElementById('modalOverlay').addEventListener('click', function () { modal.classList.add('hidden'); });
 // Edit
 function editAddon(id) {
 var addon = allData.find(function (a) { return a.id === id; });
 if (!addon) return;
 document.getElementById('modalTitle').textContent = 'Edit Add-on';
 document.getElementById('addonId').value = addon.id;
 document.getElementById('name').value = addon.name;
 document.getElementById('description').value = addon.description || '';
 document.getElementById('type').value = addon.type;
 document.getElementById('price').value = addon.price;
 document.getElementById('isActive').value = addon.is_active;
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
 fetch('/admin/addons/' + deleteId + '/delete', {
 method: 'POST',
 headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
 })
 .then(function (r) { return r.json(); })
 .then(function (res) {
 deleteModal.classList.add('hidden');
 if (res.message && !res.message.toLowerCase().includes('cannot')) {
 toast(res.message, 'success');
 loadAddons();
 } else {
 toast(res.message || 'Failed', 'error');
 }
 })
 .catch(function () { toast('Failed to delete', 'error'); });
 });
 // Submit
 document.getElementById('addonForm').addEventListener('submit', function (e) {
 e.preventDefault();
 var id = document.getElementById('addonId').value;
 var payload = {
 name: document.getElementById('name').value,
 description: document.getElementById('description').value,
 type: document.getElementById('type').value,
 price: document.getElementById('price').value,
 is_active: document.getElementById('isActive').value
 };
 var url = id ? '/admin/addons/' + id + '/update' : '/admin/addons/store';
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
 toast(id ? 'Add-on updated' : 'Add-on added', 'success');
 loadAddons();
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
 loadAddons();
});