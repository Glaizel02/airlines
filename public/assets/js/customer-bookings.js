document.addEventListener('DOMContentLoaded', function () {
 var CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
 var allData = [];
 var filteredData = [];
 var cancelId = null;
 function loadBookings() {
 fetch('/customer/bookings/data', {headers:{'Accept':'application/json'}})
 .then(function(r){return r.json();})
 .then(function(data){
 allData = data.bookings || [];
 filterData();
 })
 .catch(function(){
 document.getElementById('bookingsTable').innerHTML = '<tr><td colspan="9" class="px-5 py-12 text-center text-sm text-red-400">Failed to load</td></tr>';
 });
 }
 function filterData() {
 var search = document.getElementById('searchInput').value.toLowerCase();
 var status = document.getElementById('statusFilter').value;
 filteredData = allData.filter(function(b){
 var ms = (b.booking_reference||'').toLowerCase().includes(search) ||
 (b.passenger_name||'').toLowerCase().includes(search) ||
 (b.flight_number||'').toLowerCase().includes(search) ||
 (b.origin_code||'').toLowerCase().includes(search) ||
 (b.dest_code||'').toLowerCase().includes(search);
 var mst = !status || b.status === status;
 return ms && mst;
 });
 document.getElementById('totalCount').textContent = filteredData.length + ' booking' + (filteredData.length !== 1 ? 's' : '');
 renderTable(filteredData);
 renderCards(filteredData);
 }
 function renderTable(list) {
 var tbody = document.getElementById('bookingsTable');
 if(!list.length){
 tbody.innerHTML = '<tr><td colspan="9" class="px-5 py-12 text-center text-sm text-slate-400">No bookings found. <a href="/customer/flights" class="text-primary font-semibold">Search flights</a></td></tr>';
 return;
 }
 var html = '';
 list.forEach(function(b){
 html += '<tr class="border-b border-slate-50 hover:bg-slate-50/50">';
 html += '<td class="px-5 py-3"><span class="ref-badge">'+(b.booking_reference||'—')+'</span></td>';
 html += '<td class="px-5 py-3 text-xs font-semibold text-slate-700">'+(b.flight_number||'—')+'</td>';
 html += '<td class="px-5 py-3 text-xs font-semibold text-slate-700">'+(b.origin_code||'?')+' → '+(b.dest_code||'?')+'</td>';
 html += '<td class="px-5 py-3 text-xs text-slate-500">'+formatDate(b.departure_at)+'</td>';
 html += '<td class="px-5 py-3"><span class="class-badge class-'+(b.class||'economy')+'">'+(b.class||'economy')+'</span></td>';
 html += '<td class="px-5 py-3 text-xs text-slate-600">'+(b.passenger_name||'—')+'</td>';
 html += '<td class="px-5 py-3 text-xs font-semibold text-slate-800">₱'+Number(b.total_fare||0).toLocaleString()+'</td>';
 html += '<td class="px-5 py-3"><span class="status-'+(b.status||'pending')+'">'+(b.status||'pending')+'</span></td>';
 html += '<td class="px-5 py-3">';
 if(b.status === 'pending' || b.status === 'confirmed'){
 html += '<button class="action-btn cancel-btn" data-id="'+b.id+'" title="Cancel"><i class="ph ph-x text-sm"></i></button>';
 } else {
 html += '<span class="text-xs text-slate-300">—</span>';
 }
 html += '</td>';
 html += '</tr>';
 });
 tbody.innerHTML = html;
 bindCancel();
 }
 function renderCards(list) {
 var container = document.getElementById('bookingCards');
 if(!list.length){
 container.innerHTML = '<p class="text-center text-sm text-slate-400 py-8">No bookings found</p>';
 return;
 }
 var html = '';
 list.forEach(function(b){
 html += '<div class="mobile-card">';
 html += '<div class="flex items-center justify-between mb-2">';
 html += '<span class="ref-badge">'+(b.booking_reference||'—')+'</span>';
 html += '<span class="status-'+(b.status||'pending')+'">'+(b.status||'pending')+'</span>';
 html += '</div>';
 html += '<div class="flex items-center justify-center gap-3 py-2 bg-slate-50 rounded-lg mb-2">';
 html += '<span class="text-sm font-bold text-slate-800">'+(b.origin_code||'?')+'</span>';
 html += '<i class="ph ph-airplane-takeoff text-primary text-sm"></i>';
 html += '<span class="text-sm font-bold text-slate-800">'+(b.dest_code||'?')+'</span>';
 html += '</div>';
 html += '<div class="grid grid-cols-2 gap-2 mb-2">';
 html += '<div><p class="text-[10px] text-slate-400">Flight</p><p class="text-xs font-semibold text-slate-700">'+(b.flight_number||'—')+'</p></div>';
 html += '<div><p class="text-[10px] text-slate-400">Date</p><p class="text-xs font-medium text-slate-600">'+formatDate(b.departure_at)+'</p></div>';
 html += '<div><p class="text-[10px] text-slate-400">Passenger</p><p class="text-xs font-medium text-slate-600">'+(b.passenger_name||'—')+'</p></div>';
 html += '<div><p class="text-[10px] text-slate-400">Fare</p><p class="text-xs font-bold text-slate-800">₱'+Number(b.total_fare||0).toLocaleString()+'</p></div>';
 html += '</div>';
 if(b.status === 'pending' || b.status === 'confirmed'){
 html += '<div class="pt-2 border-t border-slate-100"><button class="w-full py-2 rounded-lg text-xs font-semibold text-red-500 bg-red-50 hover:bg-red-100 cancel-btn" data-id="'+b.id+'">Cancel Booking</button></div>';
 }
 html += '</div>';
 });
 container.innerHTML = html;
 bindCancel();
 }
 function bindCancel(){
 document.querySelectorAll('.cancel-btn').forEach(function(btn){
 btn.addEventListener('click', function(){
 cancelId = parseInt(this.getAttribute('data-id'));
 document.getElementById('cancelModal').classList.remove('hidden');
 });
 });
 }
 // Cancel modal
 document.getElementById('cancelNo').addEventListener('click', function(){document.getElementById('cancelModal').classList.add('hidden');});
 document.getElementById('cancelOverlay').addEventListener('click', function(){document.getElementById('cancelModal').classList.add('hidden');});
 document.getElementById('cancelYes').addEventListener('click', function(){
 fetch('/customer/bookings/'+cancelId+'/cancel', {
 method:'POST',
 headers:{'X-CSRF-TOKEN':CSRF,'Accept':'application/json'}
 })
 .then(function(r){return r.json();})
 .then(function(res){
 document.getElementById('cancelModal').classList.add('hidden');
 toast(res.message, res.message.toLowerCase().includes('already') ? 'error' : 'success');
 loadBookings();
 })
 .catch(function(){toast('Failed','error');});
 });
 // Search & filter
 document.getElementById('searchInput').addEventListener('input', filterData);
 document.getElementById('statusFilter').addEventListener('change', filterData);
 function formatDate(dt){
 if(!dt)return'—';
 var d=new Date(dt);
 var mo=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
 return mo[d.getMonth()]+' '+d.getDate()+', '+d.getFullYear();
 }
 function toast(msg,type){
 var t=document.getElementById('toastNotif');
 document.getElementById('toastIcon').innerHTML = type==='success'?'<i class="ph-fill ph-check-circle text-lg text-emerald-500"></i>':'<i class="ph-fill ph-warning-circle text-lg text-red-500"></i>';
 document.getElementById('toastIcon').className = 'w-8 h-8 rounded-full flex items-center justify-center '+(type==='success'?'bg-emerald-50':'bg-red-50');
 document.getElementById('toastMsg').textContent = msg;
 t.classList.remove('hidden');
 setTimeout(function(){t.classList.add('hidden');},4000);
 }
 loadBookings();
});