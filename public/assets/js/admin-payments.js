document.addEventListener('DOMContentLoaded', function () {
 var CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
 var allData = [];
 var filteredData = [];
 var currentPage = 1;
 var perPage = 8;
 var methodLabels = { cash: 'Cash', card: 'Card', gcash: 'GCash', paypal: 'PayPal' };
 var methodIcons = { cash: '<i class="ph ph-money text-xs"></i>', card: '<i class="ph ph-credit-card text-xs"></i>', gcash: '<i class="ph ph-device-mobile text-xs"></i>', paypal: '<i class="ph ph-paypal-logo text-xs"></i>' };
 function loadPayments() {
 fetch('/admin/payments/data', { headers: { 'Accept': 'application/json' } })
 .then(function (r) { return r.json(); })
 .then(function (data) {
 allData = data.payments || [];
 updateSummary();
 filterData();
 })
 .catch(function () {
 document.getElementById('paymentsTable').innerHTML = '<tr><td colspan="10" class="px-6 py-12 text-center text-sm text-red-400">Failed to load</td></tr>';
 document.getElementById('paymentCards').innerHTML = '<p class="text-center text-sm text-red-400 py-8">Failed to load</p>';
 });
 }
 function updateSummary() {
 var totalRev = 0, totalP = 0, totalPen = 0, totalRef = 0;
 allData.forEach(function (p) {
 var amt = Number(p.final_amount);
 totalRev += amt;
 if (p.status === 'paid') totalP += amt;
 if (p.status === 'pending') totalPen += amt;
 if (p.status === 'refunded') totalRef += amt;
 });
 document.getElementById('totalRevenue').textContent = '₱' + totalRev.toLocaleString();
 document.getElementById('totalPaid').textContent = '₱' + totalP.toLocaleString();
 document.getElementById('totalPending').textContent = '₱' + totalPen.toLocaleString();
 document.getElementById('totalRefunded').textContent = '₱' + totalRef.toLocaleString();
 }
 function filterData() {
 var search = document.getElementById('searchInput').value.toLowerCase();
 var status = document.getElementById('statusFilter').value;
 var method = document.getElementById('methodFilter').value;
 filteredData = allData.filter(function (p) {
 var matchSearch = (p.transaction_id || '').toLowerCase().includes(search) || (p.booking_reference || '').toLowerCase().includes(search) || (p.passenger_name || '').toLowerCase().includes(search);
 var matchStatus = !status || p.status === status;
 var matchMethod = !method || p.payment_method === method;
 return matchSearch && matchStatus && matchMethod;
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
 document.getElementById('totalCount').textContent = filteredData.length + ' payments';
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
 var h = d.getHours(); var m = d.getMinutes();
 var ampm = h >= 12 ? 'PM' : 'AM';
 h = h % 12; if (h === 0) h = 12;
 return months[d.getMonth()] + ' ' + d.getDate() + ', ' + d.getFullYear() + ' ' + h + ':' + (m < 10 ? '0' : '') + m + ' ' + ampm;
 }
 function renderTable(list) {
 var tbody = document.getElementById('paymentsTable');
 if (list.length === 0) {
 tbody.innerHTML = '<tr><td colspan="10" class="px-6 py-12 text-center text-sm text-slate-400">No payments found</td></tr>';
 return;
 }
 var html = '';
 list.forEach(function (p) {
 html += '<tr class="border-b border-slate-50 hover:bg-slate-50/50">';
 html += '<td class="px-5 py-3.5 text-xs font-semibold text-slate-500">#' + p.id + '</td>';
 html += '<td class="px-5 py-3.5"><span class="ref-badge">' + (p.booking_reference || '—') + '</span></td>';
 html += '<td class="px-5 py-3.5 text-xs font-medium text-slate-800">' + (p.passenger_name || '—') + '</td>';
 html += '<td class="px-5 py-3.5 text-xs text-slate-600">₱' + Number(p.amount).toLocaleString() + '</td>';
 html += '<td class="px-5 py-3.5 text-xs text-slate-500">' + (Number(p.discount) > 0 ? '₱' + Number(p.discount).toLocaleString() : '—') + '</td>';
 html += '<td class="px-5 py-3.5 text-xs font-bold text-slate-800">₱' + Number(p.final_amount).toLocaleString() + '</td>';
 html += '<td class="px-5 py-3.5"><span class="method-' + p.payment_method + '">' + (methodIcons[p.payment_method] || '') + ' ' + (methodLabels[p.payment_method] || p.payment_method) + '</span></td>';
 html += '<td class="px-5 py-3.5"><span class="status-' + p.status + '">' + capitalize(p.status) + '</span></td>';
 html += '<td class="px-5 py-3.5 text-xs text-slate-500">' + formatDate(p.paid_at) + '</td>';
 html += '<td class="px-5 py-3.5"><div class="flex items-center gap-1.5">';
 html += '<button class="action-btn view" data-id="' + p.id + '" title="View"><i class="ph ph-eye text-sm"></i></button>';
 html += '<button class="action-btn edit" data-id="' + p.id + '" title="Update Status"><i class="ph ph-pencil-simple text-sm"></i></button>';
 html += '</div></td>';
 html += '</tr>';
 });
 tbody.innerHTML = html;
 bindActions();
 }
 function renderCards(list) {
 var container = document.getElementById('paymentCards');
 if (list.length === 0) {
 container.innerHTML = '<p class="text-center text-sm text-slate-400 py-8">No payments found</p>';
 return;
 }
 var html = '';
 list.forEach(function (p) {
 html += '<div class="mobile-card">';
 html += '<div class="flex items-center justify-between mb-2">';
 html += '<span class="ref-badge">' + (p.booking_reference || '—') + '</span>';
 html += '<span class="status-' + p.status + '">' + capitalize(p.status) + '</span>';
 html += '</div>';
 html += '<p class="text-sm font-bold text-slate-800 mb-2">' + (p.passenger_name || '—') + '</p>';
 html += '<div class="grid grid-cols-2 gap-2 mb-3">';
 html += '<div><p class="text-[10px] text-slate-400">Amount</p><p class="text-[11px] font-medium text-slate-700">₱' + Number(p.amount).toLocaleString() + '</p></div>';
 html += '<div><p class="text-[10px] text-slate-400">Discount</p><p class="text-[11px] font-medium text-slate-700">' + (Number(p.discount) > 0 ? '₱' + Number(p.discount).toLocaleString() : '—') + '</p></div>';
 html += '<div><p class="text-[10px] text-slate-400">Final Amount</p><p class="text-[11px] font-bold text-slate-800">₱' + Number(p.final_amount).toLocaleString() + '</p></div>';
 html += '<div><p class="text-[10px] text-slate-400">Method</p><p class="text-[11px] font-medium text-slate-700">' + (methodLabels[p.payment_method] || p.payment_method) + '</p></div>';
 html += '</div>';
 html += '<div class="flex items-center gap-2 pt-3 border-t border-slate-100">';
 html += '<button class="action-btn view flex-1 !w-auto !rounded-lg" data-id="' + p.id + '"><i class="ph ph-eye text-sm"></i> View</button>';
 html += '<button class="action-btn edit flex-1 !w-auto !rounded-lg" data-id="' + p.id + '"><i class="ph ph-pencil-simple text-sm"></i> Status</button>';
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
 viewPayment(parseInt(this.getAttribute('data-id')));
 });
 });
 document.querySelectorAll('.action-btn.edit').forEach(function (btn) {
 btn.addEventListener('click', function () {
 openStatusUpdate(parseInt(this.getAttribute('data-id')));
 });
 });
 }
 // Filters
 document.getElementById('searchInput').addEventListener('input', filterData);
 document.getElementById('statusFilter').addEventListener('change', filterData);
 document.getElementById('methodFilter').addEventListener('change', filterData);
 // View Detail
 var detailModal = document.getElementById('detailModal');
 document.getElementById('closeDetail').addEventListener('click', function () { detailModal.classList.add('hidden'); });
 document.getElementById('detailOverlay').addEventListener('click', function () { detailModal.classList.add('hidden'); });
 function viewPayment(id) {
 var p = allData.find(function (x) { return x.id === id; });
 if (!p) return;
 var html = '';
 html += '<div class="detail-row"><span class="detail-label">Payment ID</span><span class="detail-value">#' + p.id + '</span></div>';
 html += '<div class="detail-row"><span class="detail-label">Booking Reference</span><span class="detail-value font-mono">' + (p.booking_reference || '—') + '</span></div>';
 html += '<div class="detail-row"><span class="detail-label">Passenger</span><span class="detail-value">' + (p.passenger_name || '—') + '</span></div>';
 html += '<div class="detail-row"><span class="detail-label">Amount</span><span class="detail-value">₱' + Number(p.amount).toLocaleString() + '</span></div>';
 html += '<div class="detail-row"><span class="detail-label">Discount</span><span class="detail-value">' + (Number(p.discount) > 0 ? '₱' + Number(p.discount).toLocaleString() : '—') + '</span></div>';
 html += '<div class="detail-row"><span class="detail-label">Final Amount</span><span class="detail-value">₱' + Number(p.final_amount).toLocaleString() + '</span></div>';
 html += '<div class="detail-row"><span class="detail-label">Method</span><span class="method-' + p.payment_method + '">' + (methodIcons[p.payment_method] || '') + ' ' + (methodLabels[p.payment_method] || p.payment_method) + '</span></div>';
 html += '<div class="detail-row"><span class="detail-label">Status</span><span class="status-' + p.status + '">' + capitalize(p.status) + '</span></div>';
 html += '<div class="detail-row"><span class="detail-label">Transaction ID</span><span class="detail-value font-mono">' + (p.transaction_id || '—') + '</span></div>';
 html += '<div class="detail-row"><span class="detail-label">Paid At</span><span class="detail-value">' + formatDate(p.paid_at) + '</span></div>';
 html += '<div class="detail-row"><span class="detail-label">Created At</span><span class="detail-value">' + formatDate(p.created_at) + '</span></div>';
 document.getElementById('detailContent').innerHTML = html;
 detailModal.classList.remove('hidden');
 }
 // Status Update
 var statusModal = document.getElementById('statusModal');
 document.getElementById('closeStatus').addEventListener('click', function () { statusModal.classList.add('hidden'); });
 document.getElementById('statusOverlay').addEventListener('click', function () { statusModal.classList.add('hidden'); });
 document.getElementById('cancelStatus').addEventListener('click', function () { statusModal.classList.add('hidden'); });
 function openStatusUpdate(id) {
 var p = allData.find(function (x) { return x.id === id; });
 if (!p) return;
 document.getElementById('statusPaymentId').value = p.id;
 document.getElementById('newStatus').value = p.status;
 document.getElementById('transactionId').value = p.transaction_id || '';
 statusModal.classList.remove('hidden');
 }
 document.getElementById('confirmStatus').addEventListener('click', function () {
 var id = document.getElementById('statusPaymentId').value;
 var payload = {
 status: document.getElementById('newStatus').value,
 transaction_id: document.getElementById('transactionId').value
 };
 fetch('/admin/payments/' + id + '/status', {
 method: 'POST',
 headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
 body: JSON.stringify(payload)
 })
 .then(function (r) { return r.json(); })
 .then(function (res) {
 statusModal.classList.add('hidden');
 toast(res.message || 'Updated', 'success');
 loadPayments();
 })
 .catch(function () { toast('Failed to update', 'error'); });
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
 loadPayments();
});

// =====================================================
// ADD-ON REQUESTS TAB
// =====================================================
var allAddonRequests = [];
// Tab switching
document.querySelectorAll('.pay-tab').forEach(function(tab) {
 tab.addEventListener('click', function() {
 document.querySelectorAll('.pay-tab').forEach(function(t) { t.classList.remove('active'); });
 this.classList.add('active');
 var target = this.getAttribute('data-tab');
 document.getElementById('paymentsTab').classList.toggle('hidden', target !== 'payments');
 document.getElementById('addonsTab').classList.toggle('hidden', target !== 'addons');
 if (target === 'addons') loadAddonRequests();
 });
});
function loadAddonRequests() {
 var xhr = new XMLHttpRequest();
 xhr.open('GET', '/admin/payments/addon-requests', true);
 xhr.setRequestHeader('Accept', 'application/json');
 xhr.onreadystatechange = function() {
 if (xhr.readyState === 4 && xhr.status === 200) {
 allAddonRequests = JSON.parse(xhr.responseText).addon_requests || [];
 renderAddonTable();
 updateAddonSummary();
 }
 };
 xhr.send();
}
function updateAddonSummary() {
 var pending = 0, confirmed = 0, revenue = 0;
 for (var i = 0; i < allAddonRequests.length; i++) {
 var r = allAddonRequests[i];
 if (r.status === 'pending') pending++;
 if (r.status === 'confirmed') { confirmed++; revenue += r.price_at_booking * r.quantity; }
 }
 document.getElementById('addonPendingCount').textContent = pending;
 document.getElementById('addonConfirmedCount').textContent = confirmed;
 document.getElementById('addonRevenue').textContent = '₱' + Number(revenue).toLocaleString();
 document.getElementById('pendingBadge').textContent = pending > 0 ? pending : '';
}
function renderAddonTable() {
 var filter = document.getElementById('addonStatusFilter').value;
 var list = filter === 'all' ? allAddonRequests : allAddonRequests.filter(function(r) { return r.status === filter; });
 document.getElementById('addonTotalCount').textContent = list.length + ' request' + (list.length !== 1 ? 's' : '');
 // Desktop table
 var tbody = document.getElementById('addonTable');
 // Mobile cards
 var cards = document.getElementById('addonCards');
 if (!list.length) {
 tbody.innerHTML = '<tr><td colspan="11" class="px-6 py-12 text-center text-sm text-slate-400">No add-on requests found.</td></tr>';
 cards.innerHTML = '<p class="text-center text-sm text-slate-400 py-8">No requests.</p>';
 return;
 }
 var thtml = '';
 var chtml = '';
 for (var i = 0; i < list.length; i++) {
 var r = list[i];
 var total = r.price_at_booking * r.quantity;
 var statusCls = r.status === 'pending' ? 'bg-amber-50 text-amber-700' : (r.status === 'confirmed' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700');
 var typeLbl = (r.addon_type || 'other').replace('_', ' ');
 var dateStr = r.created_at ? new Date(r.created_at).toLocaleDateString('en-US', {month:'short',day:'numeric',year:'numeric'}) : '—';
 // Desktop row
 thtml += '<tr class="border-b border-slate-50 hover:bg-slate-50/50 transition-colors">';
 thtml += '<td class="px-5 py-3"><div class="text-xs font-bold text-slate-700">' + r.customer_name + '</div><div class="text-[10px] text-slate-400">' + r.customer_email + '</div></td>';
 thtml += '<td class="px-5 py-3"><span class="text-xs font-mono font-bold text-slate-700">' + r.booking_reference + '</span><br><span class="text-[10px] text-slate-400">' + r.passenger_name + '</span></td>';
 thtml += '<td class="px-5 py-3 text-xs"><span class="font-bold text-slate-700">' + r.flight_number + '</span><br><span class="text-[10px] text-slate-400">' + r.origin_code + ' → ' + r.dest_code + '</span></td>';
 thtml += '<td class="px-5 py-3 text-xs font-bold text-slate-800">' + r.addon_name + '</td>';
 thtml += '<td class="px-5 py-3"><span class="text-[10px] font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-600 uppercase">' + typeLbl + '</span></td>';
 thtml += '<td class="px-5 py-3 text-xs font-bold text-center">' + r.quantity + '</td>';
 thtml += '<td class="px-5 py-3 text-xs">₱' + Number(r.price_at_booking).toLocaleString() + '</td>';
 thtml += '<td class="px-5 py-3 text-xs font-bold">₱' + Number(total).toLocaleString() + '</td>';
 thtml += '<td class="px-5 py-3"><span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold uppercase ' + statusCls + '">' + r.status + '</span></td>';
 thtml += '<td class="px-5 py-3 text-[10px] text-slate-400">' + dateStr + '</td>';
 thtml += '<td class="px-5 py-3">';
 if (r.status === 'pending') {
 thtml += '<div class="flex gap-1">';
 thtml += '<button class="addon-act-btn confirm" data-id="' + r.id + '" data-name="' + r.addon_name + '" data-customer="' + r.customer_name + '" data-ref="' + r.booking_reference + '" data-total="' + total + '"><i class="ph ph-check"></i></button>';
 thtml += '<button class="addon-act-btn reject" data-id="' + r.id + '" data-name="' + r.addon_name + '" data-customer="' + r.customer_name + '" data-ref="' + r.booking_reference + '" data-total="' + total + '"><i class="ph ph-x"></i></button>';
 thtml += '</div>';
 } else {
 thtml += '<span class="text-[10px] text-slate-300">—</span>';
 }
 thtml += '</td></tr>';
 // Mobile card
 chtml += '<div class="p-4 bg-white rounded-xl border border-slate-100">';
 chtml += '<div class="flex items-center justify-between mb-2">';
 chtml += '<span class="text-xs font-bold text-slate-800">' + r.addon_name + '</span>';
 chtml += '<span class="inline-flex px-2 py-0.5 rounded text-[9px] font-bold uppercase ' + statusCls + '">' + r.status + '</span>';
 chtml += '</div>';
 chtml += '<div class="grid grid-cols-2 gap-2 text-[10px] mb-3">';
 chtml += '<div><span class="text-slate-400 block">Customer</span><span class="font-bold text-slate-700">' + r.customer_name + '</span></div>';
 chtml += '<div><span class="text-slate-400 block">Booking</span><span class="font-bold text-slate-700 font-mono">' + r.booking_reference + '</span></div>';
 chtml += '<div><span class="text-slate-400 block">Flight</span><span class="font-bold text-slate-700">' + r.flight_number + ' (' + r.origin_code + '→' + r.dest_code + ')</span></div>';
 chtml += '<div><span class="text-slate-400 block">Amount</span><span class="font-bold text-slate-800">₱' + Number(total).toLocaleString() + '</span></div>';
 chtml += '</div>';
 if (r.status === 'pending') {
 chtml += '<div class="flex gap-2">';
 chtml += '<button class="addon-act-btn confirm flex-1" data-id="' + r.id + '" data-name="' + r.addon_name + '" data-customer="' + r.customer_name + '" data-ref="' + r.booking_reference + '" data-total="' + total + '"><i class="ph ph-check"></i> Confirm</button>';
 chtml += '<button class="addon-act-btn reject flex-1" data-id="' + r.id + '" data-name="' + r.addon_name + '" data-customer="' + r.customer_name + '" data-ref="' + r.booking_reference + '" data-total="' + total + '"><i class="ph ph-x"></i> Reject</button>';
 chtml += '</div>';
 }
 chtml += '</div>';
 }
 tbody.innerHTML = thtml;
 cards.innerHTML = chtml;
 bindAddonActions();
}
function bindAddonActions() {
 document.querySelectorAll('.addon-act-btn').forEach(function(btn) {
 btn.addEventListener('click', function() {
 var id = this.getAttribute('data-id');
 var action = this.classList.contains('confirm') ? 'confirm' : 'reject';
 var name = this.getAttribute('data-name');
 var customer = this.getAttribute('data-customer');
 var ref = this.getAttribute('data-ref');
 var total = this.getAttribute('data-total');
 openAddonModal(id, action, name, customer, ref, total);
 });
 });
}
function openAddonModal(id, action, name, customer, ref, total) {
 document.getElementById('addonModalId').value = id;
 document.getElementById('addonModalAction').value = action;
 document.getElementById('addonModalName').textContent = name;
 document.getElementById('addonModalCustomer').textContent = customer;
 document.getElementById('addonModalRef').textContent = ref;
 document.getElementById('addonModalAmount').textContent = '₱' + Number(total).toLocaleString();
 var confirmBtn = document.getElementById('confirmAddonModal');
 if (action === 'confirm') {
 document.getElementById('addonModalTitle').textContent = 'Confirm Add-on Request';
 document.getElementById('addonModalMsg').textContent = 'Confirming will add ₱' + Number(total).toLocaleString() + ' to the booking payment.';
 confirmBtn.textContent = 'Confirm & Add to Payment';
 confirmBtn.className = 'px-6 py-2.5 rounded-lg text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 transition-colors shadow-sm';
 } else {
 document.getElementById('addonModalTitle').textContent = 'Reject Add-on Request';
 document.getElementById('addonModalMsg').textContent = 'This will reject the add-on request. Customer will be notified.';
 confirmBtn.textContent = 'Reject Request';
 confirmBtn.className = 'px-6 py-2.5 rounded-lg text-sm font-semibold text-white bg-red-600 hover:bg-red-700 transition-colors shadow-sm';
 }
 document.getElementById('addonModal').classList.remove('hidden');
}
// Modal actions
document.getElementById('closeAddonModal').addEventListener('click', function() {
 document.getElementById('addonModal').classList.add('hidden');
});
document.getElementById('cancelAddonModal').addEventListener('click', function() {
 document.getElementById('addonModal').classList.add('hidden');
});
document.getElementById('addonOverlay').addEventListener('click', function() {
 document.getElementById('addonModal').classList.add('hidden');
});
document.getElementById('confirmAddonModal').addEventListener('click', function() {
 var id = document.getElementById('addonModalId').value;
 var action = document.getElementById('addonModalAction').value;
 var btn = this;
 btn.disabled = true;
 btn.textContent = 'Processing...';
 var xhr = new XMLHttpRequest();
 xhr.open('POST', '/admin/payments/addons/' + id + '/' + action, true);
 xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]').content);
 xhr.setRequestHeader('Accept', 'application/json');
 xhr.onreadystatechange = function() {
 if (xhr.readyState === 4) {
 btn.disabled = false;
 document.getElementById('addonModal').classList.add('hidden');
 if (xhr.status === 200) {
 var res = JSON.parse(xhr.responseText);
 showToast(res.message, 'success');
 loadAddonRequests();
 } else {
 try { showToast(JSON.parse(xhr.responseText).message, 'error'); }
 catch(e) { showToast('Failed', 'error'); }
 }
 }
 };
 xhr.send();
});
// Filter change
document.getElementById('addonStatusFilter').addEventListener('change', function() {
 renderAddonTable();
});
// Auto-load addon count on page load
(function() {
 var xhr = new XMLHttpRequest();
 xhr.open('GET', '/admin/payments/addon-requests', true);
 xhr.setRequestHeader('Accept', 'application/json');
 xhr.onreadystatechange = function() {
 if (xhr.readyState === 4 && xhr.status === 200) {
 var data = JSON.parse(xhr.responseText).addon_requests || [];
 var pending = data.filter(function(r) { return r.status === 'pending'; }).length;
 document.getElementById('pendingBadge').textContent = pending > 0 ? pending : '';
 }
 };
 xhr.send();
})();
// Helper toast (reuse existing if available)
function showToast(msg, type) {
 var t = document.getElementById('toastNotif');
 document.getElementById('toastIcon').innerHTML = type === 'success' ? '<i class="ph-fill ph-check-circle text-lg text-emerald-500"></i>' : '<i class="ph-fill ph-warning-circle text-lg text-red-500"></i>';
 document.getElementById('toastIcon').className = 'w-8 h-8 rounded-full flex items-center justify-center ' + (type === 'success' ? 'bg-emerald-50' : 'bg-red-50');
 document.getElementById('toastMsg').textContent = msg;
 t.classList.remove('hidden');
 setTimeout(function() { t.classList.add('hidden'); }, 4000);
}