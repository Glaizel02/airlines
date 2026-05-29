// Navbar Scroll Effect — stays dark, gets more opaque
window.onscroll = function() {
 var nav = document.getElementById('navbar');
 if (window.pageYOffset > 50) {
 nav.classList.add('bg-black/80');
 nav.classList.remove('bg-black/30');
 } else {
 nav.classList.add('bg-black/30');
 nav.classList.remove('bg-black/80');
 }
};
// Mobile Menu Toggle
function toggleMobileMenu() {
 document.getElementById('mobileMenu').classList.toggle('hidden');
}
// Filter Add-ons (no page reload)
function filterAddons(category) {
 const cards = document.querySelectorAll('.menu-card');
 const buttons = document.querySelectorAll('.filter-btn');
 buttons.forEach(btn => {
 btn.classList.remove('active-filter');
 btn.classList.add('bg-white', 'text-gray-500', 'border', 'border-gray-200');
 });
 event.target.classList.remove('bg-white', 'text-gray-500', 'border', 'border-gray-200');
 event.target.classList.add('active-filter');
 cards.forEach(card => {
 if (category === 'all' || card.dataset.category === category) {
 card.style.display = '';
 } else {
 card.style.display = 'none';
 }
 });
}
console.log("%c✅ SkyNest Add-ons Page Loaded!", "color: #9f1239; font-size: 16px; font-weight: bold");