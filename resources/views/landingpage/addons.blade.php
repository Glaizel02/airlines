@extends('layouts.landingpage')
@section('title', 'Add-ons & Services | SkyNest Airlines')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/addons.css') }}">
@endpush
@section('content')
 <!-- Header -->
 <header class="pt-48 pb-16 px-6 bg-gray-900 relative overflow-hidden">
 <div class="absolute inset-0 opacity-30">
 <img src="https://images.unsplash.com/photo-1556388158-158ea5ccacbd?w=1600" alt="Travel Background" class="w-full h-full object-cover">
 </div>
 <div class="max-w-6xl mx-auto text-center relative z-10">
 <h1 class="heading-font text-4xl md:text-6xl font-bold mb-4 text-white uppercase tracking-wider">Elevate Your Journey</h1>
 <div class="w-24 h-1 bg-rose-600 mx-auto mb-6"></div>
 <p class="text-gray-300 text-base max-w-md mx-auto">Customize your flight experience with our exclusive range of travel add-ons and premium services.</p>
 </div>
 </header>
 <!-- Main -->
 <main class="max-w-6xl mx-auto px-4 sm:px-6 py-16">
 <!-- Filters -->
 <div class="flex flex-wrap gap-3 mb-16 justify-center">
 <button onclick="filterAddons('all')" class="filter-btn active-filter px-8 py-3 rounded-full text-xs font-bold uppercase tracking-widest transition">All Services</button>
 <button onclick="filterAddons('baggage')" class="filter-btn bg-white text-gray-500 border border-gray-200 px-8 py-3 rounded-full text-xs font-bold uppercase tracking-widest hover:border-rose-300 transition">Baggage</button>
 <button onclick="filterAddons('in-flight')" class="filter-btn bg-white text-gray-500 border border-gray-200 px-8 py-3 rounded-full text-xs font-bold uppercase tracking-widest hover:border-rose-300 transition">In-Flight</button>
 <button onclick="filterAddons('ground')" class="filter-btn bg-white text-gray-500 border border-gray-200 px-8 py-3 rounded-full text-xs font-bold uppercase tracking-widest hover:border-rose-300 transition">Ground Services</button>
 </div>
 <!-- Cards -->
 <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
 <!-- Extra Baggage -->
 <div class="menu-card bg-white rounded-[2rem] overflow-hidden border border-gray-100 flex flex-col group" data-category="baggage">
 <div class="relative h-64 overflow-hidden">
 <img src="https://images.unsplash.com/photo-1581553680321-4ffad46d33a4?w=800" alt="Extra Baggage" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
 <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-[10px] font-bold text-rose-600 uppercase tracking-widest shadow-sm">Most Popular</div>
 </div>
 <div class="p-8 flex-grow">
 <div class="flex justify-between items-start mb-4">
 <div>
 <h3 class="text-xl font-bold text-gray-900 mb-1">Extra 20kg Baggage</h3>
 <span class="text-rose-600 text-[10px] font-bold uppercase tracking-widest">Baggage</span>
 </div>
 <span class="text-2xl font-black text-gray-900">₱1,200</span>
 </div>
 <p class="text-gray-500 text-sm leading-relaxed mb-6">Need more space for souvenirs? Add an extra 20kg of checked baggage to your booking for a stress-free trip.</p>
 <div class="flex items-center justify-between mt-auto">
 <div class="flex gap-2">
 <span class="p-2 bg-emerald-50 text-emerald-600 rounded-lg text-[10px] font-bold uppercase">Flexible</span>
 <span class="p-2 bg-amber-50 text-amber-600 rounded-lg text-[10px] font-bold uppercase">Pre-paid</span>
 </div>
 <button onclick="addToCart('Extra 20kg Baggage', 1200)" class="w-10 h-10 bg-gray-900 text-white rounded-full flex items-center justify-center hover:bg-rose-600 transition shadow-lg">
 <i class="fa-solid fa-plus"></i>
 </button>
 </div>
 </div>
 </div>
 <!-- Lounge -->
 <div class="menu-card bg-white rounded-[2rem] overflow-hidden border border-gray-100 flex flex-col group" data-category="ground">
 <div class="relative h-64 overflow-hidden">
 <img src="https://images.unsplash.com/photo-1569154941061-e231b4725ef1?w=800" alt="Lounge Access" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
 <div class="absolute top-4 left-4 bg-rose-600 px-3 py-1 rounded-full text-[10px] font-bold text-white uppercase tracking-widest shadow-sm">Premium</div>
 </div>
 <div class="p-8 flex-grow">
 <div class="flex justify-between items-start mb-4">
 <div>
 <h3 class="text-xl font-bold text-gray-900 mb-1">SkyNest Lounge Access</h3>
 <span class="text-rose-600 text-[10px] font-bold uppercase tracking-widest">Ground Services</span>
 </div>
 <span class="text-2xl font-black text-gray-900">₱2,500</span>
 </div>
 <p class="text-gray-500 text-sm leading-relaxed mb-6">Escape the airport bustle. Enjoy complimentary buffet, high-speed Wi-Fi, and comfortable shower suites.</p>
 <div class="flex items-center justify-between mt-auto">
 <div class="flex gap-2">
 <span class="p-2 bg-rose-50 text-rose-600 rounded-lg text-[10px] font-bold uppercase">VIP Treatment</span>
 </div>
 <button onclick="addToCart('SkyNest Lounge Access', 2500)" class="w-10 h-10 bg-gray-900 text-white rounded-full flex items-center justify-center hover:bg-rose-600 transition shadow-lg">
 <i class="fa-solid fa-plus"></i>
 </button>
 </div>
 </div>
 </div>
 <!-- Bento Box -->
 <div class="menu-card bg-white rounded-[2rem] overflow-hidden border border-gray-100 flex flex-col group" data-category="in-flight">
 <div class="relative h-64 overflow-hidden">
 <img src="https://images.unsplash.com/photo-1559850233-a3d8031f79f1?w=800" alt="In-flight Meal" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
 </div>
 <div class="p-8 flex-grow">
 <div class="flex justify-between items-start mb-4">
 <div>
 <h3 class="text-xl font-bold text-gray-900 mb-1">Gourmet Bento Box</h3>
 <span class="text-rose-600 text-[10px] font-bold uppercase tracking-widest">In-Flight</span>
 </div>
 <span class="text-2xl font-black text-gray-900">₱650</span>
 </div>
 <p class="text-gray-500 text-sm leading-relaxed mb-6">Upgrade your dining with a curated selection of fresh Sashimi, Tempura, and seasonal Japanese sides.</p>
 <div class="flex items-center justify-between mt-auto">
 <div class="flex gap-2">
 <span class="p-2 bg-gray-50 text-gray-400 rounded-lg text-[10px] font-bold uppercase">Freshly Made</span>
 </div>
 <button onclick="addToCart('Gourmet Bento Box', 650)" class="w-10 h-10 bg-gray-900 text-white rounded-full flex items-center justify-center hover:bg-rose-600 transition shadow-lg">
 <i class="fa-solid fa-plus"></i>
 </button>
 </div>
 </div>
 </div>
 <!-- WiFi -->
 <div class="menu-card bg-white rounded-[2rem] overflow-hidden border border-gray-100 flex flex-col group" data-category="in-flight">
 <div class="relative h-64 overflow-hidden">
 <img src="https://images.unsplash.com/photo-1520333789090-1afc82db536a?w=800" alt="In-flight WiFi" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
 </div>
 <div class="p-8 flex-grow">
 <div class="flex justify-between items-start mb-4">
 <div>
 <h3 class="text-xl font-bold text-gray-900 mb-1">Unlimited Sky-WiFi</h3>
 <span class="text-rose-600 text-[10px] font-bold uppercase tracking-widest">In-Flight</span>
 </div>
 <span class="text-2xl font-black text-gray-900">₱499</span>
 </div>
 <p class="text-gray-500 text-sm leading-relaxed mb-6">Stay connected at 35,000 feet. Unlimited data for messaging, browsing, and streaming throughout your flight.</p>
 <div class="flex items-center justify-between mt-auto">
 <div class="flex gap-2">
 <span class="p-2 bg-blue-50 text-blue-600 rounded-lg text-[10px] font-bold uppercase">High Speed</span>
 </div>
 <button onclick="addToCart('Unlimited Sky-WiFi', 499)" class="w-10 h-10 bg-gray-900 text-white rounded-full flex items-center justify-center hover:bg-rose-600 transition shadow-lg">
 <i class="fa-solid fa-plus"></i>
 </button>
 </div>
 </div>
 </div>
 <!-- Fast-Track -->
 <div class="menu-card bg-white rounded-[2rem] overflow-hidden border border-gray-100 flex flex-col group" data-category="ground">
 <div class="relative h-64 overflow-hidden">
 <img src="https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?w=800" alt="Priority Boarding" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
 </div>
 <div class="p-8 flex-grow">
 <div class="flex justify-between items-start mb-4">
 <div>
 <h3 class="text-xl font-bold text-gray-900 mb-1">Fast-Track Boarding</h3>
 <span class="text-rose-600 text-[10px] font-bold uppercase tracking-widest">Ground Services</span>
 </div>
 <span class="text-2xl font-black text-gray-900">₱350</span>
 </div>
 <p class="text-gray-500 text-sm leading-relaxed mb-6">Skip the long queues. Enjoy priority check-in counters and be the first to board the aircraft.</p>
 <div class="flex items-center justify-between mt-auto">
 <div class="flex gap-2">
 <span class="p-2 bg-amber-50 text-amber-600 rounded-lg text-[10px] font-bold uppercase">Time Saver</span>
 </div>
 <button onclick="addToCart('Fast-Track Boarding', 350)" class="w-10 h-10 bg-gray-900 text-white rounded-full flex items-center justify-center hover:bg-rose-600 transition shadow-lg">
 <i class="fa-solid fa-plus"></i>
 </button>
 </div>
 </div>
 </div>
 <!-- Insurance -->
 <div class="menu-card bg-white rounded-[2rem] overflow-hidden border border-gray-100 flex flex-col group" data-category="ground">
 <div class="relative h-64 overflow-hidden">
 <img src="https://images.unsplash.com/photo-1454165833767-027ffea9e778?w=800" alt="Insurance" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
 </div>
 <div class="p-8 flex-grow">
 <div class="flex justify-between items-start mb-4">
 <div>
 <h3 class="text-xl font-bold text-gray-900 mb-1">SkyGuard Insurance</h3>
 <span class="text-rose-600 text-[10px] font-bold uppercase tracking-widest">Protection</span>
 </div>
 <span class="text-2xl font-black text-gray-900">₱850</span>
 </div>
 <p class="text-gray-500 text-sm leading-relaxed mb-6">Comprehensive coverage for flight delays, medical emergencies, and lost baggage for total peace of mind.</p>
 <div class="flex items-center justify-between mt-auto">
 <div class="flex gap-2">
 <span class="p-2 bg-emerald-50 text-emerald-600 rounded-lg text-[10px] font-bold uppercase">Full Cover</span>
 </div>
 <button onclick="addToCart('SkyGuard Insurance', 850)" class="w-10 h-10 bg-gray-900 text-white rounded-full flex items-center justify-center hover:bg-rose-600 transition shadow-lg">
 <i class="fa-solid fa-plus"></i>
 </button>
 </div>
 </div>
 </div>
 </div>
 </main>
@endsection
@push('scripts')
<script src="{{ asset('assets/js/addons.js') }}"></script>
@endpush