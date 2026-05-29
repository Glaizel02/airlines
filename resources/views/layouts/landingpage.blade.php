<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <meta name="csrf-token" content="{{ csrf_token() }}">
 <title>@yield('title', 'SkyNest Airlines - Fly in Comfort & Luxury')</title>
 <script src="https://cdn.tailwindcss.com"></script>
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
 <link rel="stylesheet" href="{{ asset('assets/css/home.css') }}">
 @stack('styles')
</head>
<body class="bg-gray-50">
 <!-- Navbar -->
 <nav id="navbar" class="fixed top-0 w-full z-50 transition-all duration-300 bg-black/30 backdrop-blur-md">
 <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 sm:py-5 flex justify-between items-center">
 <!-- Logo -->
 <div class="flex items-center gap-3">
 <div class="w-10 h-10 sm:w-11 sm:h-11 bg-rose-700 text-white rounded-2xl flex items-center justify-center text-2xl sm:text-3xl font-bold">✈</div>
 <span class="heading-font text-2xl sm:text-3xl font-bold tracking-tight text-white/90 hidden sm:inline">SkyNest</span>
 </div>
 <!-- Desktop Nav Links -->
 <div class="hidden lg:flex items-center gap-6 xl:gap-8 text-gray-100 font-medium">
 <a href="{{ route('home') }}" class="hover:text-rose-300 transition">Home</a>
 <a href="{{ route('flights.public') }}" class="hover:text-rose-300 transition">Flights</a>
 <a href="{{ route('seats.public') }}" class="hover:text-rose-300 transition">Seats</a>
 <a href="{{ route('addons.public') }}" class="hover:text-rose-300 transition">Add-ons</a>
 <a href="{{ route('terms') }}" class="hover:text-rose-300 transition">Terms</a>
 <a href="{{ route('contact') }}" class="hover:text-rose-300 transition">Contact</a>
 </div>
 <!-- Search + Cart + Auth -->
 <div class="flex items-center gap-2 sm:gap-3">
 <!-- Search -->
 <div class="relative" id="searchWrapper">
 <div class="flex items-center">
 <input type="text" id="navSearchInput" placeholder="Search flights, destinations..."
 class="nav-search-input w-0 opacity-0 bg-white/10 border border-white/20 text-white placeholder-gray-400 rounded-full py-2 px-4 text-sm focus:outline-none transition-all duration-300"
 autocomplete="off">
 <button onclick="toggleSearch()" id="searchBtn" class="w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition" title="Search">
 <i class="fa-solid fa-magnifying-glass text-sm"></i>
 </button>
 </div>
 <!-- Search Results Dropdown -->
 <div id="searchResults" class="hidden absolute top-full right-0 mt-2 w-72 sm:w-80 bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden z-[100]">
 <div id="searchResultsList" class="max-h-80 overflow-y-auto"></div>
 <div id="searchNoResults" class="hidden p-6 text-center">
 <i class="fa-solid fa-plane-slash text-gray-300 text-2xl mb-2"></i>
 <p class="text-gray-400 text-sm">No results found</p>
 </div>
 </div>
 </div>
 <!-- Cart Button -->
 <button onclick="toggleCart()" class="relative w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition" title="Cart">
 <i class="fa-solid fa-cart-shopping text-sm"></i>
 <span id="cartCount" class="absolute -top-1 -right-1 w-5 h-5 bg-rose-600 text-white text-[10px] font-bold rounded-full flex items-center justify-center hidden">0</span>
 </button>
 <!-- Auth (Desktop) -->
 @guest
 <a href="{{ route('login') }}" class="hidden sm:inline-block px-5 py-2 text-white border border-white/70 hover:bg-white hover:text-gray-900 rounded-full font-medium transition text-sm">Login</a>
 <a href="{{ route('register') }}" class="hidden md:inline-block px-5 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-full font-medium transition text-sm">Register</a>
 @else
 <a href="{{ url('/dashboard') }}" class="hidden sm:inline-block px-5 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-full font-medium transition text-sm">Dashboard</a>
 @endguest
 <!-- Mobile Menu Button -->
 <button onclick="toggleMobileMenu()" class="lg:hidden w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition">
 <i class="fa-solid fa-bars text-sm"></i>
 </button>
 </div>
 </div>
 <!-- Mobile Menu -->
 <div id="mobileMenu" class="hidden lg:hidden bg-black/90 backdrop-blur-lg px-6 pb-6 pt-2 space-y-1 border-t border-white/10">
 <a href="{{ route('home') }}" class="block py-3 text-white hover:text-rose-300 transition">Home</a>
 <a href="{{ route('flights.public') }}" class="block py-3 text-white hover:text-rose-300 transition">Flights</a>
 <a href="{{ route('seats.public') }}" class="block py-3 text-white hover:text-rose-300 transition">Seats</a>
 <a href="{{ route('addons.public') }}" class="block py-3 text-white hover:text-rose-300 transition">Add-ons</a>
 <a href="{{ route('terms') }}" class="block py-3 text-white hover:text-rose-300 transition">Terms</a>
 <a href="{{ route('contact') }}" class="block py-3 text-white hover:text-rose-300 transition">Contact</a>
 @guest
 <div class="pt-4 flex flex-col gap-3 border-t border-white/10 mt-2">
 <a href="{{ route('login') }}" class="text-center py-3 text-white border border-white/50 rounded-full font-medium">Login</a>
 <a href="{{ route('register') }}" class="text-center py-3 bg-rose-600 text-white rounded-full font-medium">Register</a>
 </div>
 @else
 <div class="pt-4 border-t border-white/10 mt-2">
 <a href="{{ url('/dashboard') }}" class="block text-center py-3 bg-rose-600 text-white rounded-full font-medium">Dashboard</a>
 </div>
 @endguest
 </div>
 </nav>
 <!-- Cart Overlay -->
 <div id="cartOverlay" class="fixed inset-0 bg-black/50 z-[60] hidden" onclick="toggleCart()"></div>
 <!-- Cart Sidebar (Right Side) -->
 <div id="cartSidebar" class="fixed top-0 right-0 h-full w-full sm:w-96 bg-white z-[70] shadow-2xl translate-x-full transition-transform duration-300 flex flex-col">
 <!-- Cart Header -->
 <div class="flex justify-between items-center px-6 py-5 border-b border-gray-100">
 <div class="flex items-center gap-3">
 <i class="fa-solid fa-cart-shopping text-rose-600"></i>
 <h2 class="font-bold text-lg text-gray-900">Your Cart</h2>
 </div>
 <button onclick="toggleCart()" class="w-10 h-10 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-600 transition">
 <i class="fa-solid fa-xmark"></i>
 </button>
 </div>
 <!-- Cart Items -->
 <div id="cartItems" class="flex-1 overflow-y-auto px-6 py-4">
 <div id="cartEmpty" class="flex flex-col items-center justify-center h-full text-center">
 <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-4">
 <i class="fa-solid fa-cart-shopping text-gray-300 text-2xl"></i>
 </div>
 <p class="text-gray-400 font-medium">Your cart is empty</p>
 <p class="text-gray-300 text-sm mt-1">Add items from flights or add-ons</p>
 </div>
 <div id="cartList" class="space-y-3 hidden"></div>
 </div>
 <!-- Cart Footer -->
 <div id="cartFooter" class="hidden border-t border-gray-100 px-6 py-5">
 <div class="flex justify-between items-center mb-4">
 <span class="text-gray-600 font-medium">Total</span>
 <span id="cartTotal" class="text-2xl font-black text-gray-900">₱0.00</span>
 </div>
 @guest
 <a href="{{ route('login') }}" class="block w-full text-center bg-rose-600 hover:bg-rose-700 text-white py-4 rounded-2xl font-bold text-sm transition">
 <i class="fa-solid fa-lock mr-2"></i>Login to Checkout
 </a>
 <p class="text-center text-gray-400 text-xs mt-3">You must be logged in to proceed</p>
 @else
 <a href="{{ url('/dashboard') }}" class="block w-full text-center bg-rose-600 hover:bg-rose-700 text-white py-4 rounded-2xl font-bold text-sm transition">
 Proceed to Booking
 </a>
 @endguest
 <button onclick="clearCart()" class="block w-full text-center text-gray-400 hover:text-red-500 py-3 text-xs font-medium uppercase tracking-widest transition mt-2">Clear Cart</button>
 </div>
 </div>
 <!-- Flash Messages -->
 @if(session('success'))
 <div id="flash-success" class="fixed bottom-6 right-6 z-50 bg-green-600 text-white px-6 py-4 rounded-2xl shadow-xl flex items-center gap-3">
 <i class="fa-solid fa-circle-check text-xl"></i>
 <span>{{ session('success') }}</span>
 </div>
 @endif
 @if(session('error'))
 <div id="flash-error" class="fixed bottom-6 right-6 z-50 bg-red-600 text-white px-6 py-4 rounded-2xl shadow-xl flex items-center gap-3">
 <i class="fa-solid fa-circle-xmark text-xl"></i>
 <span>{{ session('error') }}</span>
 </div>
 @endif
 <!-- Page Content -->
 @yield('content')
 <!-- Footer -->
 <footer class="bg-gray-900 text-white pt-20 pb-10 mt-20">
 <div class="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
 <div class="col-span-1 md:col-span-2">
 <div class="flex items-center gap-3 mb-6">
 <div class="w-10 h-10 bg-rose-700 text-white rounded-xl flex items-center justify-center text-2xl font-bold">✈</div>
 <span class="heading-font text-3xl font-bold tracking-tight">SkyNest</span>
 </div>
 <p class="text-gray-400 text-sm leading-relaxed max-w-sm mb-6">
 The pinnacle of air travel in the Philippines. Experience world-class hospitality and unmatched comfort from takeoff to touchdown.
 </p>
 <div class="flex gap-4">
 <a href="#" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-rose-600 transition"><i class="fa-brands fa-facebook-f"></i></a>
 <a href="#" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-rose-600 transition"><i class="fa-brands fa-instagram"></i></a>
 <a href="#" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-rose-600 transition"><i class="fa-brands fa-x-twitter"></i></a>
 </div>
 </div>
 <div>
 <h4 class="font-bold mb-6 text-rose-500 uppercase tracking-widest text-xs">Quick Links</h4>
 <ul class="space-y-4 text-sm text-gray-400">
 <li><a href="{{ route('flights.public') }}" class="hover:text-white transition">Available Flights</a></li>
 <li><a href="{{ route('seats.public') }}" class="hover:text-white transition">Seat Classes</a></li>
 <li><a href="{{ route('addons.public') }}" class="hover:text-white transition">Travel Add-ons</a></li>
 <li><a href="{{ route('terms') }}" class="hover:text-white transition">Terms & Conditions</a></li>
 </ul>
 </div>
 <div>
 <h4 class="font-bold mb-6 text-rose-500 uppercase tracking-widest text-xs">Contact</h4>
 <ul class="space-y-4 text-sm text-gray-400">
 <li class="flex gap-3"><i class="fa-solid fa-location-dot text-rose-600 mt-0.5"></i> Davao City, Philippines</li>
 <li class="flex gap-3"><i class="fa-solid fa-phone text-rose-600 mt-0.5"></i> +63 82 123 4567</li>
 <li class="flex gap-3"><i class="fa-solid fa-envelope text-rose-600 mt-0.5"></i> fly@skynest.com</li>
 </ul>
 </div>
 </div>
 <div class="max-w-7xl mx-auto px-6 pt-10 border-t border-white/5 text-center">
 <p class="text-gray-500 text-xs uppercase tracking-widest">&copy; {{ date('Y') }} SkyNest Airlines Davao. All Rights Reserved.</p>
 </div>
 </footer>
 <script src="{{ asset('assets/js/home.js') }}"></script>
 @stack('scripts')
</body>
</html>