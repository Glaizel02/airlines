@extends('layouts.customer')
@section('title', 'My Bookings | SkyNest')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/customer-bookings.css') }}?v=1">
@endpush
@section('content')
<div class="mt-4 mb-6">
 <h1 class="text-2xl font-bold text-slate-800 tracking-tight">My Bookings</h1>
 <p class="text-sm text-slate-500 mt-1">All your flight reservations</p>
</div>
<div class="bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden">
 <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
 <div class="relative w-full sm:w-72">
 <i class="ph ph-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
 <input type="text" placeholder="Search bookings..." class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary" id="searchInput">
 </div>
 <div class="flex items-center gap-3">
 <select class="px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none" id="statusFilter">
 <option value="">All Status</option>
 <option value="pending">Pending</option>
 <option value="confirmed">Confirmed</option>
 <option value="cancelled">Cancelled</option>
 <option value="completed">Completed</option>
 </select>
 <span class="text-xs text-slate-400" id="totalCount">0 bookings</span>
 </div>
 </div>
 <!-- Desktop Table -->
 <div class="hidden md:block overflow-x-auto">
 <table class="w-full">
 <thead>
 <tr class="bg-slate-50/50">
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Reference</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Flight</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Route</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Date</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Class</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Passenger</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Fare</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Status</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Actions</th>
 </tr>
 </thead>
 <tbody id="bookingsTable">
 <tr><td colspan="9" class="px-5 py-12 text-center text-sm text-slate-400">Loading...</td></tr>
 </tbody>
 </table>
 </div>
 <!-- Mobile Cards -->
 <div class="md:hidden p-4 space-y-3" id="bookingCards">
 <p class="text-center text-sm text-slate-400 py-8">Loading...</p>
 </div>
</div>
<!-- Cancel Modal -->
<div class="fixed inset-0 z-[200] hidden" id="cancelModal">
 <div class="absolute inset-0 bg-black/50" id="cancelOverlay"></div>
 <div class="absolute inset-0 flex items-center justify-center p-4">
 <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm relative">
 <div class="p-6 text-center">
 <div class="w-14 h-14 rounded-full bg-red-50 flex items-center justify-center mx-auto mb-4"><i class="ph ph-x-circle text-2xl text-red-500"></i></div>
 <h3 class="text-base font-bold text-slate-800 mb-2">Cancel Booking</h3>
 <p class="text-sm text-slate-500 mb-6">Are you sure you want to cancel this booking?</p>
 <div class="flex items-center justify-center gap-3">
 <button class="px-5 py-2.5 rounded-lg text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200" id="cancelNo">Keep</button>
 <button class="px-5 py-2.5 rounded-lg text-sm font-semibold text-white bg-red-500 hover:bg-red-600" id="cancelYes">Cancel Booking</button>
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
<script src="{{ asset('assets/js/customer-bookings.js') }}?v=1"></script>
@endpush