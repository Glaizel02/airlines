document.addEventListener('DOMContentLoaded', function () {
 var CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
 var toastNotif = document.getElementById('toastNotif');
 var paymentModal = document.getElementById('paymentModal');
 var payNowModal = document.getElementById('payNowModal');
 var dataTable = null;
 loadPayments();
 function loadPayments() {
 var xhr = new XMLHttpRequest();
 xhr.open('GET', '/customer/payments/data', true);
 xhr.setRequestHeader('Accept', 'application/json');
 xhr.onload = function () {
 if (xhr.status === 200) {
 var data = JSON.parse(xhr.responseText);
 var payments = data.payments || [];
 var stats = data.stats || {};
 document.getElementById('statAll').textContent = stats.total || 0;
 document.getElementById('statPaid').textContent = '₱' + Number(stats.paid_amount || 0).toLocaleString();
 document.getElementById('statPending').textContent = '₱' + Number(stats.pending_amount || 0).toLocaleString();
 document.getElementById('statRefunded').textContent = '₱' + Number(stats.refunded_amount || 0).toLocaleString();
 renderTable(payments);
 // Load add-on receipts
 loadAddonReceipts(data.addon_payments || []);
 }
 };
 xhr.send();
 }
 function renderTable(payments) {
 if (dataTable) {
 dataTable.destroy();
 document.getElementById('paymentsBody').innerHTML = '';
 }
 var tbody = document.getElementById('paymentsBody');
 payments.forEach(function (p) {
 var statusClass = 'pay-' + p.status.toLowerCase();
 var actions = '<button class="action-btn action-btn-view" data-id="' + p.id + '" title="View"><i class="ph ph-eye"></i></button>';
 if (p.status.toLowerCase() === 'unpaid') {
 actions += ' <button class="action-btn action-btn-pay" data-id="' + p.id + '" data-amount="' + p.amount + '" title="Pay"><i class="ph ph-credit-card"></i></button>';
 }
 var row = '<tr>';
 row += '<td><span style="font-weight:600;color:#1e293b">#' + p.id + '</span></td>';
 row += '<td>' + p.booking_reference + '</td>';
 row += '<td style="font-weight:600">₱' + Number(p.final_amount).toLocaleString() + '</td>';
 row += '<td>' + (p.payment_method || '—') + '</td>';
 row += '<td>' + p.date + '</td>';
 row += '<td><span class="pay-status ' + statusClass + '">' + p.status + '</span></td>';
 row += '<td>' + actions + '</td>';
 row += '</tr>';
 tbody.innerHTML += row;
 });
 dataTable = $('#paymentsTable').DataTable({
 pageLength: 10,
 lengthMenu: [5, 10, 25, 50],
 order: [[4, 'desc']],
 columnDefs: [{ orderable: false, targets: [6] }],
 language: {
 lengthMenu: 'Show _MENU_ entries',
 info: 'Showing _START_ of _TOTAL_ transactions',
 infoEmpty: 'Showing 0 of 0 transactions',
 infoFiltered: '',
 emptyTable: 'No transactions yet',
 paginate: { previous: 'Previous', next: 'Next' }
 }
 });
 attachActions();
 }
 document.getElementById('searchPayments').addEventListener('keyup', function () {
 if (dataTable) dataTable.search(this.value).draw();
 });
 document.getElementById('filterStatus').addEventListener('change', function () {
 if (dataTable) dataTable.column(5).search(this.value).draw();
 });
 function attachActions() {
 $(document).off('click', '.action-btn-view').on('click', '.action-btn-view', function () {
 viewPayment($(this).data('id'));
 });
 $(document).off('click', '.action-btn-pay').on('click', '.action-btn-pay', function () {
 var id = $(this).data('id');
 var amount = $(this).data('amount');
 document.getElementById('payPaymentId').value = id;
 document.getElementById('payAmount').textContent = '₱' + Number(amount).toLocaleString();
 payNowModal.classList.remove('hidden');
 payNowModal.classList.add('flex');
 });
 }
 function viewPayment(id) {
 var xhr = new XMLHttpRequest();
 xhr.open('GET', '/customer/payments/' + id, true);
 xhr.setRequestHeader('Accept', 'application/json');
 xhr.onload = function () {
 if (xhr.status === 200) {
 var p = JSON.parse(xhr.responseText);
 var statusClass = 'pay-' + p.status.toLowerCase();
 var html = '<div class="flex items-center justify-between mb-5">';
 html += '<span class="text-lg font-bold text-slate-800">Transaction #' + p.id + '</span>';
 html += '<span class="pay-status ' + statusClass + '">' + p.status + '</span></div>';
 html += '<div class="bg-slate-50 rounded-lg p-4 mb-5">';
 html += '<div class="grid grid-cols-2 gap-4">';
 html += '<div><p class="text-[9px] text-slate-400 uppercase mb-1">Booking</p><p class="text-xs font-semibold text-slate-800">' + p.booking_reference + '</p></div>';
 html += '<div><p class="text-[9px] text-slate-400 uppercase mb-1">Flight</p><p class="text-xs font-semibold text-slate-800">' + p.flight_number + '</p></div>';
 html += '<div><p class="text-[9px] text-slate-400 uppercase mb-1">Route</p><p class="text-xs font-semibold text-slate-800">' + p.route + '</p></div>';
 html += '<div><p class="text-[9px] text-slate-400 uppercase mb-1">Date</p><p class="text-xs font-semibold text-slate-800">' + p.flight_date + '</p></div>';
 html += '</div></div>';
 html += '<div class="grid grid-cols-2 gap-4 mb-5">';
 html += '<div><p class="text-[10px] text-slate-400 uppercase mb-1">Base Amount</p><p class="text-sm font-semibold text-slate-800">₱' + Number(p.amount).toLocaleString() + '</p></div>';
 html += '<div><p class="text-[10px] text-slate-400 uppercase mb-1">Final Amount</p><p class="text-sm font-bold text-primary">₱' + Number(p.final_amount).toLocaleString() + '</p></div>';
 html += '<div><p class="text-[10px] text-slate-400 uppercase mb-1">Payment Method</p><p class="text-sm font-semibold text-slate-800">' + (p.payment_method || 'Not set') + '</p></div>';
 html += '<div><p class="text-[10px] text-slate-400 uppercase mb-1">Paid On</p><p class="text-sm font-semibold text-slate-800">' + (p.paid_at || '—') + '</p></div>';
 html += '</div>';
 html += '<div><p class="text-[10px] text-slate-400 uppercase mb-1">Created</p><p class="text-sm text-slate-600">' + p.created_at + '</p></div>';
 document.getElementById('paymentContent').innerHTML = html;
 paymentModal.classList.remove('hidden');
 paymentModal.classList.add('flex');
 }
 };
 xhr.send();
 }
 // Close modals
 document.getElementById('closePaymentModal').addEventListener('click', function () {
 paymentModal.classList.add('hidden');
 paymentModal.classList.remove('flex');
 });
 paymentModal.addEventListener('click', function (e) {
 if (e.target === paymentModal) { paymentModal.classList.add('hidden'); paymentModal.classList.remove('flex'); }
 });
 document.getElementById('closePayNowModal').addEventListener('click', function () {
 payNowModal.classList.add('hidden');
 payNowModal.classList.remove('flex');
 });
 payNowModal.addEventListener('click', function (e) {
 if (e.target === payNowModal) { payNowModal.classList.add('hidden'); payNowModal.classList.remove('flex'); }
 });
 // Pay now
 document.getElementById('confirmPayBtn').addEventListener('click', function () {
 var paymentId = document.getElementById('payPaymentId').value;
 var method = document.getElementById('payMethod').value;
 var btn = this;
 btn.disabled = true;
 btn.innerHTML = '<div class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div> Processing...';
 var xhr = new XMLHttpRequest();
 xhr.open('POST', '/customer/payments/' + paymentId + '/pay', true);
 xhr.setRequestHeader('Content-Type', 'application/json');
 xhr.setRequestHeader('X-CSRF-TOKEN', CSRF);
 xhr.setRequestHeader('Accept', 'application/json');
 xhr.onload = function () {
 btn.disabled = false;
 btn.innerHTML = '<i class="ph ph-credit-card text-lg"></i> Pay Now';
 if (xhr.status === 200) {
 payNowModal.classList.add('hidden');
 payNowModal.classList.remove('flex');
 showToast('Payment successful!', 'success');
 loadPayments();
 } else {
 var err = JSON.parse(xhr.responseText);
 showToast(err.message || 'Payment failed', 'error');
 }
 };
 xhr.onerror = function () {
 btn.disabled = false;
 btn.innerHTML = '<i class="ph ph-credit-card text-lg"></i> Pay Now';
 showToast('Network error', 'error');
 };
 xhr.send(JSON.stringify({ payment_method: method }));
 });
 // =====================================================
 // ADD-ON RECEIPTS
 // =====================================================
 var allAddonReceipts = [];
 function loadAddonReceipts(data) {
 allAddonReceipts = data || [];
 var total = allAddonReceipts.length;
 document.getElementById('addonCount').textContent = total + ' item' + (total !== 1 ? 's' : '');
 // Calculate stats
 var confirmedAmt = 0, pendingAmt = 0, rejectedAmt = 0;
 for (var i = 0; i < allAddonReceipts.length; i++) {
 var a = allAddonReceipts[i];
 var sub = parseFloat(a.price_at_booking) * a.quantity;
 if (a.status === 'confirmed') confirmedAmt += sub;
 else if (a.status === 'pending') pendingAmt += sub;
 else if (a.status === 'rejected') rejectedAmt += sub;
 }
 document.getElementById('addonConfirmedAmt').textContent = '₱' + confirmedAmt.toLocaleString();
 document.getElementById('addonPendingAmt').textContent = '₱' + pendingAmt.toLocaleString();
 document.getElementById('addonRejectedAmt').textContent = '₱' + rejectedAmt.toLocaleString();
 renderAddonReceipts();
 }
 function renderAddonReceipts() {
 var filter = document.getElementById('filterAddonStatus').value;
 var list = allAddonReceipts;
 if (filter) {
 list = allAddonReceipts.filter(function (a) { return a.status === filter; });
 }
 var el = document.getElementById('addonReceiptsList');
 if (!list.length) {
 el.innerHTML = '<div class="addon-empty"><div class="addon-empty-icon"><i class="ph ph-package"></i></div><h4>' + (filter ? 'No ' + filter + ' add-ons' : 'No Add-on Receipts') + '</h4><p>' + (filter ? 'No add-ons with this status.' : 'Your purchased add-ons will appear here after admin confirmation.') + '</p></div>';
 return;
 }
 var html = '';
 for (var i = 0; i < list.length; i++) {
 var a = list[i];
 var total = parseFloat(a.price_at_booking) * a.quantity;
 var icon = getAddonIcon(a.addon_type);
 var iconClass = a.addon_type || 'other';
 var dateStr = a.created_at ? new Date(a.created_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) : '—';
 html += '<div class="addon-receipt">';
 html += '<div class="addon-receipt-left">';
 html += '<div class="addon-receipt-icon ' + iconClass + '"><i class="ph ' + icon + '"></i></div>';
 html += '<div class="addon-receipt-info">';
 html += '<div class="addon-receipt-name">' + a.addon_name + '</div>';
 html += '<div class="addon-receipt-meta">';
 html += '<span><i class="ph ph-airplane-tilt"></i> ' + a.flight_number + ' (' + a.origin_code + ' → ' + a.dest_code + ')</span>';
 html += '<span><i class="ph ph-ticket"></i> ' + a.booking_reference + '</span>';
 html += '<span><i class="ph ph-calendar"></i> ' + dateStr + '</span>';
 html += '</div>';
 html += '</div>';
 html += '</div>';
 html += '<div class="addon-receipt-right">';
 html += '<span class="addon-receipt-status ' + a.status + '">' + a.status + '</span>';
 html += '<div class="addon-receipt-price"><div class="amount">₱' + total.toLocaleString() + '</div><div class="breakdown">Qty ' + a.quantity + ' × ₱' + Number(a.price_at_booking).toLocaleString() + '</div></div>';
 html += '</div>';
 html += '</div>';
 }
 el.innerHTML = html;
 }
 function getAddonIcon(type) {
 var icons = { meal: 'ph-fork-knife', baggage: 'ph-suitcase-rolling', wifi: 'ph-wifi-high', insurance: 'ph-shield-check', priority_boarding: 'ph-star' };
 return icons[type] || 'ph-package';
 }
 document.getElementById('filterAddonStatus').addEventListener('change', function () {
 renderAddonReceipts();
 });
 // =====================================================
 // TOAST
 // =====================================================
 function showToast(msg, type) {
 var icon = type === 'success' ? '<i class="ph-fill ph-check-circle text-lg text-emerald-500"></i>' : '<i class="ph-fill ph-warning-circle text-lg text-red-500"></i>';
 var bgColor = type === 'success' ? 'bg-emerald-50' : 'bg-red-50';
 document.getElementById('toastIcon').innerHTML = icon;
 document.getElementById('toastIcon').className = 'w-8 h-8 rounded-full flex items-center justify-center ' + bgColor;
 document.getElementById('toastMsg').textContent = msg;
 toastNotif.classList.remove('hidden');
 setTimeout(function () { toastNotif.classList.add('hidden'); }, 4000);
 }
});