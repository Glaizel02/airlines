document.addEventListener('DOMContentLoaded', function () {
 var sidebar = document.getElementById('sidebar');
 var overlay = document.getElementById('sidebarOverlay');
 var toggle = document.getElementById('menuToggle');
 var notifToggle = document.getElementById('notifToggle');
 var notifDropdown = document.getElementById('notifDropdown');
 var profileToggle = document.getElementById('profileToggle');
 var profileDropdown = document.getElementById('profileDropdown');
 if (toggle) {
 toggle.addEventListener('click', function () {
 sidebar.classList.toggle('-translate-x-full');
 overlay.classList.toggle('hidden');
 });
 }
 if (overlay) {
 overlay.addEventListener('click', function () {
 sidebar.classList.add('-translate-x-full');
 overlay.classList.add('hidden');
 });
 }
 if (notifToggle && notifDropdown) {
 notifToggle.addEventListener('click', function (e) {
 e.stopPropagation();
 notifDropdown.classList.toggle('hidden');
 if (profileDropdown) profileDropdown.classList.add('hidden');
 });
 }
 if (profileToggle && profileDropdown) {
 profileToggle.addEventListener('click', function (e) {
 e.stopPropagation();
 profileDropdown.classList.toggle('hidden');
 if (notifDropdown) notifDropdown.classList.add('hidden');
 });
 }
 if (profileDropdown) {
 profileDropdown.addEventListener('click', function (e) {
 e.stopPropagation();
 });
 }
 if (notifDropdown) {
 notifDropdown.addEventListener('click', function (e) {
 e.stopPropagation();
 });
 }
 document.addEventListener('click', function () {
 if (notifDropdown) notifDropdown.classList.add('hidden');
 if (profileDropdown) profileDropdown.classList.add('hidden');
 });
});