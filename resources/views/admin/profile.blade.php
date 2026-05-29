@extends('layouts.admin')
@section('title', 'Profile | SkyNest Admin')
@section('topbar-title', 'My Profile')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/admin-profile.css') }}?v=1">
@endpush
@section('content')
<div class="mt-4 mb-6">
 <h1 class="text-2xl font-bold text-slate-800 tracking-tight">My Profile</h1>
 <p class="text-sm text-slate-500 mt-1">View and update your account information</p>
</div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
 <!-- Profile Card -->
 <div class="lg:col-span-1">
 <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-6 text-center">
 <div class="w-20 h-20 rounded-full mx-auto mb-4 flex items-center justify-center text-2xl font-bold text-white" id="profileAvatar" style="background:#e11d48;">
 </div>
 <h3 class="text-lg font-bold text-slate-800" id="profileName">—</h3>
 <p class="text-sm text-slate-400 mt-1" id="profileRole">—</p>
 <div class="mt-5 space-y-3 text-left">
 <div class="flex items-center gap-3 px-4 py-2.5 bg-slate-50 rounded-lg">
 <i class="ph ph-envelope text-slate-400"></i>
 <span class="text-xs text-slate-600" id="profileEmail">—</span>
 </div>
 <div class="flex items-center gap-3 px-4 py-2.5 bg-slate-50 rounded-lg">
 <i class="ph ph-phone text-slate-400"></i>
 <span class="text-xs text-slate-600" id="profilePhone">—</span>
 </div>
 <div class="flex items-center gap-3 px-4 py-2.5 bg-slate-50 rounded-lg">
 <i class="ph ph-globe text-slate-400"></i>
 <span class="text-xs text-slate-600" id="profileNationality">—</span>
 </div>
 <div class="flex items-center gap-3 px-4 py-2.5 bg-slate-50 rounded-lg">
 <i class="ph ph-calendar text-slate-400"></i>
 <span class="text-xs text-slate-600" id="profileJoined">—</span>
 </div>
 </div>
 </div>
 </div>
 <!-- Edit Forms -->
 <div class="lg:col-span-2 space-y-6">
 <!-- Personal Info -->
 <div class="bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden">
 <div class="px-6 py-4 border-b border-slate-100">
 <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
 <i class="ph ph-user-circle text-lg text-primary"></i>
 Personal Information
 </h3>
 </div>
 <div class="p-6">
 <form id="profileForm">
 <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
 <div>
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">First Name</label>
 <input type="text" id="firstName" class="form-input" required>
 </div>
 <div>
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">Last Name</label>
 <input type="text" id="lastName" class="form-input" required>
 </div>
 </div>
 <div class="mb-4">
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">Email</label>
 <input type="email" id="email" class="form-input" required>
 </div>
 <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">
 <div>
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">Phone</label>
 <input type="text" id="phone" class="form-input" placeholder="+63 912 345 6789">
 </div>
 <div>
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">Nationality</label>
 <input type="text" id="nationality" class="form-input" placeholder="e.g. Filipino">
 </div>
 </div>
 <div class="flex justify-end">
 <button type="submit" class="px-6 py-2.5 rounded-lg text-sm font-semibold text-white bg-primary hover:bg-rose-700 transition-colors shadow-sm flex items-center gap-2" id="saveProfileBtn">
 <i class="ph ph-floppy-disk text-lg"></i> Save Changes
 </button>
 </div>
 </form>
 </div>
 </div>
 <!-- Change Password -->
 <div class="bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden">
 <div class="px-6 py-4 border-b border-slate-100">
 <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
 <i class="ph ph-lock text-lg text-primary"></i>
 Change Password
 </h3>
 </div>
 <div class="p-6">
 <form id="passwordForm">
 <div class="mb-4">
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">Current Password</label>
 <div class="relative">
 <input type="password" id="currentPassword" class="form-input pr-10" placeholder="Enter current password" required>
 <button type="button" class="toggle-pw absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600" data-target="currentPassword">
 <i class="ph ph-eye text-lg"></i>
 </button>
 </div>
 </div>
 <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">
 <div>
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">New Password</label>
 <div class="relative">
 <input type="password" id="newPassword" class="form-input pr-10" placeholder="Min 6 characters" required>
 <button type="button" class="toggle-pw absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600" data-target="newPassword">
 <i class="ph ph-eye text-lg"></i>
 </button>
 </div>
 </div>
 <div>
 <label class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide mb-2 block">Confirm Password</label>
 <div class="relative">
 <input type="password" id="confirmPassword" class="form-input pr-10" placeholder="Repeat new password" required>
 <button type="button" class="toggle-pw absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600" data-target="confirmPassword">
 <i class="ph ph-eye text-lg"></i>
 </button>
 </div>
 </div>
 </div>
 <div class="flex justify-end">
 <button type="submit" class="px-6 py-2.5 rounded-lg text-sm font-semibold text-white bg-slate-800 hover:bg-slate-900 transition-colors shadow-sm flex items-center gap-2" id="savePasswordBtn">
 <i class="ph ph-key text-lg"></i> Update Password
 </button>
 </div>
 </form>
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
<script src="{{ asset('assets/js/admin-profile.js') }}?v=1"></script>
@endpush