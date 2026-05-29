document.addEventListener('DOMContentLoaded', function () {
 var CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
 var userName = document.getElementById('userName').value;
 var selectedFlight = null;
 var currentBookingId = null;
 var currentRef = null;
 // Load airports
 fetch('/customer/airports', {headers:{'Accept':'application/json'}})
 .then(function(r){return r.json();})
 .then(function(data){
 var ports = data.airports || [];
 var o = document.getElementById('originSelect');
 var d = document.getElementById('destSelect');
 ports.forEach(function(a){
 var opt = '<option value="'+a.id+'">'+a.iata_code+' — '+a.name+'</option>';
 o.innerHTML += opt;
 d.innerHTML += opt;
 });
 });
 // Search
 document.getElementById('searchBtn').addEventListener('click', searchFlights);
 document.getElementById('clearFilters').addEventListener('click', function(){
 document.getElementById('originSelect').value='';
 document.getElementById('destSelect').value='';
 document.getElementById('dateInput').value='';
 searchFlights();
 });
 function searchFlights(){
 var origin = document.getElementById('originSelect').value;
 var dest = document.getElementById('destSelect').value;
 var date = document.getElementById('dateInput').value;
 var url = '/customer/flights/search?origin='+origin+'&destination='+dest+'&date='+date;
 document.getElementById('flightResults').innerHTML = '<div class="text-center py-8 text-slate-300"><div class="w-6 h-6 border-2 border-primary/30 border-t-primary rounded-full animate-spin mx-auto mb-2"></div><p class="text-sm">Searching...</p></div>';
 fetch(url, {headers:{'Accept':'application/json'}})
 .then(function(r){return r.json();})
 .then(function(data){
 var flights = data.flights || [];
 document.getElementById('resultCount').textContent = flights.length + ' available flight' + (flights.length !== 1 ? 's' : '');
 renderFlights(flights);
 })
 .catch(function(){
 document.getElementById('flightResults').innerHTML = '<p class="text-center text-sm text-red-400 py-8">Failed to load flights</p>';
 });
 }
 function renderFlights(list){
 var c = document.getElementById('flightResults');
 if(!list.length){
 c.innerHTML = '<div class="text-center py-12 text-slate-300"><i class="ph ph-airplane text-4xl"></i><p class="text-sm mt-2">No flights available. Try different filters.</p></div>';
 return;
 }
 var html = '';
 list.forEach(function(f){
 html += '<div class="flight-result">';
 html += '<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">';
 // Left - route info
 html += '<div class="flex-1">';
 html += '<div class="flex items-center gap-4 mb-3">';
 html += '<div class="text-center"><p class="text-xl font-bold text-slate-800">'+(f.origin_code||'?')+'</p><p class="text-[10px] text-slate-400">'+(f.origin_city||'')+'</p></div>';
 html += '<div class="flex-1 flex flex-col items-center"><div class="w-full h-px bg-slate-200 relative"><div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-white px-2"><i class="ph ph-airplane-takeoff text-primary text-sm"></i></div></div><p class="text-[9px] text-slate-400 mt-1">'+f.flight_number+'</p></div>';
 html += '<div class="text-center"><p class="text-xl font-bold text-slate-800">'+(f.dest_code||'?')+'</p><p class="text-[10px] text-slate-400">'+(f.dest_city||'')+'</p></div>';
 html += '</div>';
 html += '<div class="flex items-center gap-4 flex-wrap text-[11px] text-slate-500">';
 html += '<span><i class="ph ph-calendar-blank"></i> '+formatDate(f.departure_at)+'</span>';
 html += '<span><i class="ph ph-clock"></i> '+formatTime(f.departure_at)+' — '+formatTime(f.arrival_at)+'</span>';
 html += '<span><i class="ph ph-armchair"></i> '+f.available_seats+' seats left</span>';
 html += '</div>';
 html += '</div>';
 // Right - price & book
 html += '<div class="flex sm:flex-col items-center sm:items-end gap-3">';
 html += '<p class="text-2xl font-bold text-primary">₱'+Number(f.base_price).toLocaleString()+'</p>';
 html += '<button class="px-6 py-2.5 bg-primary text-white text-xs font-semibold rounded-lg hover:bg-rose-700 transition-colors book-btn" data-id="'+f.id+'" data-origin="'+(f.origin_code||'')+'" data-origin-city="'+(f.origin_city||'')+'" data-dest="'+(f.dest_code||'')+'" data-dest-city="'+(f.dest_city||'')+'" data-flight="'+f.flight_number+'" data-date="'+formatDate(f.departure_at)+' '+formatTime(f.departure_at)+'" data-price="'+f.base_price+'">Book Now</button>';
 html += '</div>';
 html += '</div></div>';
 });
 c.innerHTML = html;
 bindBookBtns();
 }
 function bindBookBtns(){
 document.querySelectorAll('.book-btn').forEach(function(btn){
 btn.addEventListener('click', function(){
 var price = parseFloat(this.getAttribute('data-price'));
 selectedFlight = {id: this.getAttribute('data-id'), price: price};
 document.getElementById('bookFlightId').value = this.getAttribute('data-id');
 document.getElementById('bookBasePrice').value = price;
 document.getElementById('bookOrigin').textContent = this.getAttribute('data-origin');
 document.getElementById('bookOriginCity').textContent = this.getAttribute('data-origin-city');
 document.getElementById('bookDest').textContent = this.getAttribute('data-dest');
 document.getElementById('bookDestCity').textContent = this.getAttribute('data-dest-city');
 document.getElementById('bookFlightInfo').textContent = this.getAttribute('data-flight') + ' · ' + this.getAttribute('data-date');
 document.getElementById('bookFare').textContent = '₱' + price.toLocaleString();
 document.getElementById('passengerName').value = userName;
 document.getElementById('bookClass').value = 'economy';
 document.getElementById('stepBooking').classList.remove('hidden');
 document.getElementById('stepPayment').classList.add('hidden');
 document.getElementById('stepSuccess').classList.add('hidden');
 document.getElementById('bookModalTitle').textContent = 'Book Flight';
 document.getElementById('bookModal').classList.remove('hidden');
 });
 });
 }
 // Class change updates fare
 document.getElementById('bookClass').addEventListener('change', function(){
 if(!selectedFlight) return;
 var m = 1;
 if(this.value === 'business') m = 2.5;
 if(this.value === 'first') m = 4;
 document.getElementById('bookFare').textContent = '₱' + (selectedFlight.price * m).toLocaleString();
 });
 // Modal close
 document.getElementById('closeBook').addEventListener('click', function(){document.getElementById('bookModal').classList.add('hidden');});
 document.getElementById('bookOverlay').addEventListener('click', function(){document.getElementById('bookModal').classList.add('hidden');});
 // Step 1 → Step 2
 document.getElementById('proceedPayment').addEventListener('click', function(){
 var flightId = document.getElementById('bookFlightId').value;
 var name = document.getElementById('passengerName').value.trim();
 var cls = document.getElementById('bookClass').value;
 if(!name){toast('Please enter passenger name.','error');return;}
 var btn = document.getElementById('proceedPayment');
 btn.disabled = true;
 btn.innerHTML = '<div class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div> Creating booking...';
 fetch('/customer/bookings/store', {
 method:'POST',
 headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF,'Accept':'application/json'},
 body: JSON.stringify({flight_id:flightId, passenger_name:name, class:cls})
 })
 .then(function(r){
 btn.disabled = false;
 btn.innerHTML = 'Proceed to Payment <i class="ph ph-arrow-right text-lg"></i>';
 if(r.ok){
 r.json().then(function(data){
 currentRef = data.booking_reference;
 currentBookingId = data.booking_id;
 document.getElementById('payRef').textContent = currentRef;
 var m = 1;
 if(cls === 'business') m = 2.5;
 if(cls === 'first') m = 4;
 document.getElementById('payAmount').textContent = '₱' + (selectedFlight.price * m).toLocaleString();
 document.getElementById('stepBooking').classList.add('hidden');
 document.getElementById('stepPayment').classList.remove('hidden');
 document.getElementById('bookModalTitle').textContent = 'Payment';
 });
 } else {
 r.json().then(function(err){toast(err.message||'Failed','error');});
 }
 })
 .catch(function(){
 btn.disabled = false;
 btn.innerHTML = 'Proceed to Payment <i class="ph ph-arrow-right text-lg"></i>';
 toast('Network error','error');
 });
 });
 // Step 2 → Step 3: Pay
 document.getElementById('confirmPay').addEventListener('click', function(){
 var method = document.querySelector('input[name="payMethod"]:checked').value;
 var btn = document.getElementById('confirmPay');
 btn.disabled = true;
 btn.innerHTML = '<div class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div> Processing...';
 fetch('/customer/payments/'+currentBookingId+'/pay', {
 method:'POST',
 headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF,'Accept':'application/json'},
 body: JSON.stringify({payment_method:method})
 })
 .then(function(r){
 btn.disabled = false;
 btn.innerHTML = '<i class="ph ph-wallet text-lg"></i> Pay Now';
 if(r.ok){
 document.getElementById('successRef').textContent = currentRef;
 document.getElementById('stepPayment').classList.add('hidden');
 document.getElementById('stepSuccess').classList.remove('hidden');
 document.getElementById('bookModalTitle').textContent = 'Success!';
 searchFlights();
 } else {
 r.json().then(function(err){toast(err.message||'Payment failed','error');});
 }
 })
 .catch(function(){
 btn.disabled = false;
 btn.innerHTML = '<i class="ph ph-wallet text-lg"></i> Pay Now';
 toast('Network error','error');
 });
 });
 // Done
 document.getElementById('doneBtn').addEventListener('click', function(){document.getElementById('bookModal').classList.add('hidden');});
 // Helpers
 function formatDate(dt){
 if(!dt)return'—';var d=new Date(dt);
 var mo=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
 return mo[d.getMonth()]+' '+d.getDate()+', '+d.getFullYear();
 }
 function formatTime(dt){
 if(!dt)return'—';var d=new Date(dt);
 var h=d.getHours(),m=d.getMinutes(),ap=h>=12?'PM':'AM';
 h=h%12;if(h===0)h=12;
 return h+':'+(m<10?'0':'')+m+' '+ap;
 }
 function toast(msg,type){
 var t=document.getElementById('toastNotif');
 document.getElementById('toastIcon').innerHTML = type==='success'?'<i class="ph-fill ph-check-circle text-lg text-emerald-500"></i>':'<i class="ph-fill ph-warning-circle text-lg text-red-500"></i>';
 document.getElementById('toastIcon').className = 'w-8 h-8 rounded-full flex items-center justify-center '+(type==='success'?'bg-emerald-50':'bg-red-50');
 document.getElementById('toastMsg').textContent = msg;
 t.classList.remove('hidden');
 setTimeout(function(){t.classList.add('hidden');},4000);
 }
 // Load all available flights on page load
 searchFlights();
});