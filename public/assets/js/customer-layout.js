document.addEventListener('DOMContentLoaded', function () {
 var CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
 var sidebar = document.getElementById('sidebar');
 var overlay = document.getElementById('sidebarOverlay');
 var menuToggle = document.getElementById('menuToggle');
 var profileToggle = document.getElementById('profileToggle');
 var profileDropdown = document.getElementById('profileDropdown');
 var notifToggle = document.getElementById('notifToggle');
 var notifDropdown = document.getElementById('notifDropdown');
 var notifDot = document.getElementById('notifDot');
 var notifList = document.getElementById('notifList');
 var notifClear = document.getElementById('notifClear');
 if (menuToggle) {
 menuToggle.addEventListener('click', function () {
 sidebar.classList.toggle('open');
 overlay.classList.toggle('hidden');
 });
 }
 if (overlay) {
 overlay.addEventListener('click', function () {
 sidebar.classList.remove('open');
 overlay.classList.add('hidden');
 });
 }
 profileToggle.addEventListener('click', function (e) {
 e.stopPropagation();
 profileDropdown.classList.toggle('hidden');
 notifDropdown.classList.add('hidden');
 });
 notifToggle.addEventListener('click', function (e) {
 e.stopPropagation();
 notifDropdown.classList.toggle('hidden');
 profileDropdown.classList.add('hidden');
 });
 document.addEventListener('click', function (e) {
 if (!document.getElementById('profileWrapper').contains(e.target)) {
 profileDropdown.classList.add('hidden');
 }
 if (!document.getElementById('notifWrapper').contains(e.target)) {
 notifDropdown.classList.add('hidden');
 }
 });
 function loadNotifications() {
 var xhr = new XMLHttpRequest();
 xhr.open('GET', '/customer/notifications', true);
 xhr.setRequestHeader('Accept', 'application/json');
 xhr.onload = function () {
 if (xhr.status === 200) {
 var data = JSON.parse(xhr.responseText);
 var notifications = data.notifications || [];
 if (notifications.length > 0) {
 notifDot.style.display = 'block';
 var html = '';
 notifications.forEach(function (n) {
 html += '<div class="flex gap-3 px-4 py-3 border-b border-slate-50 hover:bg-slate-50 transition-colors">';
 html += '<div class="flex-1"><p class="text-[12px] text-slate-700 leading-relaxed">' + n.message + '</p>';
 html += '<span class="text-[10px] text-slate-400">' + n.time + '</span></div></div>';
 });
 notifList.innerHTML = html;
 } else {
 notifDot.style.display = 'none';
 notifList.innerHTML = '<div class="flex flex-col items-center gap-2 py-8 text-slate-300"><i class="ph ph-bell-slash text-2xl"></i><p class="text-[11px]">No notifications</p></div>';
 }
 }
 };
 xhr.send();
 }
 notifClear.addEventListener('click', function () {
 var xhr = new XMLHttpRequest();
 xhr.open('POST', '/customer/notifications/clear', true);
 xhr.setRequestHeader('Content-Type', 'application/json');
 xhr.setRequestHeader('X-CSRF-TOKEN', CSRF);
 xhr.onload = function () {
 notifDot.style.display = 'none';
 notifList.innerHTML = '<div class="flex flex-col items-center gap-2 py-8 text-slate-300"><i class="ph ph-bell-slash text-2xl"></i><p class="text-[11px]">No notifications</p></div>';
 };
 xhr.send();
 });
 loadNotifications();
 setInterval(loadNotifications, 30000);
});