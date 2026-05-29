document.addEventListener('DOMContentLoaded', function () {
 var CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
 var allData = [];
 var filteredData = [];
 var deleteId = null;
 var currentPage = 1;
 var perPage = 8;

 function loadDropdowns() {
 fetch('/admin/airplanes/data', {headers:{'Accept':'application/json'}})
 .then(function(r){return r.json();})
 .then(function(data){
 var planes = data.airplanes || [];
 var sel = document.getElementById('airplaneId');
 sel.innerHTML = '<option value="">Select airplane</option>';
 planes.forEach(function(a){
 sel.innerHTML += '<option value="'+a.id+'">'+a.registration_number+' — '+(a.model||'')+'</option>';
 });
 });
 fetch('/admin/airports/data', {headers:{'Accept':'application/json'}})
 .then(function(r){return r.json();})
 .then(function(data){
 var ports = data.airports || [];
 var o = document.getElementById('originAirportId');
 var d = document.getElementById('destAirportId');
 o.innerHTML = '<option value="">Select origin</option>';
 d.innerHTML = '<option value="">Select destination</option>';
 ports.forEach(function(a){
 var opt = '<option value="'+a.id+'">'+a.iata_code+' — '+a.name+'</option>';
 o.innerHTML += opt;
 d.innerHTML += opt;
 });
 });
 }

 function loadFlights() {
 fetch('/admin/flights/data', {headers:{'Accept':'application/json'}})
 .then(function(r){return r.json();})
 .then(function(data){ allData = data.flights || []; filterData(); })
 .catch(function(){ document.getElementById('flightsTable').innerHTML = '<tr><td colspan="10" class="px-6 py-12 text-center text-sm text-red-400">Failed to load</td></tr>'; });
 }

 function filterData() {
 var search = document.getElementById('searchInput').value.toLowerCase();
 var status = document.getElementById('statusFilter').value;
 filteredData = allData.filter(function(f){
 var ms = f.flight_number.toLowerCase().includes(search)||(f.origin_code||'').toLowerCase().includes(search)||(f.dest_code||'').toLowerCase().includes(search);
 var mst = !status || f.status === status;
 return ms && mst;
 });
 currentPage = 1;
 renderPaginated();
 }

 function renderPaginated() {
 var tp = Math.ceil(filteredData.length/perPage)||1;
 if(currentPage>tp) currentPage=tp;
 var s=(currentPage-1)*perPage, e=s+perPage;
 var pd = filteredData.slice(s,e);
 document.getElementById('totalCount').textContent = filteredData.length+' flights';
 document.getElementById('paginationInfo').textContent = 'Showing '+(filteredData.length===0?0:s+1)+'–'+Math.min(e,filteredData.length)+' of '+filteredData.length;
 renderTable(pd,s); renderCards(pd); renderPagination(tp);
 }

 function fdt(dt){if(!dt)return'—';var d=new Date(dt);var mo=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];var h=d.getHours(),m=d.getMinutes(),ap=h>=12?'PM':'AM';h=h%12;if(h===0)h=12;return mo[d.getMonth()]+' '+d.getDate()+', '+d.getFullYear()+' '+h+':'+(m<10?'0':'')+m+' '+ap;}
 function tli(dt){if(!dt)return'';var d=new Date(dt);return d.getFullYear()+'-'+('0'+(d.getMonth()+1)).slice(-2)+'-'+('0'+d.getDate()).slice(-2)+'T'+('0'+d.getHours()).slice(-2)+':'+('0'+d.getMinutes()).slice(-2);}

 function renderTable(list,start) {
 var tb = document.getElementById('flightsTable');
 if(!list.length){tb.innerHTML='<tr><td colspan="10" class="px-6 py-12 text-center text-sm text-slate-400">No flights found</td></tr>';return;}
 var h='';
 list.forEach(function(f,i){
 h+='<tr class="border-b border-slate-50 hover:bg-slate-50/50">';
 h+='<td class="px-5 py-3.5 text-xs font-semibold text-slate-500">#'+(start+i+1)+'</td>';
 h+='<td class="px-5 py-3.5"><span class="flight-badge">'+f.flight_number+'</span></td>';
 h+='<td class="px-5 py-3.5 text-xs text-slate-600">'+(f.airplane_reg||'—')+'</td>';
 h+='<td class="px-5 py-3.5"><span class="route-arrow"><span class="code">'+(f.origin_code||'?')+'</span><span class="arrow">→</span><span class="code">'+(f.dest_code||'?')+'</span></span></td>';
 h+='<td class="px-5 py-3.5 text-xs text-slate-600">'+fdt(f.departure_at)+'</td>';
 h+='<td class="px-5 py-3.5 text-xs text-slate-600">'+fdt(f.arrival_at)+'</td>';
 h+='<td class="px-5 py-3.5 text-xs font-semibold text-slate-800">₱'+Number(f.base_price).toLocaleString()+'</td>';
 h+='<td class="px-5 py-3.5 text-xs text-slate-600">'+f.available_seats+'</td>';
 h+='<td class="px-5 py-3.5"><span class="status-'+f.status+'">'+f.status+'</span></td>';
 h+='<td class="px-5 py-3.5"><div class="flex items-center gap-2"><button class="action-btn edit" data-id="'+f.id+'"><i class="ph ph-pencil-simple text-sm"></i></button><button class="action-btn delete" data-id="'+f.id+'"><i class="ph ph-trash text-sm"></i></button></div></td>';
 h+='</tr>';
 });
 tb.innerHTML=h; bindActions();
 }

 function renderCards(list) {
 var c = document.getElementById('flightCards');
 if(!list.length){c.innerHTML='<p class="text-center text-sm text-slate-400 py-8">No flights</p>';return;}
 var h='';
 list.forEach(function(f){
 h+='<div class="mobile-card"><div class="flex items-center justify-between mb-3"><span class="flight-badge">'+f.flight_number+'</span><span class="status-'+f.status+'">'+f.status+'</span></div>';
 h+='<div class="flex items-center justify-center gap-3 mb-3 py-2 bg-slate-50 rounded-lg"><span class="text-sm font-bold">'+(f.origin_code||'?')+'</span><i class="ph ph-airplane-takeoff text-primary"></i><span class="text-sm font-bold">'+(f.dest_code||'?')+'</span></div>';
 h+='<div class="flex gap-2 pt-3 border-t border-slate-100"><button class="action-btn edit flex-1 !w-auto !rounded-lg" data-id="'+f.id+'"><i class="ph ph-pencil-simple text-sm"></i> Edit</button><button class="action-btn delete flex-1 !w-auto !rounded-lg" data-id="'+f.id+'"><i class="ph ph-trash text-sm"></i> Delete</button></div></div>';
 });
 c.innerHTML=h; bindActions();
 }

 function renderPagination(tp) {
 var pv=document.getElementById('prevPage'),nx=document.getElementById('nextPage'),pn=document.getElementById('pageNumbers');
 pv.disabled=currentPage<=1;nx.disabled=currentPage>=tp;
 var h='',sp=Math.max(1,currentPage-2),ep=Math.min(tp,currentPage+2);
 if(sp>1){h+='<button class="page-btn" data-page="1">1</button>';if(sp>2)h+='<span class="px-1 text-xs text-slate-400">...</span>';}
 for(var i=sp;i<=ep;i++)h+='<button class="page-btn '+(i===currentPage?'active':'')+'" data-page="'+i+'">'+i+'</button>';
 if(ep<tp){if(ep<tp-1)h+='<span class="px-1 text-xs text-slate-400">...</span>';h+='<button class="page-btn" data-page="'+tp+'">'+tp+'</button>';}
 pn.innerHTML=h;
 pn.querySelectorAll('.page-btn').forEach(function(b){b.addEventListener('click',function(){currentPage=parseInt(this.getAttribute('data-page'));renderPaginated();});});
 }
 document.getElementById('prevPage').addEventListener('click',function(){if(currentPage>1){currentPage--;renderPaginated();}});
 document.getElementById('nextPage').addEventListener('click',function(){if(currentPage<Math.ceil(filteredData.length/perPage)){currentPage++;renderPaginated();}});

 function bindActions() {
 document.querySelectorAll('.action-btn.edit').forEach(function(b){b.addEventListener('click',function(){editFlight(parseInt(this.getAttribute('data-id')));});});
 document.querySelectorAll('.action-btn.delete').forEach(function(b){b.addEventListener('click',function(){openDelete(parseInt(this.getAttribute('data-id')));});});
 }

 document.getElementById('searchInput').addEventListener('input', filterData);
 document.getElementById('statusFilter').addEventListener('change', filterData);

 var modal = document.getElementById('flightModal');
 document.getElementById('addBtn').addEventListener('click', function(){
 document.getElementById('modalTitle').textContent='Add Flight';
 document.getElementById('flightForm').reset();
 document.getElementById('flightId').value='';
 modal.classList.remove('hidden');
 });
 document.getElementById('closeModal').addEventListener('click',function(){modal.classList.add('hidden');});
 document.getElementById('cancelBtn').addEventListener('click',function(){modal.classList.add('hidden');});
 document.getElementById('modalOverlay').addEventListener('click',function(){modal.classList.add('hidden');});

 function editFlight(id) {
 var f=allData.find(function(x){return x.id===id;});
 if(!f)return;
 document.getElementById('modalTitle').textContent='Edit Flight';
 document.getElementById('flightId').value=f.id;
 document.getElementById('flightNumber').value=f.flight_number;
 document.getElementById('airplaneId').value=f.airplane_id;
 document.getElementById('originAirportId').value=f.origin_airport_id;
 document.getElementById('destAirportId').value=f.dest_airport_id;
 document.getElementById('departureAt').value=tli(f.departure_at);
 document.getElementById('arrivalAt').value=tli(f.arrival_at);
 document.getElementById('basePrice').value=f.base_price;
 document.getElementById('availableSeats').value=f.available_seats;
 document.getElementById('flightStatus').value=f.status;
 modal.classList.remove('hidden');
 }

 var deleteModal=document.getElementById('deleteModal');
 function openDelete(id){deleteId=id;deleteModal.classList.remove('hidden');}
 document.getElementById('cancelDelete').addEventListener('click',function(){deleteModal.classList.add('hidden');});
 document.getElementById('deleteOverlay').addEventListener('click',function(){deleteModal.classList.add('hidden');});
 document.getElementById('confirmDelete').addEventListener('click',function(){
 fetch('/admin/flights/'+deleteId+'/delete',{method:'POST',headers:{'X-CSRF-TOKEN':CSRF,'Accept':'application/json'}})
 .then(function(r){return r.json();})
 .then(function(res){deleteModal.classList.add('hidden');toast(res.message,res.message.toLowerCase().includes('cannot')?'error':'success');loadFlights();})
 .catch(function(){toast('Failed','error');});
 });

 // FORM SUBMIT — exactly like airports
 document.getElementById('flightForm').addEventListener('submit', function(e) {
 e.preventDefault();
 var id = document.getElementById('flightId').value;
 var payload = {
 flight_number: document.getElementById('flightNumber').value.trim(),
 airplane_id: document.getElementById('airplaneId').value,
 origin_airport_id: document.getElementById('originAirportId').value,
 dest_airport_id: document.getElementById('destAirportId').value,
 departure_at: document.getElementById('departureAt').value,
 arrival_at: document.getElementById('arrivalAt').value,
 base_price: document.getElementById('basePrice').value,
 available_seats: document.getElementById('availableSeats').value,
 status: document.getElementById('flightStatus').value
 };

 if(!payload.flight_number){toast('Flight number required.','error');return;}
 if(!payload.airplane_id){toast('Select airplane.','error');return;}
 if(!payload.origin_airport_id){toast('Select origin.','error');return;}
 if(!payload.dest_airport_id){toast('Select destination.','error');return;}
 if(!payload.departure_at){toast('Set departure.','error');return;}
 if(!payload.arrival_at){toast('Set arrival.','error');return;}
 if(!payload.base_price){toast('Enter price.','error');return;}
 if(!payload.available_seats){toast('Enter seats.','error');return;}
 if(payload.origin_airport_id===payload.dest_airport_id){toast('Same origin & dest.','error');return;}

 var url = id ? '/admin/flights/'+id+'/update' : '/admin/flights/store';
 var btn = document.getElementById('submitBtn');
 btn.disabled=true;
 btn.innerHTML='<div class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div> Saving...';

 fetch(url, {
 method: 'POST',
 headers: {'Content-Type':'application/json','X-CSRF-TOKEN':CSRF,'Accept':'application/json'},
 body: JSON.stringify(payload)
 })
 .then(function(r){
 btn.disabled=false;
 btn.innerHTML='<i class="ph ph-floppy-disk text-lg"></i> Save';
 if(r.ok){modal.classList.add('hidden');toast(id?'Flight updated':'Flight added','success');loadFlights();}
 else{r.json().then(function(err){toast(err.message||'Failed','error');});}
 })
 .catch(function(){
 btn.disabled=false;
 btn.innerHTML='<i class="ph ph-floppy-disk text-lg"></i> Save';
 toast('Network error','error');
 });
 });

 function toast(msg,type){
 var t=document.getElementById('toastNotif');
 document.getElementById('toastIcon').innerHTML=type==='success'?'<i class="ph-fill ph-check-circle text-lg text-emerald-500"></i>':'<i class="ph-fill ph-warning-circle text-lg text-red-500"></i>';
 document.getElementById('toastIcon').className='w-8 h-8 rounded-full flex items-center justify-center '+(type==='success'?'bg-emerald-50':'bg-red-50');
 document.getElementById('toastMsg').textContent=msg;
 t.classList.remove('hidden');
 setTimeout(function(){t.classList.add('hidden');},4000);
 }

 loadDropdowns();
 loadFlights();
});