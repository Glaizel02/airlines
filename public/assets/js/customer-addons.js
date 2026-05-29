document.addEventListener('DOMContentLoaded', function () {
 var CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
 var addons = window.ADDONS_DATA || [];
 var selectedBooking = null;
 var activeType = 'all';
 var pendingAddonId = null;
 var pendingAddonData = null;
 // Bind booking cards
 var bkCards = document.querySelectorAll('.ao-bk');
 for (var i = 0; i < bkCards.length; i++) {
 bkCards[i].addEventListener('click', function () {
 selectedBooking = {
 id: parseInt(this.getAttribute('data-id')),
 ref: this.getAttribute('data-ref'),
 origin: this.getAttribute('data-origin'),
 dest: this.getAttribute('data-dest'),
 flight: this.getAttribute('data-flight'),
 passenger: this.getAttribute('data-passenger'),
 class: this.getAttribute('data-class')
 };
 openShop();
 });
 }
 function openShop() {
 document.getElementById('stepBooking').classList.add('hidden');
 document.getElementById('stepShop').classList.remove('hidden');
 document.getElementById('shopTitle').textContent = selectedBooking.origin + ' → ' + selectedBooking.dest + ' Add-ons';
 document.getElementById('shopSub').textContent = selectedBooking.flight + ' · ' + selectedBooking.ref + ' · ' + selectedBooking.passenger;
 activeType = 'all';
 renderFilters();
 renderShop();
 loadMy();
 }
 function renderFilters() {
 var types = ['all'];
 for (var i = 0; i < addons.length; i++) {
 var t = addons[i].type || 'other';
 if (types.indexOf(t) === -1) types.push(t);
 }
 var html = '';
 for (var j = 0; j < types.length; j++) {
 html += '<button class="ao-fbtn ' + (types[j] === activeType ? 'active' : '') + '" data-type="' + types[j] + '">' + cap(types[j].replace('_', ' ')) + '</button>';
 }
 document.getElementById('catFilters').innerHTML = html;
 var btns = document.querySelectorAll('.ao-fbtn');
 for (var k = 0; k < btns.length; k++) {
 btns[k].addEventListener('click', function () {
 activeType = this.getAttribute('data-type');
 renderFilters();
 renderShop();
 });
 }
 }
 function renderShop() {
 var list = activeType === 'all' ? addons : addons.filter(function (a) { return (a.type || 'other') === activeType; });
 if (!list.length) {
 document.getElementById('shopGrid').innerHTML = '<p class="ao-muted" style="grid-column:1/-1;">No add-ons available.</p>';
 return;
 }
 var html = '';
 for (var i = 0; i < list.length; i++) {
 var a = list[i];
 html += '<div class="ao-item">';
 html += '<div class="ao-item-type"><i class="ph ' + typeIcon(a.type) + '"></i> ' + cap((a.type || 'other').replace('_', ' ')) + '</div>';
 html += '<div class="ao-item-name">' + a.name + '</div>';
 html += '<div class="ao-item-desc">' + (a.description || 'Enhance your flight.') + '</div>';
 html += '<div class="ao-item-bot">';
 html += '<div class="ao-item-price">₱' + num(a.price) + ' <span>/unit</span></div>';
 html += '<button class="ao-add-btn" data-aid="' + a.id + '" data-aname="' + a.name + '" data-aprice="' + a.price + '" data-atype="' + (a.type || 'other') + '"><i class="ph ph-plus"></i> Add</button>';
 html += '</div></div>';
 }
 document.getElementById('shopGrid').innerHTML = html;
 // Bind add — opens confirm modal
 var btns = document.querySelectorAll('.ao-add-btn');
 for (var j = 0; j < btns.length; j++) {
 btns[j].addEventListener('click', function () {
 pendingAddonId = parseInt(this.getAttribute('data-aid'));
 pendingAddonData = {
 name: this.getAttribute('data-aname'),
 price: this.getAttribute('data-aprice'),
 type: this.getAttribute('data-atype')
 };
 showConfirmModal();
 });
 }
 }
 function showConfirmModal() {
 document.getElementById('confirmName').textContent = pendingAddonData.name;
 document.getElementById('confirmType').textContent = cap(pendingAddonData.type.replace('_', ' '));
 document.getElementById('confirmPrice').textContent = '₱' + num(pendingAddonData.price);
 document.getElementById('confirmRef').textContent = selectedBooking.ref;
 document.getElementById('confirmModal').classList.remove('hidden');
 }
 // Cancel modal
 document.getElementById('confirmCancel').addEventListener('click', function () {
 document.getElementById('confirmModal').classList.add('hidden');
 pendingAddonId = null;
 pendingAddonData = null;
 });
 // Submit request
 document.getElementById('confirmSubmit').addEventListener('click', function () {
 if (!pendingAddonId || !selectedBooking) return;
 var btn = this;
 btn.disabled = true;
 btn.innerHTML = '<i class="ph ph-spinner"></i> Sending...';
 var xhr = new XMLHttpRequest();
 xhr.open('POST', '/customer/addons/store', true);
 xhr.setRequestHeader('Content-Type', 'application/json');
 xhr.setRequestHeader('X-CSRF-TOKEN', CSRF);
 xhr.setRequestHeader('Accept', 'application/json');
 xhr.onreadystatechange = function () {
 if (xhr.readyState === 4) {
 btn.disabled = false;
 btn.innerHTML = '<i class="ph ph-paper-plane-tilt"></i> Send Request';
 document.getElementById('confirmModal').classList.add('hidden');
 if (xhr.status === 200) {
 var res = JSON.parse(xhr.responseText);
 toast(res.message, 'success');
 loadMy();
 } else {
 try { toast(JSON.parse(xhr.responseText).message, 'error'); }
 catch (e) { toast('Request failed', 'error'); }
 }
 pendingAddonId = null;
 pendingAddonData = null;
 }
 };
 xhr.send(JSON.stringify({ booking_id: selectedBooking.id, addon_id: pendingAddonId, quantity: 1 }));
 });
 // Close modal on overlay click
 document.getElementById('confirmModal').addEventListener('click', function (e) {
 if (e.target === this) {
 this.classList.add('hidden');
 }
 });
 function loadMy() {
 var xhr = new XMLHttpRequest();
 xhr.open('GET', '/customer/addons/my?booking_id=' + selectedBooking.id, true);
 xhr.setRequestHeader('Accept', 'application/json');
 xhr.onreadystatechange = function () {
 if (xhr.readyState === 4 && xhr.status === 200) {
 try { renderMy(JSON.parse(xhr.responseText).my_addons || []); } catch (e) {}
 }
 };
 xhr.send();
 }
 function renderMy(list) {
 var el = document.getElementById('myAddonsList');
 if (!list.length) {
 el.innerHTML = '<p class="ao-muted">No add-ons requested yet. Browse below!</p>';
 document.getElementById('myTotal').textContent = '₱0';
 return;
 }
 var total = 0;
 var html = '';
 for (var i = 0; i < list.length; i++) {
 var m = list[i];
 var sub = m.price_at_booking * m.quantity;
 total += sub;
 html += '<div class="ao-my">';
 html += '<div class="ao-my-l">';
 html += '<div class="ao-my-ico"><i class="ph ' + typeIcon(m.type) + '"></i></div>';
 html += '<div><div class="ao-my-name">' + m.name + '</div>';
 html += '<div class="ao-my-det">Qty: ' + m.quantity + ' × ₱' + num(m.price_at_booking) + '</div></div>';
 html += '</div>';
 html += '<div class="ao-my-r">';
 html += '<span class="ao-status ' + m.status + '">' + cap(m.status) + '</span>';
 html += '<span class="ao-my-price">₱' + num(sub) + '</span>';
 if (m.status === 'pending') {
 html += '<button class="ao-rm" data-rid="' + m.id + '" title="Cancel request"><i class="ph ph-x"></i></button>';
 }
 html += '</div></div>';
 }
 el.innerHTML = html;
 document.getElementById('myTotal').textContent = '₱' + num(total);
 var rms = document.querySelectorAll('.ao-rm');
 for (var j = 0; j < rms.length; j++) {
 rms[j].addEventListener('click', function () {
 removeAddon(parseInt(this.getAttribute('data-rid')), this);
 });
 }
 }
 function removeAddon(id, btn) {
 btn.style.opacity = '0.4';
 var xhr = new XMLHttpRequest();
 xhr.open('POST', '/customer/addons/' + id + '/remove', true);
 xhr.setRequestHeader('X-CSRF-TOKEN', CSRF);
 xhr.setRequestHeader('Accept', 'application/json');
 xhr.onreadystatechange = function () {
 if (xhr.readyState === 4) {
 if (xhr.status === 200) { toast('Request cancelled', 'success'); loadMy(); }
 else {
 btn.style.opacity = '1';
 try { toast(JSON.parse(xhr.responseText).message, 'error'); }
 catch (e) { toast('Failed', 'error'); }
 }
 }
 };
 xhr.send();
 }
 // Back button
 document.getElementById('backBtn').addEventListener('click', function () {
 document.getElementById('stepShop').classList.add('hidden');
 document.getElementById('stepBooking').classList.remove('hidden');
 });
 function typeIcon(t) {
 var m = { meal:'ph-fork-knife', baggage:'ph-suitcase-rolling', wifi:'ph-wifi-high', insurance:'ph-shield-check', priority_boarding:'ph-star' };
 return m[t] || 'ph-package';
 }
 function cap(s) { return s ? s.charAt(0).toUpperCase() + s.slice(1) : ''; }
 function num(n) { return Number(n).toLocaleString(); }
 function toast(msg, type) {
 var t = document.getElementById('toastNotif');
 var ico = type === 'success' ? '<div style="width:32px;height:32px;border-radius:50%;background:#ecfdf5;display:flex;align-items:center;justify-content:center;"><i class="ph-fill ph-check-circle" style="font-size:16px;color:#10b981;"></i></div>' : '<div style="width:32px;height:32px;border-radius:50%;background:#fef2f2;display:flex;align-items:center;justify-content:center;"><i class="ph-fill ph-warning-circle" style="font-size:16px;color:#ef4444;"></i></div>';
 document.getElementById('toastIcon').innerHTML = ico;
 document.getElementById('toastMsg').textContent = msg;
 t.classList.remove('hidden');
 setTimeout(function () { t.classList.add('hidden'); }, 3500);
 }
});