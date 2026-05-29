@extends('layouts.customer')
@section('title', 'Profile | SkyNest Airlines')
@section('topbar-title', 'Profile')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/customer-profile.css') }}?v=5">
@endpush
@section('content')
<div class="mt-4 mb-6">
 <h1 class="text-2xl font-bold text-slate-800 tracking-tight">My Profile</h1>
 <p class="text-sm text-slate-500 mt-1">Manage your personal information</p>
</div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
 <div class="lg:col-span-4">
 <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-6 text-center">
 <div class="w-20 h-20 rounded-full bg-primary/10 flex items-center justify-center mx-auto mb-4">
 <i class="ph-fill ph-user text-3xl text-primary"></i>
 </div>
 <h3 class="text-base font-bold text-slate-800" id="displayName">—</h3>
 <p class="text-xs text-slate-400 mt-1" id="displayEmail">—</p>
 <div class="mt-5 pt-5 border-t border-slate-100">
 <div class="flex items-center justify-between mb-3">
 <span class="text-[11px] text-slate-400">Member Since</span>
 <span class="text-xs font-semibold text-slate-700" id="memberSince">—</span>
 </div>
 <div class="flex items-center justify-between mb-3">
 <span class="text-[11px] text-slate-400">Total Flights</span>
 <span class="text-xs font-semibold text-slate-700" id="totalFlights">0</span>
 </div>
 <div class="flex items-center justify-between">
 <span class="text-[11px] text-slate-400">Status</span>
 <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded" id="accountStatus">Active</span>
 </div>
 </div>
 </div>
 </div>
 <div class="lg:col-span-8">
 <div class="bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden">
 <div class="px-6 py-4 border-b border-slate-100">
 <h3 class="text-sm font-semibold text-slate-800">Personal Information</h3>
 </div>
 <div class="p-6">
 <form id="profileForm">
 <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
 <div>
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">First Name</label>
 <input type="text" id="firstName" class="profile-input" placeholder="Enter first name">
 </div>
 <div>
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">Last Name</label>
 <input type="text" id="lastName" class="profile-input" placeholder="Enter last name">
 </div>
 </div>
 <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
 <div>
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">Email Address</label>
 <input type="email" id="email" class="profile-input" disabled>
 <p class="text-[10px] text-slate-400 mt-1">Email cannot be changed</p>
 </div>
 <div>
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">Phone Number</label>
 <input type="text" id="phone" class="profile-input" placeholder="Enter phone number">
 </div>
 </div>
 <div class="mb-5">
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">Address</label>
 <input type="text" id="address" class="profile-input" placeholder="Enter full address">
 </div>
 <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-5">
 <div>
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">City</label>
 <input type="text" id="city" class="profile-input" placeholder="City">
 </div>
 <div>
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">Country</label>
 <input type="text" id="country" class="profile-input" placeholder="Country">
 </div>
 <div>
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">Gender</label>
 <select id="gender" class="profile-input">
 <option value="">Select gender</option>
 <option value="male">Male</option>
 <option value="female">Female</option>
 <option value="other">Other</option>
 </select>
 </div>
 </div>
 <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
 <button type="button" class="px-5 py-2.5 rounded-lg text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors" id="resetBtn">Reset</button>
 <button type="submit" class="px-6 py-2.5 rounded-lg text-sm font-semibold text-white bg-primary hover:bg-rose-700 transition-colors shadow-sm flex items-center gap-2" id="saveBtn">
 <i class="ph ph-floppy-disk text-lg"></i>
 Save Changes
 </button>
 </div>
 </form>
 </div>
 </div>
 <div class="bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden mt-6">
 <div class="px-6 py-4 border-b border-slate-100">
 <h3 class="text-sm font-semibold text-slate-800">Change Password</h3>
 </div>
 <div class="p-6">
 <form id="passwordForm">
 <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-5">
 <div>
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">Current Password</label>
 <input type="password" id="currentPassword" class="profile-input" placeholder="••••••••">
 </div>
 <div>
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">New Password</label>
 <input type="password" id="newPassword" class="profile-input" placeholder="••••••••">
 </div>
 <div>
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">Confirm Password</label>
 <input type="password" id="confirmPassword" class="profile-input" placeholder="••••••••">
 </div>
 </div>
 <div class="flex items-center justify-end">
 <button type="submit" class="px-6 py-2.5 rounded-lg text-sm font-semibold text-white bg-slate-800 hover:bg-slate-900 transition-colors shadow-sm flex items-center gap-2" id="passBtn">
 <i class="ph ph-lock text-lg"></i>
 Update Password
 </button>
 </div>
 </form>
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
<script src="{{ asset('assets/js/customer-profile.js') }}?v=5"></script>
@endpush