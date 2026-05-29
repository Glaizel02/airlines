document.addEventListener('DOMContentLoaded', function () {
 var CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
 var allData = [];
 var filteredData = [];
 var deleteId = null;
 var currentPage = 1;
 var perPage = 8;
 function loadBookings() {
 fetch('/admin/bookings/data', { headers: { 'Accept': 'application/json' } })
 .then(function (r) { return r.json(); })
 .then(function (data) {
 allData = data.bookings || [];
 filterData();
 })
 .catch(function () {
 document.getElementById('bookingsTable').innerHTML = '<tr><td colspan="9" class="px-6 py-12 text-center text-sm text-red-400">Failed to load</td></tr>';
 document.getElementById('bookingCards').innerHTML = '<p class="text-center text-sm text-red-400 py-8">Failed to load</p>';
 });
 }
 function filterData() {
 var search = document.getElementById('searchInput').value.toLowerCase();
 var status = document.getElementById('statusFilter').value;
 var seatClass = document.getElementById('classFilter').value;
 filteredData = allData.filter(function (b) {
 var matchSearch = b.booking_reference.toLowerCase().includes(search) || b.passenger_name.toLowerCase().includes(search) || (b.flight_number || '').toLowerCase().includes(search);
 var matchStatus = !status || b.status === status;
 var matchClass = !seatClass || b.class === seatClass;
 return matchSearch && matchStatus && matchClass;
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
 document.getElementById('totalCount').textContent = filteredData.length + ' bookings';
 document.getElementById('paginationInfo').textContent = 'Showing ' + (filteredData.length === 0 ? 0 : start + 1) + '–' + Math.min(end, filteredData.length) + ' of ' + filteredData.length;
 renderTable(pageData);
 renderCards(pageData);
 renderPagination(totalPages);
 }
 function capitalize(str) { return str.charAt(0).toUpperCase() + str.slice(1); }
 function formatDate(dt) {
 if (!dt) return '—';
 var d = new Date(dt);
 var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
 return months[d.getMonth()] + ' ' + d.getDate() + ', ' + d.getFullYear();
 }
 function renderTable(list) {
 var tbody = document.getElementById('bookingsTable');
 if (list.length === 0) {
 tbody.innerHTML = '<tr><td colspan="9" class="px-6 py-12 text-center text-sm text-slate-400">No bookings found</td></tr>';
 return;
 }
 var html = '';
 list.forEach(function (b) {
 html += '<tr class="border-b border-slate-50 hover:bg-slate-50/50">';
 html += '<td class="px-5 py-3.5"><span class="ref-badge">' + b.booking_reference + '</span></td>';
 html += '<td class="px-5 py-3.5 text-sm font-medium text-slate-800">' + b.passenger_name + '</td>';
 html += '<td class="px-5 py-3.5 text-xs font-semibold text-slate-600">' + (b.flight_number || '—') + '</td>';
 html += '<td class="px-5 py-3.5"><span class="route-arrow"><span class="code">' + (b.origin_code || '?') + '</span><span class="arrow">→</span><span class="code">' + (b.dest_code || '?') + '</span></span></td>';
 html += '<td class="px-5 py-3.5 text-xs font-mono font-semibold text-slate-700">' + (b.seat_number || '—') + '</td>';
 html += '<td class="px-5 py-3.5"><span class="class-' + b.class + '">' + capitalize(b.class) + '</span></td>';
 html += '<td class="px-5 py-3.5 text-xs font-bold text-slate-800">₱' + Number(b.total_fare).toLocaleString() + '</td>';
 html += '<td class="px-5 py-3.5"><span class="status-' + b.status + '">' + capitalize(b.status) + '</span></td>';
 html += '<td class="px-5 py-3.5"><div class="flex items-center gap-1.5">';
 html += '<button class="action-btn view" data-id="' + b.id + '" title="View"><i class="ph ph-eye text-sm"></i></button>';
 html += '<button class="action-btn edit" data-id="' + b.id + '" title="Status"><i class="ph ph-pencil-simple text-sm"></i></button>';
 html += '<button class="action-btn delete" data-id="' + b.id + '" title="Delete"><i class="ph ph-trash text-sm"></i></button>';
 html += '</div></td>';
 html += '</tr>';
 });
 tbody.innerHTML = html;
 bindActions();
 }
 function renderCards(list) {
 var container = document.getElementById('bookingCards');
 if (list.length === 0) {
 container.innerHTML = '<p class="text-center text-sm text-slate-400 py-8">No bookings found</p>';
 return;
 }
 var html = '';
 list.forEach(function (b) {
 html += '<div class="mobile-card">';
 html += '<div class="flex items-center justify-between mb-3">';
 html += '<span class="ref-badge">' + b.booking_reference + '</span>';
 html += '<span class="status-' + b.status + '">' + capitalize(b.status) + '</span>';
 html += '</div>';
 html += '<p class="text-sm font-bold text-slate-800 mb-2">' + b.passenger_name + '</p>';
 html += '<div class="flex items-center justify-center gap-3 mb-3 py-2 bg-slate-50 rounded-lg">';
 html += '<span class="text-xs font-bold text-slate-800">' + (b.origin_code || '?') + '</span>';
 html += '<i class="ph ph-airplane-takeoff text-primary text-base"></i>';
 html += '<span class="text-xs font-bold text-slate-800">' + (b.dest_code || '?') + '</span>';
 html += '</div>';
 html += '<div class="grid grid-cols-3 gap-2 mb-3">';
 html += '<div><p class="text-[10px] text-slate-400">Flight</p><p class="text-[11px] font-semibold text-slate-700">' + (b.flight_number || '—') + '</p></div>';
 html += '<div><p class="text-[10px] text-slate-400">Seat</p><p class="text-[11px] font-semibold text-slate-700">' + (b.seat_number || '—') + '</p></div>';
 html += '<div><p class="text-[10px] text-slate-400">Class</p><p class="text-[11px] font-semibold text-slate-700">' + capitalize(b.class) + '</p></div>';
 html += '</div>';
 html += '<div class="flex items-center justify-between mb-3">';
 html += '<span class="text-[10px] text-slate-400">Total Fare</span>';
 html += '<span class="text-sm font-bold text-slate-800">₱' + Number(b.total_fare).toLocaleString() + '</span>';
 html += '</div>';
 html += '<div class="flex items-center gap-2 pt-3 border-t border-slate-100">';
 html += '<button class="action-btn view flex-1 !w-auto !rounded-lg" data-id="' + b.id + '"><i class="ph ph-eye text-sm"></i> View</button>';
 html += '<button class="action-btn edit flex-1 !w-auto !rounded-lg" data-id="' + b.id + '"><i class="ph ph-pencil-simple text-sm"></i> Status</button>';
 html += '<button class="action-btn delete flex-1 !w-auto !rounded-lg" data-id="' + b.id + '"><i class="ph ph-trash text-sm"></i> Delete</button>';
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
 document.querySelectorAll('.action-btn.view').forEach(function (btn) {
 btn.addEventListener('click', function () {
 viewBooking(parseInt(this.getAttribute('data-id')));
 });
 });
 document.querySelectorAll('.action-btn.edit').forEach(function (btn) {
 btn.addEventListener('click', function () {
 openStatusUpdate(parseInt(this.getAttribute('data-id')));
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
 document.getElementById('statusFilter').addEventListener('change', filterData);
 document.getElementById('classFilter').addEventListener('change', filterData);
 // View Detail
 var detailModal = document.getElementById('detailModal');
 document.getElementById('closeDetail').addEventListener('click', function () { detailModal.classList.add('hidden'); });
 document.getElementById('detailOverlay').addEventListener('click', function () { detailModal.classList.add('hidden'); });
 function viewBooking(id) {
 var b = allData.find(function (x) { return x.id === id; });
 if (!b) return;
 var html = '';
 html += '<div class="detail-row"><span class="detail-label">Booking Reference</span><span class="detail-value font-mono">' + b.booking_reference + '</span></div>';
 html += '<div class="detail-row"><span class="detail-label">Passenger Name</span><span class="detail-value">' + b.passenger_name + '</span></div>';
 html += '<div class="detail-row"><span class="detail-label">Passport Number</span><span class="detail-value">' + (b.passport_number || '—') + '</span></div>';
 html += '<div class="detail-row"><span class="detail-label">Flight</span><span class="detail-value">' + (b.flight_number || '—') + '</span></div>';
 html += '<div class="detail-row"><span class="detail-label">Route</span><span class="detail-value">' + (b.origin_code || '?') + ' → ' + (b.dest_code || '?') + '</span></div>';
 html += '<div class="detail-row"><span class="detail-label">Seat</span><span class="detail-value">' + (b.seat_number || '—') + '</span></div>';
 html += '<div class="detail-row"><span class="detail-label">Class</span><span class="class-' + b.class + '">' + capitalize(b.class) + '</span></div>';
 html += '<div class="detail-row"><span class="detail-label">Total Fare</span><span class="detail-value">₱' + Number(b.total_fare).toLocaleString() + '</span></div>';
 html += '<div class="detail-row"><span class="detail-label">Status</span><span class="status-' + b.status + '">' + capitalize(b.status) + '</span></div>';
 html += '<div class="detail-row"><span class="detail-label">Booked By</span><span class="detail-value">' + (b.user_name || '—') + '</span></div>';
 html += '<div class="detail-row"><span class="detail-label">Booked On</span><span class="detail-value">' + formatDate(b.created_at) + '</span></div>';
 document.getElementById('detailContent').innerHTML = html;
 detailModal.classList.remove('hidden');
 }
 // Status Update
 var statusModal = document.getElementById('statusModal');
 document.getElementById('closeStatus').addEventListener('click', function () { statusModal.classList.add('hidden'); });
 document.getElementById('statusOverlay').addEventListener('click', function () { statusModal.classList.add('hidden'); });
 document.getElementById('cancelStatus').addEventListener('click', function () { statusModal.classList.add('hidden'); });
 function openStatusUpdate(id) {
 var b = allData.find(function (x) { return x.id === id; });
 if (!b) return;
 document.getElementById('statusBookingId').value = b.id;
 document.getElementById('newStatus').value = b.status;
 statusModal.classList.remove('hidden');
 }
 document.getElementById('confirmStatus').addEventListener('click', function () {
 var id = document.getElementById('statusBookingId').value;
 var newStatus = document.getElementById('newStatus').value;
 fetch('/admin/bookings/' + id + '/status', {
 method: 'POST',
 headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
 body: JSON.stringify({ status: newStatus })
 })
 .then(function (r) { return r.json(); })
 .then(function (res) {
 statusModal.classList.add('hidden');
 toast(res.message || 'Status updated', 'success');
 loadBookings();
 })
 .catch(function () { toast('Failed to update', 'error'); });
 });
 // Delete
 var deleteModal = document.getElementById('deleteModal');
 function openDelete(id) {
 deleteId = id;
 deleteModal.classList.remove('hidden');
 }
 document.getElementById('cancelDelete').addEventListener('click', function () { deleteModal.classList.add('hidden'); });
 document.getElementById('deleteOverlay').addEventListener('click', function () { deleteModal.classList.add('hidden'); });
 document.getElementById('confirmDelete').addEventListener('click', function () {
 fetch('/admin/bookings/' + deleteId + '/delete', {
 method: 'POST',
 headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
 })
 .then(function (r) { return r.json(); })
 .then(function (res) {
 deleteModal.classList.add('hidden');
 toast(res.message || 'Deleted', 'success');
 loadBookings();
 })
 .catch(function () { toast('Failed to delete', 'error'); });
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
 loadBookings();
});