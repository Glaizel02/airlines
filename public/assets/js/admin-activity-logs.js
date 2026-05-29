document.addEventListener('DOMContentLoaded', function () {
 var CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
 var allData = [];
 var filteredData = [];
 var currentPage = 1;
 var perPage = 10;
 var actionIcons = {
 CREATE: '<i class="ph ph-plus-circle text-xs"></i>',
 UPDATE: '<i class="ph ph-pencil-simple text-xs"></i>',
 DELETE: '<i class="ph ph-trash text-xs"></i>',
 LOGIN: '<i class="ph ph-sign-in text-xs"></i>',
 LOGOUT: '<i class="ph ph-sign-out text-xs"></i>'
 };
 function loadLogs() {
 fetch('/admin/activity-logs/data', { headers: { 'Accept': 'application/json' } })
 .then(function (r) { return r.json(); })
 .then(function (data) {
 allData = data.logs || [];
 buildModelFilter();
 filterData();
 })
 .catch(function () {
 document.getElementById('logsTable').innerHTML = '<tr><td colspan="8" class="px-6 py-12 text-center text-sm text-red-400">Failed to load</td></tr>';
 document.getElementById('logCards').innerHTML = '<p class="text-center text-sm text-red-400 py-8">Failed to load</p>';
 });
 }
 function buildModelFilter() {
 var models = [];
 allData.forEach(function (l) {
 if (l.model_type && models.indexOf(l.model_type) === -1) {
 models.push(l.model_type);
 }
 });
 models.sort();
 var sel = document.getElementById('modelFilter');
 sel.innerHTML = '<option value="">All Models</option>';
 models.forEach(function (m) {
 sel.innerHTML += '<option value="' + m + '">' + capitalize(m) + '</option>';
 });
 }
 function filterData() {
 var search = document.getElementById('searchInput').value.toLowerCase();
 var action = document.getElementById('actionFilter').value;
 var model = document.getElementById('modelFilter').value;
 filteredData = allData.filter(function (l) {
 var matchSearch = (l.user_name || '').toLowerCase().includes(search) || (l.ip_address || '').toLowerCase().includes(search) || (l.action || '').toLowerCase().includes(search);
 var matchAction = !action || l.action === action;
 var matchModel = !model || l.model_type === model;
 return matchSearch && matchAction && matchModel;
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
 document.getElementById('totalCount').textContent = filteredData.length + ' logs';
 document.getElementById('paginationInfo').textContent = 'Showing ' + (filteredData.length === 0 ? 0 : start + 1) + '–' + Math.min(end, filteredData.length) + ' of ' + filteredData.length;
 renderTable(pageData);
 renderCards(pageData);
 renderPagination(totalPages);
 }
 function capitalize(str) { if (!str) return '—'; return str.charAt(0).toUpperCase() + str.slice(1); }
 function formatDateTime(dt) {
 if (!dt) return '—';
 var d = new Date(dt);
 var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
 var h = d.getHours(); var m = d.getMinutes();
 var ampm = h >= 12 ? 'PM' : 'AM';
 h = h % 12; if (h === 0) h = 12;
 return months[d.getMonth()] + ' ' + d.getDate() + ', ' + d.getFullYear() + ' ' + h + ':' + (m < 10 ? '0' : '') + m + ' ' + ampm;
 }
 function formatJson(str) {
 if (!str) return '—';
 try {
 var obj = typeof str === 'string' ? JSON.parse(str) : str;
 return JSON.stringify(obj, null, 2);
 } catch (e) {
 return str;
 }
 }
 function renderTable(list) {
 var tbody = document.getElementById('logsTable');
 if (list.length === 0) {
 tbody.innerHTML = '<tr><td colspan="8" class="px-6 py-12 text-center text-sm text-slate-400">No logs found</td></tr>';
 return;
 }
 var html = '';
 list.forEach(function (l) {
 var actionClass = 'action-' + (l.action || '').toLowerCase();
 html += '<tr class="border-b border-slate-50 hover:bg-slate-50/50">';
 html += '<td class="px-5 py-3.5 text-xs font-semibold text-slate-500">#' + l.id + '</td>';
 html += '<td class="px-5 py-3.5 text-xs font-medium text-slate-800">' + (l.user_name || 'System') + '</td>';
 html += '<td class="px-5 py-3.5"><span class="' + actionClass + '">' + (actionIcons[l.action] || '') + ' ' + (l.action || '—') + '</span></td>';
 html += '<td class="px-5 py-3.5"><span class="model-badge">' + (l.model_type || '—') + '</span></td>';
 html += '<td class="px-5 py-3.5 text-xs text-slate-600">' + (l.model_id || '—') + '</td>';
 html += '<td class="px-5 py-3.5 text-xs font-mono text-slate-500">' + (l.ip_address || '—') + '</td>';
 html += '<td class="px-5 py-3.5 text-xs text-slate-500">' + formatDateTime(l.created_at) + '</td>';
 html += '<td class="px-5 py-3.5"><button class="view-btn" data-id="' + l.id + '"><i class="ph ph-eye text-sm"></i></button></td>';
 html += '</tr>';
 });
 tbody.innerHTML = html;
 bindActions();
 }
 function renderCards(list) {
 var container = document.getElementById('logCards');
 if (list.length === 0) {
 container.innerHTML = '<p class="text-center text-sm text-slate-400 py-8">No logs found</p>';
 return;
 }
 var html = '';
 list.forEach(function (l) {
 var actionClass = 'action-' + (l.action || '').toLowerCase();
 html += '<div class="mobile-card">';
 html += '<div class="flex items-center justify-between mb-2">';
 html += '<span class="' + actionClass + '">' + (actionIcons[l.action] || '') + ' ' + (l.action || '—') + '</span>';
 html += '<span class="model-badge">' + (l.model_type || '—') + '</span>';
 html += '</div>';
 html += '<div class="grid grid-cols-2 gap-2 mb-3">';
 html += '<div><p class="text-[10px] text-slate-400">User</p><p class="text-[11px] font-semibold text-slate-700">' + (l.user_name || 'System') + '</p></div>';
 html += '<div><p class="text-[10px] text-slate-400">Model ID</p><p class="text-[11px] font-medium text-slate-700">' + (l.model_id || '—') + '</p></div>';
 html += '<div><p class="text-[10px] text-slate-400">IP Address</p><p class="text-[11px] font-mono text-slate-500">' + (l.ip_address || '—') + '</p></div>';
 html += '<div><p class="text-[10px] text-slate-400">Date</p><p class="text-[11px] font-medium text-slate-700">' + formatDateTime(l.created_at) + '</p></div>';
 html += '</div>';
 html += '<div class="pt-3 border-t border-slate-100">';
 html += '<button class="view-btn w-full !rounded-lg !w-auto flex items-center justify-center gap-1 !h-auto py-2 px-3" data-id="' + l.id + '"><i class="ph ph-eye text-sm"></i> View Details</button>';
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
 document.querySelectorAll('.view-btn').forEach(function (btn) {
 btn.addEventListener('click', function () {
 viewLog(parseInt(this.getAttribute('data-id')));
 });
 });
 }
 // Filters
 document.getElementById('searchInput').addEventListener('input', filterData);
 document.getElementById('actionFilter').addEventListener('change', filterData);
 document.getElementById('modelFilter').addEventListener('change', filterData);
 // View Detail
 var detailModal = document.getElementById('detailModal');
 document.getElementById('closeDetail').addEventListener('click', function () { detailModal.classList.add('hidden'); });
 document.getElementById('detailOverlay').addEventListener('click', function () { detailModal.classList.add('hidden'); });
 function viewLog(id) {
 var l = allData.find(function (x) { return x.id === id; });
 if (!l) return;
 var actionClass = 'action-' + (l.action || '').toLowerCase();
 var html = '';
 html += '<div class="detail-row"><span class="detail-label">Log ID</span><span class="detail-value">#' + l.id + '</span></div>';
 html += '<div class="detail-row"><span class="detail-label">User</span><span class="detail-value">' + (l.user_name || 'System') + '</span></div>';
 html += '<div class="detail-row"><span class="detail-label">Action</span><span class="' + actionClass + '">' + (actionIcons[l.action] || '') + ' ' + (l.action || '—') + '</span></div>';
 html += '<div class="detail-row"><span class="detail-label">Model Type</span><span class="model-badge">' + (l.model_type || '—') + '</span></div>';
 html += '<div class="detail-row"><span class="detail-label">Model ID</span><span class="detail-value">' + (l.model_id || '—') + '</span></div>';
 html += '<div class="detail-row"><span class="detail-label">IP Address</span><span class="detail-value font-mono">' + (l.ip_address || '—') + '</span></div>';
 html += '<div class="detail-row"><span class="detail-label">Timestamp</span><span class="detail-value">' + formatDateTime(l.created_at) + '</span></div>';
 if (l.old_values) {
 html += '<div class="detail-section mt-4"><p class="detail-section-title">Old Values</p><div class="detail-json">' + formatJson(l.old_values) + '</div></div>';
 }
 if (l.new_values) {
 html += '<div class="detail-section"><p class="detail-section-title">New Values</p><div class="detail-json">' + formatJson(l.new_values) + '</div></div>';
 }
 document.getElementById('detailContent').innerHTML = html;
 detailModal.classList.remove('hidden');
 }
 // Clear Logs
 var clearModal = document.getElementById('clearModal');
 document.getElementById('clearBtn').addEventListener('click', function () {
 clearModal.classList.remove('hidden');
 });
 document.getElementById('cancelClear').addEventListener('click', function () { clearModal.classList.add('hidden'); });
 document.getElementById('clearOverlay').addEventListener('click', function () { clearModal.classList.add('hidden'); });
 document.getElementById('confirmClear').addEventListener('click', function () {
 fetch('/admin/activity-logs/clear', {
 method: 'POST',
 headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
 })
 .then(function (r) { return r.json(); })
 .then(function (res) {
 clearModal.classList.add('hidden');
 toast(res.message || 'Logs cleared', 'success');
 loadLogs();
 })
 .catch(function () { toast('Failed to clear', 'error'); });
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
 loadLogs();
});