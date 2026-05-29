// ============================================================
// SEARCHABLE DATA (flights, seats, addons — matches your pages)
// ============================================================
var searchData = [
 { name: 'DVO → NRT (Tokyo)', type: 'Flight', price: '₱12,500', url: '/flights', tags: 'davao tokyo narita international japan' },
 { name: 'DVO → MNL (Manila)', type: 'Flight', price: '₱2,800', url: '/flights', tags: 'davao manila domestic philippines' },
 { name: 'DVO → SYD (Sydney)', type: 'Flight', price: '₱24,000', url: '/flights', tags: 'davao sydney australia international' },
 { name: 'Standard Choice Seat', type: 'Seat', price: '₱0.00', url: '/seats', tags: 'economy standard rows basic' },
 { name: 'Extra Legroom Seat', type: 'Seat', price: '₱850', url: '/seats', tags: 'legroom exit row upgrade comfort' },
 { name: 'Sky-Suite Solo', type: 'Seat', price: '₱4,500', url: '/seats', tags: 'luxury first class suite private bed' },
 { name: 'Extra 20kg Baggage', type: 'Add-on', price: '₱1,200', url: '/addons', tags: 'baggage luggage extra weight checked' },
 { name: 'SkyNest Lounge Access', type: 'Add-on', price: '₱2,500', url: '/addons', tags: 'lounge vip premium airport ground' },
 { name: 'Gourmet Bento Box', type: 'Add-on', price: '₱650', url: '/addons', tags: 'meal food dining inflight bento japanese' },
 { name: 'Unlimited Sky-WiFi', type: 'Add-on', price: '₱499', url: '/addons', tags: 'wifi internet connected inflight streaming' },
 { name: 'Fast-Track Boarding', type: 'Add-on', price: '₱350', url: '/addons', tags: 'priority boarding fast queue skip ground' },
 { name: 'SkyGuard Insurance', type: 'Add-on', price: '₱850', url: '/addons', tags: 'insurance protection coverage safety delay' },
 { name: 'Economy Class', type: 'Seat Class', price: 'From ₱3,500', url: '/seats', tags: 'economy cheap budget affordable' },
 { name: 'Business Class', type: 'Seat Class', price: 'From ₱12,000', url: '/seats', tags: 'business premium comfort upgrade' },
 { name: 'First Class', type: 'Seat Class', price: 'From ₱28,000', url: '/seats', tags: 'first class luxury top vip exclusive' },
];
// ============================================================
// NAVBAR SCROLL — dark to darker
// ============================================================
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
// ============================================================
// MOBILE MENU
// ============================================================
function toggleMobileMenu() {
 var menu = document.getElementById('mobileMenu');
 if (menu) menu.classList.toggle('hidden');
}
document.addEventListener('DOMContentLoaded', function() {
 var mobileLinks = document.querySelectorAll('#mobileMenu a');
 mobileLinks.forEach(function(link) {
 link.addEventListener('click', function() {
 document.getElementById('mobileMenu').classList.add('hidden');
 });
 });
});
window.addEventListener('resize', function() {
 if (window.innerWidth >= 1024) {
 var menu = document.getElementById('mobileMenu');
 if (menu) menu.classList.add('hidden');
 }
});
// ============================================================
// SEARCH — inline expand + live results dropdown
// ============================================================
var searchOpen = false;
function toggleSearch() {
 var input = document.getElementById('navSearchInput');
 var results = document.getElementById('searchResults');
 if (!input) return;
 searchOpen = !searchOpen;
 if (searchOpen) {
 input.classList.add('expanded');
 input.focus();
 } else {
 input.classList.remove('expanded');
 input.value = '';
 if (results) results.classList.add('hidden');
 }
}
document.addEventListener('DOMContentLoaded', function() {
 var input = document.getElementById('navSearchInput');
 if (!input) return;
 // Live search as user types
 input.addEventListener('input', function() {
 var query = input.value.trim().toLowerCase();
 var results = document.getElementById('searchResults');
 var list = document.getElementById('searchResultsList');
 var noResults = document.getElementById('searchNoResults');
 if (query.length < 2) {
 results.classList.add('hidden');
 return;
 }
 // Filter data
 var matches = searchData.filter(function(item) {
 return item.name.toLowerCase().includes(query) ||
 item.type.toLowerCase().includes(query) ||
 item.tags.toLowerCase().includes(query);
 });
 results.classList.remove('hidden');
 if (matches.length === 0) {
 list.innerHTML = '';
 noResults.classList.remove('hidden');
 return;
 }
 noResults.classList.add('hidden');
 var html = '';
 matches.forEach(function(item) {
 html += '<a href="' + item.url + '" class="flex justify-between items-center px-5 py-3 hover:bg-rose-50 transition border-b border-gray-50 last:border-0">';
 html += '<div>';
 html += '<p class="text-sm font-semibold text-gray-900">' + item.name + '</p>';
 html += '<p class="text-[10px] text-rose-600 font-bold uppercase tracking-widest">' + item.type + '</p>';
 html += '</div>';
 html += '<span class="text-sm font-bold text-gray-700">' + item.price + '</span>';
 html += '</a>';
 });
 list.innerHTML = html;
 });
 // Submit on Enter
 input.addEventListener('keydown', function(e) {
 if (e.key === 'Enter') {
 e.preventDefault();
 var query = input.value.trim();
 if (query !== '') {
 window.location.href = '/flights?search=' + encodeURIComponent(query);
 }
 }
 });
 // Close on Escape
 input.addEventListener('keydown', function(e) {
 if (e.key === 'Escape') {
 input.classList.remove('expanded');
 input.value = '';
 searchOpen = false;
 document.getElementById('searchResults').classList.add('hidden');
 }
 });
 // Close search on click outside
 document.addEventListener('click', function(e) {
 var wrapper = document.getElementById('searchWrapper');
 if (wrapper && !wrapper.contains(e.target)) {
 input.classList.remove('expanded');
 input.value = '';
 searchOpen = false;
 document.getElementById('searchResults').classList.add('hidden');
 }
 });
});
// ============================================================
// CART SIDEBAR
// ============================================================
var cart = JSON.parse(localStorage.getItem('skynest_cart')) || [];
function toggleCart() {
 var sidebar = document.getElementById('cartSidebar');
 var overlay = document.getElementById('cartOverlay');
 if (!sidebar || !overlay) return;
 var isOpen = sidebar.classList.contains('cart-open');
 if (isOpen) {
 sidebar.classList.remove('cart-open');
 overlay.classList.add('hidden');
 document.body.style.overflow = '';
 } else {
 sidebar.classList.add('cart-open');
 overlay.classList.remove('hidden');
 document.body.style.overflow = 'hidden';
 renderCart();
 }
}
function addToCart(name, price) {
 var existing = cart.find(function(item) { return item.name === name; });
 if (existing) {
 existing.qty += 1;
 } else {
 cart.push({ name: name, price: price, qty: 1 });
 }
 saveCart();
 updateCartCount();
 showNotification(name + ' added to cart!');
}
function removeFromCart(index) {
 cart.splice(index, 1);
 saveCart();
 renderCart();
 updateCartCount();
}
function clearCart() {
 cart = [];
 saveCart();
 renderCart();
 updateCartCount();
}
function saveCart() {
 localStorage.setItem('skynest_cart', JSON.stringify(cart));
}
function updateCartCount() {
 var countEl = document.getElementById('cartCount');
 var totalItems = cart.reduce(function(sum, item) { return sum + item.qty; }, 0);
 if (countEl) {
 if (totalItems > 0) {
 countEl.textContent = totalItems;
 countEl.classList.remove('hidden');
 } else {
 countEl.classList.add('hidden');
 }
 }
}
function renderCart() {
 var emptyEl = document.getElementById('cartEmpty');
 var listEl = document.getElementById('cartList');
 var footerEl = document.getElementById('cartFooter');
 var totalEl = document.getElementById('cartTotal');
 if (!listEl) return;
 if (cart.length === 0) {
 if (emptyEl) emptyEl.classList.remove('hidden');
 listEl.classList.add('hidden');
 if (footerEl) footerEl.classList.add('hidden');
 return;
 }
 if (emptyEl) emptyEl.classList.add('hidden');
 listEl.classList.remove('hidden');
 if (footerEl) footerEl.classList.remove('hidden');
 var html = '';
 var total = 0;
 cart.forEach(function(item, index) {
 var subtotal = item.price * item.qty;
 total += subtotal;
 html += '<div class="flex justify-between items-center bg-gray-50 rounded-2xl px-4 py-4">';
 html += '<div class="flex-1">';
 html += '<p class="text-gray-900 text-sm font-bold">' + item.name + '</p>';
 html += '<p class="text-gray-400 text-xs mt-1">₱' + item.price.toLocaleString() + ' × ' + item.qty + ' = <span class="text-rose-600 font-medium">₱' + subtotal.toLocaleString() + '</span></p>';
 html += '</div>';
 html += '<button onclick="removeFromCart(' + index + ')" class="ml-3 w-9 h-9 rounded-full bg-red-50 hover:bg-red-100 flex items-center justify-center text-red-500 transition">';
 html += '<i class="fa-solid fa-trash-can text-xs"></i>';
 html += '</button>';
 html += '</div>';
 });
 listEl.innerHTML = html;
 if (totalEl) totalEl.textContent = '₱' + total.toLocaleString() + '.00';
}
// ============================================================
// TOAST NOTIFICATION
// ============================================================
function showNotification(message) {
 var existing = document.getElementById('toast-notification');
 if (existing) existing.remove();
 var toast = document.createElement('div');
 toast.id = 'toast-notification';
 toast.className = 'fixed bottom-6 left-6 sm:left-auto sm:right-6 z-50 bg-gray-900 text-white px-6 py-4 rounded-2xl shadow-xl flex items-center gap-3';
 toast.innerHTML = '<i class="fa-solid fa-circle-check text-emerald-400"></i><span class="text-sm">' + message + '</span>';
 document.body.appendChild(toast);
 setTimeout(function() {
 toast.style.transition = 'opacity 0.5s ease';
 toast.style.opacity = '0';
 setTimeout(function() { toast.remove(); }, 500);
 }, 3000);
}
// ============================================================
// FLASH AUTO-DISMISS
// ============================================================
setTimeout(function() {
 ['flash-success', 'flash-error'].forEach(function(id) {
 var el = document.getElementById(id);
 if (el) {
 el.style.transition = 'opacity 0.5s ease';
 el.style.opacity = '0';
 setTimeout(function() { el.remove(); }, 500);
 }
 });
}, 4000);
// ============================================================
// CSRF
// ============================================================
var csrfMeta = document.querySelector('meta[name="csrf-token"]');
if (csrfMeta) window.CSRF_TOKEN = csrfMeta.getAttribute('content');
// ============================================================
// INIT
// ============================================================
document.addEventListener('DOMContentLoaded', function() {
 updateCartCount();
});
console.log("%c✅ SkyNest Airlines Loaded!", "color: #9f1239; font-size: 16px; font-weight: bold");