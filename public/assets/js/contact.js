// Contact Form AJAX Submission
document.addEventListener('DOMContentLoaded', () => {
 const form = document.getElementById('contactForm');
 if (form) {
 form.addEventListener('submit', function(e) {
 e.preventDefault();
 const btn = form.querySelector('button[type="submit"]');
 const originalText = btn.textContent;
 btn.textContent = 'Sending...';
 btn.disabled = true;
 // Simulate AJAX submission (replace with actual route later)
 setTimeout(() => {
 btn.textContent = '✓ Message Sent!';
 btn.classList.remove('bg-rose-600');
 btn.classList.add('bg-emerald-600');
 form.reset();
 setTimeout(() => {
 btn.textContent = originalText;
 btn.classList.remove('bg-emerald-600');
 btn.classList.add('bg-rose-600');
 btn.disabled = false;
 }, 3000);
 }, 1500);
 });
 }
});
console.log("%c✅ SkyNest Contact Page Loaded!", "color: #9f1239; font-size: 16px; font-weight: bold");