// Navbar Scroll Effect
window.addEventListener('scroll', () => {
 const navbar = document.getElementById('navbar');
 if (navbar) {
 if (window.scrollY > 100) {
 navbar.classList.add('nav-scrolled');
 } else {
 navbar.classList.remove('nav-scrolled');
 }
 }
});
// Mobile Menu Toggle
function toggleMobileMenu() {
 const menu = document.getElementById('mobileMenu');
 if (menu) {
 menu.classList.toggle('hidden');
 }
}
// Flight Filter (no page reload)
function filterFlights(region) {
 const cards = document.querySelectorAll('.flight-card');
 const buttons = document.querySelectorAll('.filter-btn');
 buttons.forEach(btn => {
 btn.classList.remove('bg-rose-600', 'text-white', 'shadow-lg', 'shadow-rose-900/20');
 btn.classList.add('bg-white', 'text-gray-500', 'border', 'border-gray-200');
 });
 const activeBtn = document.getElementById('filter-' + region);
 if (activeBtn) {
 activeBtn.classList.remove('bg-white', 'text-gray-500', 'border', 'border-gray-200');
 activeBtn.classList.add('bg-rose-600', 'text-white', 'shadow-lg', 'shadow-rose-900/20');
 }
 cards.forEach(card => {
 if (region === 'all' || card.dataset.region === region) {
 card.style.display = '';
 } else {
 card.style.display = 'none';
 }
 });
}
console.log("%c✅ SkyNest Flights Page Loaded!", "color: #9f1239; font-size: 16px; font-weight: bold");