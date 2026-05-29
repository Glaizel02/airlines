@extends('layouts.customer')
@section('title', 'Overview | SkyNest Airlines')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/customer-dashboard.css') }}?v=20">
@endpush
@section('content')
<div class="relative w-full h-[280px] rounded-[32px] overflow-hidden shadow-lg mt-2">
 <img src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80" alt="Airplane" class="absolute inset-0 w-full h-full object-cover">
 <div class="absolute inset-0 bg-gradient-to-b from-rose-900/40 to-rose-900/10"></div>
 <div class="absolute inset-0 flex flex-col items-center pt-16 text-white text-center px-4">
 <h1 class="text-4xl font-bold mb-3 tracking-tight">Your Trip Starts Here</h1>
 <p class="text-white/90 text-sm max-w-lg font-medium">Your all-in-one dashboard for booking, managing, and tracking flights with ease.</p>
 </div>
</div>
<div class="relative -mt-20 mb-12 max-w-[95%] mx-auto z-30">
 <div class="bg-white rounded-3xl p-5 shadow-[0_20px_40px_rgba(0,0,0,0.08)] flex flex-col gap-4">
 <div class="flex items-center gap-2">
 <button class="flex items-center gap-2 px-6 py-2.5 rounded-xl text-sm font-medium bg-primary text-white shadow-md">
 <i class="ph ph-airplane-tilt text-lg"></i>
 Flight
 </button>
 </div>
 <form id="searchFlightForm" action="{{ route('customer.flights') }}" method="GET" class="flex flex-wrap lg:flex-nowrap items-center gap-3">
 <div class="flex-1 border border-slate-200 rounded-2xl p-3 hover:border-primary/50 transition-colors">
 <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-1">From</p>
 <select name="origin" id="searchFrom" class="w-full text-sm font-semibold text-slate-800 outline-none bg-transparent appearance-none cursor-pointer">
 <option value="">Select departure</option>
 @foreach($airports as $a)
 <option value="{{ $a->id }}">{{ $a->city }} ({{ $a->iata_code }})</option>
 @endforeach
 </select>
 </div>
 <div class="flex-1 border border-slate-200 rounded-2xl p-3 hover:border-primary/50 transition-colors">
 <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-1">To</p>
 <select name="destination" id="searchTo" class="w-full text-sm font-semibold text-slate-800 outline-none bg-transparent appearance-none cursor-pointer">
 <option value="">Select arrival</option>
 @foreach($airports as $a)
 <option value="{{ $a->id }}">{{ $a->city }} ({{ $a->iata_code }})</option>
 @endforeach
 </select>
 </div>
 <div class="flex-1 border border-slate-200 rounded-2xl p-3 hover:border-primary/50 transition-colors">
 <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-1">Departure Date</p>
 <input type="date" name="date" id="searchDate" class="w-full text-sm font-semibold text-slate-800 outline-none bg-transparent">
 </div>
 <div class="flex-1 border border-slate-200 rounded-2xl p-3 hover:border-primary/50 transition-colors">
 <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-1">Passengers</p>
 <input type="number" name="passengers" id="searchPassengers" value="1" min="1" max="9" class="w-full text-sm font-semibold text-slate-800 outline-none bg-transparent">
 </div>
 <button type="submit" class="bg-primary text-white px-10 py-4 rounded-2xl font-semibold shadow-lg shadow-primary/30 hover:bg-rose-700 transition-colors h-[62px] flex items-center">
 Search
 </button>
 </form>
 </div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-8">
 <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm flex items-center gap-4">
 <div class="w-11 h-11 rounded-xl bg-purple-50 flex items-center justify-center">
 <i class="ph ph-ticket text-xl text-purple-500"></i>
 </div>
 <div>
 <p class="text-2xl font-bold text-slate-800 leading-tight" id="totalBookings">0</p>
 <span class="text-[11px] text-slate-400">Total Bookings</span>
 </div>
 </div>
 <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm flex items-center gap-4">
 <div class="w-11 h-11 rounded-xl bg-rose-50 flex items-center justify-center">
 <i class="ph ph-airplane-takeoff text-xl text-primary"></i>
 </div>
 <div>
 <p class="text-2xl font-bold text-slate-800 leading-tight" id="upcomingFlights">0</p>
 <span class="text-[11px] text-slate-400">Upcoming Flights</span>
 </div>
 </div>
 <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm flex items-center gap-4">
 <div class="w-11 h-11 rounded-xl bg-blue-50 flex items-center justify-center">
 <i class="ph ph-coins text-xl text-blue-500"></i>
 </div>
 <div>
 <p class="text-2xl font-bold text-slate-800 leading-tight">₱<span id="totalSpent">0</span></p>
 <span class="text-[11px] text-slate-400">Total Spent</span>
 </div>
 </div>
 <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm flex items-center gap-4">
 <div class="w-11 h-11 rounded-xl bg-emerald-50 flex items-center justify-center">
 <i class="ph ph-identification-card text-xl text-emerald-500"></i>
 </div>
 <div>
 <p class="text-2xl font-bold text-slate-800 leading-tight" id="boardingPasses">0</p>
 <span class="text-[11px] text-slate-400">Boarding Passes</span>
 </div>
 </div>
</div>
<div class="mb-10">
 <div class="flex items-center justify-between mb-6">
 <h2 class="text-xl font-bold tracking-tight">Recent Bookings</h2>
 <a href="{{ route('customer.bookings') }}" class="text-sm text-primary font-medium hover:underline">View All</a>
 </div>
 <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
 <table class="w-full">
 <thead>
 <tr class="bg-slate-50/80">
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-6 py-3">Route</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-6 py-3">Flight</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-6 py-3">Date</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-6 py-3">Class</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-6 py-3">Status</th>
 </tr>
 </thead>
 <tbody id="recentBookingsBody">
 <tr>
 <td colspan="5" class="text-center py-10">
 <div class="w-8 h-8 border-2 border-slate-200 border-t-primary rounded-full animate-spin mx-auto mb-3"></div>
 <p class="text-sm text-slate-400">Loading...</p>
 </td>
 </tr>
 </tbody>
 </table>
 </div>
</div>
@endsection
@push('scripts')
<script src="{{ asset('assets/js/customer-dashboard.js') }}?v=20"></script>
@endpush