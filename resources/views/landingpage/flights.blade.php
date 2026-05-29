@extends('layouts.landingpage')
@section('title', 'Book Flights | SkyNest Airlines')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/flights.css') }}">
@endpush
@section('content')
 <!-- Header -->
 <header class="pt-48 pb-16 px-6 bg-gray-900 relative overflow-hidden">
 <div class="absolute inset-0 opacity-40">
 <img src="https://images.unsplash.com/photo-1464037866556-6812c9d1c72e?w=1600" alt="Airline Background" class="w-full h-full object-cover">
 </div>
 <div class="max-w-6xl mx-auto text-center relative z-10">
 <h1 class="heading-font text-4xl md:text-6xl font-bold mb-4 text-white">Available Flights</h1>
 <p class="text-gray-300 text-base max-w-md mx-auto">Connecting Davao to the world with unparalleled safety and luxury.</p>
 </div>
 </header>
 <!-- Main -->
 <main class="max-w-6xl mx-auto px-4 sm:px-6 py-16">
 <!-- Filters -->
 <div class="flex flex-wrap gap-3 mb-12 justify-center">
 <button onclick="filterFlights('all')" id="filter-all" class="filter-btn px-6 py-2.5 bg-rose-600 text-white rounded-full text-xs font-bold uppercase tracking-widest shadow-lg shadow-rose-900/20">All Regions</button>
 <button onclick="filterFlights('domestic')" id="filter-domestic" class="filter-btn px-6 py-2.5 bg-white text-gray-500 border border-gray-200 rounded-full text-xs font-bold uppercase tracking-widest hover:border-rose-300 transition">Domestic</button>
 <button onclick="filterFlights('international')" id="filter-international" class="filter-btn px-6 py-2.5 bg-white text-gray-500 border border-gray-200 rounded-full text-xs font-bold uppercase tracking-widest hover:border-rose-300 transition">International</button>
 </div>
 <!-- Flight Cards -->
 <div id="flights-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
 <!-- Card 1: DVO → NRT -->
 <div class="flight-card bg-white rounded-3xl overflow-hidden border border-gray-100 flex flex-col" data-region="international">
 <div class="relative h-52 overflow-hidden">
 <img src="https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?w=800" alt="Tokyo Skyline" class="w-full h-full object-cover">
 <div class="absolute top-4 right-4 bg-rose-600 text-white px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest">International</div>
 </div>
 <div class="p-6 flex-grow">
 <div class="flex justify-between items-center mb-3">
 <h2 class="text-xl font-bold text-gray-800">DVO → NRT</h2>
 <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
 </div>
 <p class="text-gray-500 text-sm mb-6 leading-relaxed line-clamp-2">Direct flight from Davao to Narita, Tokyo. Experience the best of Japan with our premium long-haul service.</p>
 <div class="flex gap-4 mb-6 border-y border-gray-50 py-4 justify-between">
 <div class="flex items-center gap-2">
 <i class="fa-solid fa-plane-up text-rose-600 text-sm"></i>
 <span class="text-[11px] text-gray-400 font-bold uppercase">4h 20m</span>
 </div>
 <div class="flex items-center gap-2">
 <i class="fa-solid fa-suitcase text-rose-600 text-sm"></i>
 <span class="text-[11px] text-gray-400 font-bold uppercase">20kg Incl.</span>
 </div>
 <div class="flex items-center gap-2">
 <i class="fa-solid fa-bolt text-rose-600 text-sm"></i>
 <span class="text-[11px] text-gray-400 font-bold uppercase">Direct</span>
 </div>
 </div>
 <div class="bg-gray-50 rounded-2xl p-4 mb-6">
 <div class="flex justify-between items-center text-[10px] mb-1">
 <span class="font-bold text-gray-400 uppercase tracking-widest">Flight Code</span>
 <span class="text-gray-400 font-medium">SN-801</span>
 </div>
 <div class="flex justify-between items-center">
 <span class="font-bold text-rose-600 text-[10px] uppercase tracking-widest">Start From</span>
 <span class="text-2xl font-black text-gray-900">₱12,500.00</span>
 </div>
 </div>
 <div class="grid grid-cols-2 gap-3">
 <button class="bg-gray-900 text-white py-3 rounded-xl font-bold text-xs hover:bg-black transition">Schedule</button>
 <button onclick="addToCart('DVO → NRT (Tokyo)', 12500)" class="bg-rose-600 text-white py-3 rounded-xl font-bold text-xs hover:bg-rose-700 transition shadow-md shadow-rose-200">Book Seat</button>
 </div>
 </div>
 </div>
 <!-- Card 2: DVO → MNL -->
 <div class="flight-card bg-white rounded-3xl overflow-hidden border border-gray-100 flex flex-col" data-region="domestic">
 <div class="relative h-52 overflow-hidden">
 <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=800" alt="Manila City" class="w-full h-full object-cover">
 <div class="absolute top-4 right-4 bg-emerald-600 text-white px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest">Domestic</div>
 </div>
 <div class="p-6 flex-grow">
 <div class="flex justify-between items-center mb-3">
 <h2 class="text-xl font-bold text-gray-800">DVO → MNL</h2>
 <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
 </div>
 <p class="text-gray-500 text-sm mb-6 leading-relaxed line-clamp-2">Daily connections between Davao and Manila. Fast, reliable, and comfortable business travel.</p>
 <div class="flex gap-4 mb-6 border-y border-gray-50 py-4 justify-between">
 <div class="flex items-center gap-2">
 <i class="fa-solid fa-plane-up text-rose-600 text-sm"></i>
 <span class="text-[11px] text-gray-400 font-bold uppercase">1h 45m</span>
 </div>
 <div class="flex items-center gap-2">
 <i class="fa-solid fa-wifi text-rose-600 text-sm"></i>
 <span class="text-[11px] text-gray-400 font-bold uppercase">In-flight</span>
 </div>
 <div class="flex items-center gap-2">
 <i class="fa-solid fa-calendar-check text-rose-600 text-sm"></i>
 <span class="text-[11px] text-gray-400 font-bold uppercase">Daily</span>
 </div>
 </div>
 <div class="bg-gray-50 rounded-2xl p-4 mb-6">
 <div class="flex justify-between items-center text-[10px] mb-1">
 <span class="font-bold text-gray-400 uppercase tracking-widest">Flight Code</span>
 <span class="text-gray-400 font-medium">SN-102</span>
 </div>
 <div class="flex justify-between items-center">
 <span class="font-bold text-rose-600 text-[10px] uppercase tracking-widest">Start From</span>
 <span class="text-2xl font-black text-gray-900">₱2,800.00</span>
 </div>
 </div>
 <div class="grid grid-cols-2 gap-3">
 <button class="bg-gray-900 text-white py-3 rounded-xl font-bold text-xs hover:bg-black transition">Schedule</button>
 <button onclick="addToCart('DVO → MNL (Manila)', 2800)" class="bg-rose-600 text-white py-3 rounded-xl font-bold text-xs hover:bg-rose-700 transition shadow-md shadow-rose-200">Book Seat</button>
 </div>
 </div>
 </div>
 <!-- Card 3: DVO → SYD (Full) -->
 <div class="flight-card bg-white rounded-3xl overflow-hidden border border-gray-100 flex flex-col" data-region="international">
 <div class="relative h-52 overflow-hidden grayscale-[0.2]">
 <img src="https://images.unsplash.com/photo-1524338198850-8a2ff63a6472?w=800" alt="Sydney Opera House" class="w-full h-full object-cover">
 <div class="absolute top-4 right-4 bg-gray-600 text-white px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest">Full Capacity</div>
 </div>
 <div class="p-6 flex-grow">
 <div class="flex justify-between items-center mb-3">
 <h2 class="text-xl font-bold text-gray-800">DVO → SYD</h2>
 <span class="w-2 h-2 rounded-full bg-rose-500"></span>
 </div>
 <p class="text-gray-500 text-sm mb-6 leading-relaxed line-clamp-2">Direct route to Sydney, Australia. Our flagship international journey featuring the A350 fleet.</p>
 <div class="flex gap-4 mb-6 border-y border-gray-50 py-4 justify-between">
 <div class="flex items-center gap-2">
 <i class="fa-solid fa-plane-up text-rose-600 text-sm"></i>
 <span class="text-[11px] text-gray-400 font-bold uppercase">8h 15m</span>
 </div>
 <div class="flex items-center gap-2">
 <i class="fa-solid fa-utensils text-rose-600 text-sm"></i>
 <span class="text-[11px] text-gray-400 font-bold uppercase">Meals</span>
 </div>
 <div class="flex items-center gap-2">
 <i class="fa-solid fa-bed text-rose-600 text-sm"></i>
 <span class="text-[11px] text-gray-400 font-bold uppercase">Luxury</span>
 </div>
 </div>
 <div class="bg-gray-50 rounded-2xl p-4 mb-6">
 <div class="flex justify-between items-center text-[10px] mb-1">
 <span class="font-bold text-gray-400 uppercase tracking-widest">Flight Status</span>
 <span class="text-gray-400 font-medium">Fully Booked</span>
 </div>
 <div class="flex justify-between items-center">
 <span class="font-bold text-rose-600 text-[10px] uppercase tracking-widest">Start From</span>
 <span class="text-2xl font-black text-gray-900">₱24,000.00</span>
 </div>
 </div>
 <div class="grid grid-cols-1 gap-3">
 <button class="bg-gray-100 text-gray-400 py-3 rounded-xl font-bold text-xs cursor-not-allowed" disabled>No Available Seats</button>
 </div>
 </div>
 </div>
 </div>
 </main>
@endsection
@push('scripts')
<script src="{{ asset('assets/js/flights.js') }}"></script>
@endpush