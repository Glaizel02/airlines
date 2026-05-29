document.addEventListener('DOMContentLoaded', function () {
 var xhr = new XMLHttpRequest();
 xhr.open('GET', '/admin/dashboard/stats', true);
 xhr.setRequestHeader('Accept', 'application/json');
 xhr.onload = function () {
 if (xhr.status === 200) {
 var d = JSON.parse(xhr.responseText);
 // Stats
 animateEl('statRevenue', '₱' + Number(d.total_revenue || 0).toLocaleString());
 animateEl('statBookings', (d.total_bookings || 0).toLocaleString());
 animateEl('statFlights', (d.active_flights || 0).toLocaleString());
 animateEl('statUsers', (d.total_users || 0).toLocaleString());
 document.getElementById('statMonthRevenue').textContent = '₱' + Number(d.month_revenue || 0).toLocaleString();
 document.getElementById('statMonthBookings').textContent = d.month_bookings || 0;
 document.getElementById('statPendingPay').textContent = '₱' + Number(d.pending_payments || 0).toLocaleString();
 document.getElementById('statPendingAddons').textContent = d.pending_addons || 0;
 // Chart
 renderChart(d.monthly_revenue || []);
 // Status breakdown
 renderStatus(d.status_breakdown || {}, d.total_bookings || 1);
 // Recent bookings
 renderBookings(d.recent_bookings || []);
 // Activity
 renderActivity(d.recent_activity || []);
 }
 };
 xhr.send();
 function animateEl(id, val) {
 var el = document.getElementById(id);
 if (el) el.textContent = val;
 }
 function renderChart(data) {
 var el = document.getElementById('revenueChart');
 if (!data.length) { el.innerHTML = '<p class="text-sm text-slate-400 text-center w-full">No data</p>'; return; }
 var max = Math.max.apply(null, data.map(function (d) { return d.revenue; })) || 1;
 var html = '';
 for (var i = 0; i < data.length; i++) {
 var pct = (data[i].revenue / max) * 100;
 html += '<div class="ad-chart-bar-wrap">';
 html += '<span class="ad-chart-value">₱' + (data[i].revenue >= 1000 ? Math.round(data[i].revenue / 1000) + 'k' : data[i].revenue) + '</span>';
 html += '<div class="ad-chart-bar" style="height:' + Math.max(pct, 3) + '%"></div>';
 html += '<span class="ad-chart-label">' + data[i].month + '</span>';
 html += '</div>';
 }
 el.innerHTML = html;
 }
 function renderStatus(breakdown, total) {
 var el = document.getElementById('statusBreakdown');
 var statuses = ['pending', 'confirmed', 'cancelled', 'completed'];
 var html = '';
 for (var i = 0; i < statuses.length; i++) {
 var s = statuses[i];
 var count = breakdown[s] || 0;
 var pct = total > 0 ? ((count / total) * 100).toFixed(0) : 0;
 html += '<div class="ad-status-item">';
 html += '<span class="ad-status-dot ' + s + '"></span>';
 html += '<span class="ad-status-name">' + s + '</span>';
 html += '<div class="ad-status-bar-bg"><div class="ad-status-bar-fill ' + s + '" style="width:' + pct + '%"></div></div>';
 html += '<span class="ad-status-count">' + count + '</span>';
 html += '</div>';
 }
 el.innerHTML = html;
 }
 function renderBookings(list) {
 var tbody = document.getElementById('recentBookingsBody');
 if (!list.length) {
 tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-10 text-center text-sm text-slate-400">No bookings yet.</td></tr>';
 return;
 }
 var html = '';
 for (var i = 0; i < list.length; i++) {
 var b = list[i];
 var stCls = b.status.toLowerCase();
 html += '<tr class="border-t border-slate-50 hover:bg-slate-50/50">';
 html += '<td class="px-5 py-3 text-xs font-mono font-bold text-slate-700">' + b.reference + '</td>';
 html += '<td class="px-5 py-3"><div class="text-xs font-bold text-slate-700">' + b.customer + '</div><div class="text-[10px] text-slate-400">' + b.email + '</div></td>';
 html += '<td class="px-5 py-3 text-xs"><span class="font-bold text-slate-700">' + b.route + '</span><br><span class="text-[10px] text-slate-400">' + b.flight + '</span></td>';
 html += '<td class="px-5 py-3 text-xs text-slate-600">' + b.class + '</td>';
 html += '<td class="px-5 py-3 text-xs font-bold text-slate-800">₱' + Number(b.fare).toLocaleString() + '</td>';
 html += '<td class="px-5 py-3"><span class="ad-tbl-status ' + stCls + '">' + b.status + '</span></td>';
 html += '<td class="px-5 py-3 text-[10px] text-slate-400">' + b.date + '</td>';
 html += '</tr>';
 }
 tbody.innerHTML = html;
 }
 function renderActivity(list) {
 var el = document.getElementById('activityList');
 if (!list.length) {
 el.innerHTML = '<p class="text-center text-sm text-slate-400 py-6">No recent activity.</p>';
 return;
 }
 var html = '';
 for (var i = 0; i < list.length; i++) {
 var a = list[i];
 html += '<div class="ad-activity-item">';
 html += '<div class="ad-activity-dot ' + a.action + '"></div>';
 html += '<div>';
 html += '<div class="ad-activity-text"><strong>' + a.user + '</strong> ' + formatAction(a.action) + ' <span class="text-slate-400">(' + (a.model || '') + ')</span></div>';
 html += '<div class="ad-activity-time">' + a.time + '</div>';
 html += '</div>';
 html += '</div>';
 }
 el.innerHTML = html;
 }
 function formatAction(action) {
 var map = {
 'UPDATE': 'updated a record',
 'CREATE': 'created a record',
 'DELETE': 'deleted a record',
 'PAYMENT': 'made a payment',
 'ADDON_REQUESTED': 'requested an add-on',
 'ADDON_CONFIRMED': 'confirmed an add-on',
 'ADDON_REJECTED': 'rejected an add-on',
 'ADDON_ADDED': 'added an add-on',
 'SEAT_ASSIGNED': 'assigned a seat'
 };
 return map[action] || action.toLowerCase().replace('_', ' ');
 }r
});