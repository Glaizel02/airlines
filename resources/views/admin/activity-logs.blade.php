@extends('layouts.admin')
@section('title', 'Activity Logs | SkyNest Admin')
@section('topbar-title', 'Activity Logs')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/admin-activity-logs.css') }}?v=1">
@endpush
@section('content')
<div class="mt-4 mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
 <div>
 <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Activity Logs</h1>
 <p class="text-sm text-slate-500 mt-1">Track all system activities and changes</p>
 </div>
 <button class="px-5 py-2.5 bg-slate-100 text-slate-600 text-sm font-semibold rounded-xl hover:bg-slate-200 transition-colors flex items-center gap-2" id="clearBtn">
 <i class="ph ph-trash text-lg"></i>
 Clear Logs
 </button>
</div>
<div class="bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden">
 <div class="px-6 py-4 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
 <div class="relative w-full sm:w-72">
 <i class="ph ph-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
 <input type="text" placeholder="Search user, IP address..." class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary" id="searchInput">
 </div>
 <div class="flex items-center gap-3 flex-wrap">
 <select class="px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none" id="actionFilter">
 <option value="">All Actions</option>
 <option value="CREATE">Create</option>
 <option value="UPDATE">Update</option>
 <option value="DELETE">Delete</option>
 <option value="LOGIN">Login</option>
 <option value="LOGOUT">Logout</option>
 </select>
 <select class="px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none" id="modelFilter">
 <option value="">All Models</option>
 </select>
 <span class="text-xs text-slate-400" id="totalCount">0 logs</span>
 </div>
 </div>
 <!-- Desktop Table -->
 <div class="hidden lg:block overflow-x-auto">
 <table class="w-full">
 <thead>
 <tr class="bg-slate-50/50">
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">ID</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">User</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Action</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Model</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Model ID</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">IP Address</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Date</th>
 <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wide px-5 py-3">Details</th>
 </tr>
 </thead>
 <tbody id="logsTable">
 <tr>
 <td colspan="8" class="px-6 py-12 text-center text-sm text-slate-400">Loading...</td>
 </tr>
 </tbody>
 </table>
 </div>
 <!-- Mobile Cards -->
 <div class="lg:hidden p-4 space-y-3" id="logCards">
 <p class="text-center text-sm text-slate-400 py-8">Loading...</p>
 </div>
 <!-- Pagination -->
 <div class="px-6 py-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
 <p class="text-xs text-slate-400" id="paginationInfo">Showing 0 of 0</p>
 <div class="flex items-center gap-2">
 <button class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-500 bg-slate-100 hover:bg-slate-200 transition-colors disabled:opacity-40 disabled:cursor-not-allowed" id="prevPage" disabled>
 <i class="ph ph-caret-left text-sm"></i> Previous
 </button>
 <div class="flex items-center gap-1" id="pageNumbers"></div>
 <button class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-500 bg-slate-100 hover:bg-slate-200 transition-colors disabled:opacity-40 disabled:cursor-not-allowed" id="nextPage" disabled>
 Next <i class="ph ph-caret-right text-sm"></i>
 </button>
 </div>
 </div>
</div>
<!-- Detail Modal -->
<div class="fixed inset-0 z-[200] hidden" id="detailModal">
 <div class="absolute inset-0 bg-black/50" id="detailOverlay"></div>
 <div class="absolute inset-0 flex items-center justify-center p-4">
 <div class="bg-white rounded-2xl shadow-2xl w-full max-w-xl relative max-h-[90vh] overflow-y-auto">
 <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between sticky top-0 bg-white z-10">
 <h3 class="text-base font-bold text-slate-800">Log Details</h3>
 <button class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-slate-200" id="closeDetail">
 <i class="ph ph-x text-lg"></i>
 </button>
 </div>
 <div class="p-6" id="detailContent"></div>
 </div>
 </div>
</div>
<!-- Clear Confirm Modal -->
<div class="fixed inset-0 z-[200] hidden" id="clearModal">
 <div class="absolute inset-0 bg-black/50" id="clearOverlay"></div>
 <div class="absolute inset-0 flex items-center justify-center p-4">
 <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm relative">
 <div class="p-6 text-center">
 <div class="w-14 h-14 rounded-full bg-red-50 flex items-center justify-center mx-auto mb-4">
 <i class="ph ph-trash text-2xl text-red-500"></i>
 </div>
 <h3 class="text-base font-bold text-slate-800 mb-2">Clear All Logs</h3>
 <p class="text-sm text-slate-500 mb-6">This will permanently delete all activity logs. This cannot be undone.</p>
 <div class="flex items-center justify-center gap-3">
 <button class="px-5 py-2.5 rounded-lg text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors" id="cancelClear">Cancel</button>
 <button class="px-5 py-2.5 rounded-lg text-sm font-semibold text-white bg-red-500 hover:bg-red-600 transition-colors" id="confirmClear">Clear All</button>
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
<script src="{{ asset('assets/js/admin-activity-logs.js') }}?v=1"></script>
@endpush