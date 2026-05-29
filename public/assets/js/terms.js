// Smooth scroll to section
function scrollToSection(id) {
 const el = document.getElementById(id);
 if (el) {
 el.scrollIntoView({ behavior: 'smooth', block: 'start' });
 }
}
// Highlight active nav item on scroll
window.addEventListener('scroll', () => {
 const sections = document.querySelectorAll('.terms-section');
 const navItems = document.querySelectorAll('.terms-nav-item');
 let current = '';
 sections.forEach(section => {
 const sectionTop = section.offsetTop - 200;
 if (window.scrollY >= sectionTop) {
 current = section.getAttribute('id');
 }
 });
 navItems.forEach(item => {
 item.classList.remove('active');
 if (item.dataset.section === current) {
 item.classList.add('active');
 }
 });
});
console.log("%c✅ SkyNest Terms Page Loaded!", "color: #9f1239; font-size: 16px; font-weight: bold");