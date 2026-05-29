document.addEventListener('DOMContentLoaded', function () {
 // Load stats
 var xhr = new XMLHttpRequest();
 xhr.open('GET', '/customer/dashboard/stats', true);
 xhr.setRequestHeader('Accept', 'application/json');
 xhr.onload = function () {
 if (xhr.status === 200) {
 var data = JSON.parse(xhr.responseText);
 animateCount('totalBookings', data.total_bookings || 0);
 animateCount('upcomingFlights', data.upcoming_flights || 0);
 animateCount('totalSpent', data.total_spent || 0);
 animateCount('boardingPasses', data.boarding_passes || 0);
 renderRecentBookings(data.recent_bookings || []);
 }
 };
 xhr.send();
 function renderRecentBookings(bookings) {
 var tbody = document.getElementById('recentBookingsBody');
 if (!bookings.length) {
 tbody.innerHTML = '<tr><td colspan="5" class="text-center py-10"><i class="ph ph-airplane-tilt text-3xl text-slate-200 mb-2 block"></i><p class="text-sm text-slate-400">No bookings yet</p><span class="text-xs text-slate-300">Your recent bookings will appear here</span></td></tr>';
 return;
 }
 var html = '';
 for (var i = 0; i < bookings.length; i++) {
 var b = bookings[i];
 var statusColor = 'bg-slate-100 text-slate-600';
 var st = b.status.toLowerCase();
 if (st === 'confirmed') statusColor = 'bg-emerald-50 text-emerald-700';
 else if (st === 'pending') statusColor = 'bg-amber-50 text-amber-700';
 else if (st === 'cancelled') statusColor = 'bg-red-50 text-red-700';
 else if (st === 'completed') statusColor = 'bg-blue-50 text-blue-700';
 html += '<tr class="border-t border-slate-50 hover:bg-slate-50/50 transition-colors">';
 html += '<td class="px-6 py-4"><div class="text-sm font-bold text-slate-800">' + b.route + '</div><div class="text-[10px] text-slate-400">' + b.route_full + '</div></td>';
 html += '<td class="px-6 py-4 text-sm font-medium text-slate-600">' + b.flight + '</td>';
 html += '<td class="px-6 py-4 text-sm text-slate-500">' + b.date + '</td>';
 html += '<td class="px-6 py-4"><span class="text-xs font-semibold text-slate-600">' + b.class + '</span></td>';
 html += '<td class="px-6 py-4"><span class="px-3 py-1 rounded-lg text-[11px] font-semibold ' + statusColor + '">' + b.status + '</span></td>';
 html += '</tr>';
 }
 tbody.innerHTML = html;
 }
 // Search form validation
 var form = document.getElementById('searchFlightForm');
 if (form) {
 form.addEventListener('submit', function (e) {
 var from = document.getElementById('searchFrom').value;
 var to = document.getElementById('searchTo').value;
 if (!from && !to) {
 // Allow search without filters to show all flights
 return;
 }
 if (from && to && from === to) {
 e.preventDefault();
 alert('Departure and arrival cannot be the same.');
 return;
 }
 });
 }
});
function animateCount(id, target) {
 var el = document.getElementById(id);
 if (!el) return;
 if (target === 0) { el.textContent = '0'; return; }
 var start = 0;
 var step = Math.ceil(target / 40);
 var interval = setInterval(function () {
 start += step;
 if (start >= target) { start = target; clearInterval(interval); }
 el.textContent = start.toLocaleString();
 }, 20);
}