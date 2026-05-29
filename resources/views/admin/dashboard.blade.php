@extends('layouts.admin')
@section('title', 'Dashboard | SkyNest Admin')
@section('topbar-title', 'Overview')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/admin-dashboard.css') }}?v=1">
@endpush
@section('content')
<div class="mt-4 mb-6">
 <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Dashboard</h1>
 <p class="text-sm text-slate-500 mt-1">Welcome back! Here's your airline overview.</p>
</div>
<!-- Stats -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
 <div class="ad-stat-card">
 <div class="ad-stat-icon purple"><i class="ph ph-coins"></i></div>
 <div>
 <p class="ad-stat-value" id="statRevenue">₱0</p>
 <span class="ad-stat-label">Total Revenue</span>
 </div>
 </div>
 <div class="ad-stat-card">
 <div class="ad-stat-icon rose"><i class="ph ph-ticket"></i></div>
 <div>
 <p class="ad-stat-value" id="statBookings">0</p>
 <span class="ad-stat-label">Total Bookings</span>
 </div>
 </div>
 <div class="ad-stat-card">
 <div class="ad-stat-icon blue"><i class="ph ph-airplane-takeoff"></i></div>
 <div>
 <p class="ad-stat-value" id="statFlights">0</p>
 <span class="ad-stat-label">Active Flights</span>
 </div>
 </div>
 <div class="ad-stat-card">
 <div class="ad-stat-icon emerald"><i class="ph ph-users"></i></div>
 <div>
 <p class="ad-stat-value" id="statUsers">0</p>
 <span class="ad-stat-label">Customers</span>
 </div>
 </div>
</div>
<!-- Second Row -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
 <div class="ad-stat-card-sm">
 <div class="flex items-center justify-between">
 <span class="ad-stat-label">This Month Revenue</span>
 <i class="ph ph-trend-up text-emerald-500"></i>
 </div>
 <p class="text-lg font-bold text-slate-800 mt-1" id="statMonthRevenue">₱0</p>
 </div>
 <div class="ad-stat-card-sm">
 <div class="flex items-center justify-between">
 <span class="ad-stat-label">Monthly Bookings</span>
 <i class="ph ph-chart-bar text-blue-500"></i>
 </div>
 <p class="text-lg font-bold text-slate-800 mt-1" id="statMonthBookings">0</p>
 </div>
 <div class="ad-stat-card-sm">
 <div class="flex items-center justify-between">
 <span class="ad-stat-label">Pending Payments</span>
 <i class="ph ph-clock text-amber-500"></i>
 </div>
 <p class="text-lg font-bold text-amber-600 mt-1" id="statPendingPay">₱0</p>
 </div>
 <div class="ad-stat-card-sm">
 <div class="flex items-center justify-between">
 <span class="ad-stat-label">Pending Add-ons</span>
 <i class="ph ph-package text-rose-500"></i>
 </div>
 <p class="text-lg font-bold text-rose-600 mt-1" id="statPendingAddons">0</p>
 </div>
</div>
<!-- Revenue Chart + Booking Status -->
<div class="grid grid-cols-1 xl:grid-cols-3 gap-4 mb-6">
 <div class="xl:col-span-2 bg-white rounded-xl border border-slate-100 shadow-sm p-5">
 <h3 class="text-sm font-bold text-slate-800 mb-4">Monthly Revenue (Last 6 Months)</h3>
 <div class="ad-chart" id="revenueChart"></div>
 </div>
 <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-5">
 <h3 class="text-sm font-bold text-slate-800 mb-4">Booking Status</h3>
 <div id="statusBreakdown" class="space-y-3"></div>
 </div>
</div>
<!-- Recent Bookings -->
<div class="bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden mb-6">
 <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
 <h3 class="text-sm font-bold text-slate-800">Recent Bookings</h3>
 <a href="{{ route('admin.bookings') }}" class="text-xs text-primary font-semibold hover:underline">View All</a>
 </div>
 <div class="overflow-x-auto">
 <table class="w-full">
 <thead>
 <tr class="bg-slate-50/50">
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Reference</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Customer</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Route</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Class</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Fare</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Status</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Date</th>
 </tr>
 </thead>
 <tbody id="recentBookingsBody">
 <tr><td colspan="7" class="px-6 py-10 text-center text-sm text-slate-400">Loading...</td></tr>
 </tbody>
 </table>
 </div>
</div>
<!-- Recent Activity -->
<div class="bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden">
 <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
 <h3 class="text-sm font-bold text-slate-800">Recent Activity</h3>
 <a href="{{ route('admin.activity-logs') }}" class="text-xs text-primary font-semibold hover:underline">View All</a>
 </div>
 <div class="p-5" id="activityList">
 <p class="text-center text-sm text-slate-400 py-6">Loading...</p>
 </div>
</div>
@endsection
@push('scripts')
<script src="{{ asset('assets/js/admin-dashboard.js') }}?v=1"></script>
@endpush