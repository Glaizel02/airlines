document.addEventListener('DOMContentLoaded', function () {
 var CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
 var selectedBooking = null;
 var selectedSeatId = null;
 // Bind cards
 var cards = document.querySelectorAll('.ss-booking');
 for (var i = 0; i < cards.length; i++) {
 cards[i].addEventListener('click', function () {
 selectedBooking = {
 id: parseInt(this.getAttribute('data-id')),
 airplane_id: parseInt(this.getAttribute('data-airplane')),
 flight_id: parseInt(this.getAttribute('data-flight')),
 booking_reference: this.getAttribute('data-ref'),
 class: this.getAttribute('data-class'),
 origin_code: this.getAttribute('data-origin'),
 dest_code: this.getAttribute('data-dest'),
 flight_number: this.getAttribute('data-flightnum'),
 model: this.getAttribute('data-model'),
 passenger: this.getAttribute('data-passenger')
 };
 openSeatMap();
 });
 }
 function openSeatMap() {
 document.getElementById('stepSelectBooking').classList.add('hidden');
 document.getElementById('stepSeatMap').classList.remove('hidden');
 document.getElementById('mapTitle').textContent = selectedBooking.origin_code + ' → ' + selectedBooking.dest_code;
 document.getElementById('mapSubtitle').textContent = selectedBooking.flight_number + ' · ' + selectedBooking.booking_reference + ' · ' + cap(selectedBooking.class) + ' Class';
 document.getElementById('mapAircraft').textContent = selectedBooking.model || 'Aircraft';
 document.getElementById('confirmSection').classList.add('hidden');
 selectedSeatId = null;
 document.getElementById('seatGrid').innerHTML = '<div style="text-align:center;padding:60px 0;"><div style="width:32px;height:32px;border:3px solid rgba(225,29,72,0.15);border-top-color:#e11d48;border-radius:50%;animation:spin 0.6s linear infinite;margin:0 auto 14px;"></div><p style="font-size:13px;color:#94a3b8;font-weight:600;">Loading seats...</p></div><style>@keyframes spin{to{transform:rotate(360deg)}}</style>';
 var xhr = new XMLHttpRequest();
 xhr.open('GET', '/customer/seat-selection/map?airplane_id=' + selectedBooking.airplane_id + '&flight_id=' + selectedBooking.flight_id, true);
 xhr.setRequestHeader('Accept', 'application/json');
 xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
 xhr.onreadystatechange = function () {
 if (xhr.readyState === 4) {
 if (xhr.status === 200) {
 try { renderSeats(JSON.parse(xhr.responseText).seats || []); }
 catch (e) { document.getElementById('seatGrid').innerHTML = '<p style="text-align:center;color:#ef4444;font-size:13px;padding:50px 0;">Error parsing seat data</p>'; }
 } else {
 document.getElementById('seatGrid').innerHTML = '<p style="text-align:center;color:#ef4444;font-size:13px;padding:50px 0;">Failed to load seats (Error ' + xhr.status + ')</p>';
 }
 }
 };
 xhr.send();
 }
 function renderSeats(seats) {
 if (!seats.length) {
 document.getElementById('seatGrid').innerHTML = '<p style="text-align:center;color:#94a3b8;font-size:13px;padding:50px 0;">No seats configured for this aircraft.</p>';
 return;
 }
 var rows = {};
 for (var i = 0; i < seats.length; i++) {
 var rn = seats[i].seat_number.replace(/[A-Z]/g, '');
 if (!rows[rn]) rows[rn] = [];
 rows[rn].push(seats[i]);
 }
 var keys = Object.keys(rows).sort(function (a, b) { return parseInt(a) - parseInt(b); });
 var sample = rows[keys[0]];
 var half = Math.floor(sample.length / 2);
 var html = '<div style="display:flex;align-items:center;gap:5px;margin-bottom:10px;"><div class="row-label"></div>';
 for (var h = 0; h < sample.length; h++) {
 if (h === half) html += '<div class="seat-gap"></div>';
 html += '<div class="col-label">' + sample[h].seat_number.replace(/[0-9]/g, '') + '</div>';
 }
 html += '</div>';
 for (var r = 0; r < keys.length; r++) {
 var row = rows[keys[r]];
 var rh = Math.floor(row.length / 2);
 html += '<div style="display:flex;align-items:center;gap:5px;"><div class="row-label">' + keys[r] + '</div>';
  for (var j = 0; j < row.length; j++) {
 if (j === rh) html += '<div class="seat-gap"></div>';
 var s = row[j];
 var cls = s.is_taken ? 'seat-taken' : (s.class === 'first' ? 'seat-first' : (s.class === 'business' ? 'seat-business' : 'seat-available'));
 html += '<div class="seat-cell ' + cls + '" data-id="' + s.id + '" data-num="' + s.seat_number + '" data-class="' + s.class + '" data-pos="' + s.position + '" data-taken="' + (s.is_taken ? '1' : '0') + '">' + s.seat_number + '</div>';
 }
 html += '</div>';
 }
 document.getElementById('seatGrid').innerHTML = html;
 // Bind seat clicks
 var cells = document.querySelectorAll('.seat-cell[data-taken="0"]');
 for (var k = 0; k < cells.length; k++) {
 cells[k].addEventListener('click', function () {
 var sc = this.getAttribute('data-class');
 if (sc !== selectedBooking.class) {
 toast('This is a ' + cap(sc) + ' class seat. Your booking is ' + cap(selectedBooking.class) + ' class.', 'error');
 return;
 }
 var prev = document.querySelector('.seat-selected');
 if (prev) {
 prev.classList.remove('seat-selected');
 var pc = prev.getAttribute('data-class');
 prev.classList.add(pc === 'business' ? 'seat-business' : (pc === 'first' ? 'seat-first' : 'seat-available'));
 }
 this.classList.remove('seat-available', 'seat-business', 'seat-first');
 this.classList.add('seat-selected');
 selectedSeatId = parseInt(this.getAttribute('data-id'));
 document.getElementById('selectedSeatLabel').textContent = this.getAttribute('data-num');
 document.getElementById('selectedSeatInfo').textContent = cap(sc) + ' Class · ' + cap(this.getAttribute('data-pos')) + ' Seat';
 document.getElementById('confirmSection').classList.remove('hidden');
 });
 }
 }
 // Back button
 document.getElementById('backBtn').addEventListener('click', function () {
 document.getElementById('stepSeatMap').classList.add('hidden');
 document.getElementById('stepSelectBooking').classList.remove('hidden');
 });
 // Confirm seat
 document.getElementById('confirmSeatBtn').addEventListener('click', function () {
 if (!selectedBooking || !selectedSeatId) return;
 var btn = this;
 btn.disabled = true;
 btn.innerHTML = '<div style="width:16px;height:16px;border:2.5px solid rgba(255,255,255,0.3);border-top-color:#fff;border-radius:50%;animation:spin 0.5s linear infinite;display:inline-block;"></div> Confirming...';
 var xhr = new XMLHttpRequest();
 xhr.open('POST', '/customer/seat-selection/store', true);
 xhr.setRequestHeader('Content-Type', 'application/json');
 xhr.setRequestHeader('X-CSRF-TOKEN', CSRF);
 xhr.setRequestHeader('Accept', 'application/json');
 xhr.onreadystatechange = function () {
 if (xhr.readyState === 4) {
 btn.disabled = false;
 btn.innerHTML = '<i class="ph ph-check-circle"></i> Confirm Seat';
 if (xhr.status === 200) {
 try {
 var res = JSON.parse(xhr.responseText);
 showSuccess(res.data);
 } catch (e) {
 toast('Seat assigned!', 'success');
 setTimeout(function () { window.location.reload(); }, 1200);
 }
 } else {
 try { toast(JSON.parse(xhr.responseText).message, 'error'); }
 catch (e) { toast('Failed to assign seat.', 'error'); }
 }
 }
 };
 xhr.send(JSON.stringify({ booking_id: selectedBooking.id, seat_id: selectedSeatId }));
 });
 // Show success modal
 function showSuccess(data) {
 document.getElementById('successRef').textContent = data.booking_reference || '—';
 document.getElementById('successOrigin').textContent = data.route ? data.route.split(' → ')[0] : '—';
 document.getElementById('successDest').textContent = data.route ? data.route.split(' → ')[1] : '—';
 document.getElementById('successPassenger').textContent = data.passenger_name || '—';
 document.getElementById('successFlight').textContent = data.flight_number || '—';
 document.getElementById('successSeat').textContent = data.seat_number || '—';
 document.getElementById('successClass').textContent = data.seat_class || '—';
 document.getElementById('successPosition').textContent = data.seat_position || '—';
 document.getElementById('successDate').textContent = fmtDate(data.departure);
 document.getElementById('successModal').classList.remove('hidden');
 }
 // Done button
 document.getElementById('successDone').addEventListener('click', function () {
 window.location.reload();
 });
 // Close modal on overlay click
 document.getElementById('successModal').addEventListener('click', function (e) {
 if (e.target === this) {
 window.location.reload();
 }
 });
 function cap(s) { return s ? s.charAt(0).toUpperCase() + s.slice(1) : ''; }
 function fmtDate(dt) {
 if (!dt) return '—';
 var d = new Date(dt);
 var mo = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
 return mo[d.getMonth()] + ' ' + d.getDate() + ', ' + d.getFullYear();
 }
 function toast(msg, type) {
 var t = document.getElementById('toastNotif');
 document.getElementById('toastIcon').innerHTML = type === 'success' ? '<i class="ph-fill ph-check-circle text-lg text-emerald-500"></i>' : '<i class="ph-fill ph-warning-circle text-lg text-red-500"></i>';
 document.getElementById('toastIcon').className = 'w-8 h-8 rounded-full flex items-center justify-center ' + (type === 'success' ? 'bg-emerald-50' : 'bg-red-50');
 document.getElementById('toastMsg').textContent = msg;
 t.classList.remove('hidden');
 setTimeout(function () { t.classList.add('hidden'); }, 4000);
 }
});