@extends('layouts.landingpage')
@section('title', 'Seat Selection | SkyNest Airlines')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/seats.css') }}">
@endpush
@section('content')
 <!-- Header -->
 <header class="hero-bg pt-64 pb-32 px-6 text-center text-white">
 <div class="max-w-4xl mx-auto">
 <h1 class="heading-font text-4xl sm:text-5xl md:text-6xl font-bold mb-4">Choose Your Comfort</h1>
 <p class="text-gray-200 text-lg max-w-2xl mx-auto">From extra legroom to private suites, discover the perfect space for your journey across the Philippines and beyond.</p>
 </div>
 </header>
 <!-- Main -->
 <main class="max-w-6xl mx-auto px-4 sm:px-6 py-20">
 <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
 <!-- Standard -->
 <div class="seat-card bg-white rounded-3xl overflow-hidden border border-gray-100 flex flex-col">
 <div class="relative h-56 overflow-hidden">
 <img src="https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?w=800" alt="Standard Seat" class="w-full h-full object-cover">
 <div class="absolute top-3 right-3 bg-gray-900 text-white px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">Essential</div>
 </div>
 <div class="p-6 flex-grow">
 <div class="flex justify-between items-center mb-2">
 <h2 class="text-xl font-bold text-gray-800">Standard Choice</h2>
 <span class="text-rose-600 text-xs font-bold">Rows 15-40</span>
 </div>
 <p class="text-gray-500 text-sm mb-6 leading-relaxed">Comfortable ergonomic seating featuring a 31-inch pitch and personal entertainment.</p>
 <div class="bg-gray-50 rounded-2xl p-4 mb-4">
 <div class="flex justify-between items-center">
 <span class="font-bold text-gray-400 text-[11px] uppercase">Starting from</span>
 <span class="text-2xl font-black text-gray-900">₱0.00*</span>
 </div>
 </div>
 <button onclick="addToCart('Standard Seat', 0)" class="w-full bg-gray-900 text-white py-3 rounded-xl font-bold text-sm hover:bg-rose-600 transition">Select Seat</button>
 </div>
 </div>
 <!-- Extra Legroom -->
 <div class="seat-card bg-white rounded-3xl overflow-hidden border border-rose-100 flex flex-col relative ring-2 ring-rose-50">
 <div class="relative h-56 overflow-hidden">
 <img src="https://images.unsplash.com/photo-1506012787146-f92b2d7d6d96?w=800" alt="Extra Legroom" class="w-full h-full object-cover">
 <div class="absolute top-3 right-3 bg-rose-600 text-white px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">Top Pick</div>
 </div>
 <div class="p-6 flex-grow">
 <div class="flex justify-between items-center mb-2">
 <h2 class="text-xl font-bold text-gray-800">Extra Legroom</h2>
 <span class="text-rose-600 text-xs font-bold">Exit Rows</span>
 </div>
 <p class="text-gray-500 text-sm mb-6 leading-relaxed">Stretch out with 4 inches of additional legroom. Perfect for long-haul travel.</p>
 <div class="bg-rose-50 rounded-2xl p-4 mb-4 border border-rose-100">
 <div class="flex justify-between items-center">
 <span class="font-bold text-rose-600 text-[11px] uppercase">Upgrade Fee</span>
 <span class="text-2xl font-black text-gray-900">₱850.00</span>
 </div>
 </div>
 <button onclick="addToCart('Extra Legroom Seat', 850)" class="w-full bg-rose-600 text-white py-3 rounded-xl font-bold text-sm hover:bg-rose-700 transition shadow-lg shadow-rose-200">Upgrade Now</button>
 </div>
 </div>
 <!-- Sky-Suite -->
 <div class="seat-card bg-white rounded-3xl overflow-hidden border border-gray-100 flex flex-col">
 <div class="relative h-56 overflow-hidden">
 <img src="https://images.unsplash.com/photo-1606761560479-6646793ee22d?w=800" alt="Sky Suite" class="w-full h-full object-cover">
 <div class="absolute top-3 right-3 bg-amber-500 text-white px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">Luxury</div>
 </div>
 <div class="p-6 flex-grow">
 <div class="flex justify-between items-center mb-2">
 <h2 class="text-xl font-bold text-gray-800">Sky-Suite Solo</h2>
 <span class="text-rose-600 text-xs font-bold">Rows 1-4</span>
 </div>
 <p class="text-gray-500 text-sm mb-6 leading-relaxed">Ultimate privacy with a sliding door and a fully flat bed for a perfect rest.</p>
 <div class="bg-gray-50 rounded-2xl p-4 mb-4">
 <div class="flex justify-between items-center">
 <span class="font-bold text-gray-400 text-[11px] uppercase">Upgrade Fee</span>
 <span class="text-2xl font-black text-gray-900">₱4,500.00</span>
 </div>
 </div>
 <button onclick="addToCart('Sky-Suite Solo', 4500)" class="w-full bg-gray-900 text-white py-3 rounded-xl font-bold text-sm hover:bg-black transition">Select Suite</button>
 </div>
 </div>
 </div>
 </main>
@endsection
@push('scripts')
<script src="{{ asset('assets/js/seats.js') }}"></script>
@endpush