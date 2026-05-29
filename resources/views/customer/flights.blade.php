@extends('layouts.customer')
@section('title', 'Flights | SkyNest')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/customer-flights.css') }}?v=3">
@endpush
@section('content')
<input type="hidden" id="userName" value="{{ Session::get('user_name', '') }}">
<div class="mt-4 mb-6">
 <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Flights ✈️</h1>
 <p class="text-sm text-slate-500 mt-1">Browse available flights and book your trip</p>
</div>
<!-- Search Filters -->
<div class="bg-white rounded-xl border border-slate-100 shadow-sm p-5 mb-6">
 <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
 <div>
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">From</label>
 <select id="originSelect" class="form-input"><option value="">All Origins</option></select>
 </div>
 <div>
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">To</label>
 <select id="destSelect" class="form-input"><option value="">All Destinations</option></select>
 </div>
 <div>
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">Date</label>
 <input type="date" id="dateInput" class="form-input">
 </div>
 <div class="flex items-end">
 <button class="w-full px-5 py-3 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-rose-700 transition-colors flex items-center justify-center gap-2" id="searchBtn">
 <i class="ph ph-magnifying-glass text-lg"></i> Search
 </button>
 </div>
 </div>
</div>
<!-- Results -->
<div class="flex items-center justify-between mb-4">
 <p class="text-sm font-semibold text-slate-600" id="resultCount">Loading available flights...</p>
 <button class="text-xs text-primary font-semibold hover:underline" id="clearFilters">Clear Filters</button>
</div>
<div class="space-y-4" id="flightResults">
 <div class="text-center py-8 text-slate-300">
 <div class="w-6 h-6 border-2 border-primary/30 border-t-primary rounded-full animate-spin mx-auto mb-2"></div>
 <p class="text-sm">Loading flights...</p>
 </div>
