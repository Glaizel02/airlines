@extends('layouts.admin')
@section('title', 'Flights | SkyNest Admin')
@section('topbar-title', 'Flights')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/admin-flights.css') }}?v=5">
@endpush
@section('content')
<div class="mt-4 mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
 <div>
 <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Flights</h1>
 <p class="text-sm text-slate-500 mt-1">Manage scheduled flights and routes</p>
 </div>
 <button class="px-5 py-2.5 bg-primary text-white text-sm font-semibold rounded-xl hover:bg-rose-700 transition-colors flex items-center gap-2 shadow-sm" id="addBtn">
 <i class="ph ph-plus text-lg"></i>
 Add Flight
 </button>
</div>
<div class="bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden">
 <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
 <div class="relative w-full sm:w-72">
 <i class="ph ph-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
 <input type="text" placeholder="Search flights..." class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary" id="searchInput">
 </div>
 <div class="flex items-center gap-3 flex-wrap">
 <select class="px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none" id="statusFilter">
 <option value="">All Status</option>
 <option value="scheduled">Scheduled</option>
 <option value="boarding">Boarding</option>
 <option value="departed">Departed</option>
 <option value="completed">Completed</option>
 <option value="cancelled">Cancelled</option>
 </select>
 <span class="text-xs text-slate-400" id="totalCount">0 flights</span>
 </div>
 </div>
 <div class="hidden lg:block overflow-x-auto">
 <table class="w-full">
 <thead>
 <tr class="bg-slate-50/50">
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">#</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Flight</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Airplane</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Route</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Departure</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Arrival</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Price</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Seats</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Status</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Actions</th>
 </tr>
 </thead>
 <tbody id="flightsTable">
 <tr><td colspan="10" class="px-6 py-12 text-center text-sm text-slate-400">Loading...</td></tr>
 </tbody>
 </table>
 </div>
 <div class="lg:hidden p-4 space-y-3" id="flightCards"><p class="text-center text-sm text-slate-400 py-8">Loading...</p></div>
 <div class="px-6 py-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
 <p class="text-xs text-slate-400" id="paginationInfo">Showing 0 of 0</p>
 <div class="flex items-center gap-2">
 <button class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-500 bg-slate-100 hover:bg-slate-200 disabled:opacity-40 disabled:cursor-not-allowed" id="prevPage" disabled><i class="ph ph-caret-left text-sm"></i> Prev</button>
 <div class="flex items-center gap-1" id="pageNumbers"></div>
 <button class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-500 bg-slate-100 hover:bg-slate-200 disabled:opacity-40 disabled:cursor-not-allowed" id="nextPage" disabled>Next <i class="ph ph-caret-right text-sm"></i></button>
 </div>
 </div>
</div>
<div class="fixed inset-0 z-[200] hidden" id="flightModal">
 <div class="absolute inset-0 bg-black/50" id="modalOverlay"></div>
 <div class="absolute inset-0 flex items-center justify-center p-4">
 <div class="bg-white rounded-2xl shadow-2xl w-full max-w-xl relative max-h-[90vh] overflow-y-auto">
 <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between sticky top-0 bg-white z-10">
 <h3 class="text-base font-bold text-slate-800" id="modalTitle">Add Flight</h3>
 <button class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-slate-200" id="closeModal"><i class="ph ph-x text-lg"></i></button>
 </div>
 <div class="p-6">
 <form id="flightForm">
 <input type="hidden" id="flightId">
 <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
 <div>
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">Flight Number</label>
 <input type="text" id="flightNumber" class="form-input" placeholder="e.g. SN-101">
 </div>
 <div>
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">Airplane</label>
 <select id="airplaneId" class="form-input"><option value="">Select airplane</option></select>
 </div>
 </div>
 <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
 <div>
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">Origin Airport</label>
 <select id="originAirportId" class="form-input"><option value="">Select origin</option></select>
 </div>
 <div>
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">Destination Airport</label>
 <select id="destAirportId" class="form-input"><option value="">Select destination</option></select>
 </div>
 </div>
 <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
 <div>
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">Departure</label>
 <input type="datetime-local" id="departureAt" class="form-input">
 </div>
 <div>
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">Arrival</label>
 <input type="datetime-local" id="arrivalAt" class="form-input">
 </div>
 </div>
 <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">
 <div>
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">Base Price (₱)</label>
 <input type="number" step="0.01" id="basePrice" class="form-input" placeholder="0.00">
 </div>
 <div>
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">Available Seats</label>
 <input type="number" id="availableSeats" class="form-input" placeholder="180">
 </div>
 <div>
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">Status</label>
 <select id="flightStatus" class="form-input">
 <option value="scheduled">Scheduled</option>
 <option value="boarding">Boarding</option>
 <option value="departed">Departed</option>
 <option value="completed">Completed</option>
 <option value="cancelled">Cancelled</option>
 </select>
 </div>
 </div>
 <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
 <button type="button" class="px-5 py-2.5 rounded-lg text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors" id="cancelBtn">Cancel</button>
 <button type="submit" class="px-6 py-2.5 rounded-lg text-sm font-semibold text-white bg-primary hover:bg-rose-700 transition-colors shadow-sm flex items-center gap-2" id="submitBtn">
 <i class="ph ph-floppy-disk text-lg"></i> Save
 </button>
 </div>
 </form>
 </div>
 </div>
 </div>
</div>
<div class="fixed inset-0 z-[200] hidden" id="deleteModal">
 <div class="absolute inset-0 bg-black/50" id="deleteOverlay"></div>
 <div class="absolute inset-0 flex items-center justify-center p-4">
 <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm relative">
 <div class="p-6 text-center">
 <div class="w-14 h-14 rounded-full bg-red-50 flex items-center justify-center mx-auto mb-4"><i class="ph ph-trash text-2xl text-red-500"></i></div>
 <h3 class="text-base font-bold text-slate-800 mb-2">Delete Flight</h3>
 <p class="text-sm text-slate-500 mb-6">Are you sure? This cannot be undone.</p>
 <div class="flex items-center justify-center gap-3">
 <button class="px-5 py-2.5 rounded-lg text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200" id="cancelDelete">Cancel</button>
 <button class="px-5 py-2.5 rounded-lg text-sm font-semibold text-white bg-red-500 hover:bg-red-600" id="confirmDelete">Delete</button>
 </div>
 </div>
 </div>
 </div>
</div>
<div class="fixed top-8 right-8 z-[300] hidden" id="toastNotif">
 <div class="bg-white rounded-lg shadow-[0_10px_40px_rgba(0,0,0,0.12)] border border-slate-100 px-5 py-3 flex items-center gap-3">
 <div class="w-8 h-8 rounded-full flex items-center justify-center" id="toastIcon"></div>
 <p class="text-sm font-medium text-slate-700" id="toastMsg"></p>
 </div>
</div>
@endsection
@push('scripts')
<script src="{{ asset('assets/js/admin-flights.js') }}?v=5"></script>
@endpush