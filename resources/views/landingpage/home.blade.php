@extends('layouts.landingpage')
@section('title', 'SkyNest Airlines - Fly in Comfort & Luxury')
@section('content')
 <!-- Hero Section -->
 <section class="hero-bg min-h-screen flex items-center text-white">
 <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-28 md:pt-20">
 <div class="max-w-2xl">
 <h1 class="heading-font text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-bold leading-tight mb-6">
 Fly in Comfort,<br>Arrive in Style
 </h1>
 <p class="text-lg md:text-xl text-gray-200 mb-10">
 Welcome to SkyNest Airlines – Where every journey is a first-class experience above the clouds.
 </p>
 <!-- Quick Booking -->
 <div class="bg-white/10 backdrop-blur-lg border border-white/30 rounded-3xl p-5 sm:p-8 shadow-2xl">
 <form id="quickSearchForm" action="{{ route('flights.public') }}" method="GET">
 <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
 <div>
 <label class="block text-sm mb-2">Departure Date</label>
 <input type="date" name="departure_date" required class="w-full bg-white/90 text-gray-900 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-rose-500">
 </div>
 <div>
 <label class="block text-sm mb-2">Return Date</label>
 <input type="date" name="return_date" class="w-full bg-white/90 text-gray-900 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-rose-500">
 </div>
 <div>
 <label class="block text-sm mb-2">Passengers</label>
 <select name="passengers" class="w-full bg-white/90 text-gray-900 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-rose-500">
 <option value="1">1 Passenger</option>
 <option value="2">2 Passengers</option>
 <option value="3">3 Passengers</option>
 <option value="4">4+ Passengers</option>
 </select>
 </div>
 <div class="flex items-end">
 <button type="submit" class="w-full bg-rose-600 hover:bg-rose-700 transition py-4 rounded-2xl font-semibold text-lg">
 Find Flights
 </button>
 </div>
 </div>
 </form>
 </div>
 </div>
 </div>
 </section>
 <!-- Services -->
 <section class="py-20 bg-white">
 <div class="max-w-7xl mx-auto px-4 sm:px-6">
 <h2 class="text-center heading-font text-3xl sm:text-4xl md:text-5xl font-bold mb-4">Our Services</h2>
 <p class="text-center text-gray-600 mb-12">Exceptional experiences at every altitude</p>
 <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
 <div class="text-center group">
 <div class="w-24 h-24 mx-auto bg-rose-100 rounded-3xl flex items-center justify-center text-5xl mb-6 group-hover:scale-110 transition">🛫</div>
 <h3 class="text-2xl font-semibold mb-2">Premium Flights</h3>
 <p class="text-gray-600">Comfortable cabins with modern amenities and breathtaking aerial views.</p>
 </div>
 <div class="text-center group">
 <div class="w-24 h-24 mx-auto bg-amber-100 rounded-3xl flex items-center justify-center text-5xl mb-6 group-hover:scale-110 transition">🍽️</div>
 <h3 class="text-2xl font-semibold mb-2">In-Flight Dining</h3>
 <p class="text-gray-600">Curated multi-cuisine meals prepared with fresh ingredients at cruising altitude.</p>
 </div>
 <div class="text-center group">
 <div class="w-24 h-24 mx-auto bg-sky-100 rounded-3xl flex items-center justify-center text-5xl mb-6 group-hover:scale-110 transition">🎒</div>
 <h3 class="text-2xl font-semibold mb-2">Travel Add-ons</h3>
 <p class="text-gray-600">Extra baggage, travel insurance, lounge access, and more — your trip, your way.</p>
 </div>
 </div>
 </div>
 </section>
 <!-- Featured Seat Classes -->
 <section class="py-20 bg-gray-100">
 <div class="max-w-7xl mx-auto px-4 sm:px-6">
 <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end mb-10 gap-2">
 <h2 class="heading-font text-3xl sm:text-4xl md:text-5xl font-bold">Featured Seat Classes</h2>
 <a href="{{ route('seats.public') }}" class="text-rose-600 font-medium hover:underline">View All Seats →</a>
 </div>
 <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
 <div class="bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition">
 <img src="https://images.unsplash.com/photo-1474302770737-173ee21bab63?w=800" alt="Economy Class" class="w-full h-64 object-cover">
 <div class="p-6">
 <h3 class="font-semibold text-2xl">Economy Class</h3>
 <p class="text-rose-600 font-medium mt-1">From ₱3,500 / seat</p>
 <a href="{{ route('flights.public') }}" class="mt-6 w-full bg-rose-600 text-white py-4 rounded-2xl hover:bg-rose-700 transition block text-center font-semibold">
 Book Now
 </a>
 </div>
 </div>
 <div class="bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition">
 <img src="https://images.unsplash.com/photo-1529074963764-98f45c47344b?w=800" alt="Business Class" class="w-full h-64 object-cover">
 <div class="p-6">
 <h3 class="font-semibold text-2xl">Business Class</h3>
 <p class="text-rose-600 font-medium mt-1">From ₱12,000 / seat</p>
 <a href="{{ route('flights.public') }}" class="mt-6 w-full bg-rose-600 text-white py-4 rounded-2xl hover:bg-rose-700 transition block text-center font-semibold">
 Book Now
 </a>
 </div>
 </div>
 <div class="bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition">
 <img src="https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=800" alt="First Class" class="w-full h-64 object-cover">
 <div class="p-6">
 <h3 class="font-semibold text-2xl">First Class</h3>
 <p class="text-rose-600 font-medium mt-1">From ₱28,000 / seat</p>
 <a href="{{ route('flights.public') }}" class="mt-6 w-full bg-rose-600 text-white py-4 rounded-2xl hover:bg-rose-700 transition block text-center font-semibold">
 Book Now
 </a>
 </div>
 </div>
 </div>
 </div>
 </section>
 <!-- Testimonials -->
 <section class="py-20 bg-white">
 <div class="max-w-7xl mx-auto px-4 sm:px-6 text-center">
 <h2 class="heading-font text-3xl sm:text-4xl md:text-5xl font-bold mb-12">What Our Passengers Say</h2>
 <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
 <div class="bg-gray-50 p-8 rounded-3xl">
 <p class="italic">"Best airline experience I've ever had. The crew is incredibly warm and the in-flight meals are outstanding!"</p>
 <div class="mt-6 font-semibold">— Sarah Lim, Singapore</div>
 </div>
 <div class="bg-gray-50 p-8 rounded-3xl">
 <p class="italic">"The business class seat was luxurious and the view from the window was breathtaking. Highly recommended!"</p>
 <div class="mt-6 font-semibold">— Rajesh Patel, India</div>
 </div>
 <div class="bg-gray-50 p-8 rounded-3xl">
 <p class="italic">"Perfect for family travel. Safe, on-time, and great service from check-in to landing."</p>
 <div class="mt-6 font-semibold">— Maria Santos, Philippines</div>
 </div>
 </div>
 </div>
 </section>
@endsection