</div>
<!-- Booking Modal -->
<div class="fixed inset-0 z-[200] hidden" id="bookModal">
 <div class="absolute inset-0 bg-black/50" id="bookOverlay"></div>
 <div class="absolute inset-0 flex items-center justify-center p-4">
 <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md relative max-h-[90vh] overflow-y-auto">
 <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between sticky top-0 bg-white z-10">
 <h3 class="text-base font-bold text-slate-800" id="bookModalTitle">Book Flight</h3>
 <button class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-slate-200" id="closeBook"><i class="ph ph-x text-lg"></i></button>
 </div>
 <!-- Step 1: Booking Details -->
 <div class="p-6" id="stepBooking">
 <div class="bg-slate-50 rounded-lg p-4 mb-4">
 <div class="flex items-center justify-center gap-4 mb-2">
 <div class="text-center"><p class="text-lg font-bold text-slate-800" id="bookOrigin">—</p><p class="text-[10px] text-slate-400" id="bookOriginCity"></p></div>
 <i class="ph ph-airplane-takeoff text-primary text-lg"></i>
 <div class="text-center"><p class="text-lg font-bold text-slate-800" id="bookDest">—</p><p class="text-[10px] text-slate-400" id="bookDestCity"></p></div>
 </div>
 <p class="text-xs text-slate-400 text-center" id="bookFlightInfo">—</p>
 </div>
 <input type="hidden" id="bookFlightId">
 <input type="hidden" id="bookBasePrice">
 <div class="mb-4">
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">Passenger Name</label>
 <input type="text" id="passengerName" class="form-input" placeholder="Full name as on ID">
 </div>
 <div class="mb-5">
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">Class</label>
 <select id="bookClass" class="form-input">
 <option value="economy">Economy</option>
 <option value="business">Business Class (2.5x)</option>
 <option value="first">First Class (4x)</option>
 </select>
 </div>
 <div class="bg-primary/5 rounded-lg p-3 mb-5 flex items-center justify-between">
 <span class="text-xs font-semibold text-slate-500">Total Fare</span>
 <span class="text-xl font-bold text-primary" id="bookFare">₱0</span>
 </div>
 <button class="w-full px-6 py-3 rounded-lg text-sm font-semibold text-white bg-primary hover:bg-rose-700 shadow-sm flex items-center justify-center gap-2" id="proceedPayment">
 Proceed to Payment <i class="ph ph-arrow-right text-lg"></i>
 </button>
 </div>
 <!-- Step 2: Payment -->
 <div class="p-6 hidden" id="stepPayment">
 <div class="bg-emerald-50 rounded-lg p-4 mb-4 text-center">
 <i class="ph ph-check-circle text-2xl text-emerald-500"></i>
 <p class="text-sm font-semibold text-emerald-700 mt-1">Booking Created!</p>
 <p class="text-xs text-emerald-600 mt-0.5">Reference: <span class="font-mono font-bold" id="payRef">—</span></p>
 </div>
 <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-3">Select Payment Method</p>
 <div class="grid grid-cols-2 gap-3 mb-4">
 <label class="pay-method-opt">
 <input type="radio" name="payMethod" value="gcash" checked class="hidden peer">
 <div class="pay-method-card peer-checked:border-primary peer-checked:bg-primary/5">
 <i class="ph ph-device-mobile text-lg text-blue-500"></i>
 <span>GCash</span>
 </div>
 </label>
 <label class="pay-method-opt">
 <input type="radio" name="payMethod" value="card" class="hidden peer">
 <div class="pay-method-card peer-checked:border-primary peer-checked:bg-primary/5">
 <i class="ph ph-credit-card text-lg text-blue-600"></i>
 <span>Card</span>
 </div>
 </label>
 <label class="pay-method-opt">
 <input type="radio" name="payMethod" value="paypal" class="hidden peer">
 <div class="pay-method-card peer-checked:border-primary peer-checked:bg-primary/5">
 <i class="ph ph-paypal-logo text-lg text-purple-500"></i>
 <span>PayPal</span>
 </div>
 </label>
 <label class="pay-method-opt">
 <input type="radio" name="payMethod" value="cash" class="hidden peer">
 <div class="pay-method-card peer-checked:border-primary peer-checked:bg-primary/5">
 <i class="ph ph-money text-lg text-green-500"></i>
 <span>Cash</span>
 </div>
 </label>
 </div>
 <div class="bg-slate-50 rounded-lg p-3 mb-5 flex items-center justify-between">
 <span class="text-xs font-semibold text-slate-500">Amount to Pay</span>
 <span class="text-xl font-bold text-primary" id="payAmount">₱0</span>
 </div>
 <button class="w-full px-6 py-3 rounded-lg text-sm font-semibold text-white bg-emerald-500 hover:bg-emerald-600 shadow-sm flex items-center justify-center gap-2" id="confirmPay">
 <i class="ph ph-wallet text-lg"></i> Pay Now
 </button>
 </div>
 <!-- Step 3: Success -->
 <div class="p-6 hidden" id="stepSuccess">
 <div class="text-center py-4">
 <div class="w-16 h-16 rounded-full bg-emerald-50 flex items-center justify-center mx-auto mb-4">
 <i class="ph-fill ph-check-circle text-3xl text-emerald-500"></i>
 </div>
 <h3 class="text-lg font-bold text-slate-800 mb-1">Payment Successful!</h3>
 <p class="text-sm text-slate-500 mb-2">Your booking is confirmed.</p>
 <p class="text-xs text-slate-400">Reference: <span class="font-mono font-bold text-slate-700" id="successRef">—</span></p>
 </div>
 <div class="flex gap-3 mt-5">
 <a href="{{ route('customer.bookings') }}" class="flex-1 px-4 py-2.5 rounded-lg text-sm font-semibold text-center bg-slate-100 text-slate-600 hover:bg-slate-200">My Bookings</a>
 <button class="flex-1 px-4 py-2.5 rounded-lg text-sm font-semibold text-center bg-primary text-white hover:bg-rose-700" id="doneBtn">Done</button>
 </div>
 </div>
 </div>
 </div>
</div>
<!-- Toast -->
<div class="fixed top-8 right-8 z-[300] hidden" id="toastNotif">
 <div class="bg-white rounded-lg shadow-[0_10px_40px_rgba(0,0,0,0.12)] border border-slate-100 px-5 py-3 flex items-center gap-3">
 <div class="w-8 h-8 rounded-full flex items-center justify-center" id="toastIcon"></div>
 <p class="text-sm font-medium text-slate-700" id="toastMsg"></p>
 </div>
</div>
@endsection
@push('scripts')
<script src="{{ asset('assets/js/customer-flights.js') }}?v=3"></script>
@endpush