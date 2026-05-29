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
console.log("%c✅ SkyNest Seats Page Loaded!", "color: #9f1239; font-size: 16px; font-weight: bold");